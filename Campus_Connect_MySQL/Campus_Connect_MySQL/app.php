<?php
// Shared database, authentication, request handlers and page rendering.
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
require __DIR__.'/config.php';
try {
    $db = new PDO("mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPassword, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false]);
    $db->exec("SET time_zone = '+00:00'");
    $db->query('SELECT id FROM admin_settings LIMIT 1');
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database connection/setup failed. Start MySQL in XAMPP, import schema.sql in phpMyAdmin, and check config.php.');
}
function q($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function rows($sql,$args=[]){return q($sql,$args)->fetchAll(PDO::FETCH_ASSOC);}
function one($sql,$args=[]){return q($sql,$args)->fetch(PDO::FETCH_ASSOC) ?: null;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function go($url){header('Location: '.$url);exit;}
function flash($s){$_SESSION['flash']=$s;}
function val($key){return trim((string)($_POST[$key]??''));}
function need($v,$msg){if(!$v)throw new RuntimeException($msg);}
function log_activity($id,$body){q('INSERT INTO activity(created_by,body) VALUES(?,?)',[$id,$body]);}
function notify($from,$to,$body){if($from!=$to)q('INSERT INTO notifications(created_by,recipient_id,body) VALUES(?,?,?)',[$from,$to,$body]);}
$me=isset($_SESSION['uid'])?one('SELECT * FROM users WHERE id=? AND suspended=0',[$_SESSION['uid']]):null;
if(!$me)unset($_SESSION['uid']);
$public=['index','login','register','reset_password','reset_password_alt'];
if(!in_array($page,$public,true)&&!$me)go('login.php');
if($page==='admin'&&($me['role']??'')!=='admin'){http_response_code(403);exit('Administrator access required.');}
$uid=(int)($me['id']??0);
function visible_post($id,$uid){return one("SELECT p.* FROM posts p JOIN users u ON u.id=p.created_by WHERE p.id=? AND (u.private=0 OR u.id=? OR EXISTS(SELECT 1 FROM friendships f WHERE f.status='accepted' AND ((f.created_by=u.id AND f.recipient_id=?) OR (f.recipient_id=u.id AND f.created_by=?))))",[$id,$uid,$uid,$uid]);}
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
 need(hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')),'Invalid form token. Reload and try again.');
 $a=val('action');
 if(!in_array($a,['login','register','request_reset','reset'],true))need($uid,'Sign in first.');
 switch($a){
 case 'login':
 $u=one('SELECT * FROM users WHERE email=? OR username=?',[val('identifier'),val('identifier')]);need($u&&!$u['suspended']&&password_verify(val('password'),$u['password_hash']),'Invalid login or suspended account.');session_regenerate_id(true);$_SESSION['uid']=$u['id'];setcookie('campus_username',isset($_POST['remember'])?$u['username']:'',['expires'=>isset($_POST['remember'])?time()+2592000:time()-3600,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);log_activity($u['id'],'Signed in');go('home.php');
 case 'register':
 need(one('SELECT registration_open FROM admin_settings ORDER BY id LIMIT 1')['registration_open'],'Registration is closed.');need(val('firstName')&&val('lastName')&&preg_match('/^[A-Za-z0-9_]{3,30}$/',val('username'))&&filter_var(val('email'),FILTER_VALIDATE_EMAIL),'Enter valid account details.');need(strlen(val('password'))>=8&&val('password')===val('confirmPassword'),'Passwords must match and have at least 8 characters.');$db->beginTransaction();q('INSERT INTO users(first_name,last_name,email,username,password_hash) VALUES(?,?,?,?,?)',[val('firstName'),val('lastName'),val('email'),val('username'),password_hash(val('password'),PASSWORD_DEFAULT)]);$id=(int)$db->lastInsertId();q('UPDATE users SET created_by=id WHERE id=?',[$id]);log_activity($id,'Joined Campus Connect');$db->commit();flash('Account created. Please sign in.');go('login.php');
 case 'logout': $_SESSION=[];session_destroy();go('login.php');
 case 'post': need(val('body')!=='','Write a post first.');q('INSERT INTO posts(created_by,body) VALUES(?,?)',[$uid,val('body')]);log_activity($uid,'Published a post');break;
 case 'comment': $p=visible_post((int)val('post_id'),$uid);need($p&&val('body')!=='','Invalid comment.');q('INSERT INTO comments(created_by,post_id,body) VALUES(?,?,?)',[$uid,$p['id'],val('body')]);notify($uid,$p['created_by'],$me['username'].' commented on your post');log_activity($uid,'Commented on a post');break;
 case 'like': $p=visible_post((int)val('post_id'),$uid);need($p,'Post unavailable.');if(one('SELECT id FROM likes WHERE created_by=? AND post_id=?',[$uid,$p['id']]))q('DELETE FROM likes WHERE created_by=? AND post_id=?',[$uid,$p['id']]);else{q('INSERT INTO likes(created_by,post_id) VALUES(?,?)',[$uid,$p['id']]);notify($uid,$p['created_by'],$me['username'].' liked your post');}break;
 case 'friend': $to=(int)val('recipient_id');need($to!==$uid&&one('SELECT id FROM users WHERE id=? AND suspended=0',[$to]),'Invalid student.');$f=one('SELECT * FROM friendships WHERE (created_by=? AND recipient_id=?) OR (created_by=? AND recipient_id=?)',[$uid,$to,$to,$uid]);need(!$f,'Connection already exists.');q('INSERT INTO friendships(created_by,recipient_id) VALUES(?,?)',[$uid,$to]);notify($uid,$to,$me['username'].' sent a friend request');break;
 case 'accept': $f=one('SELECT * FROM friendships WHERE id=? AND recipient_id=? AND status=\'pending\'',[val('friend_id'),$uid]);need($f,'Request unavailable.');q("UPDATE friendships SET status='accepted' WHERE id=?",[$f['id']]);notify($uid,$f['created_by'],$me['username'].' accepted your request');log_activity($uid,'Accepted a connection');break;
 case 'message': $to=(int)val('recipient_id');need($to!==$uid&&one('SELECT id FROM users WHERE id=? AND suspended=0',[$to])&&val('body')!=='','Enter a valid message.');q('INSERT INTO messages(created_by,recipient_id,body) VALUES(?,?,?)',[$uid,$to,val('body')]);notify($uid,$to,$me['username'].' sent you a message');log_activity($uid,'Sent a message');go('chat.php?to='.$to);
 case 'read': q('UPDATE notifications SET is_read=1 WHERE recipient_id=?',[$uid]);break;
 case 'profile': need(val('firstName')&&val('lastName')&&filter_var(val('email'),FILTER_VALIDATE_EMAIL),'Invalid profile details.');q('UPDATE users SET first_name=?,last_name=?,email=?,bio=?,program=?,interests=?,phone=? WHERE id=?',[val('firstName'),val('lastName'),val('email'),val('bio'),val('program'),val('interests'),val('phone'),$uid]);log_activity($uid,'Updated profile');break;
 case 'settings': need(preg_match('/^[A-Za-z0-9_]{3,30}$/',val('username')),'Invalid username.');q('UPDATE users SET username=?,campus=?,program=?,private=? WHERE id=?',[val('username'),val('campus'),val('program'),isset($_POST['private'])?1:0,$uid]);break;
 case 'admin_settings': need($me['role']==='admin','Access denied.');q('UPDATE admin_settings SET registration_open=?,announcement=?',[isset($_POST['registration_open'])?1:0,val('announcement')]);break;
 case 'suspend': need($me['role']==='admin','Access denied.');q("UPDATE users SET suspended=1-suspended WHERE id=? AND role='student'",[val('user_id')]);break;
 case 'delete_post': need($me['role']==='admin','Access denied.');q('DELETE FROM posts WHERE id=?',[val('post_id')]);break;
 case 'request_reset': $u=one('SELECT id,email FROM users WHERE email=?',[val('email')]);if($u){$token=bin2hex(random_bytes(32));q('UPDATE password_resets SET used=1 WHERE created_by=?',[$u['id']]);q('INSERT INTO password_resets(created_by,token_hash,expires_at) VALUES(?,?,?)',[$u['id'],hash('sha256',$token),time()+1800]);$base=rtrim($baseUrl,'/'); if(!is_dir($dir)&&!mkdir($dir,0700,true))throw new RuntimeException('Cannot create private reset log directory.');$link=$base.'/reset_password_alt.php?token='.$token;file_put_contents($dir.'/reset-mail.log',$u['email'].' '.$link.PHP_EOL,FILE_APPEND|LOCK_EX);}flash('If that account exists, a reset link has been generated.');go('reset_password.php');
 case 'reset': $r=one('SELECT * FROM password_resets WHERE token_hash=? AND used=0 AND expires_at>?',[hash('sha256',val('token')),time()]);need($r&&strlen(val('password'))>=8&&val('password')===val('confirmPassword'),'Invalid or expired link, or passwords do not match.');$db->beginTransaction();q('UPDATE users SET password_hash=? WHERE id=?',[password_hash(val('password'),PASSWORD_DEFAULT),$r['created_by']]);q('UPDATE password_resets SET used=1 WHERE created_by=?',[$r['created_by']]);$db->commit();flash('Password updated. Sign in.');go('login.php');
 default: throw new RuntimeException('Unknown action.');
 }flash('Changes saved.');
 }catch(Throwable $ex){if($db->inTransaction())$db->rollBack();flash($ex instanceof PDOException?'Unable to save. Check for duplicate email or username.':$ex->getMessage());}
 go($page.'.php'.($page==='chat'?'?to='.(int)($_GET['to']??0):($page==='reset_password_alt'?'?token='.rawurlencode((string)($_GET['token']??'')):'')));
}
function form($action,$body,$label,$inline=false){echo '<form method="post" class="server-form '.($inline?'server-inline':'').'"><input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'"><input type="hidden" name="action" value="'.e($action).'">'.$body.'<button class="server-btn" type="submit">'.e($label).'</button></form>';}
function input($name,$label,$value='',$type='text',$required=true){return '<label>'.e($label).'<input name="'.e($name).'" type="'.e($type).'" value="'.e($value).'" '.($required?'required':'').'></label>';}
function hidden($name,$value){return '<input type="hidden" name="'.e($name).'" value="'.e($value).'">';}
function area($name,$label,$value=''){return '<label>'.e($label).'<textarea name="'.e($name).'" rows="3">'.e($value).'</textarea></label>';}
function check($name,$label,$checked=false){return '<label><input type="checkbox" name="'.e($name).'" '.($checked?'checked':'').'> '.e($label).'</label>';}
function card($title,$body=''){echo '<section class="server-card"><h3>'.e($title).'</h3>'.$body.'</section>';}
function startcard($title){echo '<section class="server-card"><h3>'.e($title).'</h3>';}
function endcard(){echo '</section>';}
function name_of($u){return $u['first_name'].' '.$u['last_name'];}
function link_to($url,$label){return '<a class="server-btn" href="'.e($url).'">'.e($label).'</a>';}
function feed($uid,$mine=false){$sql="SELECT p.*,u.first_name,u.last_name FROM posts p JOIN users u ON u.id=p.created_by WHERE (u.private=0 OR u.id=? OR EXISTS(SELECT 1 FROM friendships f WHERE f.status='accepted' AND ((f.created_by=u.id AND f.recipient_id=?) OR (f.recipient_id=u.id AND f.created_by=?))))";$args=[$uid,$uid,$uid];if($mine){$sql.=' AND p.created_by=?';$args[]=$uid;}$ps=rows($sql.' ORDER BY p.id DESC',$args);if(!$ps)card('No posts yet','Start a campus conversation.');foreach($ps as $p){startcard(name_of($p));echo '<span class="server-meta">'.e($p['created_at']).'</span><p>'.e($p['body']).'</p>'; $count=one('SELECT COUNT(*) n FROM likes WHERE post_id=?',[$p['id']])['n'];$liked=one('SELECT id FROM likes WHERE post_id=? AND created_by=?',[$p['id'],$uid]);form('like',hidden('post_id',$p['id']),($liked?'Unlike':'Like').' ('.$count.')',true);foreach(rows('SELECT c.*,u.username FROM comments c JOIN users u ON u.id=c.created_by WHERE post_id=? ORDER BY c.id',[$p['id']]) as $c)echo '<p><b>'.e($c['username']).'</b> '.e($c['body']).'</p>';form('comment',hidden('post_id',$p['id']).input('body','Write a comment'),'Comment');endcard();}}
function render_page($page){global $me,$uid;
 if(isset($_SESSION['flash'])){echo '<div class="server-flash">'.e($_SESSION['flash']).'</div>';unset($_SESSION['flash']);}
 if($me){echo '<div class="server-nav">Signed in as '.e(name_of($me)).' '.($me['role']==='admin'?link_to('admin.php','Admin dashboard'):'').'</div>';form('logout','','Sign out',true);}
 switch($page){
 case 'login': echo '<h2>Welcome back</h2>';form('login',input('identifier','Student email or username',$_COOKIE['campus_username']??'').input('password','Password','','password').check('remember','Remember username',isset($_COOKIE['campus_username'])),'Log in');echo '<a href="reset_password.php">Forgot password?</a> · <a href="register.php">Create an account</a>';break;
 case 'register': echo '<h2>Create your account</h2>';form('register',input('firstName','First name').input('lastName','Last name').input('email','Student email','','email').input('username','Username').input('password','Password','','password').input('confirmPassword','Confirm password','','password'),'Create account');echo '<a href="login.php">Back to sign in</a>';break;
 case 'reset_password': echo '<h2>Reset your password</h2><p>Request a secure reset link.</p>';form('request_reset',input('email','Student email','','email'),'Send reset link');echo '<a href="login.php">Back to sign in</a>';break;
 case 'reset_password_alt': echo '<h2>Choose a new password</h2>';if(!empty($_GET['token']))form('reset',hidden('token',$_GET['token']).input('password','New password','','password').input('confirmPassword','Confirm password','','password'),'Update password');else echo '<a href="reset_password.php">Request a reset link first</a>';break;
 case 'home': $a=one('SELECT announcement FROM admin_settings LIMIT 1');if($a['announcement'])card('Campus announcement',e($a['announcement']));startcard('Share something with campus');form('post',area('body','Your post'),'Create post');endcard();feed($uid);break;
 case 'profile': card(name_of($me),'<p>@'.e($me['username']).'</p><p>'.e($me['bio']).'</p><p>'.e($me['program']).' · '.e($me['campus']).'</p><p>'.e($me['interests']).'</p>'.link_to('edit-profile.php','Edit profile'));startcard('Friends');foreach(rows("SELECT u.* FROM friendships f JOIN users u ON u.id=CASE WHEN f.created_by=? THEN f.recipient_id ELSE f.created_by END WHERE (f.created_by=? OR f.recipient_id=?) AND f.status='accepted'",[$uid,$uid,$uid]) as $u)echo '<p>'.e(name_of($u)).'</p>';endcard();feed($uid,true);break;
 case 'edit-profile': startcard('Personal information');form('profile',input('firstName','First name',$me['first_name']).input('lastName','Last name',$me['last_name']).area('bio','Biography',$me['bio']).input('program','Program',$me['program'],'text',false).input('interests','Interests',$me['interests'],'text',false).input('email','Email',$me['email'],'email').input('phone','Phone',$me['phone'],'tel',false),'Save changes');endcard();break;
 case 'settings': startcard('Account preferences');form('settings',input('username','Username',$me['username']).input('campus','Campus',$me['campus']).input('program','Program',$me['program'],'text',false).check('private','Private profile',$me['private']),'Save changes');endcard();break;
 case 'explore': echo '<form method="get" class="server-form">'.input('search','Search students',$_GET['search']??'','text',false).'<button class="server-btn">Search</button></form><div class="server-grid">';$term='%'.($_GET['search']??'').'%';foreach(rows('SELECT * FROM users WHERE id<>? AND suspended=0 AND (CONCAT(first_name,\' \',last_name) LIKE ? OR username LIKE ? OR program LIKE ?)',[$uid,$term,$term,$term]) as $u){startcard(name_of($u));echo '<p>'.e($u['program']).'</p>'; $f=one('SELECT * FROM friendships WHERE (created_by=? AND recipient_id=?) OR (created_by=? AND recipient_id=?)',[$uid,$u['id'],$u['id'],$uid]);if(!$f)form('friend',hidden('recipient_id',$u['id']),'Add friend');elseif($f['status']==='pending'&&$f['recipient_id']==$uid)form('accept',hidden('friend_id',$f['id']),'Accept request');else echo '<p>'.e($f['status']).'</p>';echo link_to('chat.php?to='.$u['id'],'Message');endcard();}echo '</div>';break;
 case 'messages': startcard('Conversations');$people=rows('SELECT DISTINCT u.* FROM users u JOIN messages m ON (m.created_by=u.id AND m.recipient_id=?) OR (m.recipient_id=u.id AND m.created_by=?) WHERE u.id<>?',[$uid,$uid,$uid]);foreach($people as $u){$last=one('SELECT * FROM messages WHERE (created_by=? AND recipient_id=?) OR (created_by=? AND recipient_id=?) ORDER BY id DESC LIMIT 1',[$uid,$u['id'],$u['id'],$uid]);echo '<p>'.e(name_of($u)).' · '.e($last['body']).' '.link_to('chat.php?to='.$u['id'],'Open conversation').'</p>';}echo link_to('explore.php','New message');endcard();break;
 case 'chat': $to=(int)($_GET['to']??0);$u=one('SELECT * FROM users WHERE id=? AND id<>? AND suspended=0',[$to,$uid]);if(!$u){card('Choose a student',link_to('explore.php','Explore students'));break;}startcard(name_of($u));foreach(rows('SELECT * FROM messages WHERE (created_by=? AND recipient_id=?) OR (created_by=? AND recipient_id=?) ORDER BY id',[$uid,$to,$to,$uid]) as $m)echo '<p><b>'.e($m['created_by']==$uid?'You':name_of($u)).'</b> '.e($m['body']).' <span class="server-meta">'.e($m['created_at']).'</span></p>';form('message',hidden('recipient_id',$to).area('body','Type your message'),'Send');endcard();break;
 case 'notifications': form('read','','Mark all read',true);foreach(rows('SELECT * FROM notifications WHERE recipient_id=? ORDER BY id DESC',[$uid]) as $n)card($n['is_read']?'Read':'Unread',e($n['body']).'<p class="server-meta">'.e($n['created_at']).'</p>');foreach(rows("SELECT f.*,u.username FROM friendships f JOIN users u ON u.id=f.created_by WHERE f.recipient_id=? AND f.status='pending'",[$uid]) as $f){startcard($f['username'].' sent a request');form('accept',hidden('friend_id',$f['id']),'Accept');endcard();}break;
 case 'activity': foreach(rows('SELECT * FROM activity WHERE created_by=? ORDER BY id DESC',[$uid]) as $r)card($r['body'],e($r['created_at']));break;
 case 'admin': $s=one('SELECT * FROM admin_settings LIMIT 1');card('Total accounts',e(one('SELECT COUNT(*) n FROM users')['n']));startcard('Admin settings');form('admin_settings',check('registration_open','Allow registration',$s['registration_open']).area('announcement','Campus announcement',$s['announcement']),'Save settings');endcard();startcard('User management');foreach(rows("SELECT * FROM users WHERE role='student' ORDER BY id") as $u){echo '<p>'.e(name_of($u)).' · '.e($u['email']).'</p>';form('suspend',hidden('user_id',$u['id']),$u['suspended']?'Reactivate':'Suspend',true);}endcard();startcard('Post moderation');foreach(rows('SELECT p.*,u.username FROM posts p JOIN users u ON u.id=p.created_by ORDER BY p.id DESC') as $p){echo '<p>'.e($p['username']).': '.e($p['body']).'</p>';form('delete_post',hidden('post_id',$p['id']),'Delete post',true);}endcard();break;
 }
}

<?php
// XAMPP defaults. Change only if your MySQL configuration differs.
$dbHost = '127.0.0.1';
$dbPort = 3306;
$dbName = 'campus_connect';
$dbUser = 'root';
$dbPassword = '';
$baseUrl = 'http://localhost/Campus_Connect_MySQL';
// Outside htdocs when installed in C:\xampp\htdocs\Campus_Connect_MySQL.
$dir = getenv('CAMPUS_DATA_DIR') ?: dirname(__DIR__, 2).'/campus-connect-private';

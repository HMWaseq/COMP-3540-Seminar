<?php $page = 'index'; require __DIR__.'/app.php'; ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width,initial-scale=1" name="viewport"/>
<meta content="Campus Connect student community UI prototype" name="description"/>
<title>Landing Page | Campus Connect</title>
<style>
        /* Campus Connect — shared design system, based on the supplied 15-page mockup PDF */
        :root {
            --purple: #6a50d7;
            --purple-d: #5840c5;
            --purple-ink: #5134ae;
            --lavender: #eeeafe;
            --pale: #f8f7fc;
            --paper: #fff;
            --ink: #292638;
            --muted: #9692a4;
            --line: #eeeaf2;
            --field: #f9f7fc;
            --mint: #e7f6ed;
            --blush: #fbe9ed;
            --butter: #fff5db;
            --shadow: 0 12px 32px rgba(66, 42, 132, .035);
            font-family: Inter, Arial, Helvetica, sans-serif;
            color: var(--ink)
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            margin: 0;
            background: var(--pale);
            font-size: 14px;
            line-height: 1.55
        }

        a {
            color: var(--purple);
            text-decoration: none
        }

        a:hover {
            text-decoration: underline
        }

        button,
        input,
        textarea,
        select {
            font: inherit
        }

        button {
            cursor: pointer
        }

        button:disabled {
            opacity: .55;
            cursor: not-allowed
        }

        h1,
        h2,
        h3,
        h4,
        p {
            margin-top: 0
        }

        h1 {
            font-size: clamp(30px, 3vw, 43px);
            line-height: 1.11;
            letter-spacing: -1.3px;
            margin-bottom: 11px
        }

        h2 {
            font-size: 31px;
            line-height: 1.18;
            letter-spacing: -.8px;
            margin-bottom: 6px
        }

        h3 {
            font-size: 18px;
            letter-spacing: -.35px;
            margin-bottom: 15px
        }

        p {
            color: #797587
        }

        .muted {
            color: var(--muted)
        }

        .small {
            font-size: 12px
        }

        .tiny {
            font-size: 10px
        }

        .eyebrow {
            font-size: 10px;
            letter-spacing: .12em;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--purple);
            margin-bottom: 12px
        }

        .chip {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            color: var(--purple);
            background: var(--lavender);
            text-transform: uppercase
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
            border-radius: 9px;
            padding: 12px 19px;
            background: var(--purple);
            color: #fff;
            font-size: 12px;
            font-weight: 750;
            min-height: 38px;
            white-space: nowrap;
            transition: .15s ease
        }

        .btn:hover {
            background: var(--purple-d);
            text-decoration: none
        }

        .btn.secondary {
            background: #fff;
            color: var(--purple);
            border-color: #ddd7f6
        }

        .btn.secondary:hover {
            background: #f5f2ff
        }

        .btn.ghost {
            background: var(--lavender);
            color: var(--purple)
        }

        .btn.ghost:hover {
            background: #e2dcfb
        }

        .btn.slim {
            padding: 7px 11px;
            min-height: 30px;
            font-size: 11px
        }

        .btn.wide {
            width: 100%
        }

        .btn.warning {
            background: #b54f63
        }

        .btn.small-icon {
            padding: 8px 10px
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #29243c;
            font-weight: 850;
            letter-spacing: -.6px;
            line-height: .89;
            font-size: 17px
        }

        .brand:hover {
            text-decoration: none
        }

        .brand-mark {
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            font-size: 20px;
            font-weight: 850;
            background: var(--purple);
            flex-shrink: 0
        }

        .brand span.brand-sub {
            display: block;
            color: var(--purple);
            font-size: 12px;
            letter-spacing: 0
        }

        .card {
            background: #fff;
            border-radius: 17px;
            padding: 24px;
            box-shadow: var(--shadow)
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: #fae9ee;
            color: var(--purple);
            border-radius: 50%;
            font-weight: 850;
            flex: none
        }

        .avatar.blue {
            background: #e7f0ff
        }

        .avatar.green {
            background: #e7f5ec
        }

        .avatar.yellow {
            background: #fff3da
        }

        .avatar.lav {
            background: #eee9ff
        }

        .avatar.large {
            width: 69px;
            height: 69px;
            font-size: 25px
        }

        .avatar.xlarge {
            width: 85px;
            height: 85px;
            font-size: 28px
        }

        .row {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px
        }

        .stack {
            display: flex;
            flex-direction: column;
            gap: 14px
        }

        .grow {
            flex: 1;
            min-width: 0
        }

        .input,
        .textarea,
        select {
            border: 1px solid #eeebf2;
            border-radius: 9px;
            min-width: 0;
            max-width: 100%;
            width: 100%;
            padding: 12px 14px;
            color: #494459;
            background: var(--field);
            outline: none
        }

        .input:focus,
        .textarea:focus,
        select:focus {
            border-color: #b7a8f4;
            box-shadow: 0 0 0 3px #e8e2ff
        }

        .textarea {
            resize: vertical;
            min-height: 88px
        }

        .field {
            display: block;
            margin-bottom: 16px
        }

        .field>span {
            display: block;
            font-weight: 750;
            font-size: 11px;
            margin-bottom: 7px
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 14px
        }

        .hint {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 6px
        }

        .error {
            color: #ae324d;
            font-size: 12px
        }

        .status {
            padding: 10px 12px;
            border-radius: 9px;
            background: #f0edff;
            color: #5940b4;
            font-size: 12px;
            margin: 12px 0
        }

        .hidden {
            display: none !important
        }

        .pill {
            background: #f0edff;
            color: #7652cf;
            border-radius: 16px;
            padding: 6px 9px;
            font-size: 10px;
            font-weight: 700
        }

        .line {
            height: 1px;
            background: var(--line);
            margin: 18px 0
        }

        .logo-white {
            color: white
        }

        .logo-white .brand-mark {
            background: #ffffff30
        }

        .logo-white .brand-sub {
            color: white
        }

        /* landing */
        .landing {
            min-height: 100vh;
            background: #f7f5ff
        }

        .landing-header {
            height: 70px;
            background: white;
            border-bottom: 1px solid #eeeaf8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 max(8%, calc((100vw - 1240px)/2))
        }

        .landing-header nav {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 12px
        }

        .landing-body {
            max-width: 1190px;
            margin: 0 auto;
            padding: 95px 26px 32px
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 65px
        }

        .hero h1 {
            font-size: clamp(40px, 4vw, 60px);
            letter-spacing: -2.8px
        }

        .hero h1 em {
            font-style: normal;
            color: var(--purple)
        }

        .hero .lead {
            max-width: 445px;
            font-size: 15px;
            line-height: 1.85
        }

        .hero-buttons {
            display: flex;
            gap: 10px;
            margin: 28px 0 20px
        }

        .hero-signals {
            color: #8e87a0;
            font-size: 11px
        }

        .preview {
            width: min(100%, 490px);
            margin: auto;
            padding: 17px;
            border-radius: 19px;
            box-shadow: 0 24px 65px #6a50d721;
            background: #fff;
            transform: rotate(-1deg)
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            padding: 0 0 11px
        }

        .preview-post {
            border: 1px solid #f0edf5;
            padding: 16px;
            margin-top: 9px;
            border-radius: 12px
        }

        .preview-post p {
            font-size: 12px;
            line-height: 1.5
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 95px
        }

        .feature {
            background: white;
            border-radius: 16px;
            min-height: 165px;
            padding: 25px
        }

        .feature .symbol {
            color: var(--purple);
            font-size: 19px
        }

        .feature strong {
            display: block;
            margin: 14px 0 7px
        }

        .feature p {
            font-size: 12px;
            line-height: 1.6
        }

        .landing-footer {
            margin-top: 70px;
            background: white;
            border-top: 1px solid #eeeaf8;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #aaa5b7
        }

        /* auth */
        .auth {
            display: grid;
            grid-template-columns: 44% 56%;
            min-height: 100vh
        }

        .auth-left {
            position: relative;
            overflow: hidden;
            padding: 44px;
            background: var(--purple);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center
        }

        .auth-left .brand {
            position: absolute;
            top: 42px;
            left: 42px
        }

        .auth-left h1 {
            font-size: 44px;
            max-width: 420px;
            letter-spacing: -1.2px
        }

        .auth-left p {
            color: #eeeaff;
            max-width: 350px;
            font-size: 15px
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: #ffffff19;
            pointer-events: none
        }

        .bubble.one {
            height: 155px;
            width: 155px;
            right: -80px;
            top: 36%
        }

        .bubble.two {
            height: 90px;
            width: 90px;
            left: -48px;
            bottom: 18%
        }

        .bubble.three {
            height: 34px;
            width: 34px;
            left: 60px;
            bottom: 8%
        }

        .bubble.four {
            height: 56px;
            width: 56px;
            left: 105px;
            bottom: 6%;
            background: #ffffff4b
        }

        .auth-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 30px;
            background: #f7f6fb
        }

        .auth-card {
            background: white;
            border-radius: 18px;
            padding: 34px;
            width: min(100%, 430px)
        }

        .auth-card h2 {
            font-size: 28px
        }

        .auth-card p {
            font-size: 12px
        }

        .auth-card .btn {
            margin-top: 7px
        }

        .auth-card .form-grid .field {
            margin-bottom: 13px
        }

        .auth-bottom {
            text-align: center;
            font-size: 11px;
            color: #9d98aa;
            margin: 20px 0 0
        }

        .upload {
            display: block;
            border: 1px dashed #d9d1f1;
            border-radius: 9px;
            background: var(--field);
            padding: 12px;
            color: #928ba4;
            font-size: 11px
        }

        .upload input {
            max-width: 100%;
            font-size: 11px
        }

        /* workspace */
        .workspace {
            display: flex;
            min-height: 100vh
        }

        .sidebar {
            background: #fff;
            border-right: 1px solid #f0edf4;
            width: 205px;
            flex: 0 0 205px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 29px 15px
        }

        .sidebar .brand {
            margin: 0 10px 54px
        }

        .side-nav {
            display: flex;
            flex-direction: column;
            gap: 8px
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 11px;
            border-radius: 10px;
            padding: 12px 14px;
            color: #8a8696;
            font-size: 12px
        }

        .side-link .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 15px
        }

        .side-link.active {
            background: #ebe7fc;
            color: var(--purple);
            font-weight: 800
        }

        .side-link:hover {
            background: #f5f2ff;
            text-decoration: none
        }

        .side-bottom {
            margin-top: auto;
            background: #f0edff;
            border-radius: 13px;
            padding: 14px 12px
        }

        .side-bottom strong {
            font-size: 11px;
            color: #664acc
        }

        .side-bottom p {
            font-size: 11px;
            line-height: 1.5
        }

        .side-bottom .btn {
            background: #fff;
            color: var(--purple);
            font-size: 9px;
            width: 100%;
            min-height: 26px;
            padding: 5px
        }

        .main {
            padding: 32px 44px 70px;
            width: 100%;
            min-width: 0;
            max-width: 1550px;
            margin: 0 auto
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px
        }

        .topbar .right {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #a39dab;
            font-size: 10px
        }

        .topbar .avatar {
            width: 31px;
            height: 31px;
            font-size: 10px
        }

        .page-head {
            margin-bottom: 30px
        }

        .page-head h2 {
            font-size: 32px
        }

        .page-head p {
            font-size: 13px
        }

        .cols {
            display: grid;
            grid-template-columns: minmax(0, 1.75fr) minmax(230px, 1fr);
            gap: 20px
        }

        .cols.equal {
            grid-template-columns: 1fr 1fr
        }

        .cols.side-wide {
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr)
        }

        .post {
            background: white;
            border-radius: 13px;
            padding: 19px 21px;
            margin-bottom: 15px
        }

        .post h4 {
            font-size: 12px;
            margin: 0
        }

        .post .post-meta {
            font-size: 10px;
            color: #aaa5b5
        }

        .post p {
            color: #595366;
            font-size: 12px;
            margin: 15px 0;
            line-height: 1.7
        }

        .post-actions {
            display: flex;
            gap: 8px;
            border-top: 1px solid #f1edf4;
            padding-top: 10px
        }

        .post-actions button {
            border: 0;
            background: #f9f7fc;
            color: #928a9c;
            border-radius: 6px;
            flex: 1;
            padding: 8px 4px;
            font-size: 11px
        }

        .post-actions button:hover,
        .post-actions button.liked {
            color: var(--purple);
            background: #ebe7fd
        }

        .post-counter {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #aca7b4;
            margin-top: 9px
        }

        .compact-list {
            display: flex;
            flex-direction: column;
            gap: 0
        }

        .list-row {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 0;
            border-bottom: 1px solid #f2eff5
        }

        .list-row:last-child {
            border-bottom: 0
        }

        .list-row h4 {
            font-size: 12px;
            margin: 0 0 2px
        }

        .list-row p {
            font-size: 10px;
            margin: 0
        }

        .small-heading {
            font-size: 15px;
            font-weight: 800;
            margin: 0 0 14px
        }

        .card .small-heading {
            margin-bottom: 9px
        }

        .right-stack {
            display: flex;
            flex-direction: column;
            gap: 18px
        }

        .profile-cover {
            height: 165px;
            border-radius: 15px 15px 0 0;
            background: linear-gradient(125deg, #654bd3, #a491eb);
            position: relative;
            overflow: hidden
        }

        .profile-cover:before {
            content: '';
            position: absolute;
            border-radius: 50%;
            width: 230px;
            height: 230px;
            background: #ffffff10;
            right: 15%;
            top: -55%
        }

        .profile-cover:after {
            content: '';
            position: absolute;
            border-radius: 50%;
            width: 150px;
            height: 150px;
            background: #ffffff10;
            left: 27%;
            bottom: -110px
        }

        .profile-panel {
            background: #fff;
            border-radius: 16px;
            overflow: hidden
        }

        .profile-info {
            padding: 20px 24px 26px
        }

        .profile-info .avatar {
            margin-top: -53px;
            position: relative;
            border: 4px solid white
        }

        .profile-info h3 {
            margin: 8px 0 1px
        }

        .profile-info p {
            font-size: 12px
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px
        }

        .profile-lower {
            display: grid;
            grid-template-columns: 1fr 1.55fr;
            gap: 20px;
            margin-top: 20px
        }

        .profile-lower .card {
            margin-bottom: 18px
        }

        .cover-upload {
            height: 135px;
            position: relative;
            border-radius: 12px;
            background: linear-gradient(120deg, #6850d7, #a18de8);
            margin-bottom: 12px
        }

        .cover-upload button {
            position: absolute;
            right: 11px;
            bottom: 10px
        }

        .edit-photo {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 12px 0 20px
        }

        .edit-photo .avatar {
            width: 64px;
            height: 64px;
            font-size: 21px
        }

        .edit-form {
            max-width: 860px
        }

        .notice-dot {
            height: 7px;
            width: 7px;
            background: var(--purple);
            border-radius: 50%;
            display: inline-block;
            flex: none
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px
        }

        .filter-tabs button {
            border: 0;
            padding: 9px 17px;
            border-radius: 30px;
            background: white;
            font-size: 11px;
            color: #91899d
        }

        .filter-tabs button.active {
            background: var(--purple);
            color: white
        }

        .notification-row {
            display: flex;
            gap: 13px;
            align-items: flex-start;
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
            cursor: pointer
        }

        .notification-row:last-child {
            border-bottom: 0
        }

        .notification-row p {
            font-size: 12px;
            margin: 5px 0
        }

        .notification-row small {
            font-size: 10px;
            color: #aaa4b3
        }

        .notification-row.read {
            opacity: .67
        }

        .chat-page {
            height: min(650px, calc(100vh - 185px));
            min-height: 440px;
            display: flex;
            flex-direction: column
        }

        .chat-history {
            overflow: auto;
            flex: 1;
            padding: 18px 0
        }

        .bubble-msg {
            max-width: 62%;
            border-radius: 15px;
            background: #f7f5fb;
            margin: 12px 0;
            padding: 13px 16px;
            font-size: 12px;
            line-height: 1.6;
            white-space: pre-wrap
        }

        .bubble-msg.me {
            background: #eae5fc;
            margin-left: auto
        }

        .chat-compose {
            display: flex;
            gap: 8px;
            border: 1px solid var(--line);
            padding: 8px;
            border-radius: 11px
        }

        .chat-compose input {
            border: 0;
            outline: none;
            flex: 1;
            min-width: 0
        }

        .search-line {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            max-width: 800px
        }

        .people-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px
        }

        .person-card {
            padding: 21px;
            background: white;
            border-radius: 14px;
            min-height: 150px
        }

        .person-card p {
            font-size: 11px;
            margin: 15px 0 12px
        }

        .conversation-layout {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 17px
        }

        .conversation-list .list-row {
            cursor: pointer
        }

        .conversation-list .list-row.selected {
            background: #f4f0ff;
            margin: 0 -7px;
            padding: 12px 7px;
            border-radius: 9px
        }

        .timeline-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 25px 0
        }

        .date-tile {
            height: 57px;
            width: 55px;
            border-radius: 12px;
            background: #ede7fe;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--purple);
            font-weight: 850;
            font-size: 20px
        }

        .date-tile small {
            font-size: 9px;
            color: #948bad
        }

        .timeline-row:nth-child(3) .date-tile {
            background: #fbe8ec
        }

        .timeline-row:nth-child(4) .date-tile {
            background: #e6f4eb
        }

        .timeline-row:nth-child(5) .date-tile {
            background: #fff4d9
        }

        .stat-box {
            padding: 22px 17px;
            border-radius: 14px;
            background: var(--lavender);
            min-height: 104px
        }

        .stat-box:nth-child(2) {
            background: var(--mint)
        }

        .stat-box:nth-child(3) {
            background: var(--blush)
        }

        .stat-box:nth-child(4) {
            background: var(--butter)
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px
        }

        .stat-box label {
            display: block;
            color: #948b9e;
            font-size: 10px;
            font-weight: 850
        }

        .stat-box strong {
            display: block;
            font-size: 30px;
            margin-top: 10px
        }

        .table-row {
            display: flex;
            align-items: center;
            gap: 9px;
            border-bottom: 1px solid var(--line);
            padding: 14px 0
        }

        .table-row:last-child {
            border: 0
        }

        .status-pill {
            border-radius: 20px;
            padding: 5px 10px;
            background: var(--mint);
            color: #4a8c67;
            font-size: 10px;
            font-weight: 800
        }

        .toggle {
            display: inline-flex;
            align-items: center;
            gap: 10px
        }

        .toggle input {
            accent-color: var(--purple)
        }

        .toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background: #322b49;
            color: #fff;
            padding: 12px 16px;
            border-radius: 9px;
            z-index: 90;
            box-shadow: 0 8px 30px #2223;
            font-size: 12px
        }

        .focusable:focus-visible,
        a:focus-visible,
        button:focus-visible {
            outline: 3px solid #afa1f0;
            outline-offset: 2px
        }

        @media(max-width:1050px) {
            .main {
                padding: 27px 25px 50px
            }

            .sidebar {
                width: 165px;
                flex-basis: 165px
            }

            .people-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .cols {
                grid-template-columns: minmax(0, 1fr) minmax(195px, .55fr)
            }

            .landing-body {
                padding-top: 65px
            }
        }

        @media(max-width:750px) {
            .auth {
                grid-template-columns: 1fr
            }

            .auth-left {
                min-height: 200px;
                padding: 65px 24px 24px
            }

            .auth-left .brand {
                left: 24px;
                top: 18px
            }

            .auth-left h1 {
                font-size: 30px;
                margin-bottom: 3px
            }

            .auth-right {
                padding: 20px 16px
            }

            .auth-card {
                max-width: 500px
            }

            .landing-header {
                padding: 14px 20px;
                height: auto
            }

            .landing-header nav {
                gap: 9px
            }

            .landing-header nav a:not(.btn) {
                display: none
            }

            .landing-body {
                padding: 50px 19px
            }

            .hero {
                grid-template-columns: 1fr;
                gap: 25px
            }

            .feature-grid {
                grid-template-columns: 1fr;
                margin-top: 44px
            }

            .preview {
                transform: none
            }

            .landing-footer {
                gap: 10px;
                flex-wrap: wrap
            }

            .sidebar {
                width: 70px;
                flex-basis: 70px;
                padding: 20px 8px
            }

            .sidebar .brand {
                font-size: 0;
                margin: 0 auto 35px
            }

            .sidebar .brand .brand-mark {
                font-size: 20px
            }

            .sidebar .brand div:not(.brand-mark),
            .side-link .label,
            .side-bottom {
                display: none
            }

            .side-link {
                justify-content: center;
                padding: 12px
            }

            .main {
                padding: 22px 16px 40px
            }

            .cols,
            .cols.equal,
            .cols.side-wide,
            .profile-lower,
            .conversation-layout {
                grid-template-columns: 1fr
            }

            .people-grid {
                grid-template-columns: 1fr 1fr
            }

            .stats {
                grid-template-columns: repeat(2, 1fr)
            }

            .page-head {
                margin-bottom: 18px
            }

            .page-head h2 {
                font-size: 25px
            }

            .topbar {
                margin-bottom: 18px
            }

            .chat-page {
                height: 530px
            }

            .profile-cover {
                height: 125px
            }
        }

        @media(max-width:450px) {
            .form-grid {
                grid-template-columns: 1fr
            }

            .auth-card {
                padding: 25px
            }

            .people-grid {
                grid-template-columns: 1fr
            }

            .stats {
                grid-template-columns: 1fr 1fr
            }

            .topbar .right span {
                display: none
            }

            .post-actions {
                gap: 3px
            }

            .hero h1 {
                font-size: 38px
            }
        }
    </style>
<link rel="stylesheet" href="backend.css"></head>
<body data-page="landing">
<div class="landing">
<header class="landing-header"><a class="brand" href="index.php"><span class="brand-mark">C</span><span>campus<span class="brand-sub">connect</span></span></a>
<nav><a href="#features">Features</a><a href="#about">About Us</a><a href="login.php">Log in</a><a class="btn slim" href="register.php">Join Campus Connect +</a></nav>
</header>
<div class="landing-body">
<section class="hero">
<div>
<div class="eyebrow">YOUR CAMPUS. YOUR COMMUNITY.</div>
<h1>Campus feels<br/>better <em>together.</em></h1>
<p class="lead">Meet students who get you. Share ideas, find study buddies, and stay connected to
                        everything happening at Thompson Rivers University.</p>
<div class="hero-buttons"><a class="btn" href="register.php">Create free account +</a><a class="btn secondary" href="login.php">Log in</a></div>
<div class="hero-signals">✓ TRU student community    ✓ Connect and collaborate</div>
</div>
<div class="preview">
<div class="preview-header"><strong style="font-size:12px">✧ Your campus feed</strong><span class="pill">LIVE COMMUNITY</span></div>
<div class="input" style="font-size:12px">What's on your mind, Alex?</div>
<div class="preview-post">
<div class="row"><span class="avatar">MC</span>
<div><strong class="small">Maya Chen</strong>
<div class="tiny muted">Computer Science · 12 min ago</div>
</div>
</div>
<p>Anyone want to review COMP 3540 together? We're meeting at the library today! 📚</p>
<div class="tiny muted">♡ 24 likes   ▤ 8 comments</div>
</div>
<div class="preview-post">
<div class="row"><span class="avatar blue">DO</span>
<div><strong class="small">Daniel Okafor</strong>
<div class="tiny muted">Software Engineering · 1 hr ago</div>
</div>
</div>
<p>Just shared notes for our database project. Let's help each other succeed.</p>
</div>
</div>
</section>
<section class="feature-grid" id="features">
<div class="feature">
<div class="symbol">✦</div><strong>Find your people</strong>
<p>Connect with classmates, future collaborators, and students who share your interests.</p>
</div>
<div class="feature">
<div class="symbol">▤</div><strong>Share your campus story</strong>
<p>Post questions, ideas, resources, and updates with the student community.</p>
</div>
<div class="feature">
<div class="symbol">✉</div><strong>Keep in touch</strong>
<p>Start conversations and stay up to date with the people around you.</p>
</div>
</section>
</div>
<footer class="landing-footer"><span>© 2026 Campus Connect · A student project for TRU.</span><span id="about"><a href="mailto:campusconnect@example.invalid">Contact</a>   <a href="#features">About
                    Us</a></span></footer>
</div>
<div aria-live="polite" id="toast"></div>

</body>
</html>
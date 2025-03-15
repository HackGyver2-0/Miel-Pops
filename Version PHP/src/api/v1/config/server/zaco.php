<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<head>
<body>
<title>Small Web Shell By Zaco - Edited By KingDefacer</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1251">
</head>
<body link=palegreen vlink=palegreen text=palegreen bgcolor=#2B2F34>
<style>
textarea {
BORDER-RIGHT:  #ffffff 1px solid;
BORDER-TOP:    #999999 1px solid;
BORDER-LEFT:   #999999 1px solid;
BORDER-BOTTOM: #ffffff 1px solid;
BACKGROUND-COLOR: #e4e0d8;
font: Fixedsys bold;
}
input {
BORDER-RIGHT:  #ffffff 1px solid;
BORDER-TOP:    #999999 1px solid;
BORDER-LEFT:   #999999 1px solid;
BORDER-BOTTOM: #ffffff 1px solid;
BACKGROUND-COLOR: #e4e0d8;
font: 8pt Verdana;
}
</style>
<body><center>###<a href='zaco.php'>cmd</a>###<a href='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>&code?mysql'>mysql</a>###<a href='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>&code?eval'>eval</a>###</center><form method='get' name='main_form'>
<input name='work_dir' value='/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/server/' type=text size=120>
<input name='page' value='cmd' type=hidden>
<input type=submit value='go'>
</form>
<form method=post>
<input name='cmd' type=text size=120 value=''>
<input name='work_dir'type=hidden>
<input name='page' value='cmd' type=hidden>
<input name='action' value='cmd' type=submit onclick="work_dir.value=document.main_form.work_dir.value;">
</form>
<form method=POST enctype="multipart/form-data">
<input type="file" name="filename">
<input name='work_dir'type=hidden>
<input name='page' value='cmd' type=hidden>
<input name='action' value='upload' type=submit onclick="work_dir.value=document.main_form.work_dir.value;">
</form>
<form method=post>
<input name='fname' type=text size=120><br>
<input name='archive' type=radio value='none'>without arch
<input name='archive' type=radio value='gzip' checked=true>gzip archive
<input name='work_dir'type=hidden>
<input name='page' value='cmd' type=hidden>
<input name='action' value='download' type=submit onclick="work_dir.value=document.main_form.work_dir.value;">
</form>
<pre>
<strong>Listing /sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/server/</strong><hr><a href='#' onclick='document.list.work_dir.value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/server/.";document.list.submit();'><b>.</b></a>                                                 rwxrwxrwx                         8192B Mar 01 2025 13:07:56
<a href='#' onclick='document.list.work_dir.value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/server/..";document.list.submit();'><b>..</b></a>                                                rwxrwxrwx                         4096B May 09 2016 09:42:54
<a <a href='#' onclick='document.list.work_dir.value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/server/zaco.php";document.list.submit();'>zaco.php</a>                                          rw-rw-rw-                        69486B May 09 2016 09:42:54
</pre><hr><form name='list' method=post>
<input name='work_dir' type=hidden size=120><br>
<input name='page' value='cmd' type=hidden>
<input name='f_action' value='view' type=hidden>
</form>

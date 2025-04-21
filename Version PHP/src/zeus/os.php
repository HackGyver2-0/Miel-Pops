<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>CP :: OS statistics</title>
<meta http-equiv=Content-Style-Type content=text/css>
<meta http-equiv=Content-Script-Type content=text/javascript>
<style>html,body{margin:0;padding:0;background:#FFFFFF;color:#000000;font-family:Verdana,Helvetica,sans-serif;font-size:10px}input,select{font-family:Verdana,Helvetica,sans-serif;font-size:10px;font-weight:normal;margin:0}td{margin:0;padding:1px}a:link,a:visited{color:#1E77D3;text-decoration:none;font-weight:normal}a:hover,a:active{color:#1E77D3;text-decoration:underline;font-weight:normal}.div_top{width:100%;background:#1E77D3;font-size:14px;color:#E5EEF9;font-weight:bold;padding:2px 0;margin:0}.context{background:#FFFFFF;width:100%;padding:10px}.menu{padding:5px 0;border-right:1px solid #999999;border-bottom:1px solid #999999;background-color:#E5EEF9}.menu_header{margin:0 0 5px 5px;font-size:10px;font-weight:bold}.menu a:link,.menu a:visited{border:1px solid #E5EEF9;display:block;color:#000000;padding:2px 2px 2px 15px;margin:0 2px 0px 2px;font-weight:normal;width:150px;text-decoration:none}.menu a:hover,.menu a:active{border:1px solid #E0E0E0;background-color:#F1F1F1;text-decoration:none;color:#000000}.menu_separator{border-top:1px solid #999999;margin:2px 0}.menu_info{color:#000000;padding:2px 2px 2px 15px;margin:0 2px;font-weight:normal;width:150px}.table_frame{border:solid 1px #1E77D3;background:#F1F1F1;margin:0 auto;padding:1px}.table_frame td{white-space:nowrap}.td_header{background:#1E77D3;color:#E5EEF9;font-weight:bold;padding:1px;margin:0}.td_c1{background:#FFFFFF;padding:1px;margin:0}.td_c2{background:#E0E0E0;padding:1px;margin:0}</style>
<meta name=referrer content=no-referrer><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body><div class=div_top>&nbsp;CP :: OS statistics</div>
<table border=0 cellspacing=0 cellpadding=0 style=width:100%>
<tbody><tr>
 <td class=menu valign=top>
 <div class=menu_header>Information:</div>
 <div class=menu_info>Current user: admin<br>GMT date: <?php echo date('d.m.Y'); ?><br>GMT time: <?php echo date('H:i:s'); ?></div>
 <div class=menu_separator></div><div class=menu_header>Statistics:</div><a href="summary.php">Summary</a><a href="os.php">→&nbsp;OS</a><div class=menu_separator></div><div class=menu_header>Botnet:</div><a href="bots.php">Bots</a><a href="scripts.php">Scripts</a><div class=menu_separator></div><div class=menu_header>Reports:</div><a href="searchdb.php">Search in database</a><a href="searchfiles.php">Search in files</a><a href="jabbernotifier.php">Jabber notifier</a><div class=menu_separator></div><div class=menu_header>System:</div><a href="information.php">Information</a><a href="options.php">Options</a><a href="user.php">User</a><a href="users.php">Users</a><div class=menu_separator></div><a href="index.php">Logout</a>
 </td>
 <td class=context valign=top align=center><table class=table_frame style=width:500px><tbody><tr><td colspan=2 class=td_header align=left>OS list for botnet:&nbsp;<select id=botnet name=botnet style=width:auto><option value selected>[All]<option value=--+default+-->-- default --</select>&nbsp;<input type=button value=">>"><tr><td colspan=1 valign=top align=left><table class=table_frame style=width:100%><tbody><tr><td class=td_c1 align=left style=width:auto>XP, SP 3<td class=td_c1 align=right style=width:1%>11<tr><td class=td_c2 align=left style=width:auto>Seven x64, SP 1<td class=td_c2 align=right style=width:1%>4<tr><td class=td_c1 align=left style=width:auto>Seven, SP 1<td class=td_c1 align=right style=width:1%>1</table></table></table>
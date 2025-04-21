<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>login</title>
<meta http-equiv=Content-Style-Type content=text/css>
<meta http-equiv=Content-Script-Type content=text/javascript>
<style>html,body{margin:0;padding:0;background:#FFFFFF;color:#000000;font-family:Verdana,Helvetica,sans-serif;font-size:10px}input{font-family:Verdana,Helvetica,sans-serif;font-size:10px;font-weight:normal;margin:0}td{margin:0;padding:1px}.table_frame{border:solid 1px #1E77D3;background:#F1F1F1;margin:0 auto;padding:1px}.table_frame td{white-space:nowrap}.td_header{background:#1E77D3;color:#E5EEF9;font-weight:bold;padding:1px;margin:0}</style>
<meta name=referrer content=no-referrer><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body>
<form method=get id=login action="summary.php?m=login"><table class=table_frame style=width:auto><tbody><tr><td colspan=2 class=td_header align=left>Login<tr><td colspan=1 valign=top><table class=table_frame width=100%><tbody><tr><td align=left>User name:<td><input type=text name=user value maxlength=255 style=width:200px><tr><td align=left>Password:<td><input type=password name=pass maxlength=255 style=width:200px><tr><td>&nbsp;<td align=left colspan=1><input type=checkbox name=remember value=1>&nbsp;Remember (MD5 cookies)</table><tr><td colspan=2 align=right><input type=submit value=Submit></table></form>

<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>[ RC-SHELL v3.0 - <?php echo FAKE_SITE_URL; ?> - <?php echo FAKE_SITE_IP; ?> ]</title>
<style>body,table,tr,td,select,input,textarea{font:100%"sans-serif",sans-serif;text-decoration:none}td{max-width:1024px}input,select,textarea{border:0;padding:0}input,select,textarea{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-ms-box-sizing:border-box}body{background-color:#717678;font-family:"sans-serif",sans-serif!important;font-size:10px!important;color:#525252}*:focus{outline:none}.but2,.but2:active{border:1px solid #cccccc;margin-left:1px;text-shadow:1px 1px 2px #ffffff;vertical-align:middle}.but2{background:#F5F5F5;background:-webkit-gradient(linear,left top,left bottom,from(#F5F5F5),to(#E0E0E0));background:-moz-linear-gradient(top,#F5F5F5,#E0E0E0);background:-o-linear-gradient(top,#F5F5F5,#E0E0E0)}.but1:hover,.but2:hover,.but3:hover,.actbut:hover{background:#E0E0E0;filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#E0E0E0', endColorstr='#F5F5F5');background:-webkit-gradient(linear,left top,left bottom,from(#E0E0E0),to(#F5F5F5));background:-moz-linear-gradient(top,#E0E0E0,#F5F5F5);background:-o-linear-gradient(top,#E0E0E0,#F5F5F5);cursor:pointer}.but2{color:#4F4F4F;padding:0 10px 0 10px;height:20px;font-size:10px}.container{background:#F2F2F2;width:1024px;border:1px solid #777777;-moz-box-shadow:#666666 0 0 8px;-webkit-box-shadow:0 0 8px #666666;box-shadow:0 0 8px #666666}form{display:inline}label{display:inline-block;vertical-align:baseline}.links,.links:active,.links:visited{background-color:transparent;color:#333333;text-shadow:1px 1px 3px #DDDDDD;padding:0;font-size:10px;font-weight:normal;vertical-align:middle;vertical-align:inherit!important}.links:hover{color:#000000;cursor:pointer}.slinks{background-color:transparent;color:#333333;font-size:11px;font-weight:normal}.slinks:hover{cursor:pointer}.sinfo{width:100%}.tdsinfo{background:#AAAAAA;background:-webkit-gradient(linear,left top,left bottom,from(#AAAAAA),to(#BFBFBF));background:-moz-linear-gradient(top,#AAAAAA,#BFBFBF);background:-o-linear-gradient(top,#AAAAAA,#BFBFBF);border-bottom:1px solid #AAAAAA;border-top:1px solid #BBBBBB;padding:4px}.tdsinfo .links{font-size:9px}.topt{background:#BBBBBB;background:-webkit-gradient(linear,left top,left bottom,from(#BBBBBB),to(#CCCCCC));background:-moz-linear-gradient(top,#BBBBBB,#CCCCCC);background:-o-linear-gradient(top,#BBBBBB,#CCCCCC);border-top:1px solid #CDCDCD;color:#333333;text-shadow:1px 1px 5px #DDDDDD;padding-top:10px;font-size:9px;font-weight:bold;vertical-align:middle}.topc{background:#CCCCCC;color:#333333;padding-bottom:10px;vertical-align:middle}.nav{background:#ffffff;background:-webkit-gradient(linear,left top,left bottom,from(#ffffff),to(#f3f3f3));background:-moz-linear-gradient(top,#ffffff,#f3f3f3);background:-o-linear-gradient(top,#ffffff,#f3f3f3);border-bottom:1px solid #f0f0f0;padding:2px 0 2px 2px;width:100%}.footer{width:100%}.tdfooter{background:#CCCCCC;background:-webkit-gradient(linear,left top,left bottom,from(#CCCCCC),to(#AAAAAA));background:-moz-linear-gradient(top,#CCCCCC,#AAAAAA);background:-o-linear-gradient(top,#CCCCCC,#AAAAAA);border-top:1px solid #BBBBBB;padding:3px;color:#333333;text-shadow:1px 1px 5px #DDDDDD;font-size:9px;font-weight:bold;vertical-align:middle}.headnfo{width:100%}.ql{width:100%}.tdql{background-color:transparent;border-top:1px solid #AAAAAA;border-bottom:3px solid #E0E0E0}.ql1,.ql2,.qlback{font-size:10px;font-weight:bold}.ql1{background:#E0E0E0;background:-webkit-gradient(linear,left top,left bottom,from(#fefefe),to(#E0E0E0));background:-moz-linear-gradient(top,#fefefe,#E0E0E0);background:-o-linear-gradient(top,#fefefe,#E0E0E0);border:1px solid #EFEAEF;border-bottom:0;color:#030303;width:100%;height:22px;text-shadow:#cccccc 2px -1px 10px}.ql2{background:#AAAAAA;background:-webkit-gradient(linear,left top,left bottom,from(#CCCCCC),to(#AAAAAA));background:-moz-linear-gradient(top,#CCCCCC,#AAAAAA);background:-o-linear-gradient(top,#CCCCCC,#AAAAAA);color:#222222;border-top:1px solid #DDDDDD;border-left:0;border-right:0;border-bottom:1px solid #EFEAEF;width:100%;height:22px;text-shadow:#DDDDDD 2px -1px 10px}.qlback{background:#AAAAAA;background:-webkit-gradient(linear,left top,left bottom,from(#CCCCCC),to(#AAAAAA));background:-moz-linear-gradient(top,#CCCCCC,#AAAAAA);background:-o-linear-gradient(top,#CCCCCC,#AAAAAA);border-top:1px solid #DDDDDD;border-bottom:1px solid #EFEAEF;color:#222222;width:100%;text-shadow:#DDDDDD 2px -1px 10px;height:22px;cursor:pointer}.ql1:hover{cursor:pointer}.ql2:hover,.qlback:hover{color:#000000;cursor:pointer}.size2,.size3,.size5,.size6,.size7{background-color:#FFFFFF;border:1px solid #CCCCCC;color:#333333;margin:1px;margin-right:0;font-size:10px;text-shadow:1px 1px 5px #dddddd;vertical-align:middle}.size2,.size3,.size5,.size6,.size7{height:20px}.size2{width:65px}.size3{width:200px}.size5{width:100px}.size6{width:150px}.size7{width:40px}.tdhead{background:#efefef;background:-webkit-gradient(linear,left top,left bottom,from(#E0E0E0),to(#efefef));background:-moz-linear-gradient(top,#E0E0E0,#efefef);background:-o-linear-gradient(top,#E0E0E0,#efefef);border-top:1px solid #f3f3f3;border-bottom:1px solid #e0e0e0;border-right:0;color:#030303;padding-left:3px;height:20px;font-size:9px;font-weight:bold}.tdlbl{color:#333333;padding:3px;font-weight:bold;text-shadow:1px 1px 3px #ffffff}.tdlbl{width:150px}.fimg{border:0;padding:0;padding-right:1px;vertical-align:middle}.nw,.rw{background-color:transparent;font-weight:normal}.nw{color:#333333}.rw{color:#008200}.tinj{border:1px solid #CCCCCC;margin:1px;width:300px;height:46px}</style>
<meta name=referrer content=no-referrer><link rel="shortcut icon" href=data:image/png;base64,><style>.sf-hidden{display:none!important}</style><link rel=canonical href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body>
<table cellpadding=0 cellspacing=0 border=0 align=center class=container>
<tbody><tr valign=middle>
<td>
<table cellpadding=0 cellspacing=0 border=0 class=sinfo>
<tbody><tr valign=middle>
<td align=left class=tdsinfo style=width:33%>
<form method=GET action=http://whois.domaintools.com/<?php echo FAKE_SITE_IP; ?> target=_blank><input type=submit value="SERVER WHOIS" class=links></form>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<form method=GET action="http://www.domaintools.com/research/traceroute/?query=<?php echo FAKE_SITE_IP; ?>" target=_blank><input type=submit value=TRACEROUTE class=links></form></td>
<td align=right class=tdsinfo style=width:33%>
<form method=GET action><input type=submit value="SELF REMOVE" class=links></form>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<form method=GET action><input type=submit value=LOGOUT class=links></form></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=headnfo>
<tbody><tr valign=middle>
<td align=center class=topt style=border-left:0>
SYS</td>
<td align=center class=topt>
KERNEL</td>
<td align=center class=topt>
USER</td>
<td align=center class=topt>
DISK TOTAL/FREE</td>
<td align=center class=topt>
WEB SOFTWARE</td>
<td align=center class=topt>
SAFE MODE</td>
<td align=center class=topt>
OPEN BASEDIR</td>
<td align=center class=topt>
CURL</td>
<td align=center class=topt>
MYSQL</td>
<td align=center class=topt>
MSSQL</td>
<td align=center class=topt>
ORACLE</td>
<td align=center class=topt>
POSTGRESQL</td>
</tr>
<tr valign=middle>
<td align=center class=topc style=border-left:0>
Linux</td>
<td align=center class=topc>
3.10.0-1160.114.2.el7.x86_64</td>
<td align=center class=topc>
apache</td>
<td align=center class=topc>
117.97GB / 42.39GB</td>
<td align=center class=topc>
Apache&nbsp;<form method=GET action><input type=submit value=PHP/7.3.33 class=links></form></td>
<td align=center class=topc>
<span class=rw>OFF</span></td>
<td align=center class=topc>
<span class=rw>NONE</span></td>
<td align=center class=topc>
<span class=rw>YES</span></td>
<td align=center class=topc>
NO</td>
<td align=center class=topc>
NO</td>
<td align=center class=topc>
NO</td>
<td align=center class=topc>
NO</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 align=center class=ql>
<tbody><tr valign=middle>
<td align=center class=tdql>
<form method=GET action><input type=submit value=BACK class=qlback></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=FILES class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=SEARCH class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=UPLOAD class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=CMD class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=EVAL class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=FTP class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=SQL class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=MAILERS class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=CALC class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=TOOLS class=ql1></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=PROC class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=SYSINFO class=ql2></form></td>
<td align=center class=tdql>
<form method=GET action><input type=submit value=&nbsp; class=ql2></form></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=nav>
<tbody><tr valign=middle>
<td align=left>
<form method=GET action><input type=image src=data:image/png;base64, value alt class=fimg></form>&nbsp;<form method=GET action><input type=submit value=/ class=slinks> </form><form method=GET action><input type=submit value=sites class=slinks> / </form><form method=GET action><input type=submit value=<?php echo FAKE_SITE_URL; ?> class=slinks> / </form><form method=GET action><input type=submit value=www class=slinks> / </form><form method=GET action><input type=submit value=api class=slinks> / </form><form method=GET action><input type=submit value=v1 class=slinks> / </form><form method=GET action><input type=submit value="config%27%22%3E%3C25490%3E" class=slinks> / </form><form method=GET action><input type=submit value=admin class=slinks> </form> (<span class=rw>drwxr-xr-x</span>)</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=headnfo>
<tbody><tr valign=middle>
<td align=left class=tdhead style="width:50%;border-left:1px solid #DDDDDD">
BIND SHELL</td>
<td align=left class=tdhead style="border-right:0;width:50%;border-left:1px solid #DDDDDD">
CONNECT BACK</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td style=width:50%>
<form method=GET action><table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>PASS:PORT:SRC&nbsp; </span></td>
<td>
<input type=text name=bnd_pass value=P@55w0rd class=size5>:<input type=text name=bnd_port value=31337 class=size2>:<select name=bnd_src class=size2>
<option value=bndprt.pl selected>PERL</option>
<option value=bndprt.c>C</option>
</select><input type=submit value=Bind class=but2></td>
</tr>
<tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</form></td>
<td style="width:50%;border-left:1px solid #DDDDDD">
<form method=GET action><table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>HOST:PORT:SRC&nbsp; </span></td>
<td>
<input type=text name=bc_host value=176.170.162.175 class=size5>:<input type=text name=bc_port value=31337 class=size2>:<select name=bc_src class=size2>
<option value=bckcon.pl selected>PERL</option>
<option value=bckcon.c>C</option>
</select><input type=submit value=Connect class=but2></td>
</tr>
<tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</form></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=headnfo>
<tbody><tr valign=middle>
<td align=left class=tdhead style="width:50%;border-left:1px solid #DDDDDD">
PHP-SHELL HUNTER</td>
<td align=left class=tdhead style="border-right:0;width:50%;border-left:1px solid #DDDDDD">
PORTSCAN</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td style=width:50%>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=POST action enctype=multipart/form-data class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>ACTION:RECURSIVE&nbsp; </span></td>
<td>
<select name=shaction class=size6>
<option value=view selected>View known shells only</option>
<option value=viewall>View known shells + possible</option>
<option value=own>Overwrite known shells with RC-Shell</option>
<option value=ownall>Overwrite all with RC-Shell</option>
</select>:<select name=shrecursive class=size2>
<option value=1 selected>1 DIRS</option>
<option value=2>2 DIRS</option>
<option value=3>3 DIRS</option>
<option value=4>4 DIRS</option>
<option value=5>5 DIRS</option>
<option value=6>6 DIRS</option>
<option value=7>7 DIRS</option>
<option value=8>8 DIRS</option>
<option value=9>9 DIRS</option>
<option value=10>10 DIRS</option>
<option value=no>NO</option>
</select><input type=submit value="Find Shells" class=but2></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FUNCTION:START PATH&nbsp; </span></td>
<td>
<select name=hsfunc class=size2>
<option value=glob selected>glob</option>
<option value=find>find</option>
</select>:<input type=text name=shpath value=/sites/<?php echo FAKE_SITE_URL; ?>/www/uploads/api/v1/admin/ class=size3></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
<td style="width:50%;border-left:1px solid #DDDDDD">
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=GET action class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>HOST:PORT RANGE&nbsp; </span></td>
<td>
<input type=text name=pscip value=<?php echo FAKE_SITE_IP; ?> class=size5>:<input type=text name=pscps value=0 class=size2>-<input type=text name=pscpe value=65535 class=size2><input type=submit value=Scan class=but2></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=headnfo>
<tbody><tr valign=middle>
<td align=left class=tdhead style="width:50%;border-left:1px solid #DDDDDD">
CPANEL / PASSWORD FINDER</td>
<td align=left class=tdhead style="border-right:0;width:50%;border-left:1px solid #DDDDDD">
MASS CODE INJECTOR</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td style=width:50%>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=POST action enctype=multipart/form-data class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>HOST:USER:SERVICE&nbsp; </span></td>
<td>
<input type=text name=cphost value=127.0.0.1 class=size6>:<input type=text name=cpuser value=root class=size5>:<select name=cpservice class=size2>
<option value=FTP selected>FTP</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FILES:METHOD:RECURSIVE&nbsp; </span></td>
<td>
<input type=text name=cpfiles value=*conf*.php;*db*.php; class=size6>:<select name=cpmethod class=size5>
<option value=cpdir selected>user + DEFINED PATH</option>
<option value=cpdocroot>user + DOCUMENT ROOT</option>
<option value=cppasswd>/etc/passwd + USER HOMES</option>
</select>:<select name=cprecursive class=size2>
<option value=1 selected>1 DIRS</option>
<option value=2>2 DIRS</option>
<option value=3>3 DIRS</option>
<option value=4>4 DIRS</option>
<option value=5>5 DIRS</option>
<option value=6>6 DIRS</option>
<option value=7>7 DIRS</option>
<option value=8>8 DIRS</option>
<option value=9>9 DIRS</option>
<option value=10>10 DIRS</option>
<option value=no>NO</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FUNCTION:DEFINED PATH&nbsp; </span></td>
<td>
<select name=csfunc class=size2>
<option value=glob selected>glob</option>
<option value=find>find</option>
</select>:<input type=text name=cpdir value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config%27%22%3E%3C25490%3E/admin/" class=size3></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>SEND LOG TO&nbsp; </span></td>
<td>
<input type=text name=cp_email value=3salman.ekhtiar1g@thestopplus.com class=size3><input type=checkbox name=cp_log value=1 style=vertical-align:middle></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>&nbsp;&nbsp; </span></td>
<td>
<input type=submit value="Find Passwords" class=but2>&nbsp;<input type=checkbox id=cppassfile name=cppassfile value=1 style=vertical-align:middle><label for=cppassfile>Don't login (create passfile)</label></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
<td style="width:50%;border-left:1px solid #DDDDDD">
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=POST action enctype=multipart/form-data class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FILES:POS:RECURSIVE&nbsp; </span></td>
<td>
<input type=text name=injfiles value=*.html;index.php; class=size6>:<select name=injmethod class=size5>
<option value=top selected>Top of the file</option>
<option value=end>End of the file</option>
<option value=php1>Before first &lt;?</option>
<option value=html1>Before &lt;html&gt;</option>
<option value=html2>Before &lt;/html&gt;</option>
<option value=body1>Before &lt;body.*&gt;</option>
<option value=body2>Before &lt;/body&gt;</option>
<option value=php2>After last ?&gt;</option>
<option value=body3>After &lt;body.*&gt;</option>
<option value=body4>After &lt;/body&gt;</option>
<option value=html3>After &lt;html&gt;</option>
<option value=html4>After &lt;/html&gt;</option>
<option value=overwrite>Deface (Overwrite file)</option>
</select>:<select name=injrecursive class=size2>
<option value=1 selected>1 DIRS</option>
<option value=2>2 DIRS</option>
<option value=3>3 DIRS</option>
<option value=4>4 DIRS</option>
<option value=5>5 DIRS</option>
<option value=6>6 DIRS</option>
<option value=7>7 DIRS</option>
<option value=8>8 DIRS</option>
<option value=9>9 DIRS</option>
<option value=10>10 DIRS</option>
<option value=no>NO</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FUNCTION:START IN PATH&nbsp; </span></td>
<td>
<select name=isfunc class=size2>
<option value=glob selected>glob</option>
<option value=find>find</option>
</select>:<input type=text name=injdir value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config%27%22%3E%3C25490%3E/admin/" class=size3></td>
</tr>
<tr valign=top>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>CODE TO INJECT&nbsp; </span></td>
<td>
<textarea id=injcode name=injcode class=tinj></textarea></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>&nbsp;&nbsp; </span></td>
<td>
<input type=submit value="Inject Files" class=but2></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=headnfo>
<tbody><tr valign=middle>
<td align=left class=tdhead style="width:50%;border-left:1px solid #DDDDDD">
FIND SQL CREDENTIALS</td>
<td align=left class=tdhead style="border-right:0;width:50%;border-left:1px solid #DDDDDD">
BRUTEFORCE / DICTIONARY ATTACK</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<tbody><tr valign=top>
<td style=width:50%>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=POST action enctype=multipart/form-data class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>USER NAME:TYPE&nbsp; </span></td>
<td>
<input type=text name=dvuser value=user class=size6>:<select name=dtuser class=size5>
<option value=var selected>variable ($var)</option>
<option value=arrayvar1>arrayvar ('var'=&gt;)</option>
<option value=arrayvar2>arrayvar (['var']=&gt;)</option>
<option value=const>constant (define)</option>
</select>&nbsp;required</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>PASS NAME:TYPE&nbsp; </span></td>
<td>
<input type=text name=dvpass value=pass class=size6>:<select name=dtpass class=size5>
<option value=var selected>variable ($var)</option>
<option value=arrayvar1>arrayvar ('var'=&gt;)</option>
<option value=arrayvar2>arrayvar (['var']=&gt;)</option>
<option value=const>constant (define)</option>
</select>&nbsp;required</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>DB NAME:TYPE&nbsp; </span></td>
<td>
<input type=text name=dvbase value=base class=size6>:<select name=dtbase class=size5>
<option value=var selected>variable ($var)</option>
<option value=arrayvar1>arrayvar ('var'=&gt;)</option>
<option value=arrayvar2>arrayvar (['var']=&gt;)</option>
<option value=const>constant (define)</option>
</select>&nbsp;optional</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>HOST NAME:TYPE&nbsp; </span></td>
<td>
<input type=text name=dvhost value=host class=size6>:<select name=dthost class=size5>
<option value=var selected>variable ($var)</option>
<option value=arrayvar1>arrayvar ('var'=&gt;)</option>
<option value=arrayvar2>arrayvar (['var']=&gt;)</option>
<option value=const>constant (define)</option>
</select>&nbsp;optional</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>*SOFTWARE:PASSWORD&nbsp; </span></td>
<td>
<select name=dvdefined class=size6>
<option value selected>Select Software</option>
<option value=joomla>Joomla</option>
<option value=opencart>Opencart</option>
<option value=osc>Oscommerce</option>
<option value=pinnaclecart>Pinnaclecart</option>
<option value=squirrelcart>Squirrelcart</option>
<option value=wordpress>Wordpress</option>
<option value=xcart>X-cart</option>
<option value=zencart>Zen-cart</option>
<option value=all>All of above</option>
</select>:<input type=text name=dvpasswd value class=size5>&nbsp;anti-lamerz :)</td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FILES:WHERE:RECURSIVE&nbsp; </span></td>
<td>
<input type=text name=dvfiles value=*conf*.php;*db*.php; class=size6>:<select name=dvfind class=size5>
<option value=dvdir selected>DEFINED PATH</option>
<option value=docroot>DOCUMENT ROOT</option>
<option value=passwd>USER HOMES</option>
</select>:<select name=dtrecursive class=size2>
<option value=1 selected>1 DIRS</option>
<option value=2>2 DIRS</option>
<option value=3>3 DIRS</option>
<option value=4>4 DIRS</option>
<option value=5>5 DIRS</option>
<option value=6>6 DIRS</option>
<option value=7>7 DIRS</option>
<option value=8>8 DIRS</option>
<option value=9>9 DIRS</option>
<option value=10>10 DIRS</option>
<option value=no>NO</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>FUNCTION:DEFINED PATH&nbsp; </span></td>
<td>
<select name=dsfunc class=size2>
<option value=glob selected>glob</option>
<option value=find>find</option>
</select>:<input type=text name=dvdir value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config%27%22%3E%3C25490%3E/admin/" class=size3></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>SEND LOG TO&nbsp; </span></td>
<td>
<input type=text name=dv_email value=3salman.ekhtiar1g@thestopplus.com class=size3><input type=checkbox name=dv_log value=1 style=vertical-align:middle></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>&nbsp;&nbsp; </span></td>
<td>
<input type=submit value="Find Credentials" class=but2>&nbsp;<input type=checkbox id=dvsqltest name=dvsqltest value=1 style=vertical-align:middle><label for=dvsqltest>MySQL Test</label></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
<td style="width:50%;border-left:1px solid #DDDDDD">
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 class=footer>
<form method=POST action enctype=multipart/form-data class=sf-hidden></form><tbody><tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>HOST:PORT:SERVICE&nbsp; </span></td>
<td>
<input type=text name=brh value=<?php echo FAKE_SITE_IP; ?> class=size5>:<input type=text name=brp value class=size7>:<select name=bservice class=size5>
<option value=FTP selected>FTP</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>USERNAME:DATABASE&nbsp; </span></td>
<td>
<input type=text name=bru value class=size5>:<input type=text name=brdb value class=size6></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>DICTIONARY&nbsp; </span></td>
<td>
<input type=file name=wordlist id=wordlist class=size3 value></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>TEST METHOD&nbsp; </span></td>
<td>
<select name=brm class=size3>
<option value=1 selected>username and dictionary</option>
<option value=2>/etc/passwd (user:user)</option>
<option value=3>/etc/passwd and dictionary</option>
</select></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>ALSO TEST&nbsp; </span></td>
<td>
<input type=checkbox id=brtest1 name=brtest1 value=1 style=vertical-align:middle><label for=brtest1>user:resu</label>&nbsp;<input type=checkbox id=brtest2 name=brtest2 value=1 style=vertical-align:middle><label for=brtest2>user:user1</label>&nbsp;<input type=checkbox id=brtest3 name=brtest3 value=1 style=vertical-align:middle><label for=brtest3>user:user123</label></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>&nbsp;&nbsp; </span></td>
<td>
<input type=checkbox id=brtest4 name=brtest4 value=1 style=vertical-align:middle><label for=brtest4>Transform password to p@55w0rd</label></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>SEND LOG TO&nbsp; </span></td>
<td>
<input type=text name=brute_email value=3salman.ekhtiar1g@thestopplus.com class=size3><input type=checkbox name=brute_log value=1 style=vertical-align:middle></td>
</tr>
<tr valign=middle>
<td align=right class=tdlbl>
<span style=font-size:9px;color:#333333;font-weight:bold>&nbsp;&nbsp; </span></td>
<td>
<input type=submit value="Start Bruteforce" class=but2></td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0>
<tbody><tr valign=top>
<td>
&nbsp;</td>
</tr>
</table>
</td>
</tr>
</table>
<table cellpadding=0 cellspacing=0 border=0 align=center class=footer>
<tbody><tr valign=middle>
<td class=tdfooter>
RC-SHELL v3.0 : PAGE GENERATED IN 0.3845 SECONDS</td>
<td align=right class=tdfooter>
<form method=GET action><span class=nw><input type=submit title=DARK value=&nbsp; style="border:1px solid #CDCDCD;background:#BBBBBB;width:11px;height:11px;vertical-align:inherit!important;cursor:pointer"></span> </form><form method=GET action><span class=nw><input type=submit title=LIGHT value=&nbsp; style="border:1px solid #CDCDCD;background:#BBBBBB;width:11px;height:11px;vertical-align:inherit!important;cursor:pointer"></span> </form></td>
</tr>
</table>
</td>
</tr>
</table>

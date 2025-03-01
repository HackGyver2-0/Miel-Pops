<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<head>
<title>Hima</title>
<style>
body {
	background-color: #616161;
	color: red;
	font-family: Verdana;
	font-size: 12px;
}
a:link, a:visited {
	color: black;
	text-decoration: underline;
}
a:hover {
	color: white;
	text-decoration: none;
}
input.command {
	width: 100%;
	border: 1px solid yellow;
	background-color: #3b3b3b;
	padding: 2px;
	font-weight: bold;
	font-size: 12px;
}
textarea.output {
	width: 100%;
	height: 300px;
	border: 1px solid yellow;
	background-color: #3b3b3b;
	padding: 2px;
	font-size: 12px;
}
input.submit {
	border: 1px solid white;
	background-color: #3b3b3b;
	font-size: 12px;
}
input.directory {
	border: 1px solid yellow;
	background-color: #3b3b3b;
	width: 120px;
	padding: 2px;
	margin-right: 4px;
	font-size: 12px;
}
input.ftp {
	border: 1px solid black;
	background-color: #3b3b3b;
	width: 120px;
	padding: 2px;
	margin-right: 4px;
}
input.tools {
	border: 1px solid yellow;
	background-color: 616161;
	color: red;
	font-family: Verdana;
	font-size: 12px;
	font-weight: bold;
}
table.header {
	font-size: 12px;
	color: white;
}
fieldset {
	border: 1px solid white;
	text-align: center;
}
legend {
	font-weight: bold;
}
div.field {
	margin-bottom: 10px;
}
</style>
<script language="JavaScript">
function pinUp(URL) {
	day = new Date();
	id = day.getTime();
	eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=700,height=400,left = 387,top = 134');");
}
</script>
</head>
<body>
<div>
	<table class="header" cellspacing="0" cellpadding="0" border="0" width="100%">
		<tr>
			<td valign="top" width="70%">
				<h2>. Hima . </h2>
				<div><b>Operative System</b>: Linux</div>
				<div><b>Uname</b>: server1.super770.website 3.10.0-1160.114.2.el7.x86_64 #1 SMP Wed Mar 20 15:54:52 UTC 2024 x86_64</div>
				<div><b>PHP</b>: 7.3.33</div>
				<div><b>S4f3 M0d3</b>: 
				OFF				</div>
				<div style="margin-top: 8px;">
					<form name="phpinfo" method="get" action="">
						<input type="hidden" name="shell_mode" value="phpinfo">
						<input type="submit" name="submit" class="tools" value="PHPinfo">
					</form>
				</div>
				<div style="margin-right: 8px;">
					<form name="shell" method="get" action="">
					<p>Command:<br>
					<table cellspacing="0" cellpadding="0" border="0" width="100%">
						<tr>
							<td width="95%"><div style="margin-right: 10px;"><input type="text" class="command" name="command"></div></td>
							<td width="5%"><input type="submit" class="submit" name="submit" value="Submit"></td>
						</tr>
					</table></p>
					<p>
					Output:					<br>
					<textarea class="output" readonly="readonly"></textarea></p>
					<input type="hidden" name="cmdcheck" value="1">
					<input type="hidden" name="keepdir" value="/sites/abeille-miel.fr/www/api/v1/config/service">
					</form>
				</div>
			</td>
			<td valign="top" width="30%">
				<div class="field">
					<fieldset>
						<legend>Ch4ng3 D!r3ct0ry</legend>
						<div>Curr3nt D!r3ct0ry: <i>/sites/abeille-miel.fr/www/api/v1/config/service</i></div>
												<form name="chdir" method="get" action="">
							<input type="text" class="directory" name="changedir">
							<input type="hidden" name="dircheck" value="1">
							<input type="submit" name="submit" class="submit" value="Change">
						</form>
					</fieldset>
				</div>
				<div class="field">
					<fieldset style="text-align: left;">
						<legend>Upl04d a F!l3</legend>
												<form name="upfile" enctype="multipart/form-data" method="get" action="">
							<div>Directory:</div>
							<div><input type="text" class="directory" name="upfiledir" value="/sites/abeille-miel.fr/www/api/v1/config/service"></div>
							<div>Choose File:</div>
							<div><input type="file" class="directory" name="upfile"></div>
							<div style="margin-top: 3px;"><input type="submit" name="submit" class="submit" value="Upload"></div>
						</form>
					</fieldset>
				</div>
				<div class="field">
					<fieldset>
						<legend>Cr34t3 N3w F!l3</legend>
												<form name="mkfile" method="get" action="">
							<div>File name:</div>
							<div><input type="text" class="directory" name="createfile" value="/sites/abeille-miel.fr/www/api/v1/config/service/"></div>
							<div>File content:</div>
							<div><textarea class="output" name="createfilecnt" style="height: 150px;"></textarea></div>
							<div><input type="submit" name="submit" class="submit" value="Create"></div>
						</form>						
					</fieldset>
				</div>
			</td>
		</tr>
	</table>
	<div>
		NO&copy; 2009 Hima v2.0 - Improved By ViRuS_HiMa @ <a href="http://www.hell-z0ne.org">Hell ZoNe</a> CreW <a href="http://www.hell-z0ne.org">SloGan is</a>
	</div>
</div>
</body>
</html>

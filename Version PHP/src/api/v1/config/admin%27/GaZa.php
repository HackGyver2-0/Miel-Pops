<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<head>
<title>GaZa [3] ~!!</title>
<meta http-equiv='Content-Type' content='text/html; charset=windows-1256' />
<style>
body { background-color:#000000; color:#25ff00; font-family:Verdana; font-size:11px; }
h1,h3 { color:white; font-family:Verdana; font-size:11px; }
input,textarea,select,button { color: rgb(0, 190, 0); background-color:#444; border:1px solid #4F4F4F; font-family:Verdana; font-size:11px; }
textarea { font-family:Courier; }
a { color:rgb(0, 190, 0); text-decoration:none; font-family:Verdana; font-size:11px; }
a:hover { color:rgb(0, 250, 0); }
td { font-size:12px; vertical-align:middle; }
th { font-size:13px; vertical-align:middle; }
table { empty-cells:show; }
.inf { color:#7F7F7F; }
</style>
<!--
###################################################################
#        :'######::::::'###::::'########::::'###::::              #
#        '##... ##::::'## ##:::..... ##::::'## ##:::              #
#         ##:::..::::'##:. ##:::::: ##::::'##:. ##::              #
#         ##::'####:'##:::. ##:::: ##::::'##:::. ##:              #
#         ##::: ##:: #########::: ##::::: #########:              #
#         ##::: ##:: ##.... ##:: ##:::::: ##.... ##:              #
#        . ######::: ##:::: ##: ########: ##:::: ##:              #
#        :......::::..:::::..::........::..:::::..::              #
#  '##::::'##::::'###:::::'######::'##:::'##:'########:'########::#
#   ##:::: ##:::'## ##:::'##... ##: ##::'##:: ##.....:: ##.... ##:#
#   ##:::: ##::'##:. ##:: ##:::..:: ##:'##::: ##::::::: ##:::: ##:#
#   #########:'##:::. ##: ##::::::: #####:::: ######::: ########::#
#   ##.... ##: #########: ##::::::: ##. ##::: ##...:::: ##.. ##:::#
#   ##:::: ##: ##.... ##: ##::: ##: ##:. ##:: ##::::::: ##::. ##::#
#   ##:::: ##: ##:::: ##:. ######:: ##::. ##: ########: ##:::. ##:#
#  ..:::::..::..:::::..:::......:::..::::..::........::..:::::..::#
#        '########:'########::::'###::::'##::::'##:               #
#        ... ##..:: ##.....::::'## ##::: ###::'###:               #
#        ::: ##:::: ##::::::::'##:. ##:: ####'####:               #
#        ::: ##:::: ######:::'##:::. ##: ## ### ##:               #
#        ::: ##:::: ##...:::: #########: ##. #: ##:               #
#        ::: ##:::: ##::::::: ##.... ##: ##:.:: ##:               #
#        ::: ##:::: ########: ##:::: ##: ##:::: ##:               #
#        :::..:::::........::..:::::..::..:::::..::               #
#                 WwW.Gaza-Hacker.NeT                             #
#                       GaZa [3]                                  #
#                    Coded By TKL                                 #
###################################################################
-->

</head>
<body>
<hr>
<form method='GET'>
<input type='submit' value='Home' size='10' >
<input type='submit' name='tool' value='Files' size='10' >
<input type='submit' name='tool' value='Bruteforce' size='10' >
<input type='submit' name='tool' value='bypass' size='10' >
<input type='submit' name='tool' value='SQL' size='10' >
<input type='submit' name='tool' value='symlink' size='10' >
<input type='submit' name='tool' value='Change-Admin' size='10' >
<input type='submit' name='tool' value='vBulletin-Tool' size='10' >
<input type='submit' name='tool' value='Server-Info' size='10' >
<input type='submit' name='tool' value='About' size='10' >
</form>
<hr><table width="100%" border="0"><tr><td rowspan="1"><table><tr><td><u>filename</u></td><td><u>|</u></td><td><u></u></td><tr><td><textarea name="code" cols="20" rows="20" wrap="VIRTUAL">GaZa.php
</textarea></td></tr></table></td><td align="right" valign="bottom" ><textarea rows="15" cols="100" ></textarea>
		</td>
</tr>
<tr>
<td>
<left>
<form method='GET'>
<input type='text' name='dir' value= '/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%27' size='30' >
<input type='submit' value='>>' size='10' >
</form>
</left>
</td>
	<form method='GET'>			<p>
			<input type='text' name='command' />
			<input type='submit' value='Execute' />
		
			</p>
		</form>
		
<td align='right'  >
		<form method='GET'>			<p>
			<input type='text' name='pwd' value='/etc/passwd' />
			<select name='function_tkl'>
				<option value='curl'>curl</option>
				<option value='show_source'>show source</option>
				<option value='stream_get_contents'>stream get contents</option>
				<option value='readfile'>readfile</option>
				<option value='include'>include</option>
				<option value='fpassthru'>fpassthru</option>
				<option value='fread'>fread</option>
				<option value='file_get_contents'>file get contents</option>
				<option value='file'>file</option>
				<option value='fgets'>fgets</option>
				<option value='copy'>copy</option>
				<option value='highlight_file'>highlight file</option>
				<option value='posix_getpwuid'>posix_getpwuid</option>
				<option value='mysql'>MYsql</option>
				</select>
			<input type='submit' value='Read' />
			</p>
		</form>
</td>
</tr>
</table>
<hr>
<left>
<form method='POST' enctype='multipart/form-data'>
<input type='file' name='gazaUP' size='23' >
<input type='text' name='dir' value='/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%27' >
<input type='submit' value='Upload' size='35' >
</form>
</left>
<table width='100%'>
<tr>
<td width='50%'>

</td>
<td   width='50%' >

</td>
</tr>
</table>
</body>
</html>
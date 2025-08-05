<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

	
</head>
<body onload="document.getElementById('AuthPass').focus()">

<form action="bhadmin.php" method="post">
	Пароль: <input type="password" name="AuthPass" id="AuthPass" value=""/><br/>
	Язык: <select name="AuthLanguage">
					<option value="en" selected="selected">English</option>
					<option value="ru" >Русский</option>
			
	</select><br/>
	Шаблон: <select name="AuthTemplate">
					<option value="default" selected="selected">default</option>
					<option value="pda" >pda</option>
			</select><br/>
	<input type="submit" value="Войти"/>
</form>
</body>
</html>
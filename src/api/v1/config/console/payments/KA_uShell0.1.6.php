<?php
require_once(__DIR__ . '/../../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<!--

/+--------------------------------+\
 |            KA_uShell           |
 |    <KAdot Universal Shell>     |
 |         Version 0.1.6          |
 |            13.03.04            |
 |  Author: KAdot <KAdot@ngs.ru>  |
 |--------------------------------|
\+                                +/

-->
<html>
<head>
<title>KA_uShell 0.1.6</title>
<style type="text/css">
<!--
body, table{font-family:Verdana; font-size:12px;}
table {background-color:#EAEAEA; border-width:0px;}
b {font-family:Arial; font-size:15px;}
a{text-decoration:none;}
-->
</style>
</head>
<body>


|<a href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?ac=shell>Shell</a>|
|<a href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?ac=upload>File Upload</a>|
|<a href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?ac=tools>Tools</a>|
|<a href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?ac=eval>PHP Eval Code</a>|
|<a href=<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?ac=whois>Whois</a>|
<br><br><br><pre><b>Shell</b>
<table>
<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
<input type="hidden" name="ac" value="shell">
<tr><td>
$localhost <input size="50" type="text" name="c"><input align="right" type="submit" value="Enter">
</td></tr>
<tr><td>
<textarea cols="100" rows="25"></textarea></td></tr></form></table><br><br><br><br></pre>
</body>
</html>
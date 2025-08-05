<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<body bgcolor="#C8C8C8">
<style>

a { color: #00e; }
a:visited { color: #551a8b; }
a:hover { color: #06e; }
a:focus { outline: thin dotted; }
a:hover, a:active { outline: 0; }

img{border:none}
ul,li{list-style:none}

*{margin:2;padding:2; border:0}
input{border:1px solid black;}

.left{float: left;}
.right{float: right;}

.clear{clear:both}
.clearfix{display:block}

.strong{font-weight:bold;}

.red{color:#FF0000}

.button{cursor:pointer}

/* ===== Primary Styles ========================================================
   Author: Boutsakis Vagelis (boutsak@gmail.com)
   ========================================================================== */
/***********Body *************************/

body{
	color: #000;
	background-color:#fff;
	font:9px Verdana;
}

body a{
	text-decoration: none;
}
table {
white-space: normal;
line-height: normal;
font-weight: normal;
font-size: 10px;
font-variant: normal;
font-style: normal;
color: -webkit-text;
text-align: -webkit-auto;
}

</style>


<form action="home.php" method="POST">
Username: <br>
<input type="text" name="username"><br>
Password: <br>
<input type="password" name="password"><br>
<input type="submit" name="submit" value="Login"></form>
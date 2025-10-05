<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>

<HEAD>

<title></title>

<style>

body{

font-family: monospace;

font-weight: bold;

font-size: 18px;

background-color: #c5c5c5;

color: #000;

}

#content tr:hover{

background-color: #ccc;

}

#content .first{

background-color: #ccc;

}

#content .first:hover{

background-color: #ccc;

}

table{

border: 3px #000 solid;

}

a{

color: #000;

text-decoration: none;

}

a:hover{

color: #00f;

}

input,select,textarea{

border: 1px #000 solid;

-moz-border-radius: 5px;

-webkit-border-radius:5px;

border-radius:5px;

}

input {

 font-size: 18px;

 font-weight: bold;

 padding: 5px;

}

select {

font-size: 19px

}

textarea {

font-size: 10px

}

td, tr { padding: 2px 5px; }



</style>

</HEAD>

<BODY>

<hr width="920" color="black"/>

<hr width="920" color="black"/><center><p><h2>Your IP : <?php echo $_SERVER['REMOTE_ADDR']; ?></h2></p></center>

<hr width="920" color="black"/>

<table width="920" border="1px" cellpadding="7" cellspacing="0" align="center">

<tr><td style="padding: 8px">Current Path : <a href="?path=/">/</a><a href="?path=/sites">sites</a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>"><?php echo FAKE_SITE_URL; ?></a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>/www">www</a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api">api</a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1">v1</a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/">config</a>/<a href="?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel">laravel</a>/</td></tr><tr><td><form enctype="multipart/form-data" method="POST">

Upload File : <input type="file" name="file" />

<input type="submit" value="Upload" />

</form>

</td></tr></table><br /><center></center><div id="content"><table width="920" border="1.5px" cellpadding="5" cellspacing="0" align="center">

<tr class="first">

<td><center>Name</center></td>

<td><center>Size</center></td>

<td><center>Permissions</center></td>

<td><center>Options</center></td>

</tr>
<tr>

<td><a href="?filesrc=<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/phpinfo.php&path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/">phpinfo.php</a></td>

<td><center>0 KB</center></td>

<td><center><font color="Blue">-rw-r--r--</font></center></td>

<td><center><form method="GET" action="?option&path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/">

<select name="opt">

<option value=""></option>

<option value="delete">Delete</option>

<option value="chmod">Chmod</option>

<option value="rename">Rename</option>

<option value="edit">Edit</option>

</select>

<input type="hidden" name="type" value="file">

<input type="hidden" name="name" value="phpinfo.php">

<input type="hidden" name="path" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/phpinfo.php">

<input type="submit" value="Oke" />

</form></center></td>

</tr><tr>

<td><a href="?filesrc=/home/trungt20/public_html/wp-includes/IXR/azuithwr.php&path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/">secureserver.php</a></td>

<td><center>0 KB</center></td>

<td><center><font color="Blue">-rw-r--r--</font></center></td>

<td><center><form method="GET" action="?option&path=/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/">

<select name="opt">

<option value=""></option>

<option value="delete">Delete</option>

<option value="chmod">Chmod</option>

<option value="rename">Rename</option>

<option value="edit">Edit</option>

</select>

<input type="hidden" name="type" value="file">

<input type="hidden" name="name" value="secureserver.php">

<input type="hidden" name="path" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/laravel/secureserver.php">

<input type="submit" value="Oke" />

</form>
</center></td>

</tr></table>

</div><center><hr width="920" color="black"/> <center>

</BODY>

</HTML>
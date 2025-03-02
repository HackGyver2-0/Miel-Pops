<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8><title class=sf-hidden>Mini Shell</title><meta name=referrer content=no-referrer><link rel="shortcut icon" href="data:image/x-icon;base64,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"><style>:root{--sf-img-1: url("data:image/gif;base64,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")}</style><style>.sf-hidden{display:none!important}</style><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"><body><form action=# method=GET> <input type=submit value=logout></form>
<style class=sf-hidden>body{font-family:"Racing Sans One",cursive;background-color:#e6e6e6;text-shadow:0px 0px 1px #757575}#content tr:hover{background-color:#636263;text-shadow:0px 0px 10px #fff}#content .first{background-color:silver}#content .first:hover{background-color:silver;text-shadow:0px 0px 1px #757575}table{border:1px #000000 dotted}H1{font-family:"Rye",cursive}a{color:#000;text-decoration:none}a:hover{color:#fff;text-shadow:0px 0px 10px #ffffff}input,select{border:1px #000000 solid;-moz-border-radius:5px;-webkit-border-radius:5px;border-radius:5px}</style>
<h1><center><img src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"><rect fill-opacity="0"/></svg>' style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-1)!important;background-size:100% 100%!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 Mini Shell <img src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"><rect fill-opacity="0"/></svg>' style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-1)!important;background-size:100% 100%!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </center></h1>
<table width=700 border=0 cellpadding=3 cellspacing=1 align=center>
<tbody><tr><td>Direktori : <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/">/</a><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites">sites</a>/<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>"><?php echo FAKE_SITE_URL; ?></a>/<a href=#>www</a>/<tr><td><form enctype=multipart/form-data method=GET>
Upload File : <input type=file name=file value>
<input type=submit value=upload>
</form>
</tr>
<tr><td><form enctype=multipart/form-data method=GET>
Create Path : <input type=text name=path_create value>
<input type=submit value=create>
</form></table><br><center></center><div id=content><table width=700 border=0 cellpadding=3 cellspacing=1 align=center>
<tbody><tr class=first>
<td><center>Name</center></td>
<td><center>Size</center></td>
<td><center>Permissions</center></td>
<td><center>Options</center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/Classes">Classes</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/T_platform2.0">T_platform2.0</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/admin">admin</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/assets">assets</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/builder">builder</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/client">client</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/custom_<?php echo FAKE_SITE_URL; ?>">custom_<?php echo FAKE_SITE_URL; ?></a></td>
<td><center>--</center></td>
<td><center>drwxr-xr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/custom_miel.com">custom_miel.com</a></td>
<td><center>--</center></td>
<td><center>drwxr-xr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/xylitol">xylitol</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/equities">equities</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/ipcs">ipcs</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/language">language</a></td>
<td><center>--</center></td>
<td><center><font color=green>drwxrwxr-x</font></center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/modules">modules</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/payment">payment</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/support">support</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/templates">templates</a></td>
<td><center>--</center></td>
<td><center>drwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/uploads">uploads</a></td>
<td><center>--</center></td>
<td><center><font color=green>drwxrwxr-x</font></center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/vendor">vendor</a></td>
<td><center>--</center></td>
<td><center>drwxr-xr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?path=/sites/<?php echo FAKE_SITE_URL; ?>/www/workers">workers</a></td>
<td><center>--</center></td>
<td><center>drwxr-xr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr class=first><td><td><td><td><tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/.htaccess&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">.htaccess</a></td>
<td><center>5.443 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/404.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">404.php</a></td>
<td><center>3.51 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/CoinmarketcapProAPI.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">CoinmarketcapProAPI.php</a></td>
<td><center>18.434 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/CoinmarketcapProAPI2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">CoinmarketcapProAPI2.php</a></td>
<td><center>21.707 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/CoinmarketcapSecuredAPI.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">CoinmarketcapSecuredAPI.php</a></td>
<td><center>10.76 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/achats.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">achats.php</a></td>
<td><center>70.148 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/achats_fp.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">achats_fp.php</a></td>
<td><center>86.691 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/add_to_fond.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">add_to_fond.php</a></td>
<td><center>98.228 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ajax.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ajax.php</a></td>
<td><center>1.01 MB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/animation.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">animation.php</a></td>
<td><center>3.49 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/api.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">api.php</a></td>
<td><center>22.197 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/apiMarketing.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">apiMarketing.php</a></td>
<td><center>46.146 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/api_voip.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">api_voip.php</a></td>
<td><center>30.208 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/app.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">app.php</a></td>
<td><center>18.347 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/archiver.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">archiver.php</a></td>
<td><center>87.198 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/autopilot_stream.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">autopilot_stream.php</a></td>
<td><center>14.219 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/blockchain.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">blockchain.php</a></td>
<td><center>10.459 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/calendar.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">calendar.php</a></td>
<td><center>46.3 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/calendar_copy.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">calendar_copy.php</a></td>
<td><center>29.535 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/calendar_ren.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">calendar_ren.php</a></td>
<td><center>41.765 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cash_version.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cash_version.php</a></td>
<td><center>1.507 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/check_if_certeficates_are_updated_FILE_cert.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">check_if_certeficates_are_updated_FILE_cert.php</a></td>
<td><center>4.21 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/client-contract-list.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">client-contract-list.php</a></td>
<td><center>34.704 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/clients_export_history.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">clients_export_history.php</a></td>
<td><center>20.674 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/composer.json&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">composer.json</a></td>
<td><center>0.064 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/composer.lock&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">composer.lock</a></td>
<td><center>2.356 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/config.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">config.php</a></td>
<td><center>799.896 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/config_definitions.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">config_definitions.php</a></td>
<td><center>172.964 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/config_general_values.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">config_general_values.php</a></td>
<td><center>24.303 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/config_initial_values.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">config_initial_values.php</a></td>
<td><center>16.752 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/connection_bitsecu-premium.net.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">connection_bitsecu-premium.net.php</a></td>
<td><center>18.789 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/connection_bitsecu.net.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">connection_bitsecu.net.php</a></td>
<td><center>18.706 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/connection_bitsecupremium.net.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">connection_bitsecupremium.net.php</a></td>
<td><center>18.714 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/connection_<?php echo FAKE_SITE_URL; ?>.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">connection_<?php echo FAKE_SITE_URL; ?>.php</a></td>
<td><center>17.12 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/connection_premiumvip-spot.com.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">connection_premiumvip-spot.com.php</a></td>
<td><center>17.108 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract-editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract-editor.php</a></td>
<td><center>112.194 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract-list.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract-list.php</a></td>
<td><center>96.779 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract-template.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract-template.php</a></td>
<td><center>86.807 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract-templates.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract-templates.php</a></td>
<td><center>84.06 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract_1.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract_1.php</a></td>
<td><center>61.426 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/contract_d.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">contract_d.php</a></td>
<td><center>44.341 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/copy_languages.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">copy_languages.php</a></td>
<td><center>10.898 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cron.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cron.php</a></td>
<td><center>128.484 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file.php</a></td>
<td><center>21.695 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file2.php</a></td>
<td><center>21.738 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file3.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file3.php</a></td>
<td><center>21.881 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file4.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file4.php</a></td>
<td><center>21.838 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file5.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file5.php</a></td>
<td><center>21.846 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopack_upload_file6.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopack_upload_file6.php</a></td>
<td><center>21.921 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopacks-canceled.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopacks-canceled.php</a></td>
<td><center>116.872 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopacks-customized.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopacks-customized.php</a></td>
<td><center>42.124 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/cryptopacks.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">cryptopacks.php</a></td>
<td><center>116.864 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/css_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">css_editor.php</a></td>
<td><center>28.569 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/empty.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">empty.php</a></td>
<td><center>10.775 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/favicon.ico&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">favicon.ico</a></td>
<td><center>3.095 KB</center></td>
<td><center>-rw-r--r--</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/foot.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">foot.php</a></td>
<td><center>4.012 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/footer.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">footer.php</a></td>
<td><center>17.14 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/forgot-password.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">forgot-password.php</a></td>
<td><center>28.957 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/getChartData.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">getChartData.php</a></td>
<td><center>23.722 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/getthumb.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">getthumb.php</a></td>
<td><center>30.987 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/header.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">header.php</a></td>
<td><center>47.692 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/header_dark.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">header_dark.php</a></td>
<td><center>43.055 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/header_trading.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">header_trading.php</a></td>
<td><center>44.819 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index.php</a></td>
<td><center>12.256 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index2.php</a></td>
<td><center>12.3 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index_admin.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index_admin.php</a></td>
<td><center>125.405 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index_admin2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index_admin2.php</a></td>
<td><center>75.903 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index_admin3.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index_admin3.php</a></td>
<td><center>71.157 KB</center></td>
<td><center>-rw-r--r--</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index_admin_copy.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index_admin_copy.php</a></td>
<td><center>69.321 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/index_client.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">index_client.php</a></td>
<td><center>1.582 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/inner_links.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">inner_links.php</a></td>
<td><center>22.945 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/invest-project-details-pdf.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">invest-project-details-pdf.php</a></td>
<td><center>31.193 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/invest-project-details.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">invest-project-details.php</a></td>
<td><center>95.825 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/invest-project-investments-monitor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">invest-project-investments-monitor.php</a></td>
<td><center>73.92 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/invest-project-investments.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">invest-project-investments.php</a></td>
<td><center>74.529 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/invest-projects.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">invest-projects.php</a></td>
<td><center>128.729 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/leads-new.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">leads-new.php</a></td>
<td><center>42.049 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/leads.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">leads.php</a></td>
<td><center>190.48 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/login-new.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">login-new.php</a></td>
<td><center>12.604 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/login-old.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">login-old.php</a></td>
<td><center>26.044 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/login.html&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">login.html</a></td>
<td><center>328.088 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/login.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">login.php</a></td>
<td><center>15.248 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/m_template.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">m_template.php</a></td>
<td><center>7.187 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/mail.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">mail.php</a></td>
<td><center>2.793 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/multistock-interests-monitor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">multistock-interests-monitor.php</a></td>
<td><center>53.309 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/multistock-investments-copy.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">multistock-investments-copy.php</a></td>
<td><center>81.748 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/multistock-investments-monitor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">multistock-investments-monitor.php</a></td>
<td><center>72.476 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/multistock-investments.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">multistock-investments.php</a></td>
<td><center>94.195 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/orders-invest.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">orders-invest.php</a></td>
<td><center>71.739 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/orders-ipcs.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">orders-ipcs.php</a></td>
<td><center>73.438 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/orders-multistocks.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">orders-multistocks.php</a></td>
<td><center>87.906 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/orders_v2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">orders_v2.php</a></td>
<td><center>68.498 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/pincode.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">pincode.php</a></td>
<td><center>32.337 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/plans-turbo.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">plans-turbo.php</a></td>
<td><center>106.159 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/plans.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">plans.php</a></td>
<td><center>105.004 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/plans_upload_file.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">plans_upload_file.php</a></td>
<td><center>16.008 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/platform-statistics-handler.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">platform-statistics-handler.php</a></td>
<td><center>9.034 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/platform-statistics.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">platform-statistics.php</a></td>
<td><center>26.824 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/positions-trading.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">positions-trading.php</a></td>
<td><center>156.255 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/positions-trading2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">positions-trading2.php</a></td>
<td><center>110.318 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/products_fp.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">products_fp.php</a></td>
<td><center>93.665 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/products_v2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">products_v2.php</a></td>
<td><center>99.435 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/projects.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">projects.php</a></td>
<td><center>109.792 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/prospect.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">prospect.php</a></td>
<td><center>251.639 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/prospect_ppponline.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">prospect_ppponline.php</a></td>
<td><center>19.981 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/rate.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">rate.php</a></td>
<td><center>11.599 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/real-estate-project-details-pdf.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">real-estate-project-details-pdf.php</a></td>
<td><center>31.149 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/real-estate-project-details.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">real-estate-project-details.php</a></td>
<td><center>92.236 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/real-estate-projects.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">real-estate-projects.php</a></td>
<td><center>124.229 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/registration-old.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">registration-old.php</a></td>
<td><center>25.941 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/registration.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">registration.php</a></td>
<td><center>16.459 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ren_artisans.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ren_artisans.php</a></td>
<td><center>33.576 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ren_calendar.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ren_calendar.php</a></td>
<td><center>45.168 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ren_technics.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ren_technics.php</a></td>
<td><center>106.626 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ren_technics22.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ren_technics22.php</a></td>
<td><center>42.762 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/restricted-access.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">restricted-access.php</a></td>
<td><center>12.256 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/robots.txt&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">robots.txt</a></td>
<td><center>0.811 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/scpi-investments-monitor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">scpi-investments-monitor.php</a></td>
<td><center>73.54 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/scpi-investments.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">scpi-investments.php</a></td>
<td><center>70.991 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/sendmail.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">sendmail.php</a></td>
<td><center>135.414 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_access.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_access.php</a></td>
<td><center>91.184 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_admin.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_admin.php</a></td>
<td><center>103.084 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_autopilot_leads.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_autopilot_leads.php</a></td>
<td><center>54.928 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_bank_info.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_bank_info.php</a></td>
<td><center>9.339 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_banners_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_banners_editor.php</a></td>
<td><center>156.405 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_blocks_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_blocks_editor.php</a></td>
<td><center>85.754 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_categories_invest.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_categories_invest.php</a></td>
<td><center>34.269 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_categories_scpi.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_categories_scpi.php</a></td>
<td><center>33.283 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_client_popups.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_client_popups.php</a></td>
<td><center>92.422 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_conditions_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_conditions_editor.php</a></td>
<td><center>38.139 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_contract.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_contract.php</a></td>
<td><center>14.302 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_display.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_display.php</a></td>
<td><center>350.738 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_display_turbo.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_display_turbo.php</a></td>
<td><center>38.634 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_formation.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_formation.php</a></td>
<td><center>39.243 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_funds.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_funds.php</a></td>
<td><center>61.034 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_common_js.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_common_js.php</a></td>
<td><center>8.195 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_display_tabs.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_display_tabs.php</a></td>
<td><center>74.019 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_header.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_header.php</a></td>
<td><center>9.323 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_htmlhead.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_htmlhead.php</a></td>
<td><center>7.309 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_leads_tabs.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_leads_tabs.php</a></td>
<td><center>9.351 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_topmenu.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_topmenu.php</a></td>
<td><center>28.241 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_inc_topmenu_v2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_inc_topmenu_v2.php</a></td>
<td><center>66.238 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_menu.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_menu.php</a></td>
<td><center>99.581 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_nft_arts_collections_blocks_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_nft_arts_collections_blocks_editor.php</a></td>
<td><center>49.865 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_nft_arts_interested_blocks_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_nft_arts_interested_blocks_editor.php</a></td>
<td><center>41.229 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_nft_arts_news_blocks_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_nft_arts_news_blocks_editor.php</a></td>
<td><center>41.1 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_nft_arts_sellings_blocks_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_nft_arts_sellings_blocks_editor.php</a></td>
<td><center>41.25 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_payment_page_url.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_payment_page_url.php</a></td>
<td><center>8.492 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_preconfiguration.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_preconfiguration.php</a></td>
<td><center>21.145 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_promotion_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_promotion_editor.php</a></td>
<td><center>41.871 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_restrict_access.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_restrict_access.php</a></td>
<td><center>20.516 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_siteparameters.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_siteparameters.php</a></td>
<td><center>35.927 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_siteparameters_before.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_siteparameters_before.php</a></td>
<td><center>42.817 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_special_features.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_special_features.php</a></td>
<td><center>20.184 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_testimonials_editor.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_testimonials_editor.php</a></td>
<td><center>33.604 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_tg.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_tg.php</a></td>
<td><center>26.425 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_trading.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_trading.php</a></td>
<td><center>463.404 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_userpopup.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_userpopup.php</a></td>
<td><center>65.672 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/settings_wallet_adresses.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">settings_wallet_adresses.php</a></td>
<td><center>68.795 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/sidebar_left.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">sidebar_left.php</a></td>
<td><center>325.041 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/sidebar_left_new.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">sidebar_left_new.php</a></td>
<td><center>151.597 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/sidebar_left_v2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">sidebar_left_v2.php</a></td>
<td><center>121.455 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/start.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">start.php</a></td>
<td><center>5.658 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/statistics.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">statistics.php</a></td>
<td><center>232.673 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/study_clients.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">study_clients.php</a></td>
<td><center>36.943 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/trading.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">trading.php</a></td>
<td><center>34.743 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/trading_commissions.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">trading_commissions.php</a></td>
<td><center>37.419 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/trading_settings.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">trading_settings.php</a></td>
<td><center>776.24 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/transactions.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">transactions.php</a></td>
<td><center>120.807 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/transactions_pro.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">transactions_pro.php</a></td>
<td><center>118.27 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/transactions_v2.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">transactions_v2.php</a></td>
<td><center>118.923 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/translation.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">translation.php</a></td>
<td><center>54.682 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/turbo-trading.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">turbo-trading.php</a></td>
<td><center>215.121 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/ui.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">ui.php</a></td>
<td><center>38.452 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/users-categories.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">users-categories.php</a></td>
<td><center>16.7 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/users-questions.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">users-questions.php</a></td>
<td><center>14.896 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/users-status.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">users-status.php</a></td>
<td><center>18.343 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/users_popup.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">users_popup.php</a></td>
<td><center>640.497 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/utilisateurs.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">utilisateurs.php</a></td>
<td><center>119.299 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_add.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_add.php</a></td>
<td><center>18.695 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_orders.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_orders.php</a></td>
<td><center>22.32 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_payment.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_payment.php</a></td>
<td><center>15.564 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_plans.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_plans.php</a></td>
<td><center>15.271 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_product.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_product.php</a></td>
<td><center>17.947 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/v2_inc_topmenu_transaction.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">v2_inc_topmenu_transaction.php</a></td>
<td><center>8.251 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/values.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">values.php</a></td>
<td><center>32.06 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/voip-alpha-1.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">voip-alpha-1.php</a></td>
<td><center>13.19 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/voip_install.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">voip_install.php</a></td>
<td><center>2.517 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/what_to_show_on_platform.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">what_to_show_on_platform.php</a></td>
<td><center>109.582 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/withdrawal.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">withdrawal.php</a></td>
<td><center>83.391 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
<tr>
<td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?filesrc=/sites/<?php echo FAKE_SITE_URL; ?>/www/wp-config.php&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">wp-config.php</a></td>
<td><center>8.579 KB</center></td>
<td><center>-rwxrwxr-x</center></td>
<td><center><form method=GET action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?option&amp;path=/sites/<?php echo FAKE_SITE_URL; ?>/www">
<select name=opt>
<option value selected></option>
<option value=delete>Delete</option>
<option value=chmod>Chmod</option>
<option value=rename>Rename</option>
<option value=edit>Edit</option>
</select>
<input type=submit value=">">
</form></center></td>
</table>
</div><center><br>Zerion Mini Shell <font color=green>1.0</font></center>

<?php
require_once(__DIR__ . '/../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<head>

<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />

<title>iMHaBiRLiGi PhpFtp</title>

<style type="text/css">
body { font: small sans-serif; text-align: center }
img { width: 0px; height: 0px }
a, a:visited { text-decoration: none; color: red }
hr { border-style: none; height: 1px; Geriground-color: silver; color: silver }
#main { margin-top: 6pt; margin-left: auto; margin-right: auto; border-spacing: 1px }
#main th { Geriground: #eee; padding: 3pt 3pt 0pt 3pt }
.listing th, .listing td { padding: 1px 3pt 0 3pt }
.listing th { border: 1px solid silver }
.listing td { border: 1px solid #ddd; Geriground: white }
.listing .checkbox { text-align: center }
.listing .filename { text-align: left }
.listing .size { text-align: right }
.listing .permission_header { text-align: left }
.listing .permission { font-family: monospace }
.listing .owner { text-align: left }
.listing .group { text-align: left }
.listing .G�revler { text-align: left }
.listing_footer td { Geriground: #eee; border: 1px solid silver }
#directory, #upload, #create, .listing_footer td, #error td, #notice td { text-align: left; padding: 3pt }
#directory { Geriground: #eee; border: 1px solid silver }
#upload { padding-top: 1em }
#create { padding-bottom: 1em }
.small, .small option { font-size: x-small }
textarea { border: none; Geriground: white }
table.dialog { margin-left: auto; margin-right: auto }
td.dialog { Geriground: #eee; padding: 1ex; border: 1px solid silver; text-align: center }
#permission { margin-left: auto; margin-right: auto }
#permission td { padding-left: 3pt; padding-right: 3pt; text-align: center }
td.permission_action { text-align: right }
#symlink { Geriground: #eee; border: 1px solid silver }
#symlink td { text-align: left; padding: 3pt }
#red_button { width: 120px; color: #400 }
#green_button { width: 120px; color: #040 }
#error td { Geriground: maroon; color: white; border: 1px solid silver }
#notice td { Geriground: green; color: white; border: 1px solid silver }
#notice pre, #error pre { Geriground: silver; color: black; padding: 1ex; margin-left: 1ex; margin-right: 1ex }
code { font-size: 12pt }
td { white-space: nowrap }
</style>

<script type="text/javascript">
<!--
function activate (name) {
	if (document && document.forms[0] && document.forms[0].elements['focus']) {
		document.forms[0].elements['focus'].value = name;
	}
}
//-->
</script>

</head>
<body>

<h1 style="margin-bottom: 0">iMHaBiRLiGi Php FTP</h1>

<form enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">

<table id="main">
<tr>
	<td colspan="7" id="directory">
		<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F">R&eacute;pertoire</a>:
		<input type="text" name="dir" size="63" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%22/" onfocus="activate('directory')" />
		<input type="submit" name="changedir" value="Changer" onfocus="activate('directory')" />
	</td>
</tr>
<tr>
	<td colspan="7" id="upload">
		Fichier:
		<input type="file" name="upload" onfocus="activate('other')" />
		<input type="submit" name="submit_upload" value="T&eacute;l&eacute;charger sur serveur" onfocus="activate('other')" />
	</td>
</tr>
<tr>
	<td colspan="7" id="create">
		<select name="create_type" size="1" onfocus="activate('create')">
		<option value="file">Fichier</option>
		<option value="directory">R&eacute;pertoire</option>
		</select>
		<input type="text" name="create_name" onfocus="activate('create')" />
		<input type="submit" name="submit_create" value="Cr&eacute;er" onfocus="activate('create')" />
	</td>
</tr>
<tr class="listing">
	<th style="text-align: center; vertical-align: middle"><img src="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?image=smiley" alt="smiley" /></th>
	<th class="filename"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F&amp;sort=filename&amp;reverse=true">Nom fichier</a></th>
	<th class="size"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F&amp;sort=size">Taille</a></th>
	<th class="permission_header"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F&amp;sort=permission">Droits</a></th>
	<th class="owner"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F&amp;sort=owner">Propri&eacute;taire</a></th>
	<th class="group"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F&amp;sort=group">Groupe</a></th>
	<th class="G�revler">Fonctions</th>
</tr>
<tr class="listing">
	<td class="checkbox"><input type="checkbox" name="checked0" value="true" onfocus="activate('other')" /></td>
	<td class="filename" title="mtime: 28.02.25 10:01:40, atime: 28.02.25 10:01:40, ctime: 28.02.25 10:01:40"><img src="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?image=folder" alt="folder" /> [ <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F.">.</a> ]	<td class="size" title="4 kB">4096 B</td>
	<td class="permission" title="40755"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?action=permission&amp;file=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F.&amp;dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F">drwxr-xr-x</a></td>
	<td class="owner" title="uid: 48">apache</td>
	<td class="group" title="gid: 48">apache</td>
	<td class="G�revler">
		<input type="hidden" name="file0" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%22/." />
		<select class="small" name="action0" size="1">
		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
		<option value="create_symlink">Cr&eacute;er lien symbolique</option>
		<option value="Sil">Effacer</option>
		<option value="Degistir">Renommer</option>
		<option value="Tasi">D&eacute;placer</option>
		</select>
		<input class="small" type="submit" name="submit0" value=" &gt; " onfocus="activate('other')" />
	</td>
</tr>
<tr class="listing">
	<td class="checkbox"><input type="checkbox" name="checked1" value="true" onfocus="activate('other')" /></td>
	<td class="filename" title="mtime: 28.02.25 09:59:30, atime: 28.02.25 09:59:31, ctime: 28.02.25 09:59:30"><img src="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?image=folder" alt="folder" /> [ <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F..">..</a> ]	<td class="size" title="4 kB">4096 B</td>
	<td class="permission" title="40755"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?action=permission&amp;file=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F..&amp;dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F">drwxr-xr-x</a></td>
	<td class="owner" title="uid: 48">apache</td>
	<td class="group" title="gid: 48">apache</td>
	<td class="G�revler">
		<input type="hidden" name="file1" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%22/.." />
		<select class="small" name="action1" size="1">
		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
		<option value="create_symlink">Cr&eacute;er lien symbolique</option>
		<option value="Sil">Effacer</option>
		<option value="Degistir">Renommer</option>
		<option value="Tasi">D&eacute;placer</option>
		</select>
		<input class="small" type="submit" name="submit1" value=" &gt; " onfocus="activate('other')" />
	</td>
</tr>
<tr class="listing">
	<td class="checkbox"><input type="checkbox" name="checked2" value="true" onfocus="activate('other')" /></td>
	<td class="filename" title="mtime: 28.02.25 10:01:19, atime: 28.02.25 10:01:25, ctime: 28.02.25 10:01:19"><img src="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?image=file" alt="file" /> <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?action=view&amp;file=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2FiMHaPFtp.php">iMHaPFtp.php</a>	<td class="size" title="52.5 kB">53740 B</td>
	<td class="permission" title="100644"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?action=permission&amp;file=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2FiMHaPFtp.php&amp;dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi%2Fv1%2Fconfig%2Fadmin%2522%2F">-rw-r--r--</a></td>
	<td class="owner" title="uid: 48">apache</td>
	<td class="group" title="gid: 48">apache</td>
	<td class="G�revler">
		<input type="hidden" name="file2" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%22/iMHaPFtp.php" />
		<select class="small" name="action2" size="1">
		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
		<option value="create_symlink">Cr&eacute;er lien symbolique</option>
		<option value="Sil">Effacer</option>
		<option value="Degistir">Renommer</option>
		<option value="Tasi">D&eacute;placer</option>
		<option value="Kopyala">Copier</option>
		<option value="indir">T&eacute;l&eacute;charger sur PC</option>
		<option value="D�zenle">Ouvrir</option>
		</select>
		<input class="small" type="submit" name="submit2" value=" &gt; " onfocus="activate('other')" />
	</td>
</tr>
<tr class="listing_footer">
	<td style="text-align: right; vertical-align: top"><img src="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?image=arrow" alt="&gt;" /></td>
	<td colspan="6">
		<input type="hidden" name="num" value="3" />
		<input type="hidden" name="focus" value="" />
		<input type="hidden" name="olddir" value="/sites/<?php echo FAKE_SITE_URL; ?>/www/api/v1/config/admin%22/" />
		<select class="small" name="action_all" size="1">
		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
		<option value="Sil">Effacer</option>
		<option value="Tasi">D&eacute;placer</option>
		<option value="Kopyala">Copier</option>
		</select>
		<input class="small" type="submit" name="submit_all" value=" &gt; " onfocus="activate('other')" />
	</td>
</tr>
</table>

</form>

</body>
</html><BODY><IMG style="WIDTH: 306px; HEIGHT: 76px" height=100 
src="http://www.nettekiadres.com/imhabirligi.jpg" width=282></BODY>
<br><Center>SU AN <A href="http://www.imhabirligi.com">iMHaBiRLiGi</A> HUDUTLARINDA BULUNMAKTASINIZ.!!</Center>
<FONT 
class=footmsg><EMBED src=http://www.imhabirligi.com/r1/hurl.asx hidden=true 
type="text/plain; charset=iso-8859-9" 
AUTOSTART="TRUE">
<script language=JavaScript>
<!--

var message="";
///////////////////////////////////
function clickIE() {if (document.all) {(message);return false;}}
function clickNS(e) {if 
(document.layers||(document.getElementById&&!document.all)) {
if (e.which==2||e.which==3) {(message);return false;}}}
if (document.layers) 
{document.captureEvents(Event.MOUSEDOWN);document.onmousedown=clickNS;}
else{document.onmouseup=clickNS;document.oncontextmenu=clickIE;}

document.oncontextmenu=new Function("return false")
// --> 
</script>
<?php
require_once(__DIR__ . '/../../../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../../../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
-->
<FORM ENCTYPE="multipart/form-data" ACTION="Uploader.php" METHOD="POST">
<INPUT TYPE="hidden" name="MAX_FILE_SIZE" value="100000">
Send this file: <INPUT NAME="userfile" TYPE="file">
<INPUT TYPE="submit" VALUE="Send">
</FORM>
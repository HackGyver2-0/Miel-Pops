<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8><title class=sf-hidden>Pro Mailer V2 By Wajih Djou</title><meta name=referrer content=no-referrer><style>.sf-hidden{display:none!important}</style><link rel=canonical href=<?php echo ($_SERVER['PHP_SELF']); ?>><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"><body bgcolor=#f9f9f9 class=bgup>

<style class=sf-hidden><!--body{margin:0px}.bgup{background:url(data:image/jpeg;base64,/9j/4QAYRXhpZgAASUkqAAgAAAAAAAAAAAAAAP/sABFEdWNreQABAAQAAABkAAD/4QMpaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLwA8P3hwYWNrZXQgYmVnaW49Iu+7vyIgaWQ9Ilc1TTBNcENlaGlIenJlU3pOVGN6a2M5ZCI/PiA8eDp4bXBtZXRhIHhtbG5zOng9ImFkb2JlOm5zOm1ldGEvIiB4OnhtcHRrPSJBZG9iZSBYTVAgQ29yZSA1LjAtYzA2MCA2MS4xMzQ3NzcsIDIwMTAvMDIvMTItMTc6MzI6MDAgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCBDUzUgV2luZG93cyIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDozOTYyQzUwMUYxRDMxMUUxOThEMkFGNTI0MTQ3RTI2MyIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDozOTYyQzUwMkYxRDMxMUUxOThEMkFGNTI0MTQ3RTI2MyI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOjM5NjJDNEZGRjFEMzExRTE5OEQyQUY1MjQxNDdFMjYzIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjM5NjJDNTAwRjFEMzExRTE5OEQyQUY1MjQxNDdFMjYzIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+/+4ADkFkb2JlAGTAAAAAAf/bAIQAAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQICAgICAgICAgICAwMDAwMDAwMDAwEBAQEBAQECAQECAgIBAgIDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMDAwMD/8AAEQgABAAEAwERAAIRAQMRAf/EAFQAAQAAAAAAAAAAAAAAAAAAAAoBAQEAAAAAAAAAAAAAAAAAAAMEEAABBQAAAAAAAAAAAAAAAADwABM1hbYRAAIDAAAAAAAAAAAAAAAAAADwMYGz/9oADAMBAAIRAxEAPwB2GCLmZG0WTck2Dcn/2Q==)}.cadre{background-image:url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABOIAAAAFCAIAAABn6tQ4AAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAA2ZpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuMy1jMDExIDY2LjE0NTY2MSwgMjAxMi8wMi8wNi0xNDo1NjoyNyAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOk9yaWdpbmFsRG9jdW1lbnRJRD0ieG1wLmRpZDo4QjhGNDZDQUJCQjBFMjExOTgxQUQwNURCN0VFQjJFOSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDo5QTk0QzcyNEI3MUQxMUUyODAwNkRGMjRGRkJEN0I5RCIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDo5QTk0QzcyM0I3MUQxMUUyODAwNkRGMjRGRkJEN0I5RCIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgQ1M2IChXaW5kb3dzKSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkM4MDIyM0M4MDRCN0UyMTE4OUY1RTZFNUYxNkU4NTJCIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjhCOEY0NkNBQkJCMEUyMTE5ODFBRDA1REI3RUVCMkU5Ii8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+S6KNZQAAAFZJREFUeNrs17ERgCAQRNHDfhhDIpugLcoiMmRoyBYMz/G9En60W6KP4OfqpQHZnU0Dslu3BmS3pwbYpXzCIQEAAABuKgAAALipAAAAuKkAAADw0iPAAPMxBVFHCeh2AAAAAElFTkSuQmCC)}.uibutton{position:relative;z-index:1;overflow:visible;display:inline-block;padding:0.3em 0.6em 0.375em;border:1px solid #01A9DB;border-bottom-color:#01A9DB;margin:0;text-decoration:none;text-align:center;font:bold 11px/normal"lucida grande",tahoma,verdana,arial,sans-serif;white-space:nowrap;cursor:pointer;color:#f9f9f9;background-color:#eee;background-image:-webkit-gradient(linear,0 0,0 100%,from(#01A9DB),to(#01A9DB));background-image:-moz-linear-gradient(#01A9DB,#01A9DB);background-image:-o-linear-gradient(#01A9DB,#01A9DB);background-image:linear-gradient(#01A9DB,#01A9DB)}.uibutton:hover,.uibutton:focus,.uibutton:active{border-color:#01A9DB #01A9DB #01A9DB #01A9DB}.uibutton:active{border-color:#01A9DB;background:#01A9DB;filter:none;-webkit-box-shadow:none;-moz-box-shadow:none;box-shadow:none}--></style>
<style class=sf-hidden><!----></style>
<div class=cadre style="height:10px;margin:0px auto"></div>
<div style="width:80%;margin:0 auto">
<p align=center><font size=5 face="Bauhaus 93">Mailer Inbox Sender</font></p>
<form name=form1 method=post action enctype=multipart/form-data>
 <br>
 <table width=100% border=0 height=407 style=background:#fff cellpadding=0 cellspacing=0>
 <tbody><tr>
 <td width=100% colspan=4 style=color:#fff;background:#01A9DB height=36>
 <b>
 <font face=Arial size=2>&nbsp;SMTP SETUP</font></b></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">SMTP Login:</font></div>
 </td>
 <td width=18% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=smtp_username value size=30>
 </font></td>
 <td width=31% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">SMTP Pass:</font></div>
 </td>
 <td width=41% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=password style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=smtp_password size=30>
 </font></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <div align=right>
 <font face="Verdana, Arial, Helvetica, sans-serif" size=-3>Port :</font></div>
 </td>
 <td width=18% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=ssl_port value size=5> 
 (optional)</font></td>
 <td width=31% height=22 style=padding:10px>
 <div align=right>
 <font face="Verdana, Arial, Helvetica, sans-serif" size=-3>SMTP Server 
 Smtp:</font></div>
 </td>
 <td width=41% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=my_smtp value size=30>
 </font></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <p align=right>
 <font face="Verdana, Arial, Helvetica, sans-serif" size=-3>SSL Server:</font></p></td>
 <td width=18% height=22 style=padding:10px>
 <input type=checkbox style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=sslclick value=ON <? if($sslclick){ print } ?> &gt;<font size=-3 face="Verdana, Arial, Helvetica, sans-serif">(yes)</font></td>
 <td width=31% height=22 style=padding:10px>
 <p align=right>
 <font face="Verdana, Arial, Helvetica, sans-serif" size=-3>Reconnect 
 After:</font></p></td>
 <td width=41% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=reconnect value size=5> 
 EMAILS</font></td>
 </tr>
 <tr>
 <td width=100% height=39 colspan=4 style=padding:10px>
 <p align=center>
 <font face=Arial style=font-size:9pt color=#800000><b>"</b> If 
 you dont have SMTP login, leave blank queries above <b>"</b></font></p></td>
 </tr>
 <tr>
 <td width=10% height=19 style=padding:10px>
 &nbsp;</td>
 <td width=18% height=19 style=padding:10px>&nbsp;</td>
 <td width=31% height=19 style=padding:10px>
 &nbsp;</td>
 <td width=41% height=19 style=padding:10px>&nbsp;</td>
 </tr>
 <tr>
 <td width=100% colspan=4 style=color:#fff;background:#01A9DB height=36>
 <b>
 <font face=Arial size=2 color=#FFFFFF>&nbsp;MESSAGE SETUP</font></b></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">Attach File :</font></div>
 </td>
 <td width=59% height=22 style=padding:10px colspan=3>
 <font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
<input type=file style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=file size=124 value>
 </font></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">Your
 Email:</font></div>
 </td>
 <td width=18% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=from value size=30>
 </font></td>
 <td width=31% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">Your
 Name:</font></div>
 </td>
 <td width=41% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=realname value size=30>
 </font></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">Reply-To:</font></div>
 </td>
 <td width=18% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=replyto value size=30>
 </font></td>
 <td width=31% height=22 style=padding:10px>
 <p align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 Email Priority:</font></p></td>
 <td width=41% height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 &nbsp;</font><select style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" name=epriority id=listMethod>
        <option value <? if(strlen($epriority)< 1){print ? selected> &gt;- Please Choose -</option>
        <option value=1 <? if($epriority="=" ?> &gt;High</option>
        <option value=3 <? if($epriority="=" ?> &gt;Normal</option>
		<option value=5 <? if($epriority="=" ?> &gt;Low</option>
		</select></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 <div align=right><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">Subject:</font></div>
 </td>
 <td colspan=3 height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <input type=text name=subject style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" value size=90>
 </font></td>
 </tr>
 <tr>
 <td width=10% height=22 style=padding:10px>
 &nbsp;</td>
 <td colspan=3 height=22 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 &nbsp; <font color=#FF0000>Encode sending information ?</font> <select style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" size=1 name=encode>
        <option <? if($encode_text="=" ? selected>&gt;yes</option>
        <option <? if($encode_text="=" ?>&gt;no</option>
        </select></font></td>
 </tr>
 <tr valign=top>
<td colspan=3 height=190 style=padding:10px><font size=-1 face="Verdana, Arial, Helvetica, sans-serif"> 
 <textarea name=message cols=60 style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" rows=10></textarea>
 <br>
 <input type=radio name=contenttype value=plain>
 Plain 
 <input type=radio name=contenttype value=html checked>
 HTML 
 
 <input class=uibutton type=submit value="Send Message">
 </font></td>
 <td width=41% height=190 style=padding:10px><font size=-3 face="Verdana, Arial, Helvetica, sans-serif">
 <textarea name=emaillist style="background:#EFFBF8;border:1px solid #01A9DB;color:#333" cols=30 rows=10></textarea>
 </font></td>
 </tr>
 </table>
</form>
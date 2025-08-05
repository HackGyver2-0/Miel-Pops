<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8><title>Админка</title><style>body{margin:0px;font-family:Verdana;font-size:10px}input{margin:0px;font-family:Verdana;font-size:10px;border:1px solid #1E77D3;font-weight:normal}td{margin:0px;font-family:Verdana;font-size:10px;padding:1px}a:link,a:visited{color:#1E77D3;text-decoration:none;font-weight:normal}a:hover,a:active{color:#1E77D3;text-decoration:underline;font-weight:normal}.top{background:#1E77D3;height:18px;font-size:14px;color:#E5EEF9;font-weight:bold;border-bottom:1px solid #999999;padding:0px}.op{background:#FFFFFF;width:100%;height:100%;padding:10px}.mnu{padding:5px 0px 5px 0px;border-right:1px solid #999999;background-color:#E5EEF9}.mnuh{margin:0px 0px 5px 5px;font-size:10px;font-weight:bold}.mnua:link,.mnua:visited{border:1px solid #E5EEF9;display:block;color:#000000;padding:2px 2px 2px 15px;margin:0px 2px 0px 2px;font-weight:normal;width:150px;text-decoration:none}.mnua:hover,mnua:active{border:1px solid #CCCCCC;background-color:#F1F1F1;text-decoration:none;color:#000000}.mnua2:hover,mnua2:active{border:0px solid #CCCCCC;background-color:#F1F1F1;text-decoration:none;color:#000000}.mnul{border-top:1px solid #999999;margin:2px 0px 2px 0px}.mnui{color:#000000;padding:2px 2px 2px 15px;margin:0px 2px 0px 2px;font-weight:normal;width:150px}.tbl1{border:solid 1px #1E77D3;background:#F1F1F1;margin:0px;padding:1px}.td1{background:#1E77D3;color:#E5EEF9;font-weight:bold;padding:1px;margin:0px}.tdx1{background:#FFFFFF;padding:1px;margin:0px}</style><meta name=referrer content=no-referrer><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"><body><table width=100% border=0 cellpadding=0 cellspacing=0 height=100%><tbody><tr><td class=top colspan=2>&nbsp;Админка<tr><td class=mnu valign=top><div class=mnuh>Информация:</div><div class=mnui>
Дата: <?php echo date('j M Y'); ?><br>Время: <?php echo date('H:i:s'); ?><br></div><div class=mnul></div>
<a class=mnua href=admin.php> Список стран и дропов</a><a class=mnua href=transfers.php> Список переводов</a><a class=mnua href=options.php> → Настройки</a></td>
 <td class=op valign=top align=center>
 <div align=center>
<br>
<form method=post action=options.php name=add_new_country>
<table class=tbl1>
<tbody>
<tr>
<td class=td1 colspan=14>Изменение настроек</td>
</tr>
<tr class=td1><td>Условие<td>K1<td>K2<td>Сумма<tr class=tdx1><td>MIN &lt; Баланс &lt; MAX<td><input type=text name=per1 value=1 style=width:100%><td><input type=text name=per2 value=1 style=width:100%><td>Sum = Bal*(1-rand(K1,K2)/100)<tr class=tdx1><td>MAX &lt; Баланс<td><input type=text name=per3 value=1 style=width:100%><td><input type=text name=per4 value=1 style=width:100%><td>MIN{MAX_SUM;Bal*(1-rand(K1,K2)/100)}</tr>
<tr class=tdx1><td><a href=admin.php class=mnua2>Отмена</a></td>
<td colspan=3><input name=add_country type=submit value=Изменить></td>
</tr>
</table>
</form>
<br>
<form method=post action=options.php name=add_new_country>
<table class=tbl1>
<tbody>
<tr>
<td class=td1 colspan=14>Блокирование доступа на акк</td>
</tr>
<tr class=td1><td>Login<td>Act</tr>
<tr class=tdx1><td><input type=text name=login_blocked value></td>
<td colspan=3><input name=add_block type=submit value=Добавить></td>
</tr>
</table>
</form>
</div></table>
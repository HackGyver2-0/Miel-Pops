<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>404</title>
<style>body{font-family:Arial,sans-serif;margin:0;padding:20px}.container{max-width:800px;margin:20px auto;padding:20px;border:1px solid #ccc;border-radius:5px;box-shadow:0 0 10px rgba(0,0,0,0.1);background-color:#fff;position:relative}h1{text-align:center}table{width:100%;border-collapse:collapse}table,th,td{border:1px solid black}th,td{padding:5px}tr:hover{background-color:#f9f9f9}.breadcrumb{margin-top:10px}.breadcrumb a{color:blue;text-decoration:none}.breadcrumb a:hover{text-decoration:underline}.upload-cmd-container{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px;margin-top:1px}.upload-form,.cmd-form{width:50%}@media (max-width:600px){}.empty-button{background:none;border:none;color:transparent;cursor:pointer;padding:0;outline:none}.button{display:inline-block;padding:5px 9px;background-color:#4CAF50;color:white;text-decoration:none;border-radius:4px;margin-right:5px}.summon-button{display:inline-block;padding:6px 10px;background-color:red;color:white;text-decoration:none;border-radius:2px;margin-right:3px}.sidebar{position:fixed;top:0;margin:20px auto;padding:20px;right:-400px;width:300px;height:300%;background-color:#f2f2f2;box-shadow:0 0 10px rgba(0,0,0,0.1);transition:right 0.3s ease-in-out}.sidebar-content{padding:20px}.sidebar-close{text-align:right;margin-bottom:20px}.sidebar-close button{padding:5px 10px;border:none;background-color:#ccc;color:#fff;cursor:pointer}.sidebar h2{margin-top:0}.info-list{list-style:none;padding:0}.info-list li{margin-bottom:10px}.info-list li:last-child{margin-bottom:0}.sidebar .info-container{margin-bottom:20px}.menu-icon{position:absolute;top:20px;right:20px;width:30px;height:30px;background-color:#ccc;border-radius:50%;cursor:pointer;display:flex;justify-content:center;align-items:center}.menu-icon::before,.menu-icon::after{content:"";position:absolute;width:20px;height:2px;background-color:#fff;transition:transform 0.3s ease-in-out}.menu-icon::before{transform:translateY(-6px)}.menu-icon::after{transform:translateY(6px)}.dropdown{position:relative;display:inline-block}.dropbtn{background-color:#4CAF50;color:white;padding:10px;font-size:16px;border:none;cursor:pointer}.dropdown:hover .dropbtn{background-color:#3e8e41}</style>
<meta name=referrer content=no-referrer><link rel="shortcut icon" href="data:image/x-icon;base64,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"><style>.sf-hidden{display:none!important}</style><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body>
 <div class=container>
 <h1>[FILES MANAGEMENT]</h1>
 <div class=menu-icon></div>
 <hr>
 <div class=button-container>
 <form method=get style=display:inline-block>
 <input type=submit name=Summon value=Adminer class=summon-button>
 </form>
 <button type=button class=summon-button>Mail Test</button>
 </div>
 
 
 
 <hr>
 <div class=upload-cmd-container>
 <div class=upload-form>
 <h2>Upload:</h2>
 <form method=get enctype=multipart/form-data>
 <input type=file name=file value>
 <button class=button type=submit name=upload>Upload</button>
 </form>
 </div>
 <div class=cmd-form>
 <h2>Command:</h2>
 <form method=get>
 apache@<?php echo FAKE_SITE_IP; ?>: ~ $<input type=text size=30 height=10 name=cmd value>
 <input type=submit class=empty-button value>
 </form>
 </div>
 </div>
 
 
 <hr>
 <h2>Filemanager</h2> <div class=breadcrumb>
 DIR : <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=/">/</a>
 <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites">sites</a>/
 <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>"><?php echo FAKE_SITE_URL; ?></a>/
 <a href=#>www</a>/
 </div>
 <table>
 <tbody><tr>
 <th>Name</th>
 <th>Type</th>
 <th>Size</th>
 <th>Permission</th>
 <th>Actions</th>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FClasses">Classes</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FT_platform2.0">T_platform2.0</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fadmin">admin</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fassets">assets</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fbuilder">builder</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fclient">client</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcustom_<?php echo FAKE_SITE_URL; ?>">custom_<?php echo FAKE_SITE_URL; ?></a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0755</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcustom_premiumvip-spot.com">custom_premiumvip-spot.com</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0755</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fxylitol">xylitol</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fequities">equities</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fipcs">ipcs</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Flanguage">language</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:green>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmodules">modules</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fpayment">payment</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsupport">support</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftemplates">templates</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fuploads">uploads</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:green>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fvendor">vendor</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0755</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fworkers">workers</a></td>
 
 <td>Folder</td>
 <td></td>
 <td>
 <span style=color:red>0755</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2F.htaccess">.htaccess</a></td>
 
 <td>File</td>
 <td>5.44 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2F404.php">404.php</a></td>
 
 <td>File</td>
 <td>3.51 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FCoinmarketcapProAPI.php">CoinmarketcapProAPI.php</a></td>
 
 <td>File</td>
 <td>18.43 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FCoinmarketcapProAPI2.php">CoinmarketcapProAPI2.php</a></td>
 
 <td>File</td>
 <td>21.71 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FCoinmarketcapSecuredAPI.php">CoinmarketcapSecuredAPI.php</a></td>
 
 <td>File</td>
 <td>10.76 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fachats.php">achats.php</a></td>
 
 <td>File</td>
 <td>70.15 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fachats_fp.php">achats_fp.php</a></td>
 
 <td>File</td>
 <td>86.69 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fadd_to_fond.php">add_to_fond.php</a></td>
 
 <td>File</td>
 <td>98.23 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fajax.php">ajax.php</a></td>
 
 <td>File</td>
 <td>1.01 MB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fanimation.php">animation.php</a></td>
 
 <td>File</td>
 <td>3.49 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi.php">api.php</a></td>
 
 <td>File</td>
 <td>22.2 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FapiMarketing.php">apiMarketing.php</a></td>
 
 <td>File</td>
 <td>46.15 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapi_voip.php">api_voip.php</a></td>
 
 <td>File</td>
 <td>30.21 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fapp.php">app.php</a></td>
 
 <td>File</td>
 <td>18.35 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Farchiver.php">archiver.php</a></td>
 
 <td>File</td>
 <td>87.2 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fautopilot_stream.php">autopilot_stream.php</a></td>
 
 <td>File</td>
 <td>14.22 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fblockchain.php">blockchain.php</a></td>
 
 <td>File</td>
 <td>10.46 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcalendar.php">calendar.php</a></td>
 
 <td>File</td>
 <td>46.3 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcalendar_copy.php">calendar_copy.php</a></td>
 
 <td>File</td>
 <td>29.54 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcalendar_ren.php">calendar_ren.php</a></td>
 
 <td>File</td>
 <td>41.76 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcash_version.php">cash_version.php</a></td>
 
 <td>File</td>
 <td>1.51 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcheck_if_certeficates_are_updated_FILE_cert.php">check_if_certeficates_are_updated_FILE_cert.php</a></td>
 
 <td>File</td>
 <td>4.21 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fclient-contract-list.php">client-contract-list.php</a></td>
 
 <td>File</td>
 <td>34.7 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fclients_export_history.php">clients_export_history.php</a></td>
 
 <td>File</td>
 <td>20.67 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcomposer.json">composer.json</a></td>
 
 <td>File</td>
 <td>66 B</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcomposer.lock">composer.lock</a></td>
 
 <td>File</td>
 <td>2.36 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconfig.php">config.php</a></td>
 
 <td>File</td>
 <td>799.9 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconfig_definitions.php">config_definitions.php</a></td>
 
 <td>File</td>
 <td>172.96 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconfig_general_values.php">config_general_values.php</a></td>
 
 <td>File</td>
 <td>24.3 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconfig_initial_values.php">config_initial_values.php</a></td>
 
 <td>File</td>
 <td>16.75 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconnection_ruche_miel.php">connection_ruche_miel.php</a></td>
 
 <td>File</td>
 <td>18.79 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconnection_miizix.php">connection_miizix.php</a></td>
 
 <td>File</td>
 <td>18.71 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconnection_yoloxx.php">connection_yoloxx.php</a></td>
 
 <td>File</td>
 <td>18.71 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconnection_<?php echo FAKE_SITE_URL; ?>.php">connection_<?php echo FAKE_SITE_URL; ?>.php</a></td>
 
 <td>File</td>
 <td>17.12 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fconnection_m7cryptic.php">connection_m7cryptic.php</a></td>
 
 <td>File</td>
 <td>17.11 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract-editor.php">contract-editor.php</a></td>
 
 <td>File</td>
 <td>112.19 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract-list.php">contract-list.php</a></td>
 
 <td>File</td>
 <td>96.78 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract-template.php">contract-template.php</a></td>
 
 <td>File</td>
 <td>86.81 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract-templates.php">contract-templates.php</a></td>
 
 <td>File</td>
 <td>84.06 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract_1.php">contract_1.php</a></td>
 
 <td>File</td>
 <td>61.43 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcontract_d.php">contract_d.php</a></td>
 
 <td>File</td>
 <td>44.34 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcopy_languages.php">copy_languages.php</a></td>
 
 <td>File</td>
 <td>10.9 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcron.php">cron.php</a></td>
 
 <td>File</td>
 <td>128.48 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file.php">cryptopack_upload_file.php</a></td>
 
 <td>File</td>
 <td>21.7 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file2.php">cryptopack_upload_file2.php</a></td>
 
 <td>File</td>
 <td>21.74 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file3.php">cryptopack_upload_file3.php</a></td>
 
 <td>File</td>
 <td>21.88 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file4.php">cryptopack_upload_file4.php</a></td>
 
 <td>File</td>
 <td>21.84 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file5.php">cryptopack_upload_file5.php</a></td>
 
 <td>File</td>
 <td>21.85 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopack_upload_file6.php">cryptopack_upload_file6.php</a></td>
 
 <td>File</td>
 <td>21.92 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopacks-canceled.php">cryptopacks-canceled.php</a></td>
 
 <td>File</td>
 <td>116.87 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopacks-customized.php">cryptopacks-customized.php</a></td>
 
 <td>File</td>
 <td>42.12 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcryptopacks.php">cryptopacks.php</a></td>
 
 <td>File</td>
 <td>116.86 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fcss_editor.php">css_editor.php</a></td>
 
 <td>File</td>
 <td>28.57 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fempty.php">empty.php</a></td>
 
 <td>File</td>
 <td>10.78 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ffavicon.ico">favicon.ico</a></td>
 
 <td>File</td>
 <td>3.09 KB</td>
 <td>
 <span style=color:red>0644</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ffoot.php">foot.php</a></td>
 
 <td>File</td>
 <td>4.01 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ffooter.php">footer.php</a></td>
 
 <td>File</td>
 <td>17.14 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fforgot-password.php">forgot-password.php</a></td>
 
 <td>File</td>
 <td>28.96 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2FgetChartData.php">getChartData.php</a></td>
 
 <td>File</td>
 <td>23.72 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fgetthumb.php">getthumb.php</a></td>
 
 <td>File</td>
 <td>30.99 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fheader.php">header.php</a></td>
 
 <td>File</td>
 <td>47.69 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fheader_dark.php">header_dark.php</a></td>
 
 <td>File</td>
 <td>43.05 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fheader_trading.php">header_trading.php</a></td>
 
 <td>File</td>
 <td>44.82 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex.php">index.php</a></td>
 
 <td>File</td>
 <td>12.26 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex2.php">index2.php</a></td>
 
 <td>File</td>
 <td>12.3 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex_admin.php">index_admin.php</a></td>
 
 <td>File</td>
 <td>125.41 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex_admin2.php">index_admin2.php</a></td>
 
 <td>File</td>
 <td>75.9 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex_admin3.php">index_admin3.php</a></td>
 
 <td>File</td>
 <td>71.16 KB</td>
 <td>
 <span style=color:red>0644</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex_admin_copy.php">index_admin_copy.php</a></td>
 
 <td>File</td>
 <td>69.32 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Findex_client.php">index_client.php</a></td>
 
 <td>File</td>
 <td>1.58 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finner_links.php">inner_links.php</a></td>
 
 <td>File</td>
 <td>22.95 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finvest-project-details-pdf.php">invest-project-details-pdf.php</a></td>
 
 <td>File</td>
 <td>31.19 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finvest-project-details.php">invest-project-details.php</a></td>
 
 <td>File</td>
 <td>95.83 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finvest-project-investments-monitor.php">invest-project-investments-monitor.php</a></td>
 
 <td>File</td>
 <td>73.92 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finvest-project-investments.php">invest-project-investments.php</a></td>
 
 <td>File</td>
 <td>74.53 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Finvest-projects.php">invest-projects.php</a></td>
 
 <td>File</td>
 <td>128.73 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fleads-new.php">leads-new.php</a></td>
 
 <td>File</td>
 <td>42.05 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fleads.php">leads.php</a></td>
 
 <td>File</td>
 <td>190.48 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Flogin-new.php">login-new.php</a></td>
 
 <td>File</td>
 <td>12.6 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Flogin-old.php">login-old.php</a></td>
 
 <td>File</td>
 <td>26.04 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Flogin.html">login.html</a></td>
 
 <td>File</td>
 <td>328.09 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Flogin.php">login.php</a></td>
 
 <td>File</td>
 <td>15.25 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fm_template.php">m_template.php</a></td>
 
 <td>File</td>
 <td>7.19 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmail.php">mail.php</a></td>
 
 <td>File</td>
 <td>2.79 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmultistock-interests-monitor.php">multistock-interests-monitor.php</a></td>
 
 <td>File</td>
 <td>53.31 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmultistock-investments-copy.php">multistock-investments-copy.php</a></td>
 
 <td>File</td>
 <td>81.75 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmultistock-investments-monitor.php">multistock-investments-monitor.php</a></td>
 
 <td>File</td>
 <td>72.48 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fmultistock-investments.php">multistock-investments.php</a></td>
 
 <td>File</td>
 <td>94.2 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Forders-invest.php">orders-invest.php</a></td>
 
 <td>File</td>
 <td>71.74 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Forders-ipcs.php">orders-ipcs.php</a></td>
 
 <td>File</td>
 <td>73.44 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Forders-multistocks.php">orders-multistocks.php</a></td>
 
 <td>File</td>
 <td>87.91 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Forders_v2.php">orders_v2.php</a></td>
 
 <td>File</td>
 <td>68.5 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fpincode.php">pincode.php</a></td>
 
 <td>File</td>
 <td>32.34 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fplans-turbo.php">plans-turbo.php</a></td>
 
 <td>File</td>
 <td>106.16 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fplans.php">plans.php</a></td>
 
 <td>File</td>
 <td>105 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fplans_upload_file.php">plans_upload_file.php</a></td>
 
 <td>File</td>
 <td>16.01 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fplatform-statistics-handler.php">platform-statistics-handler.php</a></td>
 
 <td>File</td>
 <td>9.03 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fplatform-statistics.php">platform-statistics.php</a></td>
 
 <td>File</td>
 <td>26.82 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fpositions-trading.php">positions-trading.php</a></td>
 
 <td>File</td>
 <td>156.25 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fpositions-trading2.php">positions-trading2.php</a></td>
 
 <td>File</td>
 <td>110.32 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fproducts_fp.php">products_fp.php</a></td>
 
 <td>File</td>
 <td>93.67 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fproducts_v2.php">products_v2.php</a></td>
 
 <td>File</td>
 <td>99.43 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fprojects.php">projects.php</a></td>
 
 <td>File</td>
 <td>109.79 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fprospect.php">prospect.php</a></td>
 
 <td>File</td>
 <td>251.64 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fprospect_ppponline.php">prospect_ppponline.php</a></td>
 
 <td>File</td>
 <td>19.98 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Frate.php">rate.php</a></td>
 
 <td>File</td>
 <td>11.6 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Freal-estate-project-details-pdf.php">real-estate-project-details-pdf.php</a></td>
 
 <td>File</td>
 <td>31.15 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Freal-estate-project-details.php">real-estate-project-details.php</a></td>
 
 <td>File</td>
 <td>92.24 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Freal-estate-projects.php">real-estate-projects.php</a></td>
 
 <td>File</td>
 <td>124.23 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fregistration-old.php">registration-old.php</a></td>
 
 <td>File</td>
 <td>25.94 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fregistration.php">registration.php</a></td>
 
 <td>File</td>
 <td>16.46 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fren_artisans.php">ren_artisans.php</a></td>
 
 <td>File</td>
 <td>33.58 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fren_calendar.php">ren_calendar.php</a></td>
 
 <td>File</td>
 <td>45.17 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fren_technics.php">ren_technics.php</a></td>
 
 <td>File</td>
 <td>106.63 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fren_technics22.php">ren_technics22.php</a></td>
 
 <td>File</td>
 <td>42.76 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Frestricted-access.php">restricted-access.php</a></td>
 
 <td>File</td>
 <td>12.26 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Frobots.txt">robots.txt</a></td>
 
 <td>File</td>
 <td>830 B</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fscpi-investments-monitor.php">scpi-investments-monitor.php</a></td>
 
 <td>File</td>
 <td>73.54 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fscpi-investments.php">scpi-investments.php</a></td>
 
 <td>File</td>
 <td>70.99 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsendmail.php">sendmail.php</a></td>
 
 <td>File</td>
 <td>135.41 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_access.php">settings_access.php</a></td>
 
 <td>File</td>
 <td>91.18 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_admin.php">settings_admin.php</a></td>
 
 <td>File</td>
 <td>103.08 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_autopilot_leads.php">settings_autopilot_leads.php</a></td>
 
 <td>File</td>
 <td>54.93 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_bank_info.php">settings_bank_info.php</a></td>
 
 <td>File</td>
 <td>9.34 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_banners_editor.php">settings_banners_editor.php</a></td>
 
 <td>File</td>
 <td>156.41 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_blocks_editor.php">settings_blocks_editor.php</a></td>
 
 <td>File</td>
 <td>85.75 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_categories_invest.php">settings_categories_invest.php</a></td>
 
 <td>File</td>
 <td>34.27 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_categories_scpi.php">settings_categories_scpi.php</a></td>
 
 <td>File</td>
 <td>33.28 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_client_popups.php">settings_client_popups.php</a></td>
 
 <td>File</td>
 <td>92.42 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_conditions_editor.php">settings_conditions_editor.php</a></td>
 
 <td>File</td>
 <td>38.14 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_contract.php">settings_contract.php</a></td>
 
 <td>File</td>
 <td>14.3 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_display.php">settings_display.php</a></td>
 
 <td>File</td>
 <td>350.74 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_display_turbo.php">settings_display_turbo.php</a></td>
 
 <td>File</td>
 <td>38.63 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_formation.php">settings_formation.php</a></td>
 
 <td>File</td>
 <td>39.24 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_funds.php">settings_funds.php</a></td>
 
 <td>File</td>
 <td>61.03 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_common_js.php">settings_inc_common_js.php</a></td>
 
 <td>File</td>
 <td>8.2 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_display_tabs.php">settings_inc_display_tabs.php</a></td>
 
 <td>File</td>
 <td>74.02 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_header.php">settings_inc_header.php</a></td>
 
 <td>File</td>
 <td>9.32 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_htmlhead.php">settings_inc_htmlhead.php</a></td>
 
 <td>File</td>
 <td>7.31 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_leads_tabs.php">settings_inc_leads_tabs.php</a></td>
 
 <td>File</td>
 <td>9.35 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_topmenu.php">settings_inc_topmenu.php</a></td>
 
 <td>File</td>
 <td>28.24 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_inc_topmenu_v2.php">settings_inc_topmenu_v2.php</a></td>
 
 <td>File</td>
 <td>66.24 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_menu.php">settings_menu.php</a></td>
 
 <td>File</td>
 <td>99.58 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_nft_arts_collections_blocks_editor.php">settings_nft_arts_collections_blocks_editor.php</a></td>
 
 <td>File</td>
 <td>49.87 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_nft_arts_interested_blocks_editor.php">settings_nft_arts_interested_blocks_editor.php</a></td>
 
 <td>File</td>
 <td>41.23 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_nft_arts_news_blocks_editor.php">settings_nft_arts_news_blocks_editor.php</a></td>
 
 <td>File</td>
 <td>41.1 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_nft_arts_sellings_blocks_editor.php">settings_nft_arts_sellings_blocks_editor.php</a></td>
 
 <td>File</td>
 <td>41.25 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_payment_page_url.php">settings_payment_page_url.php</a></td>
 
 <td>File</td>
 <td>8.49 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_preconfiguration.php">settings_preconfiguration.php</a></td>
 
 <td>File</td>
 <td>21.14 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_promotion_editor.php">settings_promotion_editor.php</a></td>
 
 <td>File</td>
 <td>41.87 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_restrict_access.php">settings_restrict_access.php</a></td>
 
 <td>File</td>
 <td>20.52 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_siteparameters.php">settings_siteparameters.php</a></td>
 
 <td>File</td>
 <td>35.93 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_siteparameters_before.php">settings_siteparameters_before.php</a></td>
 
 <td>File</td>
 <td>42.82 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_special_features.php">settings_special_features.php</a></td>
 
 <td>File</td>
 <td>20.18 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_testimonials_editor.php">settings_testimonials_editor.php</a></td>
 
 <td>File</td>
 <td>33.6 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_tg.php">settings_tg.php</a></td>
 
 <td>File</td>
 <td>26.42 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_trading.php">settings_trading.php</a></td>
 
 <td>File</td>
 <td>463.4 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_userpopup.php">settings_userpopup.php</a></td>
 
 <td>File</td>
 <td>65.67 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsettings_wallet_adresses.php">settings_wallet_adresses.php</a></td>
 
 <td>File</td>
 <td>68.79 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsidebar_left.php">sidebar_left.php</a></td>
 
 <td>File</td>
 <td>325.04 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsidebar_left_new.php">sidebar_left_new.php</a></td>
 
 <td>File</td>
 <td>151.6 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fsidebar_left_v2.php">sidebar_left_v2.php</a></td>
 
 <td>File</td>
 <td>121.46 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fstart.php">start.php</a></td>
 
 <td>File</td>
 <td>5.66 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fstatistics.php">statistics.php</a></td>
 
 <td>File</td>
 <td>232.67 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fstudy_clients.php">study_clients.php</a></td>
 
 <td>File</td>
 <td>36.94 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftrading.php">trading.php</a></td>
 
 <td>File</td>
 <td>34.74 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftrading_commissions.php">trading_commissions.php</a></td>
 
 <td>File</td>
 <td>37.42 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftrading_settings.php">trading_settings.php</a></td>
 
 <td>File</td>
 <td>776.24 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftransactions.php">transactions.php</a></td>
 
 <td>File</td>
 <td>120.81 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftransactions_pro.php">transactions_pro.php</a></td>
 
 <td>File</td>
 <td>118.27 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftransactions_v2.php">transactions_v2.php</a></td>
 
 <td>File</td>
 <td>118.92 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Ftranslation.php">translation.php</a></td>
 
 <td>File</td>
 <td>54.68 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fturbo-trading.php">turbo-trading.php</a></td>
 
 <td>File</td>
 <td>215.12 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fui.php">ui.php</a></td>
 
 <td>File</td>
 <td>38.45 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fusers-categories.php">users-categories.php</a></td>
 
 <td>File</td>
 <td>16.7 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fusers-questions.php">users-questions.php</a></td>
 
 <td>File</td>
 <td>14.9 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fusers-status.php">users-status.php</a></td>
 
 <td>File</td>
 <td>18.34 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fusers_popup.php">users_popup.php</a></td>
 
 <td>File</td>
 <td>640.5 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Futilisateurs.php">utilisateurs.php</a></td>
 
 <td>File</td>
 <td>119.3 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_add.php">v2_inc_topmenu_add.php</a></td>
 
 <td>File</td>
 <td>18.7 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_orders.php">v2_inc_topmenu_orders.php</a></td>
 
 <td>File</td>
 <td>22.32 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_payment.php">v2_inc_topmenu_payment.php</a></td>
 
 <td>File</td>
 <td>15.56 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_plans.php">v2_inc_topmenu_plans.php</a></td>
 
 <td>File</td>
 <td>15.27 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_product.php">v2_inc_topmenu_product.php</a></td>
 
 <td>File</td>
 <td>17.95 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fv2_inc_topmenu_transaction.php">v2_inc_topmenu_transaction.php</a></td>
 
 <td>File</td>
 <td>8.25 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fvalues.php">values.php</a></td>
 
 <td>File</td>
 <td>32.06 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fvoip-alpha-1.php">voip-alpha-1.php</a></td>
 
 <td>File</td>
 <td>13.19 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fvoip_install.php">voip_install.php</a></td>
 
 <td>File</td>
 <td>2.52 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fwhat_to_show_on_platform.php">what_to_show_on_platform.php</a></td>
 
 <td>File</td>
 <td>109.58 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fwithdrawal.php">withdrawal.php</a></td>
 
 <td>File</td>
 <td>83.39 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 <tr>
 <td><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?dir=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww&amp;read=%2Fsites%2F<?php echo FAKE_SITE_URL; ?>%2Fwww%2Fwp-config.php">wp-config.php</a></td>
 
 <td>File</td>
 <td>8.58 KB</td>
 <td>
 <span style=color:red>0775</span>
 </td>
 <td>
 
 <div class=dropdown>
 <button class=dropbtn>Actions</button>
 <div class="dropdown-content sf-hidden">
 
 
 
 
 </div>
 </div>
 </td>
 </tr>
 </table>
 </div>
<div class=sidebar id=sidebar>
 <div class=sidebar-content>
 <div class=sidebar-close>
 <button>Close</button>
 </div>
 <div class=info-container>
 <h2>Server Info</h2>
 
 <ul class=info-list>
 <li>Hostname: srv00754666.ultasrv.net</li>
 <li>IP Address: <?php echo FAKE_SITE_IP; ?></li>
 <li>PHP Version: 8.3.8</li>
 <li>Server Software: Apache</li>
 <li>HDD Total Space: 49.99 GB</li>
 <li>HDD Free Space: 25.75 GB</li>
 <li>Total Domains in Server: 1</li>
 <li>System: <?php echo FAKE_SITE_UNAME; ?></li>
 </ul>
 </div>
 <div class=info-container>
 <h2>System Info</h2>
 <ul class=info-list>
 </ul></div></div></div>
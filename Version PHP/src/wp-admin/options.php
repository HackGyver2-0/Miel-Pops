<?php
require_once(__DIR__ . '/../MielPops_inc/config.php');
require_once(__DIR__ . '/../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>Settings ‹ Wordpress — WordPress</title>
<style>/*! This file is auto-generated */.dashicons,.dashicons-before:before{font-family:dashicons;display:inline-block;line-height:1;font-weight:400;font-style:normal;speak:never;text-decoration:inherit;text-transform:none;text-rendering:auto;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;width:20px;height:20px;font-size:20px;vertical-align:top;text-align:center;transition:color .1s ease-in}.dashicons-admin-appearance:before{content:""}.dashicons-admin-comments:before{content:""}.dashicons-admin-media:before{content:""}.dashicons-admin-page:before{content:""}.dashicons-admin-plugins:before{content:""}.dashicons-admin-post:before{content:""}.dashicons-admin-settings:before{content:""}.dashicons-admin-tools:before{content:""}.dashicons-admin-users:before{content:""}.dashicons-dashboard:before{content:""}/*! This file is auto-generated */html{--wp-admin--admin-bar--height:32px;scroll-padding-top:var(--wp-admin--admin-bar--height)}#wpadminbar *{height:auto;width:auto;margin:0;padding:0;position:static;text-shadow:none;text-transform:none;letter-spacing:normal;font-size:13px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;font-style:normal;line-height:2.46153846;border-radius:0;box-sizing:content-box;transition:none;-webkit-font-smoothing:subpixel-antialiased;-moz-osx-font-smoothing:auto}#wpadminbar a.ab-item,#wpadminbar>#wp-toolbar span.ab-label{color:#f0f0f1}#wpadminbar #wp-admin-bar-site-name a.ab-item{white-space:nowrap}#wpadminbar ul li:after,#wpadminbar ul li:before{content:normal}#wpadminbar a,#wpadminbar a img,#wpadminbar a img:hover,#wpadminbar a:hover{border:none;text-decoration:none;background:0 0;box-shadow:none}#wpadminbar a:active,#wpadminbar a:focus,#wpadminbar div{box-shadow:none}#wpadminbar a:focus{outline-offset:-1px}#wpadminbar{direction:ltr;color:#c3c4c7;font-size:13px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;line-height:2.46153846;height:32px;position:fixed;top:0;left:0;width:100%;min-width:600px;z-index:99999;background:#1d2327;outline:1px solid transparent}#wpadminbar .ab-sub-wrapper,#wpadminbar ul,#wpadminbar ul li{background:0 0;clear:none;list-style:none;margin:0;padding:0;position:relative;text-indent:0;z-index:99999}#wpadminbar ul#wp-admin-bar-root-default>li{margin-right:0}#wpadminbar .quicklinks ul{text-align:left}#wpadminbar li{float:left}#wpadminbar .quicklinks a{height:32px;display:block;padding:0 10px;margin:0}#wpadminbar .quicklinks>ul>li>a{padding:0 8px 0 7px}#wpadminbar .menupop .ab-sub-wrapper{margin:0;padding:0;box-shadow:0 3px 5px rgba(0,0,0,.2);background:#2c3338;display:none;position:absolute;float:none}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{min-width:100%}#wpadminbar .ab-top-secondary .menupop .ab-sub-wrapper{right:0;left:auto}#wpadminbar .ab-submenu{padding:6px 0}#wpadminbar .quicklinks .menupop ul li{float:none}#wpadminbar .quicklinks .menupop ul li .ab-item{line-height:2;height:26px;white-space:nowrap;min-width:140px}#wpadminbar .ab-top-menu>li.hover>.ab-item,#wpadminbar.nojq .quicklinks .ab-top-menu>li>.ab-item:focus,#wpadminbar:not(.mobile) .ab-top-menu>li:hover>.ab-item,#wpadminbar:not(.mobile) .ab-top-menu>li>.ab-item:focus{background:#2c3338;color:#72aee6}#wpadminbar:not(.mobile)>#wp-toolbar a:focus span.ab-label,#wpadminbar:not(.mobile)>#wp-toolbar li:hover span.ab-label,#wpadminbar>#wp-toolbar li.hover span.ab-label{color:#72aee6}#wpadminbar .ab-item:before,#wpadminbar>#wp-toolbar>#wp-admin-bar-root-default .ab-icon{position:relative;float:left;font:normal 20px/1 dashicons;speak:never;padding:4px 0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;background-image:none!important;margin-right:6px}#wpadminbar #adminbarsearch:before,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{color:#a7aaad;color:rgba(240,246,252,.6)}#wpadminbar #adminbarsearch:before,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{position:relative;transition:color .1s ease-in-out}#wpadminbar .ab-label{display:inline-block;height:32px}#wpadminbar .quicklinks .menupop ul li a{color:rgba(240,246,252,.7)}#wpadminbar .quicklinks .ab-sub-wrapper .menupop.hover>a,#wpadminbar .quicklinks .menupop ul li a:focus,#wpadminbar .quicklinks .menupop ul li a:focus strong,#wpadminbar .quicklinks .menupop ul li a:hover,#wpadminbar .quicklinks .menupop ul li a:hover strong,#wpadminbar .quicklinks .menupop.hover ul li a:focus,#wpadminbar .quicklinks .menupop.hover ul li a:hover,#wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:focus,#wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:hover,#wpadminbar li #adminbarsearch.adminbar-focused:before,#wpadminbar li .ab-item:focus .ab-icon:before,#wpadminbar li .ab-item:focus:before,#wpadminbar li a:focus .ab-icon:before,#wpadminbar li.hover .ab-icon:before,#wpadminbar li.hover .ab-item:before,#wpadminbar li:hover #adminbarsearch:before,#wpadminbar li:hover .ab-icon:before,#wpadminbar li:hover .ab-item:before,#wpadminbar.nojs .quicklinks .menupop:hover ul li a:focus,#wpadminbar.nojs .quicklinks .menupop:hover ul li a:hover{color:#72aee6}#wpadminbar .quicklinks .menupop ul.ab-sub-secondary{display:block;position:relative;right:auto;margin:0;box-shadow:none}#wpadminbar .quicklinks .menupop ul.ab-sub-secondary{background:#3c434a}#wpadminbar .quicklinks .menupop .ab-sub-secondary>li .ab-item:focus a,#wpadminbar .quicklinks .menupop .ab-sub-secondary>li>a:hover{color:#72aee6}#wpadminbar .ab-top-secondary{float:right}#wpadminbar ul li:last-child,#wpadminbar ul li:last-child .ab-item{box-shadow:none}#wp-admin-bar-my-account:not(.with-avatar)>.ab-item{display:inline-block}#wp-admin-bar-my-account>.ab-item:before{content:"";top:2px;float:right;margin-left:6px;margin-right:0}#wp-admin-bar-my-account.with-avatar>.ab-item:before{display:none;content:none}#wpadminbar #wp-admin-bar-user-actions>li{margin-right:16px}#wpadminbar #wp-admin-bar-user-actions.ab-submenu{padding:6px 0 12px}#wpadminbar #wp-admin-bar-my-account.with-avatar #wp-admin-bar-user-actions>li{margin-left:88px}#wpadminbar #wp-admin-bar-user-info{margin-top:6px;margin-bottom:15px;height:auto;background:0 0}#wp-admin-bar-user-info .avatar{position:absolute;left:-72px;top:4px;width:64px;height:64px}#wpadminbar #wp-admin-bar-user-info a{background:0 0;height:auto}#wpadminbar #wp-admin-bar-user-info span{background:0 0;padding:0;height:18px}#wpadminbar #wp-admin-bar-user-info .display-name{display:block}#wpadminbar #wp-admin-bar-my-account.with-avatar>a img{width:auto;height:16px;padding:0;border:1px solid #8c8f94;background:#f0f0f1;line-height:1.84615384;vertical-align:middle;margin:-4px 0 0 6px;float:none;display:inline}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon{width:15px;height:20px}#wpadminbar #wp-admin-bar-wp-logo>.ab-item{padding:0 7px}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{content:"";top:2px}#wpadminbar #wp-admin-bar-my-sites>.ab-item:before,#wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:"";top:2px}#wpadminbar #wp-admin-bar-site-editor>.ab-item:before{content:"";top:2px}#wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:""}.wp-admin #wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:""}#wpadminbar #wp-admin-bar-comments .ab-icon:before{content:"";top:3px}#wpadminbar #wp-admin-bar-comments .count-0{opacity:.5}#wpadminbar #wp-admin-bar-new-content .ab-icon:before{content:"";top:4px}#wpadminbar #wp-admin-bar-updates .ab-icon:before{content:"";top:2px}@media (prefers-reduced-motion:reduce){}#wpadminbar .screen-reader-text{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}@media screen and (max-width:782px){html{--wp-admin--admin-bar--height:46px}html #wpadminbar{height:46px;min-width:240px}#wpadminbar *{font-size:14px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;line-height:2.28571428}#wpadminbar .quicklinks>ul>li>a{padding:0;height:46px;line-height:3.28571428;width:auto}#wpadminbar .ab-icon{font:40px/1 dashicons!important;margin:0;width:52px;height:46px;text-align:center}#wpadminbar .ab-icon:before{text-align:center}#wpadminbar .ab-submenu{padding:0}#wpadminbar #wp-admin-bar-my-account a.ab-item,#wpadminbar #wp-admin-bar-site-name a.ab-item{text-overflow:clip}#wpadminbar .quicklinks .menupop ul li .ab-item{line-height:1.6}#wpadminbar .ab-label{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper .ab-item{font-size:16px;padding:8px 16px}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper a:empty{display:none}#wpadminbar #wp-admin-bar-wp-logo>.ab-item{padding:0}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon{width:52px;height:46px;text-align:center;vertical-align:top}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{font:28px/1 dashicons!important;top:-3px}#wpadminbar .ab-icon,#wpadminbar .ab-item:before{padding:0}#wpadminbar #wp-admin-bar-my-account>.ab-item,#wpadminbar #wp-admin-bar-site-editor>.ab-item,#wpadminbar #wp-admin-bar-site-name>.ab-item{text-indent:100%;white-space:nowrap;overflow:hidden;width:52px;padding:0;color:#a7aaad;position:relative}#wpadminbar .ab-item:before,#wpadminbar>#wp-toolbar>#wp-admin-bar-root-default .ab-icon{padding:0;margin-right:0}#wpadminbar #wp-admin-bar-customize>.ab-item:before,#wpadminbar #wp-admin-bar-edit>.ab-item:before,#wpadminbar #wp-admin-bar-my-account>.ab-item:before,#wpadminbar #wp-admin-bar-my-sites>.ab-item:before,#wpadminbar #wp-admin-bar-site-editor>.ab-item:before,#wpadminbar #wp-admin-bar-site-name>.ab-item:before{display:block;text-indent:0;font:normal 32px/1 dashicons;speak:never;top:7px;width:52px;text-align:center;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}#wpadminbar #wp-admin-bar-new-content .ab-icon:before{top:0;line-height:1.26;height:46px!important;text-align:center;width:52px;display:block}#wpadminbar #wp-admin-bar-updates{text-align:center}#wpadminbar #wp-admin-bar-updates .ab-icon:before{top:3px}#wpadminbar #wp-admin-bar-comments .ab-icon{margin:0}#wpadminbar #wp-admin-bar-comments .ab-icon:before{display:block;font-size:34px;height:46px;line-height:1.38235294;top:0}#wpadminbar .quicklinks li#wp-admin-bar-my-account.with-avatar>a img{position:absolute;top:13px;right:10px;width:26px;height:26px}#wpadminbar #wp-admin-bar-user-actions.ab-submenu{padding:0}#wpadminbar #wp-admin-bar-user-actions.ab-submenu img.avatar{display:none}#wpadminbar #wp-admin-bar-my-account.with-avatar #wp-admin-bar-user-actions>li{margin:0}#wpadminbar #wp-admin-bar-user-info .display-name{height:auto;font-size:16px;line-height:1.5;color:#f0f0f1}#wpadminbar #wp-admin-bar-user-info a{padding-top:4px}#wpadminbar li#wp-admin-bar-comments,#wpadminbar li#wp-admin-bar-menu-toggle,#wpadminbar li#wp-admin-bar-my-account,#wpadminbar li#wp-admin-bar-new-content,#wpadminbar li#wp-admin-bar-site-editor,#wpadminbar li#wp-admin-bar-site-name,#wpadminbar li#wp-admin-bar-updates,#wpadminbar li#wp-admin-bar-wp-logo{display:block}#wpadminbar li.hover ul li,#wpadminbar li:hover ul li,#wpadminbar li:hover ul li:hover ul li{display:list-item}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{min-width:fit-content}#wpadminbar ul#wp-admin-bar-root-default>li{margin-right:0}#wpadminbar #wp-admin-bar-comments,#wpadminbar #wp-admin-bar-my-account,#wpadminbar #wp-admin-bar-new-content,#wpadminbar #wp-admin-bar-site-name,#wpadminbar #wp-admin-bar-updates,#wpadminbar #wp-admin-bar-wp-logo,#wpadminbar .ab-top-menu,#wpadminbar .ab-top-secondary{position:static}}@media screen and (max-width:600px){#wpadminbar{position:absolute}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{width:100%;left:0}#wpadminbar #wp-admin-bar-wp-logo.menupop .ab-sub-wrapper{margin-left:0}#wpadminbar li#wp-admin-bar-updates,#wpadminbar li#wp-admin-bar-wp-logo{display:none}}@media screen and (max-width:400px){#wpadminbar li#wp-admin-bar-comments{display:none}}/*! This file is auto-generated */#wpwrap{height:auto;min-height:100%;width:100%;position:relative;-webkit-font-smoothing:subpixel-antialiased}#wpcontent{height:100%;padding-left:20px}#wpcontent,#wpfooter{margin-left:160px}#wpbody-content{padding-bottom:65px;float:left;width:100%;overflow:visible}.alignleft{float:left}.alignright{float:right}.clear{clear:both}.screen-reader-text{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}.screen-reader-shortcut{position:absolute;top:-1000em;left:6px;height:auto;width:auto;display:block;font-size:14px;font-weight:600;padding:15px 23px 14px;background:#f0f0f1;color:#2271b1;z-index:100000;line-height:normal}.screen-reader-shortcut:focus{top:-25px;color:#2271b1;box-shadow:0 0 2px 2px rgba(0,0,0,.6);text-decoration:none;outline:2px solid transparent;outline-offset:-2px}.hidden{display:none}body,html{height:100%;margin:0;padding:0}body{background:#f0f0f1;color:#3c434a;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;font-size:13px;line-height:1.4em;min-width:600px}td{font-family:inherit;font-weight:inherit}a{color:#2271b1;transition-property:border,background,color;transition-duration:.05s;transition-timing-function:ease-in-out}a,div{outline:0}a:active,a:hover{color:#135e96}.wp-person a:focus .gravatar,a:focus,a:focus .media-icon img,a:focus .plugin-icon{color:#043959;box-shadow:0 0 0 2px #2271b1;outline:2px solid transparent}#adminmenu a:focus{box-shadow:none;outline:1px solid transparent;outline-offset:-1px}.screen-reader-text:focus{box-shadow:none;outline:0}p{font-size:13px;line-height:1.5;margin:1em 0}li{margin-bottom:6px}h1{display:block}h1{color:#1d2327}ul{padding:0}ul{list-style:none}.wrap{margin:10px 20px 0 2px}.wrap h1{font-size:23px;font-weight:400;margin:0;padding:9px 0 4px;line-height:1.3}b,strong{font-weight:600}@media only screen and (max-width:1138px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:782px){}@media only screen and (max-width:320px){}.notice{background:#fff;border:1px solid #c3c4c7;border-left-width:4px;box-shadow:0 1px 1px rgba(0,0,0,.04);padding:1px 12px}.notice p{margin:.5em 0;padding:2px}.notice-warning{border-left-color:#dba617}.wrap .notice{margin:5px 0 15px}@media (prefers-reduced-motion:reduce){}.import-php .updating-message:before,.wrap .notice p:before{margin-right:6px}.update-nag{display:inline-block;line-height:1.4;padding:11px 15px;font-size:14px;margin:25px 20px 0 2px}#adminmenu a{text-decoration:none}#contextual-help-wrap{margin:0;position:relative}#contextual-help-wrap{overflow:auto;margin-left:0}#screen-meta{display:none;margin:0 20px -1px 0;position:relative;background-color:#fff;border:1px solid #c3c4c7;border-top:none;box-shadow:0 0 0 transparent}#contextual-help-wrap{padding:0}#contextual-help-columns{position:relative}#contextual-help-back{position:absolute;top:0;bottom:0;left:150px;border:1px solid #c3c4c7;border-top:none;border-bottom:none;background:#f0f6fc}#contextual-help-wrap.no-sidebar #contextual-help-back{right:0;border-right-width:0;border-bottom-right-radius:2px}.contextual-help-tabs{float:left;width:150px;margin:0}.contextual-help-tabs ul{margin:1em 0}.contextual-help-tabs-wrap{padding:0 20px;overflow:auto}html.wp-toolbar{padding-top:var(--wp-admin--admin-bar--height);box-sizing:border-box;-ms-overflow-style:scrollbar}@media only screen and (max-width:799px){}#wpfooter{position:absolute;bottom:0;left:0;right:0;padding:10px 20px;color:#50575e}#wpfooter p{font-size:13px;margin:0;line-height:1.55}#footer-thankyou{font-style:italic}@media screen and (max-width:771px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:830px){}/*!
 * jQuery UI Draggable/Sortable 1.11.4
 * http://jqueryui.com
 *
 * Copyright jQuery Foundation and other contributors
 * Released under the MIT license.
 * http://jquery.org/license
 */@media only screen and (max-width:599px){}@media only screen and (min-width:600px){}@media only screen and (min-width:600px) and (max-width:699px){}@media only screen and (min-width:700px) and (max-width:1199px){}@media only screen and (min-width:1200px) and (max-width:1399px){}@media only screen and (min-width:1400px) and (max-width:1599px){}@media only screen and (min-width:1600px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){html.wp-toolbar{padding-top:var(--wp-admin--admin-bar--height)}.screen-reader-shortcut:focus{top:-39px}body{min-width:240px;overflow-x:hidden}body *{-webkit-tap-highlight-color:transparent!important}#wpcontent{position:relative;margin-left:0;padding-left:10px}#wpbody-content{padding-bottom:100px}.wrap{clear:both;margin-right:12px;margin-left:0}#collapse-menu{display:none!important}.notice{margin:20px 0 10px;padding:5px 10px;font-size:14px;line-height:175%}#wpfooter{display:none}#screen-meta #contextual-help-wrap{overflow:visible}#screen-meta #contextual-help-back{display:none}#screen-meta .contextual-help-tabs{clear:both;width:100%;float:none}#screen-meta .contextual-help-tabs ul{margin:0 0 1em;padding:1em 0 0}#screen-meta .contextual-help-tabs-wrap{clear:both;max-width:100%;float:none}#screen-meta{margin-right:10px}}@media screen and (max-width:600px){html.wp-toolbar{padding-top:0}.screen-reader-shortcut:focus{top:7px}#wpbody{padding-top:46px}}@media screen and (max-width:480px){}@media screen and (max-width:320px){}/*! This file is auto-generated */button,input{box-sizing:border-box;font-family:inherit;font-size:inherit;font-weight:inherit}input{font-size:14px}input{margin:0 1px}input[type=text]{box-shadow:0 0 0 transparent;border-radius:4px;border:1px solid #8c8f94;background-color:#fff;color:#2c3338}input[type=text]{padding:0 8px;line-height:2;min-height:30px}::-webkit-datetime-edit{line-height:1.85714286}input[type=checkbox]:focus,input[type=color]:focus,input[type=date]:focus,input[type=datetime-local]:focus,input[type=datetime]:focus,input[type=email]:focus,input[type=month]:focus,input[type=number]:focus,input[type=password]:focus,input[type=radio]:focus,input[type=search]:focus,input[type=tel]:focus,input[type=text]:focus,input[type=time]:focus,input[type=url]:focus,input[type=week]:focus,select:focus,textarea:focus{border-color:#2271b1;box-shadow:0 0 0 1px #2271b1;outline:2px solid transparent}@-moz-document url-prefix(){.form-table input.tog,input[type=checkbox],input[type=radio]{margin-bottom:-1px}}::-webkit-input-placeholder{color:#646970}input.disabled,input:disabled{background:rgba(255,255,255,.5);border-color:rgba(220,220,222,.75);box-shadow:inset 0 1px 2px rgba(0,0,0,.04);color:rgba(44,51,56,.5)}.submit{padding:1.5em 0;margin:5px 0;border-bottom-left-radius:3px;border-bottom-right-radius:3px;border:none}p.submit{text-align:left;max-width:100%;margin-top:20px}table.form-table+p.submit{border-top:none;padding-top:0}input.all-options{width:250px}label{vertical-align:middle}#mailserver_pass{padding-right:2.5rem}.form-table{border-collapse:collapse;margin-top:.5em;width:100%;clear:both}.form-table,.form-table td,.form-table th{font-size:14px}.form-table td{margin-bottom:9px;padding:15px 10px;line-height:1.3;vertical-align:middle}.form-table th{color:#1d2327;text-shadow:none}.form-table th{vertical-align:top;text-align:left;padding:20px 10px 20px 0;width:200px;line-height:1.3;font-weight:600}@media screen and (max-width:782px){input[type=text]{-webkit-appearance:none;padding:3px 10px;min-height:40px}::-webkit-datetime-edit{line-height:1.875}.form-table{box-sizing:border-box}.form-table td,.form-table th{display:block;width:auto;vertical-align:middle}input{font-size:16px}.form-table td input[type=text]{width:100%;display:block;max-width:none;box-sizing:border-box}.form-table th{padding:10px 0 0;border-bottom:0}.form-table td{margin-bottom:0;padding:4px 0 6px}.form-table label{font-size:14px}#mailserver_pass{padding-left:10px}}@media only screen and (max-width:768px){}@media only screen and (max-height:480px),screen and (max-width:450px){}@media screen and (max-width:600px){}@media only screen and (max-width:320px){}@keyframes rotation{0%{transform:rotate(0)}100%{transform:rotate(359deg)}}/*! This file is auto-generated */#adminmenu,#adminmenu .wp-submenu,#adminmenuback,#adminmenuwrap{width:160px;background-color:#1d2327}#adminmenuback{position:fixed;top:0;bottom:-120px;z-index:1;outline:1px solid transparent}#adminmenu{clear:left;margin:12px 0;padding:0;list-style:none}.menu-icon-appearance div.wp-menu-image,.menu-icon-comments div.wp-menu-image,.menu-icon-dashboard div.wp-menu-image,.menu-icon-media div.wp-menu-image,.menu-icon-page div.wp-menu-image,.menu-icon-plugins div.wp-menu-image,.menu-icon-post div.wp-menu-image,.menu-icon-settings div.wp-menu-image,.menu-icon-tools div.wp-menu-image,.menu-icon-users div.wp-menu-image{background-image:none!important}#adminmenuwrap{float:left;z-index:9990}#adminmenu *{-webkit-user-select:none;user-select:none}#adminmenu li{margin:0;padding:0}#adminmenu a{display:block;color:#f0f0f1}#adminmenu .wp-submenu a{color:rgba(240,246,252,.7);font-size:13px;line-height:1.4;margin:0;padding:5px 0}#adminmenu .wp-submenu a:focus,#adminmenu .wp-submenu a:hover{background:0 0}#adminmenu .wp-submenu a:focus,#adminmenu .wp-submenu a:hover,#adminmenu a:hover,#adminmenu li.menu-top>a:focus{color:#72aee6}#adminmenu a:focus,#adminmenu a:hover,.folded #adminmenu .wp-submenu-head:hover{box-shadow:inset 4px 0 0 0 currentColor;transition:box-shadow .1s linear}#adminmenu li.menu-top{border:none;min-height:34px;position:relative}#adminmenu .wp-submenu{list-style:none;position:absolute;top:-1000em;left:160px;overflow:visible;word-wrap:break-word;padding:6px 0;z-index:9999;background-color:#2c3338;box-shadow:0 3px 5px rgba(0,0,0,.2)}#adminmenu a.menu-top:focus+.wp-submenu,.js #adminmenu .opensub .wp-submenu,.js #adminmenu .sub-open,.no-js li.wp-has-submenu:hover .wp-submenu{top:-1px}#adminmenu a.wp-has-current-submenu:focus+.wp-submenu{top:0}#adminmenu .wp-has-current-submenu .wp-submenu{position:relative;z-index:3;top:auto;left:auto;right:auto;bottom:auto;border:0 none;margin-top:0;box-shadow:none}#adminmenu li.menu-top:hover,#adminmenu li.opensub>a.menu-top,#adminmenu li>a.menu-top:focus{position:relative;background-color:#1d2327;color:#72aee6}#adminmenu .wp-has-current-submenu .wp-submenu .wp-submenu-head,#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu{background:#2271b1;color:#fff}#adminmenu .wp-not-current-submenu .wp-submenu{min-width:160px;width:auto;border:1px solid transparent;border-left-width:5px}#adminmenu .wp-not-current-submenu li>a{padding-right:16px;padding-left:14px;transition:all .1s ease-in-out,outline 0s}#adminmenu .wp-has-current-submenu ul>li>a{padding:5px 12px}#adminmenu .wp-submenu-head,#adminmenu a.menu-top{font-size:14px;font-weight:400;line-height:1.3;padding:0}#adminmenu .wp-submenu-head{display:none}#adminmenu .wp-submenu li{padding:0;margin:0}#adminmenu div.wp-menu-name{padding:8px 8px 8px 36px;overflow-wrap:break-word;word-wrap:break-word;-ms-word-break:break-all;word-break:break-word;hyphens:auto}#adminmenu div.wp-menu-image{float:left;width:36px;height:34px;margin:0;text-align:center}#adminmenu div.wp-menu-image.svg{background-repeat:no-repeat;background-position:center;background-size:20px auto}div.wp-menu-image:before{color:#a7aaad;color:rgba(240,246,252,.6);padding:7px 0;transition:all .1s ease-in-out}#adminmenu div.wp-menu-image:before{color:#a7aaad;color:rgba(240,246,252,.6)}#adminmenu .current div.wp-menu-image:before,#adminmenu .wp-has-current-submenu div.wp-menu-image:before,#adminmenu a.current:hover div.wp-menu-image:before,#adminmenu a.wp-has-current-submenu:hover div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu a:focus div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu.opensub div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu:hover div.wp-menu-image:before{color:#fff}#adminmenu li a:focus div.wp-menu-image:before,#adminmenu li.opensub div.wp-menu-image:before,#adminmenu li:hover div.wp-menu-image:before{color:#72aee6}.sticky-menu #adminmenuwrap{position:fixed}ul#adminmenu a.wp-has-current-submenu{position:relative}ul#adminmenu a.wp-has-current-submenu:after,ul#adminmenu>li.current>a.current:after{right:0;border:solid 8px transparent;content:" ";height:0;width:0;position:absolute;pointer-events:none;border-right-color:#f0f0f1;top:50%;margin-top:-8px}#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{right:0;border:8px solid transparent;content:" ";height:0;width:0;position:absolute;pointer-events:none;top:10px;z-index:10000}#adminmenu li.wp-has-submenu.wp-not-current-submenu.opensub:hover:after,#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after{border-right-color:#2c3338}#adminmenu li.wp-menu-separator{height:5px;padding:0;margin:0 0 6px;cursor:inherit}#adminmenu div.separator{height:2px;padding:0}#adminmenu .wp-submenu .wp-submenu-head{color:#fff;font-weight:400;font-size:14px;padding:5px 4px 5px 11px;margin:-8px -1px 4px -5px;border-width:3px 1px 3px 5px;border-style:solid;border-color:transparent}#adminmenu .awaiting-mod,#adminmenu .menu-counter,#adminmenu .update-plugins{display:inline-block;vertical-align:top;box-sizing:border-box;margin:1px 0-1px 2px;padding:0 5px;min-width:18px;height:18px;border-radius:9px;background-color:#d63638;color:#fff;font-size:11px;line-height:1.6;text-align:center;z-index:26}#adminmenu li span.count-0{display:none}#collapse-button{display:block;width:100%;height:34px;margin:0;border:none;padding:0;position:relative;overflow:visible;background:0 0;color:#a7aaad;cursor:pointer}#collapse-button:hover{color:#72aee6}#collapse-button:focus{color:#72aee6;outline:1px solid transparent;outline-offset:-1px}#collapse-button .collapse-button-icon,#collapse-button .collapse-button-label{display:block;position:absolute;top:0;left:0}#collapse-button .collapse-button-label{top:8px}#collapse-button .collapse-button-icon{width:36px;height:34px}#collapse-button .collapse-button-label{padding:0 0 0 36px}#collapse-button .collapse-button-icon:after{content:"";display:block;position:relative;top:7px;text-align:center;font:normal 20px/1 dashicons!important;speak:never;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}#collapse-button .collapse-button-icon:after,#collapse-button .collapse-button-label{transition:all .1s ease-in-out}li#wp-admin-bar-menu-toggle{display:none}@media only screen and (max-width:960px){.auto-fold #wpcontent,.auto-fold #wpfooter{margin-left:36px}.auto-fold #adminmenu,.auto-fold #adminmenu li.menu-top,.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{width:36px}.auto-fold #adminmenu .opensub .wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu.sub-open,.auto-fold #adminmenu .wp-has-current-submenu a.menu-top:focus+.wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu.opensub .wp-submenu,.auto-fold #adminmenu .wp-submenu.sub-open,.auto-fold #adminmenu a.menu-top:focus+.wp-submenu{top:0;left:36px}.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu,.auto-fold #adminmenu a.wp-has-current-submenu:focus+.wp-submenu{position:absolute;top:-1000em;margin-right:-1px;padding:6px 0;z-index:9999}.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu{min-width:160px;width:auto;border:1px solid transparent;border-left-width:5px}.auto-fold #adminmenu .wp-has-current-submenu li>a{padding-right:16px}.auto-fold #adminmenu li.menu-top .wp-submenu>li>a{padding-left:12px}.auto-fold #adminmenu .wp-menu-name{position:absolute;left:-999px}.auto-fold #adminmenu .wp-submenu-head{display:block}.auto-fold #adminmenu div.wp-menu-image{height:30px;width:34px;position:absolute;z-index:25}.auto-fold #adminmenu a.menu-top{min-height:34px}.auto-fold #adminmenu li.wp-menu-open{border:0 none}.auto-fold #adminmenu .wp-has-current-submenu.menu-top-last{margin-bottom:0}.auto-fold ul#adminmenu li:focus-within a.wp-has-current-submenu:after,.auto-fold ul#adminmenu li:hover a.wp-has-current-submenu:after{display:none}.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{border-width:4px;margin-top:-4px;top:16px}.auto-fold ul#adminmenu a.wp-has-current-submenu:after,.auto-fold ul#adminmenu>li a.current:after{border-width:4px;margin-top:-4px}.auto-fold #adminmenu li.menu-top:hover,.auto-fold #adminmenu li.opensub>a.menu-top,.auto-fold #adminmenu li>a.menu-top:focus{z-index:10000}.auto-fold #collapse-menu .collapse-button-label{display:none}.auto-fold #collapse-button .collapse-button-icon:after{transform:rotate(180deg)}}@media screen and (max-width:782px){.auto-fold #wpcontent{position:relative;margin-left:0;padding-left:10px}.sticky-menu #adminmenuwrap{top:0}.auto-fold #adminmenu,.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{position:absolute;width:190px;z-index:100}.auto-fold #adminmenuback{position:fixed}.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{display:none}.auto-fold #adminmenu li.menu-top{width:100%}.auto-fold #adminmenu li a{font-size:16px;padding:5px}.auto-fold #adminmenu li.menu-top .wp-submenu>li>a{padding:10px 10px 10px 20px}.auto-fold #adminmenu .wp-menu-name{position:static}.auto-fold ul#adminmenu a.wp-has-current-submenu:after,.auto-fold ul#adminmenu>li.current>a.current:after{border-width:8px;margin-top:-8px}.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{display:none}#adminmenu .wp-submenu{position:relative;display:none}.auto-fold #adminmenu .wp-menu-open .wp-submenu{position:relative;display:block;top:0;left:-1px;box-shadow:none}.auto-fold #adminmenu .selected .wp-submenu:after,.auto-fold #adminmenu .wp-menu-open .wp-submenu:after{display:none}.auto-fold ul#adminmenu li:focus-within a.wp-has-current-submenu:after,.auto-fold ul#adminmenu li:hover a.wp-has-current-submenu:after{display:block}.auto-fold #adminmenu .wp-has-current-submenu a.menu-top:focus+.wp-submenu,.auto-fold #adminmenu a.menu-top:focus+.wp-submenu{position:relative;left:-1px;right:0;top:0}#adminmenu .wp-not-current-submenu .wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu{border:none}#adminmenu .wp-submenu .wp-submenu-head{display:none}#wpadminbar #wp-admin-bar-menu-toggle a{display:block;padding:0;overflow:hidden;outline:0;text-decoration:none;border:1px solid transparent;background:0 0;height:44px;margin-left:-1px}li#wp-admin-bar-menu-toggle{display:block}#wpadminbar #wp-admin-bar-menu-toggle a:hover{border:1px solid transparent}#wpadminbar #wp-admin-bar-menu-toggle .ab-icon:before{content:"";display:inline-block;float:left;font:normal 40px/45px dashicons;vertical-align:middle;outline:0;margin:0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;height:44px;width:50px;padding:0;border:none;text-align:center;text-decoration:none;box-sizing:border-box}}@media screen and (max-width:600px){#adminmenuback,#adminmenuwrap{display:none}.auto-fold #adminmenu{top:46px}}/*! This file is auto-generated */@media only screen and (min-width:1600px){}@media only screen and (max-width:799px){}@media only screen and (min-width:800px) and (max-width:1499px){}@media only screen and (min-width:1500px) and (max-width:1800px){}@media only screen and (min-width:1801px){}@media screen and (max-width:870px){}@media screen and (max-width:1180px) and (min-width:783px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:360px){}@media screen and (min-width:355px){}/*! This file is auto-generated */@keyframes rotation{0%{transform:rotate(0)}100%{transform:rotate(359deg)}}@media screen and (min-width:1600px) and (max-width:2299px){}@media screen and (min-width:2300px){}@media (min-width:1101px){}@media (min-width:481px) and (max-width:781px){}@media (max-width:939px){}@media screen and (max-width:1100px) and (min-width:782px),(max-width:480px){}@media screen and (max-width:782px){}@media screen and (max-width:480px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media only screen and (max-width:1004px){}@media print,(min-resolution:120dpi){}@media only screen and (max-width:1200px){}@media only screen and (max-width:850px){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:660px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}@media only screen and (max-width:600px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:782px){}@media only screen and (max-width:600px){}@media only screen and (max-width:480px){}@media only screen and (max-width:640px),screen and (max-height:400px){}@media only screen and (max-width:375px){}/*! This file is auto-generated */@media only screen and (min-width:2000px){}@media only screen and (min-width:1680px){}@media only screen and (min-width:1640px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:960px){}@media only screen and (max-width:782px){}@media only screen and (max-width:480px){}@media only screen and (max-width:650px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:1120px){}@media screen and (min-width:1667px){}@media screen and (min-width:3333px){}@media (prefers-reduced-motion:no-preference){}@media screen and (max-width:1024px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:480px){}@media screen and (max-width:960px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media only screen and (max-width:500px){}@media only screen and (max-width:480px){}/*! This file is auto-generated */#wpbody{position:relative}@media only screen and (min-width:769px) and (max-width:1000px){}@media screen and (max-width:782px){}@media only screen and (min-width:783px){@supports (position:sticky) and (scroll-margin-bottom:130px){#nav-menu-footer{position:sticky;bottom:0;z-index:10;box-shadow:0-1px 0 0#ddd}#save_menu_header{display:none}}}@media only screen and (max-width:768px){}/*! This file is auto-generated */@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:480px){}@media screen and (max-width:320px){}@media only screen and (min-width:1250px){}/*! This file is auto-generated */@media (prefers-color-scheme:dark){}/*! This file is auto-generated */@media screen and (max-width:782px){}/*! This file is auto-generated */.wp-core-ui .button-primary{display:inline-block;font-size:13px;line-height:2.15384615;min-height:30px;margin:0;padding:0 10px;cursor:pointer;border-width:1px;border-style:solid;-webkit-appearance:none;border-radius:3px;white-space:nowrap;box-sizing:border-box}.wp-core-ui p .button{vertical-align:baseline}.wp-core-ui .button-secondary:hover,.wp-core-ui .button.hover,.wp-core-ui .button:hover{background:#f0f0f1;border-color:#0a4b78;color:#0a4b78}.wp-core-ui .button-secondary:focus,.wp-core-ui .button.focus,.wp-core-ui .button:focus{background:#f6f7f7;border-color:#3582c4;color:#0a4b78;box-shadow:0 0 0 1px #3582c4;outline:2px solid transparent;outline-offset:0}.wp-core-ui .button-secondary:active,.wp-core-ui .button:active{background:#f6f7f7;border-color:#8c8f94;box-shadow:none}.wp-core-ui .button-disabled,.wp-core-ui .button-secondary.disabled,.wp-core-ui .button-secondary:disabled,.wp-core-ui .button-secondary[disabled],.wp-core-ui .button.disabled,.wp-core-ui .button:disabled,.wp-core-ui .button[disabled]{color:#a7aaad!important;border-color:#dcdcde!important;background:#f6f7f7!important;box-shadow:none!important;cursor:default;transform:none!important}.wp-core-ui .button-link{margin:0;padding:0;box-shadow:none;border:0;border-radius:0;background:0 0;cursor:pointer;transition-property:border,background,color;transition-duration:.05s;transition-timing-function:ease-in-out}.wp-core-ui .button-link:active,.wp-core-ui .button-link:hover{color:#135e96}.wp-core-ui .button-link:focus{color:#043959;box-shadow:0 0 0 2px #2271b1;outline:2px solid transparent}.wp-core-ui .button-primary{background:#2271b1;border-color:#2271b1;color:#fff;text-decoration:none;text-shadow:none}.wp-core-ui .button-primary.focus,.wp-core-ui .button-primary.hover,.wp-core-ui .button-primary:focus,.wp-core-ui .button-primary:hover{background:#135e96;border-color:#135e96;color:#fff}.wp-core-ui .button-primary.focus,.wp-core-ui .button-primary:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px #2271b1}.wp-core-ui .button-primary.active,.wp-core-ui .button-primary.active:focus,.wp-core-ui .button-primary.active:hover,.wp-core-ui .button-primary:active{background:#135e96;border-color:#135e96;box-shadow:none;color:#fff}.wp-core-ui .button-primary-disabled,.wp-core-ui .button-primary.disabled,.wp-core-ui .button-primary:disabled,.wp-core-ui .button-primary[disabled]{color:#a7aaad!important;background:#f6f7f7!important;border-color:#dcdcde!important;box-shadow:none!important;text-shadow:none!important;cursor:default}@media screen and (max-width:782px){.wp-core-ui .button{padding:0 14px;line-height:2.71428571;font-size:14px;vertical-align:middle;min-height:40px;margin-bottom:4px}}/*! This file is auto-generated */#wp-auth-check-wrap.hidden{display:none}#wp-auth-check-wrap #wp-auth-check-bg{position:fixed;top:0;bottom:0;left:0;right:0;background:#000;opacity:.7;z-index:1000010}#wp-auth-check-wrap #wp-auth-check{position:fixed;left:50%;overflow:hidden;top:40px;bottom:20px;max-height:415px;width:380px;margin:0 0 0-190px;padding:30px 0 0;background-color:#f0f0f1;z-index:1000011;box-shadow:0 3px 6px rgba(0,0,0,.3)}@media screen and (max-width:380px){#wp-auth-check-wrap #wp-auth-check{left:0;width:100%;margin:0}}#wp-auth-check-wrap #wp-auth-check-form{height:100%;position:relative;overflow:auto;-webkit-overflow-scrolling:touch}#wp-auth-check-form.loading:before{content:"";display:block;width:20px;height:20px;position:absolute;left:50%;top:50%;margin:-10px 0 0-10px;background:url(data:image/gif;base64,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)no-repeat center;background-size:20px 20px;transform:translateZ(0)}@media print,(min-resolution:120dpi){#wp-auth-check-form.loading:before{background-image:url(data:image/gif;base64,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)}}#wp-auth-check-wrap .wp-auth-check-close{position:absolute;top:5px;right:5px;height:22px;width:22px;color:#787c82;text-decoration:none;text-align:center}#wp-auth-check-wrap .wp-auth-check-close:before{content:"";font:normal 20px/22px dashicons;speak:never;-webkit-font-smoothing:antialiased!important;-moz-osx-font-smoothing:grayscale}#wp-auth-check-wrap .wp-auth-check-close:focus,#wp-auth-check-wrap .wp-auth-check-close:hover{color:#2271b1}#wp-auth-check-wrap .wp-auth-fallback-expired{outline:0}#wp-auth-check-wrap .wp-auth-fallback{font-size:14px;line-height:1.5;padding:0 25px;display:none}</style>
<link id=wp-admin-canonical rel=canonical href=options.php>
<meta name=viewport content="width=device-width,initial-scale=1.0"><meta name=referrer content=no-referrer><style>.sf-hidden{display:none!important}</style><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body class="wp-admin wp-core-ui js options-php auto-fold admin-bar branch-6-8 version-6-8 admin-color-fresh locale-en-us svg wp-theme-twentytwentyfive customize-support sticky-menu">
<div id=wpwrap>
<div id=adminmenumain role=navigation aria-label="Main menu">
<a href=#wpbody-content class=screen-reader-shortcut>Skip to main content</a>
<a href=#wp-toolbar class=screen-reader-shortcut>Skip to toolbar</a>
<div id=adminmenuback></div>
<div id=adminmenuwrap>
<ul id=adminmenu>
 <li class="wp-first-item wp-has-submenu wp-not-current-submenu menu-top menu-top-first menu-icon-dashboard menu-top-last" id=menu-dashboard>
 <a href=dashboard.php class="wp-first-item wp-has-submenu wp-not-current-submenu menu-top menu-top-first menu-icon-dashboard menu-top-last" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🧭</div><div class=wp-menu-name>Dashboard</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Dashboard<li class=wp-first-item><a href=dashboard.php class=wp-first-item>Home</a><li><a href=update-core.php>Updates <span class="update-plugins count-5"><span class=update-count>5</span></span></a></ul></li>
 <li class="wp-not-current-submenu wp-menu-separator" aria-hidden=true><div class=separator></div></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-post open-if-no-js menu-top-first" id=menu-posts>
 <a href=edit.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-post open-if-no-js menu-top-first" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>📌</div><div class=wp-menu-name>Posts</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Posts<li class=wp-first-item><a href=edit.php class=wp-first-item>All Posts</a><li><a href=post-new.php>Add Post</a><li><a href="edit-tags.php?taxonomy=category">Categories</a><li><a href="edit-tags.php?taxonomy=post_tag">Tags</a></ul></li>
 <li class="wp-has-submenu wp-has-current-submenu wp-menu-open menu-top toplevel_page_njt-fs-filemanager" id=toplevel_page_njt-fs-filemanager><a href="filester.php" class="wp-has-submenu wp-has-current-submenu wp-menu-open menu-top toplevel_page_njt-fs-filemanager"><div class="wp-menu-image svg" style=background-image:url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz48IURPQ1RZUEUgc3ZnIFBVQkxJQyAiLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4iICJodHRwOi8vd3d3LnczLm9yZy9HcmFwaGljcy9TVkcvMS4xL0RURC9zdmcxMS5kdGQiPjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCI+PHBhdGggZD0iTTEwLDRINEMyLjg5LDQgMiw0Ljg5IDIsNlYxOEEyLDIgMCAwLDAgNCwyMEgyMEEyLDIgMCAwLDAgMjIsMThWOEMyMiw2Ljg5IDIxLjEsNiAyMCw2SDEyTDEwLDRaIiBmaWxsPSIjZmZmIi8+PC9zdmc+)!important aria-hidden=true><br></div><div class=wp-menu-name>File Manager</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>File Manager<li class=wp-first-item><a href="filester.php" class=wp-first-item>File Manager</a><li><a href="filestersettings.php">Settings</a><li class=current><a href=filester_recommended_plugins.php class=current aria-current=page>Recommended Plugins</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-media" id=menu-media>
 <a href=upload.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-media" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🖼️</div><div class=wp-menu-name>Media</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Media<li class=wp-first-item><a href=upload.php class=wp-first-item>Library</a><li><a href=media-new.php>Add Media File</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-page" id=menu-pages>
 <a href="page.php?post_type=page" class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-page" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>📄</div><div class=wp-menu-name>Pages</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Pages<li class=wp-first-item><a href="edit.php?post_type=page" class=wp-first-item>All Pages</a><li><a href="post-new.php?post_type=page">Add Page</a></ul></li>
 <li class="wp-not-current-submenu menu-top menu-icon-comments menu-top-last" id=menu-comments>
 <a href=edit-comments.php class="wp-not-current-submenu menu-top menu-icon-comments menu-top-last"><div class="wp-menu-image dashicons-before" aria-hidden=true>💬</div><div class=wp-menu-name>Comments <span class="awaiting-mod count-0"><span class=pending-count aria-hidden=true>0</span><span class="comments-in-moderation-text screen-reader-text">0 Comments in moderation</span></span></div></a></li>
 <li class="wp-not-current-submenu wp-menu-separator" aria-hidden=true><div class=separator></div></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-appearance menu-top-first" id=menu-appearance>
 <a href=themes.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-appearance menu-top-first" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🎨</div><div class=wp-menu-name>Appearance</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Appearance<li class=wp-first-item><a href=themes.php class=wp-first-item>Themes <span class="update-plugins count-1"><span class=theme-count>1</span></span></a><li><a href=site-editor.php>Editor</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-plugins" id=menu-plugins>
 <a href=plugins.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-plugins" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🧩</div><div class=wp-menu-name>Plugins <span class="update-plugins count-3"><span class=plugin-count>3</span></span></div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Plugins <span class="update-plugins count-3"><span class=plugin-count>3</span></span><li class=wp-first-item><a href=plugins.php class=wp-first-item>Installed Plugins</a><li><a href=plugin-install.php>Add Plugin</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-users" id=menu-users>
 <a href=users.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-users" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>👤</div><div class=wp-menu-name>Users</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Users<li class=wp-first-item><a href=users.php class=wp-first-item>All Users</a><li><a href=user-new.php>Add User</a><li><a href=profile.php>Profile</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-tools" id=menu-tools>
 <a href=tools.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-tools" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🛠️</div><div class=wp-menu-name>Tools</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Tools<li class=wp-first-item><a href=tools.php class=wp-first-item>Available Tools</a><li><a href=import.php>Import</a><li><a href=export.php>Export</a><li><a href=site-health.php>Site Health <span class="menu-counter site-health-counter count-0"><span class=count>0</span></span></a><li><a href=export-personal-data.php>Export Personal Data</a><li><a href=erase-personal-data.php>Erase Personal Data</a><li><a href=theme-editor.php>Theme File Editor</a><li><a href=plugin-editor.php>Plugin File Editor</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-settings menu-top-last" id=menu-settings>
 <a href=options-general.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-settings menu-top-last" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>⚙️</div><div class=wp-menu-name>Settings</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Settings<li class=wp-first-item><a href=options-general.php class=wp-first-item>General</a><li><a href=options-writing.php>Writing</a><li><a href=options-reading.php>Reading</a><li><a href=options-discussion.php>Discussion</a><li><a href=options-media.php>Media</a><li><a href=options-permalink.php>Permalinks</a><li><a href=options-privacy.php>Privacy</a></ul><li id=collapse-menu class=hide-if-no-js><button type=button id=collapse-button aria-label="Collapse Main menu" aria-expanded=true><div class="wp-menu-image dashicons-before" aria-hidden=true>➖</div><span class=collapse-button-label>Collapse Menu</span></button></ul>
</div>
</div>
<div id=wpcontent>
 <div id=wpadminbar class=nojq>
 <div class=quicklinks id=wp-toolbar role=navigation aria-label=Toolbar>
 <ul role=menu id=wp-admin-bar-root-default class=ab-top-menu><li role=group id=wp-admin-bar-menu-toggle><a class=ab-item role=menuitem href=# aria-expanded=false><span class=ab-icon aria-hidden=true></span><span class=screen-reader-text>Menu</span></a><li role=group id=wp-admin-bar-wp-logo class=menupop><a class=ab-item role=menuitem aria-expanded=false href=about.php><span class=ab-icon aria-hidden=true></span><span class=screen-reader-text>About WordPress</span></a><div class=ab-sub-wrapper><ul role=menu aria-label="About WordPress" id=wp-admin-bar-wp-logo-default class=ab-submenu><li role=group id=wp-admin-bar-about><a class=ab-item role=menuitem href=about.php>About WordPress</a><li role=group id=wp-admin-bar-contribute><a class=ab-item role=menuitem href=contribute.php>Get Involved</a></ul><ul role=menu aria-label="About WordPress" id=wp-admin-bar-wp-logo-external class="ab-sub-secondary ab-submenu"><li role=group id=wp-admin-bar-wporg><a class=ab-item role=menuitem href=https://wordpress.org/>WordPress.org</a><li role=group id=wp-admin-bar-documentation><a class=ab-item role=menuitem href=https://wordpress.org/documentation/>Documentation</a><li role=group id=wp-admin-bar-learn><a class=ab-item role=menuitem href=https://learn.wordpress.org/>Learn WordPress</a><li role=group id=wp-admin-bar-support-forums><a class=ab-item role=menuitem href=https://wordpress.org/support/forums/>Support</a><li role=group id=wp-admin-bar-feedback><a class=ab-item role=menuitem href=https://wordpress.org/support/forum/requests-and-feedback>Feedback</a></ul></div><li role=group id=wp-admin-bar-site-name class=menupop><a role=menuitem aria-expanded=false href=#>🏠 wordpress</a><div class=ab-sub-wrapper><ul role=menu aria-label=Wordpress id=wp-admin-bar-site-name-default class=ab-submenu><li role=group id=wp-admin-bar-view-site><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/>Visit Site</a></ul></div><li role=group id=wp-admin-bar-site-editor><a role=menuitem href=site-editor.php>✏️ Edit Site</a><li role=group id=wp-admin-bar-updates><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/update-core.php><span aria-hidden=true></span><span class=ab-label aria-hidden=true>🔄 5</span><span class="screen-reader-text updates-available-text">5 updates available</span></a><li role=group id=wp-admin-bar-comments><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/edit-comments.php><span class="ab-label awaiting-mod pending-count count-0" aria-hidden=true>💬 0</span><span class="screen-reader-text comments-in-moderation-text">0 Comments in moderation</span></a><li role=group id=wp-admin-bar-new-content class=menupop><a class=ab-item role=menuitem aria-expanded=false href=post-new.php><span aria-hidden=true></span><span class=ab-label>➕ New</span></a><div class=ab-sub-wrapper><ul role=menu aria-label=New id=wp-admin-bar-new-content-default class=ab-submenu><li role=group id=wp-admin-bar-new-post><a class=ab-item role=menuitem href=post-new.php>Post</a><li role=group id=wp-admin-bar-new-media><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/media-new.php>Media</a><li role=group id=wp-admin-bar-new-page><a class=ab-item role=menuitem href="post-new.php?post_type=page">Page</a><li role=group id=wp-admin-bar-new-user><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/user-new.php>User</a></ul></div></ul><ul role=menu id=wp-admin-bar-top-secondary class="ab-top-secondary ab-top-menu"><li role=group id=wp-admin-bar-my-account class="menupop with-avatar"><a class=ab-item role=menuitem aria-expanded=false href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/profile.php>Howdy, <span class=display-name>admin</span><img alt src=data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2NjIpLCBxdWFsaXR5ID0gOTAK/9sAQwADAgIDAgIDAwMDBAMDBAUIBQUEBAUKBwcGCAwKDAwLCgsLDQ4SEA0OEQ4LCxAWEBETFBUVFQwPFxgWFBgSFBUU/9sAQwEDBAQFBAUJBQUJFA0LDRQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU/8AAEQgAGgAaAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+uKsQ6dd3EDTRWs0kK/ekSMlR9TTLWJZrqGN22o7hS3oCa+j7S0hsbWO3gjWOGNQqqo4AoA+a6K6b4i2EGneKrqO3UIjhZCi9FYjn/H8a5mgDX8N+GrvxPfG3ttqBBuklf7qD/Pavc9Js7mx0uK2ubv7XOi7fPKYz6ZGef61wvwZH7rVf9+P+TV6XQB4r478H6lpc0mp3FyL+KZ/nmC7SpPTI7DsMVx1e7/EQZ8Hal/uL/6EK8IoA//Z srcset class="avatar avatar-26 photo" height=26 width=26 loading=lazy decoding=async sizes></a><div class=ab-sub-wrapper><ul role=menu aria-label="Howdy, admin" id=wp-admin-bar-user-actions class=ab-submenu><li role=group id=wp-admin-bar-user-info><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/wp-admin/profile.php><img alt src=data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAkACQAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2NjIpLCBxdWFsaXR5ID0gOTAK/9sAQwADAgIDAgIDAwMDBAMDBAUIBQUEBAUKBwcGCAwKDAwLCgsLDQ4SEA0OEQ4LCxAWEBETFBUVFQwPFxgWFBgSFBUU/9sAQwEDBAQFBAUJBQUJFA0LDRQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU/8AAEQgAQABAAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+uKKKKACiiigAooooAKKKKACiiigC9oujXWvahHZ2qbpH5LHoi92PtXrmkfDHRrCBBcQm+nx80kpIBPsoOMfXNUPhDpaQaNcXxH72eUoD/sr/wDXJ/IV6BQBx2r/AAv0bUYj5ERsJ+0kRJH4qePyxXkmtaNc6BqMlpdptkTkEdHXsw9q+jK8/wDi9paT6Nb3wA823l2E+qt/9cD8zQB5JRRRQAUUUUAex/CW9Sfwy8AI8yCZgR3weQf5/lXcV4D4O8USeFtVE+0yW0g2TRjqR6j3Fe5aZqVvrFlFd2r+ZBIMq2CPrQBcrh/izeJB4ZSAkb551AHsMkn+X511mp6lb6RZS3d0/lwRjLNgn9K8P8ZeKpPFOqedgx2sQKwxt1A7k+5/woAwKKKKACtnwv4WuvFN6YICI4kGZZmHCD+p9qxq90+HelR6Z4Ws2VQJLgec7dznp+mKAG6T8OND0tF3WovJR1kuTuz/AMB6fpXSxxJBGscaKiKMBVGAB6AVJRQBHJGsyMjqGRhgqwyCK5rVvhzoeqI221FnKeklt8uP+A9P0rqaKAPn3xT4WuvC96IZ8SQvkxTKOHH9D6isavdPiJpaan4VvCVBktx56N6Fev6ZrwugD//Z srcset class="avatar avatar-64 photo" height=64 width=64 loading=lazy decoding=async sizes><span class=display-name>admin</span><span class="display-name edit-profile">Edit Profile</span></a><li role=group id=wp-admin-bar-logout><a class=ab-item role=menuitem href="../wp-login.php?action=logout&amp;_wpnonce=a69dad1298">Log Out</a></ul></div></ul> </div>
 </div>
 
<div id=wpbody role=main>
<div id=wpbody-content>
 <div id=screen-meta class=metabox-prefs>
 <div id=contextual-help-wrap class="hidden no-sidebar" tabindex=-1 aria-label="Contextual Help Tab">
 <div id=contextual-help-back></div>
 <div id=contextual-help-columns>
 <div class=contextual-help-tabs>
 <ul>
 </ul>
 </div>
 
 <div class=contextual-help-tabs-wrap>
 </div>
 </div>
 </div>
 </div>
 <div class="notice notice-warning update-nag inline"><a href=https://wordpress.org/documentation/wordpress-version/version-6-8-1/>WordPress 6.8.1</a> is available! <a href=update-core.php aria-label="Please update WordPress now">Please update now</a>.</div>
<div class=wrap>
 <h1>All Settings</h1><div class="notice notice-warning"><p><strong>Warning:</strong> This page allows direct access to your site settings. You can break things here. Please be cautious!</p></div>
 <form name=form action=options.php method=post id=all-options>
 
 
 <table class=form-table role=presentation>
<tbody><tr>
 <th scope=row><label for=_site_transient_available_translations>_site_transient_available_translations</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_available_translations id=_site_transient_available_translations value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_browser_b4cf9ad024abdb0607783919b1e60921>_site_transient_browser_b4cf9ad024abdb0607783919b1e60921</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_browser_b4cf9ad024abdb0607783919b1e60921 id=_site_transient_browser_b4cf9ad024abdb0607783919b1e60921 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_community-events-ff502cd5c7dd23b99fcb861c1dd3c866>_site_transient_community-events-ff502cd5c7dd23b99fcb861c1dd3c866</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_community-events-ff502cd5c7dd23b99fcb861c1dd3c866 id=_site_transient_community-events-ff502cd5c7dd23b99fcb861c1dd3c866 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_php_check_39b75c9471d518acc18b0082a3c3d8b4>_site_transient_php_check_39b75c9471d518acc18b0082a3c3d8b4</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_php_check_39b75c9471d518acc18b0082a3c3d8b4 id=_site_transient_php_check_39b75c9471d518acc18b0082a3c3d8b4 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_theme_roots>_site_transient_theme_roots</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_theme_roots id=_site_transient_theme_roots value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_available_translations>_site_transient_timeout_available_translations</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_available_translations id=_site_transient_timeout_available_translations value=1748114781>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_browser_b4cf9ad024abdb0607783919b1e60921>_site_transient_timeout_browser_b4cf9ad024abdb0607783919b1e60921</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_browser_b4cf9ad024abdb0607783919b1e60921 id=_site_transient_timeout_browser_b4cf9ad024abdb0607783919b1e60921 value=1748696658>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_community-events-ff502cd5c7dd23b99fcb861c1dd3c866>_site_transient_timeout_community-events-ff502cd5c7dd23b99fcb861c1dd3c866</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_community-events-ff502cd5c7dd23b99fcb861c1dd3c866 id=_site_transient_timeout_community-events-ff502cd5c7dd23b99fcb861c1dd3c866 value=1748135069>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_php_check_39b75c9471d518acc18b0082a3c3d8b4>_site_transient_timeout_php_check_39b75c9471d518acc18b0082a3c3d8b4</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_php_check_39b75c9471d518acc18b0082a3c3d8b4 id=_site_transient_timeout_php_check_39b75c9471d518acc18b0082a3c3d8b4 value=1748696659>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_theme_roots>_site_transient_timeout_theme_roots</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_theme_roots id=_site_transient_timeout_theme_roots value=1748168233>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_wordpress_credits_en_US>_site_transient_timeout_wordpress_credits_en_US</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_wordpress_credits_en_US id=_site_transient_timeout_wordpress_credits_en_US value=1748182934>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8>_site_transient_timeout_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8 id=_site_transient_timeout_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8 value=1748095602>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07>_site_transient_timeout_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07 id=_site_transient_timeout_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07 value=1748095600>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_timeout_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710>_site_transient_timeout_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710</label></th>
<td>
 <input class="regular-text all-options" type=text name=_site_transient_timeout_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710 id=_site_transient_timeout_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710 value=1748168227>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_update_core>_site_transient_update_core</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_update_core id=_site_transient_update_core value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_update_plugins>_site_transient_update_plugins</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_update_plugins id=_site_transient_update_plugins value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_update_themes>_site_transient_update_themes</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_update_themes id=_site_transient_update_themes value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_wordpress_credits_en_US>_site_transient_wordpress_credits_en_US</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_wordpress_credits_en_US id=_site_transient_wordpress_credits_en_US value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_wp_plugin_dependencies_plugin_data>_site_transient_wp_plugin_dependencies_plugin_data</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_wp_plugin_dependencies_plugin_data id=_site_transient_wp_plugin_dependencies_plugin_data value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8>_site_transient_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8 id=_site_transient_wp_remote_block_patterns_2555adbe988d5ccd6ea77a9e54271db8 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07>_site_transient_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07 id=_site_transient_wp_remote_block_patterns_5ba967951b7ad5e1b0a2762be2ff3b07 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_site_transient_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710>_site_transient_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_site_transient_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710 id=_site_transient_wp_theme_files_patterns-5be25ef77b369df5ac9e6e701e456710 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_dash_v2_88ae138922fe95674369b1cb3d215a2b>_transient_dash_v2_88ae138922fe95674369b1cb3d215a2b</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_dash_v2_88ae138922fe95674369b1cb3d215a2b id=_transient_dash_v2_88ae138922fe95674369b1cb3d215a2b value="<div class=&quot;rss-widget&quot;><ul><li><a class='rsswidget' href='https://wordpress.org/news/2025/05/wordpress-campus-connect-expands/'>WordPress Campus Connect Expands</a></li><li><a class='rsswidget' href='https://wordpress.org/news/2025/04/wordpress-6-8-1-maintenance-release/'>WordPress 6.8.1 Maintenance Release</a></li></ul></div><div class=&quot;rss-widget&quot;><ul><li><a class='rsswidget' href='https://gutenbergtimes.com/feature-api-playground-gutenberg-20-9-interactivity-api-wcus-and-moar-weekend-edition-331/'>Gutenberg Times: Feature API, Playground, Gutenberg 20.9, Interactivity API, #WCUS and moar — Weekend Edition 331</a></li><li><a class='rsswidget' href='https://blog.gravatar.com/2025/05/23/branding-for-coaches/'>Gravatar: Proven Branding Methods for Professional Coaches</a></li><li><a class='rsswidget' href='https://blog.gravatar.com/2025/05/23/what-is-a-digital-avatar/'>Gravatar: What Makes a Digital Avatar Effective</a></li></ul></div>">
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_doing_cron>_transient_doing_cron</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_doing_cron id=_transient_doing_cron value=1748166428.3950989246368408203125>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_feed_9bbd59226dc36b9b26cd43f15694c5c3>_transient_feed_9bbd59226dc36b9b26cd43f15694c5c3</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_transient_feed_9bbd59226dc36b9b26cd43f15694c5c3 id=_transient_feed_9bbd59226dc36b9b26cd43f15694c5c3 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_feed_d117b5738fbd35bd8c0391cda1f2b5d9>_transient_feed_d117b5738fbd35bd8c0391cda1f2b5d9</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_transient_feed_d117b5738fbd35bd8c0391cda1f2b5d9 id=_transient_feed_d117b5738fbd35bd8c0391cda1f2b5d9 value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3>_transient_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3 id=_transient_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3 value=1748091875>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9>_transient_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9 id=_transient_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9 value=1748091877>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_timeout_dash_v2_88ae138922fe95674369b1cb3d215a2b>_transient_timeout_dash_v2_88ae138922fe95674369b1cb3d215a2b</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_timeout_dash_v2_88ae138922fe95674369b1cb3d215a2b id=_transient_timeout_dash_v2_88ae138922fe95674369b1cb3d215a2b value=1748135077>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_timeout_feed_9bbd59226dc36b9b26cd43f15694c5c3>_transient_timeout_feed_9bbd59226dc36b9b26cd43f15694c5c3</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_timeout_feed_9bbd59226dc36b9b26cd43f15694c5c3 id=_transient_timeout_feed_9bbd59226dc36b9b26cd43f15694c5c3 value=1748135074>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_timeout_feed_d117b5738fbd35bd8c0391cda1f2b5d9>_transient_timeout_feed_d117b5738fbd35bd8c0391cda1f2b5d9</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_timeout_feed_d117b5738fbd35bd8c0391cda1f2b5d9 id=_transient_timeout_feed_d117b5738fbd35bd8c0391cda1f2b5d9 value=1748135076>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_timeout_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3>_transient_timeout_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_timeout_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3 id=_transient_timeout_feed_mod_9bbd59226dc36b9b26cd43f15694c5c3 value=1748135075>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_timeout_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9>_transient_timeout_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9</label></th>
<td>
 <input class="regular-text all-options" type=text name=_transient_timeout_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9 id=_transient_timeout_feed_mod_d117b5738fbd35bd8c0391cda1f2b5d9 value=1748135077>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_wp_core_block_css_files>_transient_wp_core_block_css_files</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_transient_wp_core_block_css_files id=_transient_wp_core_block_css_files value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=_transient_wp_styles_for_blocks>_transient_wp_styles_for_blocks</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=_transient_wp_styles_for_blocks id=_transient_wp_styles_for_blocks value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=active_plugins>active_plugins</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=active_plugins id=active_plugins value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=admin_email>admin_email</label></th>
<td>
 <input class="regular-text all-options" type=text name=admin_email id=admin_email value=andrewls.75000@gmail.com>
 </td>
</tr>
<tr>
 <th scope=row><label for=admin_email_lifespan>admin_email_lifespan</label></th>
<td>
 <input class="regular-text all-options" type=text name=admin_email_lifespan id=admin_email_lifespan value=1763643292>
 </td>
</tr>
<tr>
 <th scope=row><label for=auto_plugin_theme_update_emails>auto_plugin_theme_update_emails</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=auto_plugin_theme_update_emails id=auto_plugin_theme_update_emails value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=auto_update_core_dev>auto_update_core_dev</label></th>
<td>
 <input class="regular-text all-options" type=text name=auto_update_core_dev id=auto_update_core_dev value=enabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=auto_update_core_major>auto_update_core_major</label></th>
<td>
 <input class="regular-text all-options" type=text name=auto_update_core_major id=auto_update_core_major value=enabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=auto_update_core_minor>auto_update_core_minor</label></th>
<td>
 <input class="regular-text all-options" type=text name=auto_update_core_minor id=auto_update_core_minor value=enabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=avatar_default>avatar_default</label></th>
<td>
 <input class="regular-text all-options" type=text name=avatar_default id=avatar_default value=mystery>
 </td>
</tr>
<tr>
 <th scope=row><label for=avatar_rating>avatar_rating</label></th>
<td>
 <input class="regular-text all-options" type=text name=avatar_rating id=avatar_rating value=G>
 </td>
</tr>
<tr>
 <th scope=row><label for=blog_charset>blog_charset</label></th>
<td>
 <input class="regular-text all-options" type=text name=blog_charset id=blog_charset value=UTF-8>
 </td>
</tr>
<tr>
 <th scope=row><label for=blog_public>blog_public</label></th>
<td>
 <input class="regular-text all-options" type=text name=blog_public id=blog_public value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=blogdescription>blogdescription</label></th>
<td>
 <input class="regular-text all-options" type=text name=blogdescription id=blogdescription value>
 </td>
</tr>
<tr>
 <th scope=row><label for=blogname>blogname</label></th>
<td>
 <input class="regular-text all-options" type=text name=blogname id=blogname value=Wordpress>
 </td>
</tr>
<tr>
 <th scope=row><label for=can_compress_scripts>can_compress_scripts</label></th>
<td>
 <input class="regular-text all-options" type=text name=can_compress_scripts id=can_compress_scripts value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=category_base>category_base</label></th>
<td>
 <input class="regular-text all-options" type=text name=category_base id=category_base value>
 </td>
</tr>
<tr>
 <th scope=row><label for=category_children>category_children</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=category_children id=category_children value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=close_comments_days_old>close_comments_days_old</label></th>
<td>
 <input class="regular-text all-options" type=text name=close_comments_days_old id=close_comments_days_old value=14>
 </td>
</tr>
<tr>
 <th scope=row><label for=close_comments_for_old_posts>close_comments_for_old_posts</label></th>
<td>
 <input class="regular-text all-options" type=text name=close_comments_for_old_posts id=close_comments_for_old_posts value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=comment_max_links>comment_max_links</label></th>
<td>
 <input class="regular-text all-options" type=text name=comment_max_links id=comment_max_links value=2>
 </td>
</tr>
<tr>
 <th scope=row><label for=comment_moderation>comment_moderation</label></th>
<td>
 <input class="regular-text all-options" type=text name=comment_moderation id=comment_moderation value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=comment_order>comment_order</label></th>
<td>
 <input class="regular-text all-options" type=text name=comment_order id=comment_order value=asc>
 </td>
</tr>
<tr>
 <th scope=row><label for=comment_previously_approved>comment_previously_approved</label></th>
<td>
 <input class="regular-text all-options" type=text name=comment_previously_approved id=comment_previously_approved value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=comment_registration>comment_registration</label></th>
<td>
 <input class="regular-text all-options" type=text name=comment_registration id=comment_registration value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=comments_notify>comments_notify</label></th>
<td>
 <input class="regular-text all-options" type=text name=comments_notify id=comments_notify value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=comments_per_page>comments_per_page</label></th>
<td>
 <input class="regular-text all-options" type=text name=comments_per_page id=comments_per_page value=50>
 </td>
</tr>
<tr>
 <th scope=row><label for=cron>cron</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=cron id=cron value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=date_format>date_format</label></th>
<td>
 <input class="regular-text all-options" type=text name=date_format id=date_format value="F j, Y">
 </td>
</tr>
<tr>
 <th scope=row><label for=db_version>db_version</label></th>
<td>
 <input class="regular-text all-options" type=text name=db_version id=db_version value=58975>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_category>default_category</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_category id=default_category value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_comment_status>default_comment_status</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_comment_status id=default_comment_status value=open>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_comments_page>default_comments_page</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_comments_page id=default_comments_page value=newest>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_email_category>default_email_category</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_email_category id=default_email_category value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_link_category>default_link_category</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_link_category id=default_link_category value=2>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_ping_status>default_ping_status</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_ping_status id=default_ping_status value=open>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_pingback_flag>default_pingback_flag</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_pingback_flag id=default_pingback_flag value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_post_format>default_post_format</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_post_format id=default_post_format value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=default_role>default_role</label></th>
<td>
 <input class="regular-text all-options" type=text name=default_role id=default_role value=subscriber>
 </td>
</tr>
<tr>
 <th scope=row><label for=disallowed_keys>disallowed_keys</label></th>
<td>
 <input class="regular-text all-options" type=text name=disallowed_keys id=disallowed_keys value>
 </td>
</tr>
<tr>
 <th scope=row><label for=finished_splitting_shared_terms>finished_splitting_shared_terms</label></th>
<td>
 <input class="regular-text all-options" type=text name=finished_splitting_shared_terms id=finished_splitting_shared_terms value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=fresh_site>fresh_site</label></th>
<td>
 <input class="regular-text all-options" type=text name=fresh_site id=fresh_site value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=gmt_offset>gmt_offset</label></th>
<td>
 <input class="regular-text all-options" type=text name=gmt_offset id=gmt_offset value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=hack_file>hack_file</label></th>
<td>
 <input class="regular-text all-options" type=text name=hack_file id=hack_file value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=home>home</label></th>
<td>
 <input class="regular-text all-options" type=text name=home id=home value=http://<?php echo FAKE_SITE_URL; ?>>
 </td>
</tr>
<tr>
 <th scope=row><label for=html_type>html_type</label></th>
<td>
 <input class="regular-text all-options" type=text name=html_type id=html_type value=text/html>
 </td>
</tr>
<tr>
 <th scope=row><label for=image_default_align>image_default_align</label></th>
<td>
 <input class="regular-text all-options" type=text name=image_default_align id=image_default_align value>
 </td>
</tr>
<tr>
 <th scope=row><label for=image_default_link_type>image_default_link_type</label></th>
<td>
 <input class="regular-text all-options" type=text name=image_default_link_type id=image_default_link_type value=none>
 </td>
</tr>
<tr>
 <th scope=row><label for=image_default_size>image_default_size</label></th>
<td>
 <input class="regular-text all-options" type=text name=image_default_size id=image_default_size value>
 </td>
</tr>
<tr>
 <th scope=row><label for=initial_db_version>initial_db_version</label></th>
<td>
 <input class="regular-text all-options" type=text name=initial_db_version id=initial_db_version value=58975>
 </td>
</tr>
<tr>
 <th scope=row><label for=large_size_h>large_size_h</label></th>
<td>
 <input class="regular-text all-options" type=text name=large_size_h id=large_size_h value=1024>
 </td>
</tr>
<tr>
 <th scope=row><label for=large_size_w>large_size_w</label></th>
<td>
 <input class="regular-text all-options" type=text name=large_size_w id=large_size_w value=1024>
 </td>
</tr>
<tr>
 <th scope=row><label for=link_manager_enabled>link_manager_enabled</label></th>
<td>
 <input class="regular-text all-options" type=text name=link_manager_enabled id=link_manager_enabled value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=links_updated_date_format>links_updated_date_format</label></th>
<td>
 <input class="regular-text all-options" type=text name=links_updated_date_format id=links_updated_date_format value="F j, Y g:i a">
 </td>
</tr>
<tr>
 <th scope=row><label for=mailserver_login>mailserver_login</label></th>
<td>
 <input class="regular-text all-options" type=text name=mailserver_login id=mailserver_login value=login@example.com>
 </td>
</tr>
<tr>
 <th scope=row><label for=mailserver_pass>mailserver_pass</label></th>
<td>
 <input class="regular-text all-options" type=text name=mailserver_pass id=mailserver_pass value>
 </td>
</tr>
<tr>
 <th scope=row><label for=mailserver_port>mailserver_port</label></th>
<td>
 <input class="regular-text all-options" type=text name=mailserver_port id=mailserver_port value=110>
 </td>
</tr>
<tr>
 <th scope=row><label for=mailserver_url>mailserver_url</label></th>
<td>
 <input class="regular-text all-options" type=text name=mailserver_url id=mailserver_url value=mail.example.com>
 </td>
</tr>
<tr>
 <th scope=row><label for=medium_large_size_h>medium_large_size_h</label></th>
<td>
 <input class="regular-text all-options" type=text name=medium_large_size_h id=medium_large_size_h value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=medium_large_size_w>medium_large_size_w</label></th>
<td>
 <input class="regular-text all-options" type=text name=medium_large_size_w id=medium_large_size_w value=768>
 </td>
</tr>
<tr>
 <th scope=row><label for=medium_size_h>medium_size_h</label></th>
<td>
 <input class="regular-text all-options" type=text name=medium_size_h id=medium_size_h value=300>
 </td>
</tr>
<tr>
 <th scope=row><label for=medium_size_w>medium_size_w</label></th>
<td>
 <input class="regular-text all-options" type=text name=medium_size_w id=medium_size_w value=300>
 </td>
</tr>
<tr>
 <th scope=row><label for=moderation_keys>moderation_keys</label></th>
<td>
 <input class="regular-text all-options" type=text name=moderation_keys id=moderation_keys value>
 </td>
</tr>
<tr>
 <th scope=row><label for=moderation_notify>moderation_notify</label></th>
<td>
 <input class="regular-text all-options" type=text name=moderation_notify id=moderation_notify value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_fs_first_time_active>njt_fs_first_time_active</label></th>
<td>
 <input class="regular-text all-options" type=text name=njt_fs_first_time_active id=njt_fs_first_time_active value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_fs_review>njt_fs_review</label></th>
<td>
 <input class="regular-text all-options" type=text name=njt_fs_review id=njt_fs_review value=1748351426>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_fs_selector_themes>njt_fs_selector_themes</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=njt_fs_selector_themes id=njt_fs_selector_themes value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_fs_settings>njt_fs_settings</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=njt_fs_settings id=njt_fs_settings value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_fs_version>njt_fs_version</label></th>
<td>
 <input class="regular-text all-options" type=text name=njt_fs_version id=njt_fs_version value=1.8.7>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_notification_filebird_cross>njt_notification_filebird_cross</label></th>
<td>
 <input class="regular-text all-options" type=text name=njt_notification_filebird_cross id=njt_notification_filebird_cross value=1748178625>
 </td>
</tr>
<tr>
 <th scope=row><label for=njt_popup_filebird_cross>njt_popup_filebird_cross</label></th>
<td>
 <input class="regular-text all-options" type=text name=njt_popup_filebird_cross id=njt_popup_filebird_cross value=1748178625>
 </td>
</tr>
<tr>
 <th scope=row><label for=page_comments>page_comments</label></th>
<td>
 <input class="regular-text all-options" type=text name=page_comments id=page_comments value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=page_for_posts>page_for_posts</label></th>
<td>
 <input class="regular-text all-options" type=text name=page_for_posts id=page_for_posts value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=page_on_front>page_on_front</label></th>
<td>
 <input class="regular-text all-options" type=text name=page_on_front id=page_on_front value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=permalink_structure>permalink_structure</label></th>
<td>
 <input class="regular-text all-options" type=text name=permalink_structure id=permalink_structure value>
 </td>
</tr>
<tr>
 <th scope=row><label for=ping_sites>ping_sites</label></th>
<td>
 <input class="regular-text all-options" type=text name=ping_sites id=ping_sites value=http://rpc.pingomatic.com/>
 </td>
</tr>
<tr>
 <th scope=row><label for=posts_per_page>posts_per_page</label></th>
<td>
 <input class="regular-text all-options" type=text name=posts_per_page id=posts_per_page value=10>
 </td>
</tr>
<tr>
 <th scope=row><label for=posts_per_rss>posts_per_rss</label></th>
<td>
 <input class="regular-text all-options" type=text name=posts_per_rss id=posts_per_rss value=10>
 </td>
</tr>
<tr>
 <th scope=row><label for=recently_activated>recently_activated</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=recently_activated id=recently_activated value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=recently_edited>recently_edited</label></th>
<td>
 <input class="regular-text all-options" type=text name=recently_edited id=recently_edited value>
 </td>
</tr>
<tr>
 <th scope=row><label for=require_name_email>require_name_email</label></th>
<td>
 <input class="regular-text all-options" type=text name=require_name_email id=require_name_email value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=rewrite_rules>rewrite_rules</label></th>
<td>
 <input class="regular-text all-options" type=text name=rewrite_rules id=rewrite_rules value>
 </td>
</tr>
<tr>
 <th scope=row><label for=rss_use_excerpt>rss_use_excerpt</label></th>
<td>
 <input class="regular-text all-options" type=text name=rss_use_excerpt id=rss_use_excerpt value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=show_avatars>show_avatars</label></th>
<td>
 <input class="regular-text all-options" type=text name=show_avatars id=show_avatars value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=show_comments_cookies_opt_in>show_comments_cookies_opt_in</label></th>
<td>
 <input class="regular-text all-options" type=text name=show_comments_cookies_opt_in id=show_comments_cookies_opt_in value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=show_on_front>show_on_front</label></th>
<td>
 <input class="regular-text all-options" type=text name=show_on_front id=show_on_front value=posts>
 </td>
</tr>
<tr>
 <th scope=row><label for=sidebars_widgets>sidebars_widgets</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=sidebars_widgets id=sidebars_widgets value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=site_icon>site_icon</label></th>
<td>
 <input class="regular-text all-options" type=text name=site_icon id=site_icon value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=siteurl>siteurl</label></th>
<td>
 <input class="regular-text all-options" type=text name=siteurl id=siteurl value=http://<?php echo FAKE_SITE_URL; ?>>
 </td>
</tr>
<tr>
 <th scope=row><label for=start_of_week>start_of_week</label></th>
<td>
 <input class="regular-text all-options" type=text name=start_of_week id=start_of_week value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=sticky_posts>sticky_posts</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=sticky_posts id=sticky_posts value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=stylesheet>stylesheet</label></th>
<td>
 <input class="regular-text all-options" type=text name=stylesheet id=stylesheet value=twentytwentyfive>
 </td>
</tr>
<tr>
 <th scope=row><label for=tag_base>tag_base</label></th>
<td>
 <input class="regular-text all-options" type=text name=tag_base id=tag_base value>
 </td>
</tr>
<tr>
 <th scope=row><label for=template>template</label></th>
<td>
 <input class="regular-text all-options" type=text name=template id=template value=twentytwentyfive>
 </td>
</tr>
<tr>
 <th scope=row><label for=theme_mods_twentytwentyfive>theme_mods_twentytwentyfive</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=theme_mods_twentytwentyfive id=theme_mods_twentytwentyfive value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=thread_comments>thread_comments</label></th>
<td>
 <input class="regular-text all-options" type=text name=thread_comments id=thread_comments value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=thread_comments_depth>thread_comments_depth</label></th>
<td>
 <input class="regular-text all-options" type=text name=thread_comments_depth id=thread_comments_depth value=5>
 </td>
</tr>
<tr>
 <th scope=row><label for=thumbnail_crop>thumbnail_crop</label></th>
<td>
 <input class="regular-text all-options" type=text name=thumbnail_crop id=thumbnail_crop value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=thumbnail_size_h>thumbnail_size_h</label></th>
<td>
 <input class="regular-text all-options" type=text name=thumbnail_size_h id=thumbnail_size_h value=150>
 </td>
</tr>
<tr>
 <th scope=row><label for=thumbnail_size_w>thumbnail_size_w</label></th>
<td>
 <input class="regular-text all-options" type=text name=thumbnail_size_w id=thumbnail_size_w value=150>
 </td>
</tr>
<tr>
 <th scope=row><label for=time_format>time_format</label></th>
<td>
 <input class="regular-text all-options" type=text name=time_format id=time_format value="g:i a">
 </td>
</tr>
<tr>
 <th scope=row><label for=timezone_string>timezone_string</label></th>
<td>
 <input class="regular-text all-options" type=text name=timezone_string id=timezone_string value>
 </td>
</tr>
<tr>
 <th scope=row><label for=uninstall_plugins>uninstall_plugins</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=uninstall_plugins id=uninstall_plugins value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=upload_path>upload_path</label></th>
<td>
 <input class="regular-text all-options" type=text name=upload_path id=upload_path value>
 </td>
</tr>
<tr>
 <th scope=row><label for=upload_url_path>upload_url_path</label></th>
<td>
 <input class="regular-text all-options" type=text name=upload_url_path id=upload_url_path value>
 </td>
</tr>
<tr>
 <th scope=row><label for=uploads_use_yearmonth_folders>uploads_use_yearmonth_folders</label></th>
<td>
 <input class="regular-text all-options" type=text name=uploads_use_yearmonth_folders id=uploads_use_yearmonth_folders value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=use_balanceTags>use_balanceTags</label></th>
<td>
 <input class="regular-text all-options" type=text name=use_balanceTags id=use_balanceTags value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=use_smilies>use_smilies</label></th>
<td>
 <input class="regular-text all-options" type=text name=use_smilies id=use_smilies value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=use_trackback>use_trackback</label></th>
<td>
 <input class="regular-text all-options" type=text name=use_trackback id=use_trackback value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=user_count>user_count</label></th>
<td>
 <input class="regular-text all-options" type=text name=user_count id=user_count value=1>
 </td>
</tr>
<tr>
 <th scope=row><label for=users_can_register>users_can_register</label></th>
<td>
 <input class="regular-text all-options" type=text name=users_can_register id=users_can_register value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_archives>widget_archives</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_archives id=widget_archives value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_block>widget_block</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_block id=widget_block value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_calendar>widget_calendar</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_calendar id=widget_calendar value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_categories>widget_categories</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_categories id=widget_categories value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_custom_html>widget_custom_html</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_custom_html id=widget_custom_html value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_media_audio>widget_media_audio</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_media_audio id=widget_media_audio value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_media_gallery>widget_media_gallery</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_media_gallery id=widget_media_gallery value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_media_image>widget_media_image</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_media_image id=widget_media_image value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_media_video>widget_media_video</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_media_video id=widget_media_video value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_meta>widget_meta</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_meta id=widget_meta value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_nav_menu>widget_nav_menu</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_nav_menu id=widget_nav_menu value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_pages>widget_pages</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_pages id=widget_pages value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_recent-comments>widget_recent-comments</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_recent-comments id=widget_recent-comments value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_recent-posts>widget_recent-posts</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_recent-posts id=widget_recent-posts value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_rss>widget_rss</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_rss id=widget_rss value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_search>widget_search</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_search id=widget_search value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_tag_cloud>widget_tag_cloud</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_tag_cloud id=widget_tag_cloud value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=widget_text>widget_text</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=widget_text id=widget_text value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=wp_9494548356user_roles>wp_9494548356user_roles</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=wp_9494548356user_roles id=wp_9494548356user_roles value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=wp_attachment_pages_enabled>wp_attachment_pages_enabled</label></th>
<td>
 <input class="regular-text all-options" type=text name=wp_attachment_pages_enabled id=wp_attachment_pages_enabled value=0>
 </td>
</tr>
<tr>
 <th scope=row><label for=wp_force_deactivated_plugins>wp_force_deactivated_plugins</label></th>
<td>
 <input class="regular-text all-options disabled" type=text name=wp_force_deactivated_plugins id=wp_force_deactivated_plugins value="SERIALIZED DATA" disabled>
 </td>
</tr>
<tr>
 <th scope=row><label for=wp_page_for_privacy_policy>wp_page_for_privacy_policy</label></th>
<td>
 <input class="regular-text all-options" type=text name=wp_page_for_privacy_policy id=wp_page_for_privacy_policy value=3>
 </td>
</tr>
</table>
<p class=submit><input type=submit name=Update id=Update class="button button-primary" value="Save Changes"></p>
</form>
</div>
<div class=clear></div></div>
<div class=clear></div></div>
<div class=clear></div></div>
<div id=wpfooter role=contentinfo>
 <p id=footer-left class=alignleft>
 <span id=footer-thankyou>Thank you for creating with <a href=https://wordpress.org/>WordPress</a>.</span>	</p>
 <p id=footer-upgrade class=alignright>
 <strong><a href=update-core.php>Get Version 6.8.1</a></strong>	</p>
 <div class=clear></div>
</div>
 <div id=wp-auth-check-wrap class=hidden>
 <div id=wp-auth-check-bg></div>
 <div id=wp-auth-check>
 <button type=button class="wp-auth-check-close button-link"><span class=screen-reader-text>
 Close dialog </span></button>
 <div id=wp-auth-check-form class=loading data-src="../wp-login.php?interim-login=1&amp;wp_lang=en_US"></div>
 <div class=wp-auth-fallback>
 <p><b class=wp-auth-fallback-expired tabindex=0>Session expired</b></p>
 <p><a href=../wp-login.php target=_blank>Please log in again.</a>
 The login page will open in a new tab. After logging in you can close it and return to this page.</p>
 </div>
 </div>
 </div>
 
<div class=clear></div></div>
<p id=a11y-speak-intro-text class="a11y-speak-intro-text sf-hidden" style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important hidden>Notifications<div id=a11y-speak-assertive class=a11y-speak-region style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important aria-live=assertive aria-relevant="additions text" aria-atomic=true></div><div id=a11y-speak-polite class=a11y-speak-region style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important aria-live=polite aria-relevant="additions text" aria-atomic=true></div>
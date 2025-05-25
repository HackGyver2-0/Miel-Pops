<?php
require_once(__DIR__ . '/../MielPops_inc/config.php');
require_once(__DIR__ . '/../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><meta charset=utf-8>
<title>Edit Themes ‹ wordpress — WordPress</title>
<style>/*! This file is auto-generated */.dashicons,.dashicons-before:before{font-family:dashicons;display:inline-block;line-height:1;font-weight:400;font-style:normal;speak:never;text-decoration:inherit;text-transform:none;text-rendering:auto;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;width:20px;height:20px;font-size:20px;vertical-align:top;text-align:center;transition:color .1s ease-in}.dashicons-admin-appearance:before{content:""}.dashicons-admin-comments:before{content:""}.dashicons-admin-media:before{content:""}.dashicons-admin-page:before{content:""}.dashicons-admin-plugins:before{content:""}.dashicons-admin-post:before{content:""}.dashicons-admin-settings:before{content:""}.dashicons-admin-tools:before{content:""}.dashicons-admin-users:before{content:""}.dashicons-dashboard:before{content:""}/*! This file is auto-generated */html{--wp-admin--admin-bar--height:32px;scroll-padding-top:var(--wp-admin--admin-bar--height)}#wpadminbar *{height:auto;width:auto;margin:0;padding:0;position:static;text-shadow:none;text-transform:none;letter-spacing:normal;font-size:13px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;font-style:normal;line-height:2.46153846;border-radius:0;box-sizing:content-box;transition:none;-webkit-font-smoothing:subpixel-antialiased;-moz-osx-font-smoothing:auto}#wpadminbar a.ab-item,#wpadminbar>#wp-toolbar span.ab-label{color:#f0f0f1}#wpadminbar #wp-admin-bar-site-name a.ab-item{white-space:nowrap}#wpadminbar ul li:after,#wpadminbar ul li:before{content:normal}#wpadminbar a,#wpadminbar a img,#wpadminbar a img:hover,#wpadminbar a:hover{border:none;text-decoration:none;background:0 0;box-shadow:none}#wpadminbar a:active,#wpadminbar a:focus,#wpadminbar div{box-shadow:none}#wpadminbar a:focus{outline-offset:-1px}#wpadminbar{direction:ltr;color:#c3c4c7;font-size:13px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;line-height:2.46153846;height:32px;position:fixed;top:0;left:0;width:100%;min-width:600px;z-index:99999;background:#1d2327;outline:1px solid transparent}#wpadminbar .ab-sub-wrapper,#wpadminbar ul,#wpadminbar ul li{background:0 0;clear:none;list-style:none;margin:0;padding:0;position:relative;text-indent:0;z-index:99999}#wpadminbar ul#wp-admin-bar-root-default>li{margin-right:0}#wpadminbar .quicklinks ul{text-align:left}#wpadminbar li{float:left}#wpadminbar .quicklinks a{height:32px;display:block;padding:0 10px;margin:0}#wpadminbar .quicklinks>ul>li>a{padding:0 8px 0 7px}#wpadminbar .menupop .ab-sub-wrapper{margin:0;padding:0;box-shadow:0 3px 5px rgba(0,0,0,.2);background:#2c3338;display:none;position:absolute;float:none}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{min-width:100%}#wpadminbar .ab-top-secondary .menupop .ab-sub-wrapper{right:0;left:auto}#wpadminbar .ab-submenu{padding:6px 0}#wpadminbar .quicklinks .menupop ul li{float:none}#wpadminbar .quicklinks .menupop ul li .ab-item{line-height:2;height:26px;white-space:nowrap;min-width:140px}#wpadminbar .ab-top-menu>li.hover>.ab-item,#wpadminbar.nojq .quicklinks .ab-top-menu>li>.ab-item:focus,#wpadminbar:not(.mobile) .ab-top-menu>li:hover>.ab-item,#wpadminbar:not(.mobile) .ab-top-menu>li>.ab-item:focus{background:#2c3338;color:#72aee6}#wpadminbar:not(.mobile)>#wp-toolbar a:focus span.ab-label,#wpadminbar:not(.mobile)>#wp-toolbar li:hover span.ab-label,#wpadminbar>#wp-toolbar li.hover span.ab-label{color:#72aee6}#wpadminbar .ab-item:before,#wpadminbar>#wp-toolbar>#wp-admin-bar-root-default .ab-icon{position:relative;float:left;font:normal 20px/1 dashicons;speak:never;padding:4px 0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;background-image:none!important;margin-right:6px}#wpadminbar #adminbarsearch:before,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{color:#a7aaad;color:rgba(240,246,252,.6)}#wpadminbar #adminbarsearch:before,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{position:relative;transition:color .1s ease-in-out}#wpadminbar .ab-label{display:inline-block;height:32px}#wpadminbar .quicklinks .menupop ul li a{color:rgba(240,246,252,.7)}#wpadminbar .quicklinks .ab-sub-wrapper .menupop.hover>a,#wpadminbar .quicklinks .menupop ul li a:focus,#wpadminbar .quicklinks .menupop ul li a:focus strong,#wpadminbar .quicklinks .menupop ul li a:hover,#wpadminbar .quicklinks .menupop ul li a:hover strong,#wpadminbar .quicklinks .menupop.hover ul li a:focus,#wpadminbar .quicklinks .menupop.hover ul li a:hover,#wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:focus,#wpadminbar .quicklinks .menupop.hover ul li div[tabindex]:hover,#wpadminbar li #adminbarsearch.adminbar-focused:before,#wpadminbar li .ab-item:focus .ab-icon:before,#wpadminbar li .ab-item:focus:before,#wpadminbar li a:focus .ab-icon:before,#wpadminbar li.hover .ab-icon:before,#wpadminbar li.hover .ab-item:before,#wpadminbar li:hover #adminbarsearch:before,#wpadminbar li:hover .ab-icon:before,#wpadminbar li:hover .ab-item:before,#wpadminbar.nojs .quicklinks .menupop:hover ul li a:focus,#wpadminbar.nojs .quicklinks .menupop:hover ul li a:hover{color:#72aee6}#wpadminbar .quicklinks .menupop ul.ab-sub-secondary{display:block;position:relative;right:auto;margin:0;box-shadow:none}#wpadminbar .quicklinks .menupop ul.ab-sub-secondary{background:#3c434a}#wpadminbar .quicklinks .menupop .ab-sub-secondary>li .ab-item:focus a,#wpadminbar .quicklinks .menupop .ab-sub-secondary>li>a:hover{color:#72aee6}#wpadminbar .ab-top-secondary{float:right}#wpadminbar ul li:last-child,#wpadminbar ul li:last-child .ab-item{box-shadow:none}#wp-admin-bar-my-account:not(.with-avatar)>.ab-item{display:inline-block}#wp-admin-bar-my-account>.ab-item:before{content:"";top:2px;float:right;margin-left:6px;margin-right:0}#wp-admin-bar-my-account.with-avatar>.ab-item:before{display:none;content:none}#wpadminbar #wp-admin-bar-user-actions>li{margin-right:16px}#wpadminbar #wp-admin-bar-user-actions.ab-submenu{padding:6px 0 12px}#wpadminbar #wp-admin-bar-my-account.with-avatar #wp-admin-bar-user-actions>li{margin-left:88px}#wpadminbar #wp-admin-bar-user-info{margin-top:6px;margin-bottom:15px;height:auto;background:0 0}#wp-admin-bar-user-info .avatar{position:absolute;left:-72px;top:4px;width:64px;height:64px}#wpadminbar #wp-admin-bar-user-info a{background:0 0;height:auto}#wpadminbar #wp-admin-bar-user-info span{background:0 0;padding:0;height:18px}#wpadminbar #wp-admin-bar-user-info .display-name{display:block}#wpadminbar #wp-admin-bar-my-account.with-avatar>a img{width:auto;height:16px;padding:0;border:1px solid #8c8f94;background:#f0f0f1;line-height:1.84615384;vertical-align:middle;margin:-4px 0 0 6px;float:none;display:inline}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon{width:15px;height:20px}#wpadminbar #wp-admin-bar-wp-logo>.ab-item{padding:0 7px}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{content:"";top:2px}#wpadminbar #wp-admin-bar-my-sites>.ab-item:before,#wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:"";top:2px}#wpadminbar #wp-admin-bar-site-editor>.ab-item:before{content:"";top:2px}#wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:""}.wp-admin #wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:""}#wpadminbar #wp-admin-bar-comments .ab-icon:before{content:"";top:3px}#wpadminbar #wp-admin-bar-comments .count-0{opacity:.5}#wpadminbar #wp-admin-bar-new-content .ab-icon:before{content:"";top:4px}#wpadminbar #wp-admin-bar-updates .ab-icon:before{content:"";top:2px}@media (prefers-reduced-motion:reduce){}#wpadminbar .screen-reader-text{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}@media screen and (max-width:782px){html{--wp-admin--admin-bar--height:46px}html #wpadminbar{height:46px;min-width:240px}#wpadminbar *{font-size:14px;font-weight:400;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;line-height:2.28571428}#wpadminbar .quicklinks>ul>li>a{padding:0;height:46px;line-height:3.28571428;width:auto}#wpadminbar .ab-icon{font:40px/1 dashicons!important;margin:0;width:52px;height:46px;text-align:center}#wpadminbar .ab-icon:before{text-align:center}#wpadminbar .ab-submenu{padding:0}#wpadminbar #wp-admin-bar-my-account a.ab-item,#wpadminbar #wp-admin-bar-site-name a.ab-item{text-overflow:clip}#wpadminbar .quicklinks .menupop ul li .ab-item{line-height:1.6}#wpadminbar .ab-label{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper .ab-item{font-size:16px;padding:8px 16px}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper a:empty{display:none}#wpadminbar #wp-admin-bar-wp-logo>.ab-item{padding:0}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon{width:52px;height:46px;text-align:center;vertical-align:top}#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{font:28px/1 dashicons!important;top:-3px}#wpadminbar .ab-icon,#wpadminbar .ab-item:before{padding:0}#wpadminbar #wp-admin-bar-my-account>.ab-item,#wpadminbar #wp-admin-bar-site-editor>.ab-item,#wpadminbar #wp-admin-bar-site-name>.ab-item{text-indent:100%;white-space:nowrap;overflow:hidden;width:52px;padding:0;color:#a7aaad;position:relative}#wpadminbar .ab-item:before,#wpadminbar>#wp-toolbar>#wp-admin-bar-root-default .ab-icon{padding:0;margin-right:0}#wpadminbar #wp-admin-bar-customize>.ab-item:before,#wpadminbar #wp-admin-bar-edit>.ab-item:before,#wpadminbar #wp-admin-bar-my-account>.ab-item:before,#wpadminbar #wp-admin-bar-my-sites>.ab-item:before,#wpadminbar #wp-admin-bar-site-editor>.ab-item:before,#wpadminbar #wp-admin-bar-site-name>.ab-item:before{display:block;text-indent:0;font:normal 32px/1 dashicons;speak:never;top:7px;width:52px;text-align:center;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}#wpadminbar #wp-admin-bar-new-content .ab-icon:before{top:0;line-height:1.26;height:46px!important;text-align:center;width:52px;display:block}#wpadminbar #wp-admin-bar-updates{text-align:center}#wpadminbar #wp-admin-bar-updates .ab-icon:before{top:3px}#wpadminbar #wp-admin-bar-comments .ab-icon{margin:0}#wpadminbar #wp-admin-bar-comments .ab-icon:before{display:block;font-size:34px;height:46px;line-height:1.38235294;top:0}#wpadminbar .quicklinks li#wp-admin-bar-my-account.with-avatar>a img{position:absolute;top:13px;right:10px;width:26px;height:26px}#wpadminbar #wp-admin-bar-user-actions.ab-submenu{padding:0}#wpadminbar #wp-admin-bar-user-actions.ab-submenu img.avatar{display:none}#wpadminbar #wp-admin-bar-my-account.with-avatar #wp-admin-bar-user-actions>li{margin:0}#wpadminbar #wp-admin-bar-user-info .display-name{height:auto;font-size:16px;line-height:1.5;color:#f0f0f1}#wpadminbar #wp-admin-bar-user-info a{padding-top:4px}#wpadminbar li#wp-admin-bar-comments,#wpadminbar li#wp-admin-bar-menu-toggle,#wpadminbar li#wp-admin-bar-my-account,#wpadminbar li#wp-admin-bar-new-content,#wpadminbar li#wp-admin-bar-site-editor,#wpadminbar li#wp-admin-bar-site-name,#wpadminbar li#wp-admin-bar-updates,#wpadminbar li#wp-admin-bar-wp-logo{display:block}#wpadminbar li.hover ul li,#wpadminbar li:hover ul li,#wpadminbar li:hover ul li:hover ul li{display:list-item}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{min-width:fit-content}#wpadminbar ul#wp-admin-bar-root-default>li{margin-right:0}#wpadminbar #wp-admin-bar-comments,#wpadminbar #wp-admin-bar-my-account,#wpadminbar #wp-admin-bar-new-content,#wpadminbar #wp-admin-bar-site-name,#wpadminbar #wp-admin-bar-updates,#wpadminbar #wp-admin-bar-wp-logo,#wpadminbar .ab-top-menu,#wpadminbar .ab-top-secondary{position:static}}@media screen and (max-width:600px){#wpadminbar{position:absolute}#wpadminbar .ab-top-menu>.menupop>.ab-sub-wrapper{width:100%;left:0}#wpadminbar #wp-admin-bar-wp-logo.menupop .ab-sub-wrapper{margin-left:0}#wpadminbar li#wp-admin-bar-updates,#wpadminbar li#wp-admin-bar-wp-logo{display:none}}@media screen and (max-width:400px){#wpadminbar li#wp-admin-bar-comments{display:none}}/*! This file is auto-generated */.CodeMirror{text-align:left}.wrap .CodeMirror .CodeMirror-linenumber{color:#646970}/*! This file is auto-generated */#wpwrap{height:auto;min-height:100%;width:100%;position:relative;-webkit-font-smoothing:subpixel-antialiased}#wpcontent{height:100%;padding-left:20px}#wpcontent,#wpfooter{margin-left:160px}#wpbody-content{padding-bottom:65px;float:left;width:100%;overflow:visible}.alignleft{float:left}.alignright{float:right}.clear{clear:both}.screen-reader-text{border:0;clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}.screen-reader-shortcut{position:absolute;top:-1000em;left:6px;height:auto;width:auto;display:block;font-size:14px;font-weight:600;padding:15px 23px 14px;background:#f0f0f1;color:#2271b1;z-index:100000;line-height:normal}.screen-reader-shortcut:focus{top:-25px;color:#2271b1;box-shadow:0 0 2px 2px rgba(0,0,0,.6);text-decoration:none;outline:2px solid transparent;outline-offset:-2px}.hidden{display:none}body,html{height:100%;margin:0;padding:0}body{background:#f0f0f1;color:#3c434a;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;font-size:13px;line-height:1.4em;min-width:600px}a{color:#2271b1;transition-property:border,background,color;transition-duration:.05s;transition-timing-function:ease-in-out}a,div{outline:0}a:active,a:hover{color:#135e96}.wp-person a:focus .gravatar,a:focus,a:focus .media-icon img,a:focus .plugin-icon{color:#043959;box-shadow:0 0 0 2px #2271b1;outline:2px solid transparent}#adminmenu a:focus{box-shadow:none;outline:1px solid transparent;outline-offset:-1px}.screen-reader-text:focus{box-shadow:none;outline:0}p{font-size:13px;line-height:1.5;margin:1em 0}li{margin-bottom:6px}h1,h2{display:block;font-weight:600}h1{color:#1d2327}h2{color:#1d2327;font-size:1.3em}ul{padding:0}ul{list-style:none}.wrap{margin:10px 20px 0 2px}.wrap h1{font-size:23px;font-weight:400;margin:0;padding:9px 0 4px;line-height:1.3}b,strong{font-weight:600}@media only screen and (max-width:1138px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:782px){}@media only screen and (max-width:320px){}.notice{background:#fff;border:1px solid #c3c4c7;border-left-width:4px;box-shadow:0 1px 1px rgba(0,0,0,.04)}.notice-warning{border-left-color:#dba617}.notice-info{border-left-color:#72aee6}.wrap #templateside .notice{display:block;margin:0;padding:5px 8px;font-weight:600;text-decoration:none}.wrap #templateside span.notice{margin-left:-12px}@media (prefers-reduced-motion:reduce){}.update-nag{display:inline-block;line-height:1.4;padding:11px 15px;font-size:14px;margin:25px 20px 0 2px}#adminmenu a{text-decoration:none}#contextual-help-wrap{margin:0;position:relative}#contextual-help-wrap{overflow:auto;margin-left:0}#screen-meta-links{float:right;margin:0 20px 0 0}#screen-meta{display:none;margin:0 20px -1px 0;position:relative;background-color:#fff;border:1px solid #c3c4c7;border-top:none;box-shadow:0 0 0 transparent}#contextual-help-link-wrap{float:left;margin:0 0 0 6px}#screen-meta-links .screen-meta-toggle{position:relative;top:0}#screen-meta-links .show-settings{border:1px solid #c3c4c7;border-top:none;height:auto;margin-bottom:0;padding:3px 6px 3px 16px;background:#fff;border-radius:0 0 4px 4px;color:#646970;line-height:1.7;box-shadow:0 0 0 transparent;transition:box-shadow .1s linear}#screen-meta-links .show-settings:active,#screen-meta-links .show-settings:focus,#screen-meta-links .show-settings:hover{color:#2c3338}#screen-meta-links .show-settings:focus{border-color:#2271b1;box-shadow:0 0 0 1px #2271b1;outline:2px solid transparent}#screen-meta-links .show-settings:active{transform:none}#screen-meta-links .show-settings:after{right:0;content:"";font:normal 20px/1 dashicons;speak:never;display:inline-block;padding:0 5px 0 0;bottom:2px;position:relative;vertical-align:bottom;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;text-decoration:none}#contextual-help-wrap{padding:0}#contextual-help-columns{position:relative}#contextual-help-back{position:absolute;top:0;bottom:0;left:150px;right:170px;border:1px solid #c3c4c7;border-top:none;border-bottom:none;background:#f0f6fc}.contextual-help-tabs{float:left;width:150px;margin:0}.contextual-help-tabs ul{margin:1em 0}.contextual-help-tabs li{margin-bottom:0;list-style-type:none;border-style:solid;border-width:0 0 0 2px;border-color:transparent}.contextual-help-tabs a{display:block;padding:5px 5px 5px 12px;line-height:1.4;text-decoration:none;border:1px solid transparent;border-right:none;border-left:none}.contextual-help-tabs a:hover{color:#2c3338}.contextual-help-tabs .active{padding:0;margin:0-1px 0 0;border-left:2px solid #72aee6;background:#f0f6fc;box-shadow:0 2px 0 rgba(0,0,0,.02),0 1px 0 rgba(0,0,0,.02)}.contextual-help-tabs .active a{border-color:#c3c4c7;color:#2c3338}.contextual-help-tabs-wrap{padding:0 20px;overflow:auto}.help-tab-content{margin:0 22px 12px 0;line-height:1.6}.help-tab-content.active{display:block}.help-tab-content ul li{list-style-type:disc;margin-left:18px}.contextual-help-sidebar{width:150px;float:right;padding:0 8px 0 12px;overflow:auto}html.wp-toolbar{padding-top:var(--wp-admin--admin-bar--height);box-sizing:border-box;-ms-overflow-style:scrollbar}@media only screen and (max-width:799px){}#adminmenu .wp-submenu li.current,#adminmenu .wp-submenu li.current a,#adminmenu .wp-submenu li.current a:hover{font-weight:600}#wpfooter{position:absolute;bottom:0;left:0;right:0;padding:10px 20px;color:#50575e}#wpfooter p{font-size:13px;margin:0;line-height:1.55}#footer-thankyou{font-style:italic}.spinner{background:url(data:image/gif;base64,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)no-repeat;background-size:20px 20px;display:inline-block;visibility:hidden;vertical-align:middle;opacity:.7;width:20px;height:20px;margin:4px 10px 0}#template>div{margin-right:16em}#template .submit .spinner{float:none}#templateside ul li a{text-decoration:none}br.clear{height:2px;line-height:.15}@media screen and (max-width:771px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:830px){}.alignleft h2{margin:0}#template textarea{font-family:Consolas,Monaco,monospace;font-size:13px;background:#f6f7f7;tab-size:4}#template .CodeMirror,#template textarea{width:100%;min-height:60vh;height:calc(100vh - 295px);border:1px solid #dcdcde;box-sizing:border-box}#templateside>h2{padding-top:6px;padding-bottom:7px;margin:0}#templateside ul{margin:0;padding:0}#templateside>ul{box-sizing:border-box;margin-top:0;overflow:auto;padding:0;min-height:60vh;height:calc(100vh - 295px);background-color:#f6f7f7;border:1px solid #dcdcde;border-left:none}#templateside ul ul{padding-left:12px}#templateside>ul>li>ul[role=group]{padding-left:0}[role=treeitem][aria-expanded=false]>ul{display:none}[role=treeitem] span[aria-hidden]{display:inline;font-family:dashicons;font-size:20px;position:absolute;pointer-events:none}[role=treeitem][aria-expanded=false]>.folder-label .icon:after{content:""}[role=treeitem] .folder-label{display:block;padding:3px 3px 3px 12px;cursor:pointer}[role=treeitem]{outline:0}[role=treeitem] .folder-label.focus,[role=treeitem] a:focus{color:#043959;box-shadow:none;outline:2px solid #2271b1;outline-offset:-2px}.tree-folder{position:relative}[role=treeitem] li{position:relative}.tree-folder .tree-folder::after{content:"";display:block;position:absolute;left:2px;border-left:1px solid #c3c4c7;top:-13px;bottom:10px}.tree-folder>li::before{content:"";position:absolute;display:block;border-left:1px solid #c3c4c7;left:2px;top:-5px;height:18px;width:7px;border-bottom:1px solid #c3c4c7}.tree-folder>li::after{content:"";position:absolute;display:block;border-left:1px solid #c3c4c7;left:2px;bottom:-7px;top:0}#templateside .current-file{margin:-4px 0-2px}.tree-folder li:last-child>.tree-folder::after,.tree-folder>li:last-child::after{display:none}#theme-plugin-editor-label,#theme-plugin-editor-selector{font-weight:600}#theme-plugin-editor-label{display:inline-block;margin-bottom:1em}#template textarea{direction:ltr}.fileedit-sub #theme{max-width:40%}.fileedit-sub .alignright{text-align:right}#template p{width:97%}#template .submit{margin-top:1em;padding:0}#templateside{float:right;width:16em;word-wrap:break-word}#templateside li{margin:4px 0}#templateside li:not(.howto) a,.theme-editor-php .highlight{display:block;padding:3px 0 3px 12px;text-decoration:none}#templateside li.current-file>a{padding-bottom:0}#templateside li:not(.howto)>a:first-of-type{padding-top:0}.nonessential{color:#646970;font-size:11px;font-style:italic;padding-left:12px}.fileedit-sub{padding:10px 0 8px;line-height:180%}/*!
 * jQuery UI Draggable/Sortable 1.11.4
 * http://jqueryui.com
 *
 * Copyright jQuery Foundation and other contributors
 * Released under the MIT license.
 * http://jquery.org/license
 */@media only screen and (max-width:599px){}@media only screen and (min-width:600px){}@media only screen and (min-width:600px) and (max-width:699px){}@media only screen and (min-width:700px) and (max-width:1199px){}@media only screen and (min-width:1200px) and (max-width:1399px){}@media only screen and (min-width:1400px) and (max-width:1599px){}@media only screen and (min-width:1600px){}@media print,(min-resolution:120dpi){.spinner{background-image:url(data:image/gif;base64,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)}}@media screen and (max-width:782px){html.wp-toolbar{padding-top:var(--wp-admin--admin-bar--height)}.screen-reader-shortcut:focus{top:-39px}body{min-width:240px;overflow-x:hidden}body *{-webkit-tap-highlight-color:transparent!important}#wpcontent{position:relative;margin-left:0;padding-left:10px}#wpbody-content{padding-bottom:100px}.wrap{clear:both;margin-right:12px;margin-left:0}#collapse-menu{display:none!important}.notice{margin:20px 0 10px;padding:5px 10px;font-size:14px;line-height:175%}#template .CodeMirror,#template textarea{box-sizing:border-box}#templateside{float:none;width:auto}#templateside>ul{border-left:1px solid #dcdcde}#templateside li{margin:0}#templateside li:not(.howto) a{display:block;padding:5px}#template>div{float:none;margin:1em 0;width:auto}#template .CodeMirror,#template textarea{width:100%}#templateside ul ul{padding-left:1.5em}[role=treeitem] .folder-label{display:block;padding:5px}.tree-folder .tree-folder::after,.tree-folder>li::after,.tree-folder>li::before{left:-8px}.tree-folder>li::before{top:0;height:13px}.wrap #templateside span.notice{margin-left:-5px;width:100%}.fileedit-sub .alignright{float:left;margin-top:15px;width:100%;text-align:left}.fileedit-sub .alignright label{display:block}.fileedit-sub #theme{margin-left:0;max-width:70%}.fileedit-sub input[type=submit]{margin-bottom:0}#wpfooter{display:none}#screen-meta #contextual-help-wrap{overflow:visible}#screen-meta #contextual-help-back,#screen-meta .contextual-help-sidebar{display:none}#screen-meta .contextual-help-tabs{clear:both;width:100%;float:none}#screen-meta .contextual-help-tabs ul{margin:0 0 1em;padding:1em 0 0}#screen-meta .contextual-help-tabs .active{margin:0}#screen-meta .contextual-help-tabs-wrap{clear:both;max-width:100%;float:none}#screen-meta,#screen-meta-links{margin-right:10px}#screen-meta-links{margin-bottom:20px}}@media screen and (max-width:600px){html.wp-toolbar{padding-top:0}.screen-reader-shortcut:focus{top:7px}#wpbody{padding-top:46px}}@media screen and (max-width:480px){}@media screen and (max-width:320px){}/*! This file is auto-generated */button,input,select,textarea{box-sizing:border-box;font-family:inherit;font-size:inherit;font-weight:inherit}textarea{overflow:auto;padding:2px 6px;line-height:1.42857143;resize:vertical}select{margin:0 1px}select,textarea{box-shadow:0 0 0 transparent;border-radius:4px;border:1px solid #8c8f94;background-color:#fff;color:#2c3338}::-webkit-datetime-edit{line-height:1.85714286}input[type=checkbox]:focus,input[type=color]:focus,input[type=date]:focus,input[type=datetime-local]:focus,input[type=datetime]:focus,input[type=email]:focus,input[type=month]:focus,input[type=number]:focus,input[type=password]:focus,input[type=radio]:focus,input[type=search]:focus,input[type=tel]:focus,input[type=text]:focus,input[type=time]:focus,input[type=url]:focus,input[type=week]:focus,select:focus,textarea:focus{border-color:#2271b1;box-shadow:0 0 0 1px #2271b1;outline:2px solid transparent}@-moz-document url-prefix(){.form-table input.tog,input[type=checkbox],input[type=radio]{margin-bottom:-1px}}::-webkit-input-placeholder{color:#646970}input.disabled,input:disabled,select.disabled,select:disabled,textarea.disabled,textarea:disabled{background:rgba(255,255,255,.5);border-color:rgba(220,220,222,.75);box-shadow:inset 0 1px 2px rgba(0,0,0,.04);color:rgba(44,51,56,.5)}.wp-core-ui select{font-size:14px;line-height:2;color:#2c3338;border-color:#8c8f94;box-shadow:none;border-radius:3px;padding:0 24px 0 8px;min-height:30px;-webkit-appearance:none;background:#fff url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTUgNmw1IDUgNS01IDIgMS03IDctNy03IDItMXoiIGZpbGw9IiM1NTUiLz48L3N2Zz4=)no-repeat right 5px top 55%;background-size:16px 16px;cursor:pointer;vertical-align:middle}.wp-core-ui select:hover{color:#2271b1}.wp-core-ui select:focus{border-color:#2271b1;color:#0a4b78;box-shadow:0 0 0 1px #2271b1}.wp-core-ui select:active{border-color:#8c8f94;box-shadow:none}.wp-core-ui select.disabled,.wp-core-ui select:disabled{color:#a7aaad;border-color:#dcdcde;background-color:#f6f7f7;background-image:url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTUgNmw1IDUgNS01IDIgMS03IDctNy03IDItMXoiIGZpbGw9IiNhMGE1YWEiLz48L3N2Zz4=);box-shadow:none;text-shadow:0 1px 0#fff;cursor:default;transform:none}.submit{margin:5px 0;border-bottom-left-radius:3px;border-bottom-right-radius:3px;border:none}p.submit{text-align:left;max-width:100%;padding-top:10px}label{vertical-align:middle}@media screen and (max-width:782px){textarea{-webkit-appearance:none}::-webkit-datetime-edit{line-height:1.875}.wp-core-ui select{min-height:40px;font-size:16px;line-height:1.625;padding:5px 24px 5px 8px}input,textarea{font-size:16px}}@media only screen and (max-width:768px){}@media only screen and (max-height:480px),screen and (max-width:450px){}@media screen and (max-width:600px){}@media only screen and (max-width:320px){}@keyframes rotation{0%{transform:rotate(0)}100%{transform:rotate(359deg)}}/*! This file is auto-generated */#adminmenu,#adminmenu .wp-submenu,#adminmenuback,#adminmenuwrap{width:160px;background-color:#1d2327}#adminmenuback{position:fixed;top:0;bottom:-120px;z-index:1;outline:1px solid transparent}#adminmenu{clear:left;margin:12px 0;padding:0;list-style:none}.menu-icon-appearance div.wp-menu-image,.menu-icon-comments div.wp-menu-image,.menu-icon-dashboard div.wp-menu-image,.menu-icon-media div.wp-menu-image,.menu-icon-page div.wp-menu-image,.menu-icon-plugins div.wp-menu-image,.menu-icon-post div.wp-menu-image,.menu-icon-settings div.wp-menu-image,.menu-icon-tools div.wp-menu-image,.menu-icon-users div.wp-menu-image{background-image:none!important}#adminmenuwrap{float:left;z-index:9990}#adminmenu *{-webkit-user-select:none;user-select:none}#adminmenu li{margin:0;padding:0}#adminmenu a{display:block;color:#f0f0f1}#adminmenu .wp-submenu a{color:rgba(240,246,252,.7);font-size:13px;line-height:1.4;margin:0;padding:5px 0}#adminmenu .wp-submenu a:focus,#adminmenu .wp-submenu a:hover{background:0 0}#adminmenu .wp-submenu a:focus,#adminmenu .wp-submenu a:hover,#adminmenu a:hover,#adminmenu li.menu-top>a:focus{color:#72aee6}#adminmenu a:focus,#adminmenu a:hover,.folded #adminmenu .wp-submenu-head:hover{box-shadow:inset 4px 0 0 0 currentColor;transition:box-shadow .1s linear}#adminmenu li.menu-top{border:none;min-height:34px;position:relative}#adminmenu .wp-submenu{list-style:none;position:absolute;top:-1000em;left:160px;overflow:visible;word-wrap:break-word;padding:6px 0;z-index:9999;background-color:#2c3338;box-shadow:0 3px 5px rgba(0,0,0,.2)}#adminmenu a.menu-top:focus+.wp-submenu,.js #adminmenu .opensub .wp-submenu,.js #adminmenu .sub-open,.no-js li.wp-has-submenu:hover .wp-submenu{top:-1px}#adminmenu a.wp-has-current-submenu:focus+.wp-submenu{top:0}#adminmenu .wp-has-current-submenu .wp-submenu{position:relative;z-index:3;top:auto;left:auto;right:auto;bottom:auto;border:0 none;margin-top:0;box-shadow:none}#adminmenu li.menu-top:hover,#adminmenu li.opensub>a.menu-top,#adminmenu li>a.menu-top:focus{position:relative;background-color:#1d2327;color:#72aee6}#adminmenu .wp-has-current-submenu .wp-submenu .wp-submenu-head,#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu{background:#2271b1;color:#fff}#adminmenu .wp-not-current-submenu .wp-submenu{min-width:160px;width:auto;border:1px solid transparent;border-left-width:5px}#adminmenu .wp-submenu li.current,#adminmenu .wp-submenu li.current a,#adminmenu .wp-submenu li.current a:focus,#adminmenu .wp-submenu li.current a:hover,#adminmenu a.wp-has-current-submenu:focus+.wp-submenu li.current a{color:#fff}#adminmenu .wp-not-current-submenu li>a{padding-right:16px;padding-left:14px;transition:all .1s ease-in-out,outline 0s}#adminmenu .wp-has-current-submenu ul>li>a{padding:5px 12px}#adminmenu .wp-submenu-head,#adminmenu a.menu-top{font-size:14px;font-weight:400;line-height:1.3;padding:0}#adminmenu .wp-submenu-head{display:none}#adminmenu .wp-submenu li{padding:0;margin:0}#adminmenu div.wp-menu-name{padding:8px 8px 8px 36px;overflow-wrap:break-word;word-wrap:break-word;-ms-word-break:break-all;word-break:break-word;hyphens:auto}#adminmenu div.wp-menu-image{float:left;width:36px;height:34px;margin:0;text-align:center}#adminmenu div.wp-menu-image.svg{background-repeat:no-repeat;background-position:center;background-size:20px auto}div.wp-menu-image:before{color:#a7aaad;color:rgba(240,246,252,.6);padding:7px 0;transition:all .1s ease-in-out}#adminmenu div.wp-menu-image:before{color:#a7aaad;color:rgba(240,246,252,.6)}#adminmenu .current div.wp-menu-image:before,#adminmenu .wp-has-current-submenu div.wp-menu-image:before,#adminmenu a.current:hover div.wp-menu-image:before,#adminmenu a.wp-has-current-submenu:hover div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu a:focus div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu.opensub div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu:hover div.wp-menu-image:before{color:#fff}#adminmenu li a:focus div.wp-menu-image:before,#adminmenu li.opensub div.wp-menu-image:before,#adminmenu li:hover div.wp-menu-image:before{color:#72aee6}.sticky-menu #adminmenuwrap{position:fixed}ul#adminmenu a.wp-has-current-submenu{position:relative}ul#adminmenu a.wp-has-current-submenu:after,ul#adminmenu>li.current>a.current:after{right:0;border:solid 8px transparent;content:" ";height:0;width:0;position:absolute;pointer-events:none;border-right-color:#f0f0f1;top:50%;margin-top:-8px}#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{right:0;border:8px solid transparent;content:" ";height:0;width:0;position:absolute;pointer-events:none;top:10px;z-index:10000}#adminmenu li.wp-has-submenu.wp-not-current-submenu.opensub:hover:after,#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after{border-right-color:#2c3338}#adminmenu li.wp-menu-separator{height:5px;padding:0;margin:0 0 6px;cursor:inherit}#adminmenu div.separator{height:2px;padding:0}#adminmenu .wp-submenu .wp-submenu-head{color:#fff;font-weight:400;font-size:14px;padding:5px 4px 5px 11px;margin:-8px -1px 4px -5px;border-width:3px 1px 3px 5px;border-style:solid;border-color:transparent}#adminmenu li.current{border:0 none}#adminmenu .awaiting-mod,#adminmenu .menu-counter,#adminmenu .update-plugins{display:inline-block;vertical-align:top;box-sizing:border-box;margin:1px 0-1px 2px;padding:0 5px;min-width:18px;height:18px;border-radius:9px;background-color:#d63638;color:#fff;font-size:11px;line-height:1.6;text-align:center;z-index:26}#adminmenu li span.count-0{display:none}#collapse-button{display:block;width:100%;height:34px;margin:0;border:none;padding:0;position:relative;overflow:visible;background:0 0;color:#a7aaad;cursor:pointer}#collapse-button:hover{color:#72aee6}#collapse-button:focus{color:#72aee6;outline:1px solid transparent;outline-offset:-1px}#collapse-button .collapse-button-icon,#collapse-button .collapse-button-label{display:block;position:absolute;top:0;left:0}#collapse-button .collapse-button-label{top:8px}#collapse-button .collapse-button-icon{width:36px;height:34px}#collapse-button .collapse-button-label{padding:0 0 0 36px}#collapse-button .collapse-button-icon:after{content:"";display:block;position:relative;top:7px;text-align:center;font:normal 20px/1 dashicons!important;speak:never;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}#collapse-button .collapse-button-icon:after,#collapse-button .collapse-button-label{transition:all .1s ease-in-out}li#wp-admin-bar-menu-toggle{display:none}@media only screen and (max-width:960px){.auto-fold #wpcontent,.auto-fold #wpfooter{margin-left:36px}.auto-fold #adminmenu,.auto-fold #adminmenu li.menu-top,.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{width:36px}.auto-fold #adminmenu .opensub .wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu.sub-open,.auto-fold #adminmenu .wp-has-current-submenu a.menu-top:focus+.wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu.opensub .wp-submenu,.auto-fold #adminmenu .wp-submenu.sub-open,.auto-fold #adminmenu a.menu-top:focus+.wp-submenu{top:0;left:36px}.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu,.auto-fold #adminmenu a.wp-has-current-submenu:focus+.wp-submenu{position:absolute;top:-1000em;margin-right:-1px;padding:6px 0;z-index:9999}.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu{min-width:160px;width:auto;border:1px solid transparent;border-left-width:5px}.auto-fold #adminmenu .wp-has-current-submenu li>a{padding-right:16px}.auto-fold #adminmenu li.menu-top .wp-submenu>li>a{padding-left:12px}.auto-fold #adminmenu .wp-menu-name{position:absolute;left:-999px}.auto-fold #adminmenu .wp-submenu-head{display:block}.auto-fold #adminmenu div.wp-menu-image{height:30px;width:34px;position:absolute;z-index:25}.auto-fold #adminmenu a.menu-top{min-height:34px}.auto-fold #adminmenu li.wp-menu-open{border:0 none}.auto-fold ul#adminmenu li:focus-within a.wp-has-current-submenu:after,.auto-fold ul#adminmenu li:hover a.wp-has-current-submenu:after{display:none}.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{border-width:4px;margin-top:-4px;top:16px}.auto-fold ul#adminmenu a.wp-has-current-submenu:after,.auto-fold ul#adminmenu>li a.current:after{border-width:4px;margin-top:-4px}.auto-fold #adminmenu li.menu-top:hover,.auto-fold #adminmenu li.opensub>a.menu-top,.auto-fold #adminmenu li>a.menu-top:focus{z-index:10000}.auto-fold #collapse-menu .collapse-button-label{display:none}.auto-fold #collapse-button .collapse-button-icon:after{transform:rotate(180deg)}}@media screen and (max-width:782px){.auto-fold #wpcontent{position:relative;margin-left:0;padding-left:10px}.sticky-menu #adminmenuwrap{top:0}.auto-fold #adminmenu,.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{position:absolute;width:190px;z-index:100}.auto-fold #adminmenuback{position:fixed}.auto-fold #adminmenuback,.auto-fold #adminmenuwrap{display:none}.auto-fold #adminmenu li.menu-top{width:100%}.auto-fold #adminmenu li a{font-size:16px;padding:5px}.auto-fold #adminmenu li.menu-top .wp-submenu>li>a{padding:10px 10px 10px 20px}.auto-fold #adminmenu .wp-menu-name{position:static}.auto-fold ul#adminmenu a.wp-has-current-submenu:after,.auto-fold ul#adminmenu>li.current>a.current:after{border-width:8px;margin-top:-8px}.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,.auto-fold ul#adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after{display:none}#adminmenu .wp-submenu{position:relative;display:none}.auto-fold #adminmenu .wp-menu-open .wp-submenu{position:relative;display:block;top:0;left:-1px;box-shadow:none}.auto-fold #adminmenu .selected .wp-submenu:after,.auto-fold #adminmenu .wp-menu-open .wp-submenu:after{display:none}.auto-fold ul#adminmenu li:focus-within a.wp-has-current-submenu:after,.auto-fold ul#adminmenu li:hover a.wp-has-current-submenu:after{display:block}.auto-fold #adminmenu .wp-has-current-submenu a.menu-top:focus+.wp-submenu,.auto-fold #adminmenu a.menu-top:focus+.wp-submenu{position:relative;left:-1px;right:0;top:0}#adminmenu .wp-not-current-submenu .wp-submenu,.auto-fold #adminmenu .wp-has-current-submenu .wp-submenu{border:none}#adminmenu .wp-submenu .wp-submenu-head{display:none}#wpadminbar #wp-admin-bar-menu-toggle a{display:block;padding:0;overflow:hidden;outline:0;text-decoration:none;border:1px solid transparent;background:0 0;height:44px;margin-left:-1px}li#wp-admin-bar-menu-toggle{display:block}#wpadminbar #wp-admin-bar-menu-toggle a:hover{border:1px solid transparent}#wpadminbar #wp-admin-bar-menu-toggle .ab-icon:before{content:"";display:inline-block;float:left;font:normal 40px/45px dashicons;vertical-align:middle;outline:0;margin:0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;height:44px;width:50px;padding:0;border:none;text-align:center;text-decoration:none;box-sizing:border-box}}@media screen and (max-width:600px){#adminmenuback,#adminmenuwrap{display:none}.auto-fold #adminmenu{top:46px}}/*! This file is auto-generated */@media only screen and (min-width:1600px){}@media only screen and (max-width:799px){}@media only screen and (min-width:800px) and (max-width:1499px){}@media only screen and (min-width:1500px) and (max-width:1800px){}@media only screen and (min-width:1801px){}@media screen and (max-width:870px){}@media screen and (max-width:1180px) and (min-width:783px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:360px){}@media screen and (min-width:355px){}/*! This file is auto-generated */@keyframes rotation{0%{transform:rotate(0)}100%{transform:rotate(359deg)}}@media screen and (min-width:1600px) and (max-width:2299px){}@media screen and (min-width:2300px){}@media (min-width:1101px){}@media (min-width:481px) and (max-width:781px){}@media (max-width:939px){}@media screen and (max-width:1100px) and (min-width:782px),(max-width:480px){}@media screen and (max-width:782px){}@media screen and (max-width:480px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media only screen and (max-width:1004px){}@media print,(min-resolution:120dpi){}@media only screen and (max-width:1200px){}@media only screen and (max-width:850px){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:660px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}@media only screen and (max-width:600px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:782px){}@media only screen and (max-width:600px){}@media only screen and (max-width:480px){}@media only screen and (max-width:640px),screen and (max-height:400px){}@media only screen and (max-width:375px){}/*! This file is auto-generated */@media only screen and (min-width:2000px){}@media only screen and (min-width:1680px){}@media only screen and (min-width:1640px){}@media only screen and (max-width:1120px){}@media only screen and (max-width:960px){}@media only screen and (max-width:782px){}@media only screen and (max-width:480px){}@media only screen and (max-width:650px){}@media only screen and (max-width:1000px){}@media only screen and (max-width:1120px){}@media screen and (min-width:1667px){}@media screen and (min-width:3333px){}@media (prefers-reduced-motion:no-preference){}@media screen and (max-width:1024px){}@media print,(min-resolution:120dpi){}@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:480px){}@media screen and (max-width:960px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media screen and (max-width:480px){}@media screen and (max-width:782px){}@media screen and (max-width:600px){}@media only screen and (max-width:500px){}@media only screen and (max-width:480px){}/*! This file is auto-generated */#wpbody{position:relative}@media only screen and (min-width:769px) and (max-width:1000px){}@media screen and (max-width:782px){}@media only screen and (min-width:783px){@supports (position:sticky) and (scroll-margin-bottom:130px){#nav-menu-footer{position:sticky;bottom:0;z-index:10;box-shadow:0-1px 0 0#ddd}#save_menu_header{display:none}}}@media only screen and (max-width:768px){}/*! This file is auto-generated */@media screen and (max-width:782px){}/*! This file is auto-generated */@media screen and (max-width:782px){}@media screen and (max-width:480px){}@media screen and (max-width:320px){}@media only screen and (min-width:1250px){}/*! This file is auto-generated */@media (prefers-color-scheme:dark){}/*! This file is auto-generated */@media screen and (max-width:782px){}/*! This file is auto-generated */.wp-core-ui .button,.wp-core-ui .button-primary{display:inline-block;text-decoration:none;font-size:13px;line-height:2.15384615;min-height:30px;margin:0;padding:0 10px;cursor:pointer;border-width:1px;border-style:solid;-webkit-appearance:none;border-radius:3px;white-space:nowrap;box-sizing:border-box}.wp-core-ui .button{color:#2271b1;border-color:#2271b1;background:#f6f7f7;vertical-align:top}.wp-core-ui p .button{vertical-align:baseline}.wp-core-ui .button-secondary:hover,.wp-core-ui .button.hover,.wp-core-ui .button:hover{background:#f0f0f1;border-color:#0a4b78;color:#0a4b78}.wp-core-ui .button-secondary:focus,.wp-core-ui .button.focus,.wp-core-ui .button:focus{background:#f6f7f7;border-color:#3582c4;color:#0a4b78;box-shadow:0 0 0 1px #3582c4;outline:2px solid transparent;outline-offset:0}.wp-core-ui .button-secondary:active,.wp-core-ui .button:active{background:#f6f7f7;border-color:#8c8f94;box-shadow:none}.wp-core-ui .button-disabled,.wp-core-ui .button-secondary.disabled,.wp-core-ui .button-secondary:disabled,.wp-core-ui .button-secondary[disabled],.wp-core-ui .button.disabled,.wp-core-ui .button:disabled,.wp-core-ui .button[disabled]{color:#a7aaad!important;border-color:#dcdcde!important;background:#f6f7f7!important;box-shadow:none!important;cursor:default;transform:none!important}.wp-core-ui .button-link{margin:0;padding:0;box-shadow:none;border:0;border-radius:0;background:0 0;cursor:pointer;transition-property:border,background,color;transition-duration:.05s;transition-timing-function:ease-in-out}.wp-core-ui .button-link:active,.wp-core-ui .button-link:hover{color:#135e96}.wp-core-ui .button-link:focus{color:#043959;box-shadow:0 0 0 2px #2271b1;outline:2px solid transparent}.wp-core-ui .button-primary{background:#2271b1;border-color:#2271b1;color:#fff;text-decoration:none;text-shadow:none}.wp-core-ui .button-primary.focus,.wp-core-ui .button-primary.hover,.wp-core-ui .button-primary:focus,.wp-core-ui .button-primary:hover{background:#135e96;border-color:#135e96;color:#fff}.wp-core-ui .button-primary.focus,.wp-core-ui .button-primary:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px #2271b1}.wp-core-ui .button-primary.active,.wp-core-ui .button-primary.active:focus,.wp-core-ui .button-primary.active:hover,.wp-core-ui .button-primary:active{background:#135e96;border-color:#135e96;box-shadow:none;color:#fff}.wp-core-ui .button-primary-disabled,.wp-core-ui .button-primary.disabled,.wp-core-ui .button-primary:disabled,.wp-core-ui .button-primary[disabled]{color:#a7aaad!important;background:#f6f7f7!important;border-color:#dcdcde!important;box-shadow:none!important;text-shadow:none!important;cursor:default}@media screen and (max-width:782px){.wp-core-ui .button{padding:0 14px;line-height:2.71428571;font-size:14px;vertical-align:middle;min-height:40px;margin-bottom:4px}}/*! This file is auto-generated */#wp-auth-check-wrap.hidden{display:none}#wp-auth-check-wrap #wp-auth-check-bg{position:fixed;top:0;bottom:0;left:0;right:0;background:#000;opacity:.7;z-index:1000010}#wp-auth-check-wrap #wp-auth-check{position:fixed;left:50%;overflow:hidden;top:40px;bottom:20px;max-height:415px;width:380px;margin:0 0 0-190px;padding:30px 0 0;background-color:#f0f0f1;z-index:1000011;box-shadow:0 3px 6px rgba(0,0,0,.3)}@media screen and (max-width:380px){#wp-auth-check-wrap #wp-auth-check{left:0;width:100%;margin:0}}#wp-auth-check-wrap #wp-auth-check-form{height:100%;position:relative;overflow:auto;-webkit-overflow-scrolling:touch}#wp-auth-check-form.loading:before{content:"";display:block;width:20px;height:20px;position:absolute;left:50%;top:50%;margin:-10px 0 0-10px;background:url(data:image/gif;base64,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)no-repeat center;background-size:20px 20px;transform:translateZ(0)}@media print,(min-resolution:120dpi){#wp-auth-check-form.loading:before{background-image:url(data:image/gif;base64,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)}}#wp-auth-check-wrap .wp-auth-check-close{position:absolute;top:5px;right:5px;height:22px;width:22px;color:#787c82;text-decoration:none;text-align:center}#wp-auth-check-wrap .wp-auth-check-close:before{content:"";font:normal 20px/22px dashicons;speak:never;-webkit-font-smoothing:antialiased!important;-moz-osx-font-smoothing:grayscale}#wp-auth-check-wrap .wp-auth-check-close:focus,#wp-auth-check-wrap .wp-auth-check-close:hover{color:#2271b1}#wp-auth-check-wrap .wp-auth-fallback-expired{outline:0}#wp-auth-check-wrap .wp-auth-fallback{font-size:14px;line-height:1.5;padding:0 25px;display:none}</style>
<style>/*! This file is auto-generated from CodeMirror - github:codemirror/CodeMirror#ee20357d279bf9edfed0047d3bf2a75b5f0a040f

CodeMirror, copyright (c) by Marijn Haverbeke and others
Distributed under an MIT license: http://codemirror.net/LICENSE

This is CodeMirror (http://codemirror.net), a code editor
implemented in JavaScript on top of the browser's DOM.

You can find some technical background for some of the code below
at http://marijnhaverbeke.nl/blog/#cm-internals .
*/.CodeMirror{font-family:monospace;color:#000;direction:ltr}.CodeMirror-lines{padding:4px 0}.CodeMirror pre{padding:0 4px}.CodeMirror-gutters{border-right:1px solid #ddd;background-color:#f7f7f7;white-space:nowrap}.CodeMirror-linenumber{padding:0 3px 0 5px;min-width:20px;text-align:right;white-space:nowrap}@-moz-keyframes blink{50%{background-color:transparent}}@-webkit-keyframes blink{50%{background-color:transparent}}@keyframes blink{50%{background-color:transparent}}.cm-tab{display:inline-block;text-decoration:inherit}.cm-s-default .cm-keyword{color:#708}.cm-s-default .cm-atom{color:#219}.cm-s-default .cm-number{color:#164}.cm-s-default .cm-variable-3{color:#085}.cm-s-default .cm-comment{color:#a50}.cm-s-default .cm-qualifier{color:#555}.cm-s-default .cm-tag{color:#170}.cm-s-default .cm-error{color:red}.CodeMirror-activeline-background{background:#e8f2ff}.CodeMirror{position:relative;overflow:hidden;background:#fff}.CodeMirror-scroll{overflow:scroll!important;margin-bottom:-30px;margin-right:-30px;padding-bottom:30px;height:100%;outline:0;position:relative}.CodeMirror-sizer{position:relative;border-right:30px solid transparent}.CodeMirror-vscrollbar{position:absolute;z-index:6}.CodeMirror-vscrollbar{right:0;top:0;overflow-x:hidden;overflow-y:scroll}.CodeMirror-gutters{position:absolute;left:0;top:0;min-height:100%;z-index:3}.CodeMirror-gutter{white-space:normal;height:100%;display:inline-block;vertical-align:top;margin-bottom:-30px}.CodeMirror-gutter-wrapper{position:absolute;z-index:4;background:0 0!important;border:none!important}.CodeMirror-gutter-background{position:absolute;top:0;bottom:0;z-index:4}.CodeMirror-gutter-elt{position:absolute;cursor:default;z-index:4}.CodeMirror-gutter-wrapper ::selection{background-color:transparent}.CodeMirror-lines{cursor:text;min-height:1px}.CodeMirror pre{-moz-border-radius:0;-webkit-border-radius:0;border-radius:0;border-width:0;background:0 0;font-family:inherit;font-size:inherit;margin:0;line-height:inherit;color:inherit;z-index:2;position:relative;overflow:visible;-webkit-tap-highlight-color:transparent;-webkit-font-variant-ligatures:contextual;font-variant-ligatures:contextual}.CodeMirror-wrap pre{word-wrap:break-word;white-space:pre-wrap;word-break:normal}.CodeMirror-linebackground{position:absolute;left:0;right:0;top:0;bottom:0;z-index:0}.CodeMirror-code{outline:0}.CodeMirror-gutter,.CodeMirror-gutters,.CodeMirror-linenumber,.CodeMirror-scroll,.CodeMirror-sizer{-moz-box-sizing:content-box;box-sizing:content-box}.CodeMirror-measure{position:absolute;width:100%;height:0;overflow:hidden;visibility:hidden}div.CodeMirror-cursors{visibility:hidden;position:relative;z-index:3}.CodeMirror-line::selection,.CodeMirror-line>span::selection,.CodeMirror-line>span>span::selection{background:#d7d4f0}</style>
<link id=wp-admin-canonical rel=canonical href=theme-editor.php>
<meta name=viewport content="width=device-width,initial-scale=1.0"><meta name=referrer content=no-referrer><style>.sf-hidden{display:none!important}</style><meta http-equiv=content-security-policy content="default-src 'none'; font-src 'self' data:; img-src 'self' data:; style-src 'unsafe-inline'; media-src 'self' data:; script-src 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:;"></head>
<body class="wp-admin wp-core-ui js theme-editor-php auto-fold admin-bar branch-6-8 version-6-8 admin-color-fresh locale-en-us svg wp-theme-twentytwentyfive customize-support sticky-menu">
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
 <li class="wp-has-submenu wp-not-current-submenu menu-top toplevel_page_njt-fs-filemanager" id=toplevel_page_njt-fs-filemanager><a href="filester.php" class="wp-has-submenu wp-not-current-submenu menu-top toplevel_page_njt-fs-filemanager" data-ariahaspopup><div class="wp-menu-image svg" style=background-image:url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz48IURPQ1RZUEUgc3ZnIFBVQkxJQyAiLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4iICJodHRwOi8vd3d3LnczLm9yZy9HcmFwaGljcy9TVkcvMS4xL0RURC9zdmcxMS5kdGQiPjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCI+PHBhdGggZD0iTTEwLDRINEMyLjg5LDQgMiw0Ljg5IDIsNlYxOEEyLDIgMCAwLDAgNCwyMEgyMEEyLDIgMCAwLDAgMjIsMThWOEMyMiw2Ljg5IDIxLjEsNiAyMCw2SDEyTDEwLDRaIiBmaWxsPSIjYTdhYWFkIi8+PC9zdmc+)!important aria-hidden=true><br></div><div class=wp-menu-name>File Manager</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>File Manager<li class=wp-first-item><a href="filester.php" class=wp-first-item>File Manager</a><li><a href="filestersettings.php">Settings</a><li><a href="filester_recommended_plugins.php">Recommended Plugins</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-media" id=menu-media>
 <a href=upload.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-media" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>🖼️</div><div class=wp-menu-name>Media</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Media<li class=wp-first-item><a href=upload.php class=wp-first-item>Library</a><li><a href=media-new.php>Add Media File</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-page" id=menu-pages>
 <a href="edit.php?post_type=page" class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-page" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>📄</div><div class=wp-menu-name>Pages</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Pages<li class=wp-first-item><a href="edit.php?post_type=page" class=wp-first-item>All Pages</a><li><a href="editpost.php?post_type=page">Add Page</a></ul></li>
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
 <li class="wp-has-submenu wp-has-current-submenu wp-menu-open menu-top menu-icon-tools" id=menu-tools>
 <a href=tools.php class="wp-has-submenu wp-has-current-submenu wp-menu-open menu-top menu-icon-tools"><div class="wp-menu-image dashicons-before" aria-hidden=true>🛠️</div><div class=wp-menu-name>Tools</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Tools<li class=wp-first-item><a href=tools.php class=wp-first-item>Available Tools</a><li><a href=import.php>Import</a><li><a href=export.php>Export</a><li><a href=site-health.php>Site Health <span class="menu-counter site-health-counter count-4"><span class=count>4</span></span></a><li><a href=export-personal-data.php>Export Personal Data</a><li><a href=erase-personal-data.php>Erase Personal Data</a><li class=current><a href=theme-editor.php class=current aria-current=page>Theme File Editor</a><li><a href=plugin-editor.php>Plugin File Editor</a></ul></li>
 <li class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-settings menu-top-last" id=menu-settings>
 <a href=options-general.php class="wp-has-submenu wp-not-current-submenu menu-top menu-icon-settings menu-top-last" data-ariahaspopup><div class="wp-menu-image dashicons-before" aria-hidden=true>⚙️</div><div class=wp-menu-name>Settings</div></a>
 <ul class="wp-submenu wp-submenu-wrap"><li class=wp-submenu-head aria-hidden=true>Settings<li class=wp-first-item><a href=options-general.php class=wp-first-item>General</a><li><a href=options-writing.php>Writing</a><li><a href=options-reading.php>Reading</a><li><a href=options-discussion.php>Discussion</a><li><a href=options-media.php>Media</a><li><a href=options-permalink.php>Permalinks</a><li><a href=options-privacy.php>Privacy</a></ul><li id=collapse-menu class=hide-if-no-js><button type=button id=collapse-button aria-label="Collapse Main menu" aria-expanded=true><div class="wp-menu-image dashicons-before" aria-hidden=true>➖</div><span class=collapse-button-label>Collapse Menu</span></button></ul>
</div>
</div>
<div id=wpcontent>
 <div id=wpadminbar class=nojq>
 <div class=quicklinks id=wp-toolbar role=navigation aria-label=Toolbar>
 <ul role=menu id=wp-admin-bar-root-default class=ab-top-menu><li role=group id=wp-admin-bar-menu-toggle><a class=ab-item role=menuitem href=# aria-expanded=false><span class=ab-icon aria-hidden=true></span><span class=screen-reader-text>Menu</span></a><li role=group id=wp-admin-bar-wp-logo class=menupop><a class=ab-item role=menuitem aria-expanded=false href=about.php><span class=ab-icon aria-hidden=true></span><span class=screen-reader-text>About WordPress</span></a><div class=ab-sub-wrapper><ul role=menu aria-label="About WordPress" id=wp-admin-bar-wp-logo-default class=ab-submenu><li role=group id=wp-admin-bar-about><a class=ab-item role=menuitem href=about.php>About WordPress</a><li role=group id=wp-admin-bar-contribute><a class=ab-item role=menuitem href=contribute.php>Get Involved</a></ul><ul role=menu aria-label="About WordPress" id=wp-admin-bar-wp-logo-external class="ab-sub-secondary ab-submenu"><li role=group id=wp-admin-bar-wporg><a class=ab-item role=menuitem href=https://wordpress.org/>WordPress.org</a><li role=group id=wp-admin-bar-documentation><a class=ab-item role=menuitem href=https://wordpress.org/documentation/>Documentation</a><li role=group id=wp-admin-bar-learn><a class=ab-item role=menuitem href=https://learn.wordpress.org/>Learn WordPress</a><li role=group id=wp-admin-bar-support-forums><a class=ab-item role=menuitem href=https://wordpress.org/support/forums/>Support</a><li role=group id=wp-admin-bar-feedback><a class=ab-item role=menuitem href=https://wordpress.org/support/forum/requests-and-feedback>Feedback</a></ul></div><li role=group id=wp-admin-bar-site-name class=menupop><a role=menuitem aria-expanded=false href=#>🏠 wordpress</a><div class=ab-sub-wrapper><ul role=menu aria-label=wordpress id=wp-admin-bar-site-name-default class=ab-submenu><li role=group id=wp-admin-bar-view-site><a class=ab-item role=menuitem href=http://<?php echo FAKE_SITE_URL; ?>/>Visit Site</a></ul></div><li role=group id=wp-admin-bar-site-editor><a role=menuitem href=site-editor.php>✏️ Edit Site</a><li role=group id=wp-admin-bar-updates><a class=ab-item role=menuitem href=update-core.php><span aria-hidden=true></span><span class=ab-label aria-hidden=true>🔄 5</span><span class="screen-reader-text updates-available-text">5 updates available</span></a><li role=group id=wp-admin-bar-comments><a class=ab-item role=menuitem href=edit-comments.php><span class="ab-label awaiting-mod pending-count count-0" aria-hidden=true>💬 0</span><span class="screen-reader-text comments-in-moderation-text">0 Comments in moderation</span></a><li role=group id=wp-admin-bar-new-content class=menupop><a class=ab-item role=menuitem aria-expanded=false href=editpost.php><span aria-hidden=true></span><span class=ab-label>➕ New</span></a><div class=ab-sub-wrapper><ul role=menu aria-label=New id=wp-admin-bar-new-content-default class=ab-submenu><li role=group id=wp-admin-bar-new-post><a class=ab-item role=menuitem href=editpost.php>Post</a><li role=group id=wp-admin-bar-new-media><a class=ab-item role=menuitem href=media-new.php>Media</a><li role=group id=wp-admin-bar-new-page><a class=ab-item role=menuitem href="editpost.php?post_type=page">Page</a><li role=group id=wp-admin-bar-new-user><a class=ab-item role=menuitem href=user-new.php>User</a></ul></div></ul><ul role=menu id=wp-admin-bar-top-secondary class="ab-top-secondary ab-top-menu"><li role=group id=wp-admin-bar-my-account class="menupop with-avatar"><a class=ab-item role=menuitem aria-expanded=false href=profile.php>Howdy, <span class=display-name>admin</span><img alt src=data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2NjIpLCBxdWFsaXR5ID0gOTAK/9sAQwADAgIDAgIDAwMDBAMDBAUIBQUEBAUKBwcGCAwKDAwLCgsLDQ4SEA0OEQ4LCxAWEBETFBUVFQwPFxgWFBgSFBUU/9sAQwEDBAQFBAUJBQUJFA0LDRQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU/8AAEQgAGgAaAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+uKsQ6dd3EDTRWs0kK/ekSMlR9TTLWJZrqGN22o7hS3oCa+j7S0hsbWO3gjWOGNQqqo4AoA+a6K6b4i2EGneKrqO3UIjhZCi9FYjn/H8a5mgDX8N+GrvxPfG3ttqBBuklf7qD/Pavc9Js7mx0uK2ubv7XOi7fPKYz6ZGef61wvwZH7rVf9+P+TV6XQB4r478H6lpc0mp3FyL+KZ/nmC7SpPTI7DsMVx1e7/EQZ8Hal/uL/6EK8IoA//Z srcset class="avatar avatar-26 photo" height=26 width=26 loading=lazy decoding=async sizes></a><div class=ab-sub-wrapper><ul role=menu aria-label="Howdy, admin" id=wp-admin-bar-user-actions class=ab-submenu><li role=group id=wp-admin-bar-user-info><a class=ab-item role=menuitem href=profile.php><img alt src=data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAkACQAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2NjIpLCBxdWFsaXR5ID0gOTAK/9sAQwADAgIDAgIDAwMDBAMDBAUIBQUEBAUKBwcGCAwKDAwLCgsLDQ4SEA0OEQ4LCxAWEBETFBUVFQwPFxgWFBgSFBUU/9sAQwEDBAQFBAUJBQUJFA0LDRQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU/8AAEQgAQABAAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+uKKKKACiiigAooooAKKKKACiiigC9oujXWvahHZ2qbpH5LHoi92PtXrmkfDHRrCBBcQm+nx80kpIBPsoOMfXNUPhDpaQaNcXxH72eUoD/sr/wDXJ/IV6BQBx2r/AAv0bUYj5ERsJ+0kRJH4qePyxXkmtaNc6BqMlpdptkTkEdHXsw9q+jK8/wDi9paT6Nb3wA823l2E+qt/9cD8zQB5JRRRQAUUUUAex/CW9Sfwy8AI8yCZgR3weQf5/lXcV4D4O8USeFtVE+0yW0g2TRjqR6j3Fe5aZqVvrFlFd2r+ZBIMq2CPrQBcrh/izeJB4ZSAkb551AHsMkn+X511mp6lb6RZS3d0/lwRjLNgn9K8P8ZeKpPFOqedgx2sQKwxt1A7k+5/woAwKKKKACtnwv4WuvFN6YICI4kGZZmHCD+p9qxq90+HelR6Z4Ws2VQJLgec7dznp+mKAG6T8OND0tF3WovJR1kuTuz/AMB6fpXSxxJBGscaKiKMBVGAB6AVJRQBHJGsyMjqGRhgqwyCK5rVvhzoeqI221FnKeklt8uP+A9P0rqaKAPn3xT4WuvC96IZ8SQvkxTKOHH9D6isavdPiJpaan4VvCVBktx56N6Fev6ZrwugD//Z srcset class="avatar avatar-64 photo" height=64 width=64 loading=lazy decoding=async sizes><span class=display-name>admin</span><span class="display-name edit-profile">Edit Profile</span></a><li role=group id=wp-admin-bar-logout><a class=ab-item role=menuitem href="../wp-login.php?action=logout&amp;_wpnonce=880f8321bd">Log Out</a></ul></div></ul> </div>
 </div>
 
<div id=wpbody role=main>
<div id=wpbody-content>
 <div id=screen-meta class=metabox-prefs>
 <div id=contextual-help-wrap class=hidden tabindex=-1 aria-label="Contextual Help Tab">
 <div id=contextual-help-back></div>
 <div id=contextual-help-columns>
 <div class=contextual-help-tabs>
 <ul>
 
 <li id=tab-link-overview class=active>
 <a href=#tab-panel-overview aria-controls=tab-panel-overview>
 Overview </a>
 </li>
 </ul>
 </div>
 <div class=contextual-help-sidebar>
 <p><strong>For more information:</strong><p><a href=https://developer.wordpress.org/themes/>Documentation on Theme Development</a><p><a href=https://wordpress.org/documentation/article/appearance-theme-file-editor-screen/>Documentation on Editing Themes</a><p><a href=https://developer.wordpress.org/advanced-administration/wordpress/edit-files/>Documentation on Editing Files</a><p><a href=https://developer.wordpress.org/themes/basics/template-tags/>Documentation on Template Tags</a><p><a href=https://wordpress.org/support/forums/>Support forums</a></p> </div>
 
 <div class=contextual-help-tabs-wrap>
 
 <div id=tab-panel-overview class="help-tab-content active">
 <p>You can use the theme file editor to edit the individual CSS and PHP files which make up your theme.<p>Begin by choosing a theme to edit from the dropdown menu and clicking the Select button. A list then appears of the theme’s template files. Clicking once on any file name causes the file to appear in the large Editor box.<p>For PHP files, you can use the documentation dropdown to select from functions recognized in that file. Look Up takes you to a web page with reference material about that particular function.<p id=editor-keyboard-trap-help-1>When using a keyboard to navigate:<ul><li id=editor-keyboard-trap-help-2>In the editing area, the Tab key enters a tab character.<li id=editor-keyboard-trap-help-3>To move away from this area, press the Esc key followed by the Tab key.<li id=editor-keyboard-trap-help-4>Screen reader users: when in forms mode, you may need to press the Esc key twice.</ul><p>After typing in your edits, click Update File.<p><strong>Advice:</strong> Think very carefully about your site crashing if you are live-editing the theme currently in use.<p>Upgrading to a newer version of the same theme will override changes made here. To avoid this, consider creating a <a href=https://developer.wordpress.org/themes/advanced-topics/child-themes/>child theme</a> instead.</p> </div>
 </div>
 </div>
 </div>
 </div>
 <div id=screen-meta-links>
 <div id=contextual-help-link-wrap class="hide-if-no-js screen-meta-toggle">
 <button type=button id=contextual-help-link class="button show-settings" aria-controls=contextual-help-wrap aria-expanded=false>Help</button>
 </div>
 </div>
 <div class="notice notice-warning update-nag inline"><a href=https://wordpress.org/documentation/wordpress-version/version-6-8-1/>WordPress 6.8.1</a> is available! <a href=update-core.php aria-label="Please update WordPress now">Please update now</a>.</div><div class=wrap>
<h1>Edit Themes</h1>
<div class=fileedit-sub>
<div class=alignleft>
<h2>
 Editing <strong>Twenty Twenty-Five</strong> (active)</h2>
 <span><strong>File: style.css</strong></span></div>
<div class=alignright>
 <form action=theme-editor.php>
 <label for=theme id=theme-plugin-editor-selector>Select theme to edit: </label>
 <select name=theme id=theme>
		
	<option value=twentytwentyfive selected>Twenty Twenty-Five</option>
	<option value=twentytwentyfour>Twenty Twenty-Four</option>
	<option value=twentytwentythree>Twenty Twenty-Three</option>		</select>
 <input type=submit name=Submit id=Submit class=button value=Select>	</form>
</div>
<br class=clear>
</div>
<div id=templateside>
 <h2 id=theme-files-label>Theme Files</h2>
 <ul role=tree aria-labelledby=theme-files-label>
 <li role=treeitem tabindex=-1 aria-expanded=true aria-level=1 aria-posinset=1 aria-setsize=1>
 <ul role=group>
 <li role=none class=current-file>
 <a role=treeitem tabindex=0 href="theme-editor.php?file=style.css&amp;theme=twentytwentyfive" aria-level=2 aria-setsize=1 aria-posinset=9>
 <span class="notice notice-info">Stylesheet<br><span class=nonessential>(style.css)</span></span> </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=functions.php&amp;theme=twentytwentyfive" aria-level=2 aria-setsize=2 aria-posinset=9>
 Theme Functions<br><span class=nonessential>(functions.php)</span> </a>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=2 aria-setsize=9 aria-posinset=3>
 <span class=folder-label>assets <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=treeitem aria-expanded=false tabindex=-1 aria-level=3 aria-setsize=1 aria-posinset=1>
 <span class=folder-label>css <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=assets%2Fcss%2Feditor-style.css&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=1 aria-posinset=1>
 editor-style.css </a>
 </li>
 </ul>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=2 aria-setsize=9 aria-posinset=4>
 <span class=folder-label>parts <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Ffooter-columns.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=1 aria-posinset=7>
 footer-columns.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Ffooter-newsletter.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=2 aria-posinset=7>
 footer-newsletter.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Ffooter.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=3 aria-posinset=7>
 footer.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Fheader-large-title.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=4 aria-posinset=7>
 header-large-title.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Fheader.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=5 aria-posinset=7>
 header.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Fsidebar.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=6 aria-posinset=7>
 sidebar.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=parts%2Fvertical-header.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=7 aria-posinset=7>
 vertical-header.html </a>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=2 aria-setsize=9 aria-posinset=5>
 <span class=folder-label>templates <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2F404.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=1 aria-posinset=8>
 404.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Farchive.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=2 aria-posinset=8>
 archive.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Fhome.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=3 aria-posinset=8>
 home.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Findex.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=4 aria-posinset=8>
 index.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Fpage-no-title.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=5 aria-posinset=8>
 page-no-title.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Fpage.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=6 aria-posinset=8>
 page.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Fsearch.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=7 aria-posinset=8>
 search.html </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=templates%2Fsingle.html&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=8 aria-posinset=8>
 single.html </a>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=2 aria-setsize=9 aria-posinset=6>
 <span class=folder-label>styles <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F01-evening.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=1 aria-posinset=12>
 01-evening.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F02-noon.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=2 aria-posinset=12>
 02-noon.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F03-dusk.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=3 aria-posinset=12>
 03-dusk.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F04-afternoon.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=4 aria-posinset=12>
 04-afternoon.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F05-twilight.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=5 aria-posinset=12>
 05-twilight.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F06-morning.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=6 aria-posinset=12>
 06-morning.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F07-sunrise.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=7 aria-posinset=12>
 07-sunrise.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2F08-midnight.json&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=8 aria-posinset=12>
 08-midnight.json </a>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=3 aria-setsize=12 aria-posinset=9>
 <span class=folder-label>blocks <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fblocks%2F01-display.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=1 aria-posinset=4>
 01-display.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fblocks%2F02-subtitle.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=2 aria-posinset=4>
 02-subtitle.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fblocks%2F03-annotation.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=3 aria-posinset=4>
 03-annotation.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fblocks%2Fpost-terms-1.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=4 aria-posinset=4>
 post-terms-1.json </a>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=3 aria-setsize=12 aria-posinset=10>
 <span class=folder-label>colors <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F01-evening.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=1 aria-posinset=8>
 01-evening.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F02-noon.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=2 aria-posinset=8>
 02-noon.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F03-dusk.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=3 aria-posinset=8>
 03-dusk.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F04-afternoon.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=4 aria-posinset=8>
 04-afternoon.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F05-twilight.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=5 aria-posinset=8>
 05-twilight.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F06-morning.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=6 aria-posinset=8>
 06-morning.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F07-sunrise.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=7 aria-posinset=8>
 07-sunrise.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fcolors%2F08-midnight.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=8 aria-posinset=8>
 08-midnight.json </a>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=3 aria-setsize=12 aria-posinset=11>
 <span class=folder-label>sections <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fsections%2Fsection-1.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=1 aria-posinset=5>
 section-1.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fsections%2Fsection-2.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=2 aria-posinset=5>
 section-2.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fsections%2Fsection-3.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=3 aria-posinset=5>
 section-3.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fsections%2Fsection-4.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=4 aria-posinset=5>
 section-4.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Fsections%2Fsection-5.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=5 aria-posinset=5>
 section-5.json </a>
 </li>
 </ul>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=3 aria-setsize=12 aria-posinset=12>
 <span class=folder-label>typography <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-1.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=1 aria-posinset=7>
 typography-preset-1.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-2.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=2 aria-posinset=7>
 typography-preset-2.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-3.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=3 aria-posinset=7>
 typography-preset-3.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-4.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=4 aria-posinset=7>
 typography-preset-4.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-5.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=5 aria-posinset=7>
 typography-preset-5.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-6.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=6 aria-posinset=7>
 typography-preset-6.json </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=styles%2Ftypography%2Ftypography-preset-7.json&amp;theme=twentytwentyfive" aria-level=4 aria-setsize=7 aria-posinset=7>
 typography-preset-7.json </a>
 </li>
 </ul>
 </li>
 </ul>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=theme.json&amp;theme=twentytwentyfive" aria-level=2 aria-setsize=7 aria-posinset=9>
 Theme Styles &amp; Block Settings<br><span class=nonessential>(theme.json)</span> </a>
 </li>
 <li role=treeitem aria-expanded=false tabindex=-1 aria-level=2 aria-setsize=9 aria-posinset=8>
 <span class=folder-label>patterns <span class=screen-reader-text>
 folder </span><span aria-hidden=true class=icon></span></span>
 <ul role=group class=tree-folder> <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-about-book.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=1 aria-posinset=98>
 banner-about-book.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-cover-big-heading.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=2 aria-posinset=98>
 banner-cover-big-heading.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-intro-image.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=3 aria-posinset=98>
 banner-intro-image.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-intro.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=4 aria-posinset=98>
 banner-intro.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-poster.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=5 aria-posinset=98>
 banner-poster.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbanner-with-description-and-images-grid.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=6 aria-posinset=98>
 banner-with-description-and-images-grid.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fbinding-format.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=7 aria-posinset=98>
 binding-format.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcomments.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=8 aria-posinset=98>
 comments.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcontact-centered-social-link.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=9 aria-posinset=98>
 contact-centered-social-link.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcontact-info-locations.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=10 aria-posinset=98>
 contact-info-locations.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcontact-location-and-link.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=11 aria-posinset=98>
 contact-location-and-link.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-book-links.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=12 aria-posinset=98>
 cta-book-links.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-book-locations.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=13 aria-posinset=98>
 cta-book-locations.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-centered-heading.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=14 aria-posinset=98>
 cta-centered-heading.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-events-list.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=15 aria-posinset=98>
 cta-events-list.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-grid-products-link.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=16 aria-posinset=98>
 cta-grid-products-link.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-heading-search.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=17 aria-posinset=98>
 cta-heading-search.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fcta-newsletter.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=18 aria-posinset=98>
 cta-newsletter.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fevent-3-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=19 aria-posinset=98>
 event-3-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fevent-rsvp.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=20 aria-posinset=98>
 event-rsvp.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fevent-schedule.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=21 aria-posinset=98>
 event-schedule.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ffooter-centered.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=22 aria-posinset=98>
 footer-centered.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ffooter-columns.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=23 aria-posinset=98>
 footer-columns.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ffooter-newsletter.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=24 aria-posinset=98>
 footer-newsletter.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ffooter-social.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=25 aria-posinset=98>
 footer-social.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ffooter.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=26 aria-posinset=98>
 footer.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fformat-audio.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=27 aria-posinset=98>
 format-audio.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fformat-link.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=28 aria-posinset=98>
 format-link.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fgrid-videos.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=29 aria-posinset=98>
 grid-videos.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fgrid-with-categories.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=30 aria-posinset=98>
 grid-with-categories.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fheader-centered.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=31 aria-posinset=98>
 header-centered.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fheader-columns.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=32 aria-posinset=98>
 header-columns.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fheader-large-title.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=33 aria-posinset=98>
 header-large-title.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fheader.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=34 aria-posinset=98>
 header.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fheading-and-paragraph-with-image.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=35 aria-posinset=98>
 heading-and-paragraph-with-image.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhero-book.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=36 aria-posinset=98>
 hero-book.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhero-full-width-image.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=37 aria-posinset=98>
 hero-full-width-image.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhero-overlapped-book-cover-with-links.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=38 aria-posinset=98>
 hero-overlapped-book-cover-with-links.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhero-podcast.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=39 aria-posinset=98>
 hero-podcast.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhidden-404.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=40 aria-posinset=98>
 hidden-404.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhidden-blog-heading.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=41 aria-posinset=98>
 hidden-blog-heading.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhidden-search.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=42 aria-posinset=98>
 hidden-search.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhidden-sidebar.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=43 aria-posinset=98>
 hidden-sidebar.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fhidden-written-by.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=44 aria-posinset=98>
 hidden-written-by.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Flogos.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=45 aria-posinset=98>
 logos.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fmedia-instagram-grid.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=46 aria-posinset=98>
 media-instagram-grid.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fmore-posts.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=47 aria-posinset=98>
 more-posts.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Foverlapped-images.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=48 aria-posinset=98>
 overlapped-images.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-business-home.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=49 aria-posinset=98>
 page-business-home.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-coming-soon.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=50 aria-posinset=98>
 page-coming-soon.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-cv-bio.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=51 aria-posinset=98>
 page-cv-bio.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-landing-book.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=52 aria-posinset=98>
 page-landing-book.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-landing-event.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=53 aria-posinset=98>
 page-landing-event.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-landing-podcast.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=54 aria-posinset=98>
 page-landing-podcast.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-link-in-bio-heading-paragraph-links-image.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=55 aria-posinset=98>
 page-link-in-bio-heading-paragraph-links-image.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-link-in-bio-wide-margins.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=56 aria-posinset=98>
 page-link-in-bio-wide-margins.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-link-in-bio-with-tight-margins.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=57 aria-posinset=98>
 page-link-in-bio-with-tight-margins.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-portfolio-home.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=58 aria-posinset=98>
 page-portfolio-home.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpage-shop-home.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=59 aria-posinset=98>
 page-shop-home.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpost-navigation.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=60 aria-posinset=98>
 post-navigation.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpricing-2-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=61 aria-posinset=98>
 pricing-2-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fpricing-3-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=62 aria-posinset=98>
 pricing-3-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fservices-3-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=63 aria-posinset=98>
 services-3-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fservices-subscriber-only-section.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=64 aria-posinset=98>
 services-subscriber-only-section.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fservices-team-photos.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=65 aria-posinset=98>
 services-team-photos.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-404-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=66 aria-posinset=98>
 template-404-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-archive-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=67 aria-posinset=98>
 template-archive-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-archive-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=68 aria-posinset=98>
 template-archive-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-archive-text-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=69 aria-posinset=98>
 template-archive-text-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-archive-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=70 aria-posinset=98>
 template-archive-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=71 aria-posinset=98>
 template-home-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=72 aria-posinset=98>
 template-home-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-posts-grid-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=73 aria-posinset=98>
 template-home-posts-grid-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-text-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=74 aria-posinset=98>
 template-home-text-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=75 aria-posinset=98>
 template-home-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-home-with-sidebar-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=76 aria-posinset=98>
 template-home-with-sidebar-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-page-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=77 aria-posinset=98>
 template-page-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-page-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=78 aria-posinset=98>
 template-page-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-query-loop-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=79 aria-posinset=98>
 template-query-loop-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-query-loop-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=80 aria-posinset=98>
 template-query-loop-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-query-loop-text-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=81 aria-posinset=98>
 template-query-loop-text-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-query-loop-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=82 aria-posinset=98>
 template-query-loop-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-query-loop.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=83 aria-posinset=98>
 template-query-loop.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-search-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=84 aria-posinset=98>
 template-search-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-search-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=85 aria-posinset=98>
 template-search-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-search-text-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=86 aria-posinset=98>
 template-search-text-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-search-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=87 aria-posinset=98>
 template-search-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-left-aligned-content.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=88 aria-posinset=98>
 template-single-left-aligned-content.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-news-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=89 aria-posinset=98>
 template-single-news-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-offset.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=90 aria-posinset=98>
 template-single-offset.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-photo-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=91 aria-posinset=98>
 template-single-photo-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-text-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=92 aria-posinset=98>
 template-single-text-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftemplate-single-vertical-header-blog.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=93 aria-posinset=98>
 template-single-vertical-header-blog.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftestimonials-2-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=94 aria-posinset=98>
 testimonials-2-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftestimonials-6-col.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=95 aria-posinset=98>
 testimonials-6-col.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftestimonials-large.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=96 aria-posinset=98>
 testimonials-large.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Ftext-faqs.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=97 aria-posinset=98>
 text-faqs.php </a>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=patterns%2Fvertical-header.php&amp;theme=twentytwentyfive" aria-level=3 aria-setsize=98 aria-posinset=98>
 vertical-header.php </a>
 </li>
 </ul>
 </li>
 <li role=none>
 <a role=treeitem tabindex=-1 href="theme-editor.php?file=readme.txt&amp;theme=twentytwentyfive" aria-level=2 aria-setsize=9 aria-posinset=9>
 readme.txt </a>
 </li>
 </ul>
 </li>
 </ul>
</div>
 <form name=template id=template action=theme-editor.php method=post>
 <div>
 <label for=newcontent id=theme-plugin-editor-label>Selected file content:</label>
 <textarea cols=70 rows=30 name=newcontent id=newcontent aria-describedby="editor-keyboard-trap-help-1 editor-keyboard-trap-help-2 editor-keyboard-trap-help-3 editor-keyboard-trap-help-4" style=display:none>/*
Theme Name: Twenty Twenty-Five
Theme URI: https://wordpress.org/themes/twentytwentyfive/
Author: the WordPress team
Author URI: https://wordpress.org
Description: Twenty Twenty-Five emphasizes simplicity and adaptability. It offers flexible design options, supported by a variety of patterns for different page types, such as services and landing pages, making it ideal for building personal blogs, professional portfolios, online magazines, or business websites. Its templates cater to various blog styles, from text-focused to image-heavy layouts. Additionally, it supports international typography and diverse color palettes, ensuring accessibility and customization for users worldwide.
Requires at least: 6.7
Tested up to: 6.7
Requires PHP: 7.2
Version: 1.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: twentytwentyfive
Tags: one-column, custom-colors, custom-menu, custom-logo, editor-style, featured-images, full-site-editing, block-patterns, rtl-language-support, sticky-post, threaded-comments, translation-ready, wide-blocks, block-styles, style-variations, accessibility-ready, blog, portfolio, news
*/

/*
 * Link styles
 * https://github.com/WordPress/gutenberg/issues/42319
 */
a {
	text-decoration-thickness: 1px !important;
	text-underline-offset: .1em;
}

/* Focus styles */
:where(.wp-site-blocks *:focus) {
	outline-width: 2px;
	outline-style: solid;
}

/* Increase the bottom margin on submenus, so that the outline is visible. */
.wp-block-navigation .wp-block-navigation-submenu .wp-block-navigation-item:not(:last-child) {
	margin-bottom: 3px;
}

/* Increase the outline offset on the parent menu items, so that the outline does not touch the text. */
.wp-block-navigation .wp-block-navigation-item .wp-block-navigation-item__content {
	outline-offset: 4px;
}

/* Remove outline offset from the submenus, otherwise the outline is visible outside the submenu container. */
.wp-block-navigation .wp-block-navigation-item ul.wp-block-navigation__submenu-container .wp-block-navigation-item__content {
	outline-offset: 0;
}

/*
 * Progressive enhancement to reduce widows and orphans
 * https://github.com/WordPress/gutenberg/issues/55190
 */
h1, h2, h3, h4, h5, h6, blockquote, caption, figcaption, p {
	text-wrap: pretty;
}

/*
 * Change the position of the more block on the front, by making it a block level element.
 * https://github.com/WordPress/gutenberg/issues/65934
*/
.more-link {
	display: block;
}
</textarea><div class="CodeMirror cm-s-default CodeMirror-wrap"><div class=CodeMirror-vscrollbar cm-not-content=true style=display:block;bottom:0px;width:18px;pointer-events:none><div style=min-width:1px;height:1191px></div></div><div class="CodeMirror-hscrollbar sf-hidden" cm-not-content=true style=height:18px;pointer-events:none></div><div class="CodeMirror-scrollbar-filler sf-hidden" cm-not-content=true></div><div class="CodeMirror-gutter-filler sf-hidden" cm-not-content=true></div><div class=CodeMirror-scroll tabindex=-1 draggable=true><div class=CodeMirror-sizer style=margin-left:30px;margin-bottom:0px;border-right-width:30px;min-height:1191px;padding-right:0px;padding-bottom:0px><div style=position:relative;top:0px><div class=CodeMirror-lines role=presentation><div style=position:relative;outline:none role=presentation><div class=CodeMirror-measure><span><span>​</span>x</span></div><div class=CodeMirror-measure></div><div style=position:relative;z-index:1></div><div class=CodeMirror-cursors></div><div class=CodeMirror-code role=textbox autocorrect=off autocapitalize=none spellcheck=false contenteditable=true tabindex=0 aria-multiline=true aria-labelledby=theme-plugin-editor-label aria-describedby="editor-keyboard-trap-help-1 editor-keyboard-trap-help-2 editor-keyboard-trap-help-3 editor-keyboard-trap-help-4"><div style=position:relative class=CodeMirror-activeline><div class="CodeMirror-activeline-background CodeMirror-linebackground" contenteditable=false></div><div class="CodeMirror-gutter-background CodeMirror-activeline-gutter" style=left:-30px;width:30px contenteditable=false></div><div class="CodeMirror-gutter-wrapper CodeMirror-activeline-gutter" style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>1</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/*</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>2</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Theme Name: Twenty Twenty-Five</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>3</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Theme URI: https://wordpress.org/themes/twentytwentyfive/</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>4</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Author: the WordPress team</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>5</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Author URI: https://wordpress.org</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>6</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Description: Twenty Twenty-Five emphasizes simplicity and adaptability. It offers flexible design options, supported by a variety of patterns for different page types, such as services and landing pages, making it ideal for building personal blogs, professional portfolios, online magazines, or business websites. Its templates cater to various blog styles, from text-focused to image-heavy layouts. Additionally, it supports international typography and diverse color palettes, ensuring accessibility and customization for users worldwide.</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>7</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Requires at least: 6.7</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>8</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Tested up to: 6.7</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>9</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Requires PHP: 7.2</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>10</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Version: 1.0</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>11</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>License: GNU General Public License v2 or later</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>12</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>License URI: http://www.gnu.org/licenses/gpl-2.0.html</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>13</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Text Domain: twentytwentyfive</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>14</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>Tags: one-column, custom-colors, custom-menu, custom-logo, editor-style, featured-images, full-site-editing, block-patterns, rtl-language-support, sticky-post, threaded-comments, translation-ready, wide-blocks, block-styles, style-variations, accessibility-ready, blog, portfolio, news</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>15</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>*/</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>16</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>17</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/*</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>18</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * Link styles</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>19</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * https://github.com/WordPress/gutenberg/issues/42319</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>20</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>21</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tag>a</span> {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>22</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class="cm-property cm-error">text-decoration-thickness</span>: <span class=cm-number>1px</span> <span class=cm-keyword>!important</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>23</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class="cm-property cm-error">text-underline-offset</span>: <span class=cm-number>.1em</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>24</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>25</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>26</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/* Focus styles */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>27</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>:<span class=cm-variable-3>where</span>(<span class=cm-qualifier>.wp-site-blocks</span> *:<span class=cm-variable-3>focus</span>) {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>28</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>outline-width</span>: <span class=cm-number>2px</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>29</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>outline-style</span>: <span class=cm-atom>solid</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>30</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>31</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>32</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/* Increase the bottom margin on submenus, so that the outline is visible. */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>33</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-qualifier>.wp-block-navigation</span> <span class=cm-qualifier>.wp-block-navigation-submenu</span> <span class=cm-qualifier>.wp-block-navigation-item</span>:<span class=cm-variable-3>not</span>(:<span class=cm-variable-3>last-child</span>) {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>34</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>margin-bottom</span>: <span class=cm-number>3px</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>35</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>36</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>37</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/* Increase the outline offset on the parent menu items, so that the outline does not touch the text. */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>38</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-qualifier>.wp-block-navigation</span> <span class=cm-qualifier>.wp-block-navigation-item</span> <span class=cm-qualifier>.wp-block-navigation-item__content</span> {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>39</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>outline-offset</span>: <span class=cm-number>4px</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>40</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>41</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>42</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/* Remove outline offset from the submenus, otherwise the outline is visible outside the submenu container. */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>43</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-qualifier>.wp-block-navigation</span> <span class=cm-qualifier>.wp-block-navigation-item</span> <span class=cm-tag>ul</span><span class=cm-qualifier>.wp-block-navigation__submenu-container</span> <span class=cm-qualifier>.wp-block-navigation-item__content</span> {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>44</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>outline-offset</span>: <span class=cm-number>0</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>45</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>46</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>47</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/*</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>48</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * Progressive enhancement to reduce widows and orphans</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>49</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * https://github.com/WordPress/gutenberg/issues/55190</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>50</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> */</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>51</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tag>h1</span>, <span class=cm-tag>h2</span>, <span class=cm-tag>h3</span>, <span class=cm-tag>h4</span>, <span class=cm-tag>h5</span>, <span class=cm-tag>h6</span>, <span class=cm-tag>blockquote</span>, <span class=cm-tag>caption</span>, <span class=cm-tag>figcaption</span>, <span class=cm-tag>p</span> {</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>52</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-tab role=presentation cm-text="	">    </span><span class=cm-property>text-wrap</span>: <span class=cm-variable>pretty</span>;</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>53</div></div><pre class=CodeMirror-line role=presentation><span role=presentation>}</span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>54</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span cm-text>​</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>55</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>/*</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>56</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * Change the position of the more block on the front, by making it a block level element.</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>57</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment> * https://github.com/WordPress/gutenberg/issues/65934</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>58</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-comment>*/</span></span></pre></div><div style=position:relative><div class=CodeMirror-gutter-wrapper style=left:-30px contenteditable=false><div class="CodeMirror-linenumber CodeMirror-gutter-elt" style=left:0px;width:21px>59</div></div><pre class=CodeMirror-line role=presentation><span role=presentation><span class=cm-qualifier>.more-link</span> {</span></pre></div></div></div></div></div></div><div style="position:absolute;height:30px;width:1px;border-bottom:0px solid transparent;top:1191px"></div><div class=CodeMirror-gutters style=height:1221px><div class="CodeMirror-gutter CodeMirror-linenumbers" style=width:29px></div></div></div></div>
 
 
 
 </div>
 
 <div>
 <div class=editor-notices>
 </div>
 <p class=submit>
 <input type=submit name=submit id=submit class="button button-primary" value="Update File"> <span class=spinner></span>
 </p>
 </div>
 
 </form>
 <br class=clear>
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
<p id=a11y-speak-intro-text class=a11y-speak-intro-text style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important>Notifications<div id=a11y-speak-assertive class=a11y-speak-region style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important aria-live=assertive aria-relevant="additions text" aria-atomic=true> Heads up! You appear to be making direct edits to your theme in the WordPress dashboard. It is not recommended! Editing your theme directly could break your site and your changes may be lost in future updates. If you need to tweak more than your theme’s CSS, you might want to try making a child theme. If you decide to go ahead with direct edits anyway, use a file manager to create a copy with a new name and hang on to the original. That way, you can re-enable a functional version if something goes wrong. </div><div id=a11y-speak-polite class=a11y-speak-region style=position:absolute;margin:-1px;padding:0;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);-webkit-clip-path:inset(50%);clip-path:inset(50%);border:0;word-wrap:normal!important aria-live=polite aria-relevant="additions text" aria-atomic=true></div>
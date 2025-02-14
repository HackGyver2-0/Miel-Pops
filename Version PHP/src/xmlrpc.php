<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();

// Vérifie si l'URL contient "xmlrpc.php?rsd"
if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'xmlrpc.php?rsd') !== false) {
	header("Content-Type: text/xml; charset=UTF-8");
    $siteUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<rsd version=\"1.0\">\n";
    echo "<service>\n";
    echo "<engineName>WordPress</engineName>\n";
    echo "<engineLink>https://wordpress.org/</engineLink>\n";
    echo "<homePageLink>" . htmlspecialchars($siteUrl) . "</homePageLink>\n";
    echo "<apis>\n";
    echo "<api name=\"WordPress\" blogID=\"1\" preferred=\"true\" apiLink=\"" . htmlspecialchars($siteUrl . '/xmlrpc.php') . "\"/>\n";
    echo "<api name=\"Movable Type\" blogID=\"1\" preferred=\"true\" apiLink=\"" . htmlspecialchars($siteUrl . '/xmlrpc.php') . "\"/>\n";
    echo "<api name=\"MetaWeblog\" blogID=\"1\" preferred=\"true\" apiLink=\"" . htmlspecialchars($siteUrl . '/xmlrpc.php') . "\"/>\n";
    echo "<api name=\"Blogger\" blogID=\"1\" preferred=\"true\" apiLink=\"" . htmlspecialchars($siteUrl . '/xmlrpc.php') . "\"/>\n";
    echo "<api name=\"WP-API\" blogID=\"1\" preferred=\"true\" apiLink=\"" . htmlspecialchars($siteUrl . '/index.php/wp-json/') . "\"/>\n";
    echo "</apis>\n";
    echo "</service>\n";
    echo "</rsd>\n";
    exit;
}

// Si la requête ne contient pas "xmlrpc.php?rsd"
echo ("XML-RPC server accepts POST requests only.");
?>
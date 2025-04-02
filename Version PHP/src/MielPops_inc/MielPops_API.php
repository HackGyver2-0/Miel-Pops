<?php
/**
MielPops API v0.1
Utilisation: MielPops_API.php?ip=127.0.0.1
Si l'IP existe dans la base les infos sont retourné en JSON
Si ça n'existe pas, ça renvoi "IP non trouvée"

*/
require_once 'config.php';
require_once 'functions.php';
$lang = $config['lang'] ?? 'fr';

// Charger les traductions selon la langue définie
$translations = require "lang/{$lang}.php";

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_GET['ip']) || empty($_GET['ip'])) {
    echo json_encode(["status" => "error", "message" => "" . __("LANG_API_MISSING_IP") . ""], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$ip = $_GET['ip'];

if (!filter_var($ip, FILTER_VALIDATE_IP)) {
    echo json_encode(["status" => "error", "message" => "" . __("LANG_API_INVALID_IP") . ""], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

echo getLogByIP($ip);
?>

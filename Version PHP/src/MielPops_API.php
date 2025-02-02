<?php
/**
MielPops API v0.1
Utilisation: MielPops_API.php?ip=127.0.0.1
Si l'IP existe dans la base les infos sont retourné en JSON
Si ça n'existe pas, ça renvoi "IP non trouvée"

*/
require_once 'MielPops_inc/config.php';
require_once 'MielPops_inc/functions.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_GET['ip']) || empty($_GET['ip'])) {
    echo json_encode(["status" => "error", "message" => "Paramètre 'ip' manquant"], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$ip = $_GET['ip'];

if (!filter_var($ip, FILTER_VALIDATE_IP)) {
    echo json_encode(["status" => "error", "message" => "Adresse IP invalide"], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

echo getLogByIP($ip);
?>
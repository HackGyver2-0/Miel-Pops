<?php

// récupérer le nom du serveur
$server_name = $_SERVER['SERVER_NAME'];
$server_port = $_SERVER['SERVER_PORT'];
// adresse IP
$ip = $_SERVER['SERVER_ADDR'];

echo 'Exemple : '. $_SERVER['SERVER_NAME'] . ":" . $_SERVER['SERVER_PORT']. $_SERVER['REMOTE_ADDR'] . '';


?>
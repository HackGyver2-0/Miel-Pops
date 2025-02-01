<?php

error_reporting(E_ALL & ~E_NOTICE);

const DB_HOST = 'localhost';
const DB_USER = 'mielpops';
const DB_PASS = 'mielpops';
const DB_NAME = 'mielpops';

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : {$e->getMessage()}");
}

<?php
error_reporting(E_ALL ^ E_NOTICE);

// Config base de données
const DB_HOST = 'localhost';
const DB_USER = 'mielpops';
const DB_PASS = 'mielpops';
const DB_NAME = 'mielpops';

const MIELPOPS_VERSION = '0.16'; // La version de votre honeypot.

// Config Honeypot ouvert-fermé
const ADMIN_PASSWORD = ''; // Laisser vide pour rendre la page publique

// De fausses informations pour personalisée vos backdoors, phpinfos, dans les fichiers fictifs.
const FAKE_SITE_URL = "abeille-potdemiel.fr";
const FAKE_SITE_IP = "198.10.140.73";
const FAKE_SITE_UNAME = "Linux server1.super770.website 3.10.0-1160.114.2.el7.x86_64 #1 SMP Wed Mar 20 15:54:52 UTC 2024 x86_64";

// Upload de script malveilliants
const UPLOADS_DIR = "uploads/"; // Dossier où stocker les fichiers
const ZIP_PASSWORD = "infected"; // Mot de passe de l'archive ZIP

// Gestion des Langues, durée du cookie (1 an)
$cookie_expiration = time() + (365 * 24 * 60 * 60);

if (isset($_GET['lang'])) {
    $lang = $_GET['lang']; // Récupère la langue choisie
    setcookie('lang', $lang, $cookie_expiration, "/"); // Stocke la langue dans un cookie
} elseif (isset($_COOKIE['lang'])) {
    $lang = $_COOKIE['lang']; // Utilise la langue du cookie
} else {
    $lang = 'fr'; // Langue par défaut
}

$config['lang'] = $lang;

// Config notification vers Telegram
define('TELEGRAM_NOTIFICATIONS', false); // false pour désactiver, true pour activé
define('TELEGRAM_BOT_TOKEN', 'TON_BOT_TOKEN');
define('TELEGRAM_CHAT_ID', 'TON_CHAT_ID');

/**
Petit tuto viteuf pour faire un bot TG, pour le couplé a MielPops:
Ouvrir Telegram et chercher @BotFather
Créer un bot avec la commande /newbot
Suivre les instructions et récupérer le BOT_TOKEN (un truc comme 123456789:ABCDEF...)
Créer un nouveau Groupe Telegram, ajouter votre bot dedans, donner lui les droits d'envoyer des messages.
Allez sur la version web de TG https://web.telegram.org/ et cliquée sur votre canal fraichement créé,
regarder l'URL dans votre navigateur, ça doit être un truc du genre https://web.telegram.org/k/#-XXXXXXXXX
"-XXXXXXXXX" est votre CHAT_ID. 
*/

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : {$e->getMessage()}");
}

# MielPops PHP - by Xyl

## 📌 Description du projet

MielPops est un honeypot en PHP conçu pour collecter des données sur les attaquants qui tentent d'exploiter des vulnérabilités communes sur des serveurs web.
Il utilise des pages et des fichiers factices qui imitent des points d'entrée vulnérables souvent ciblés dans des systèmes comme WordPress, Drupal, WHMCS, et d'autres applications populaires.
Ces pages de "trappe" sont conçues pour attirer les attaquants et les tromper en leur faisant croire qu'ils ont trouvé un point d'accès sensible, comme des interfaces d'administration, des scripts de configuration, des fichiers de backdoors et des outils d'administration détournés.

L'objectif de MielPops est de surveiller les tentatives d'exploitation, en collectant les données sur les attaques dans une base de données.
Le projet propose des outils d'analyse pour visualiser ces attaques à travers des graphiques et des statistiques.
Il permet également de recevoir des notifications en temps réel (par exemple via Telegram), et de suivre les attaques par pays grâce à la géolocalisation des IPs.

MielPops est un outil qui permet aux administrateurs de mieux comprendre les méthodes utilisées par les attaquants et de suivre les tendances dans les tentatives d'attaque, tout en offrant la possibilité d'ajouter facilement de nouvelles pages de trappe et d'analyser les données collectées.

## 🎭 Pages de Trappe

MielPops propose plusieurs pages d'imitation pour attirer les attaquants.

### 🔹 Pages ciblant les CMS
Ces pages simulent des points d'entrée vulnérables couramment ciblés dans les CMS populaires :

- [`wp-login.php`](src/wp-login.php) – Imitation de l'interface de connexion WordPress
- [`wp-config-sample.php`](src/wp-config-sample.php) – Fausse version du fichier `wp-config-sample.php` de WordPress
- [`/wp-admin/setup-config.php`](src/wp-admin/setup-config.php) – Simulation de l'assistant de configuration de WordPress
- [`xmlrpc.php`](src/xmlrpc.php) – Point d'entrée XML-RPC souvent exploité (WordPress)
- [`administrator.php`](src/administrator.php) – Faux point d'entrée vers l'administration de Drupal
- [`/install/install.php`](src/install/install.php) – Fausse page d'installation WHMCS

### 🔹 Backdoors courantes
Ces fichiers imitent des codes encoquillé, souvent utilisés par les attaquants. MielPops en imite plus de 50 différents dans le projet. 

- [`c99.php`](src/c99.php)
- [`r57.php`](src/r57.php)
- [`wso.php`](src/wso.php)
- [`p0wny.php`](src/p0wny.php)
- [`wsomini.php`](src/wsomini.php)
- [`alfa.php`](src/alfa.php)
- [`Ani-Shell.php`](src/Ani-Shell.php)
- [`indosec.php`](src/indosec.php)
- [`indoxploit.php`](src/indoxploit.php)
- [`MARIJUANA.php`](src/MARIJUANA.php)
- [`shell.php`](src/shell.php)
- [`sym403.php`](src/sym403.php)
- [`wso112233.php`](src/wso112233.php)
- [`xleet.php`](src/xleet.php)

### 🔹 Web mailers
Simulations de scripts utilisés pour envoyer des emails malveillants :

- [`mailer.php`](src/mailer.php)
- [`leaf.php`](src/leaf.php)
- [`alexus.php`](src/alexus.php)

### 🔹 Outils d'administration détournés

- [`adminer.php`](src/adminer.php) – Faux outil Adminer
- [`phpMyAdmin`](src/phpmyadmin/) – Faux phpMyAdmin avec plusieurs pages pour tromper les attaquants

### 🔹 Faux fichiers de configuration
Faux fichiers sensibles. Un fichier `.htaccess` avec `RewriteEngine` redirige ces fichiers vers des pages de trappe PHP.

- [`.env`](src/.env.php)
- [`serviceAccountKey.json`](src/serviceAccountKey.json.php)

### 🔹 Index de fichiers exposés
Un répertoire de fichiers ouverts a été ajouté pour simuler des pages et répertoires déjà compromis. Un `.htaccess` avec `RewriteEngine` redirige les fichiers sensibles vers des trappes invisibles dans ce répertoire.

- [`api/v1/`](src/api/v1/)
- [`api/v1/config`](src/api/v1/config)
- [`api/v1/config/wp`](src/api/v1/config/wp)

Pour ajouter de nouvelles pages de trappe, il suffit d'utiliser la fonction **insert_log()** dans le fichier concerné.

## 📊 Technologies utilisées

Les technologies externes utilisées pour la lecture des journaux de trappe :

- [Google Charts](https://developers.google.com/chart/interactive/docs/gallery/geochart?hl=fr) pour les graphiques statistiques
- [NES.css](https://github.com/nostalgic-css/NES.css) pour le design
- [Day.js](https://day.js.org/en/) pour l'horodatage des attaques
- [MaxMind GeoIP](https://github.com/maxmind/geoip-api-php/tree/main) pour la géolocalisation des IPs (module interne au projet)

## 🚀 Construction du projet

Il y a un Docker disponible pour ceux qui ne souhaitent pas installer un environnement WAMP.  
Sinon, pour une installation locale, vous aurez besoin des classiques : Apache, PHP, MySQL.  
N'oubliez pas de configurer le fichier `MielPops_inc/config.php` pour lier votre base de données et d'importer le fichier **database.sql** pour créer la table de journalisation.

## 💡 Tâches à réaliser / mises à jour planifiées

- Aucune pour le moment.

## 🎯 Journal des modifications

### v0.13
- Ajout de colonnes dans la table SQL (http_method, referer, language, post_data, uploaded_files, archive_link).
- Ajout d'un dossier `uploads/` en accès direct interdit (Mielpops récupère maintenant les fichiers malveillants).
- Ajout d'une modale JavaScript dans la page des journaux d'attaque pour avoir des détails (si disponible) concernant un évènement.
- Ajout des drapeaux dans la colonne des user-agent qui devient maintenant une colonne "Accept-Language - User-Agent"

### v0.12
- Ajout de captcha sur le formulaire de login.

### v0.11
- Ajout d'une option de mot de passe pour restreindre l'accès au honeypot, définissable dans `MielPops_inc/config.php`
- Suppression des pages d'exports, désormais intégrés directement dans la page principale.

### v0.10
- Ajout de constantes dans `MielPops_inc/config.php` pour harmoniser et personnaliser les pages fictives.

### v0.9
- Ajout d'un système de notification Telegram.

### v0.8
- Système d'API pour interroger la base et vérifier si une IP est déjà connue dans MielPops.

### v0.7
- Ajout d'un graphique en anneau pour afficher un top 10 des chemins les plus exploités.
- Ajout d'un flux RSS pour les 40 dernières attaques.
- Ajout d'exports JSON, XML, et SQL.

### v0.6
- Ajout d'un graphique à secteurs en 3D pour un top 10 des attaquants.
- Ajout d'un export CSV pour télécharger les logs au format Excel.
- Renommage des dossiers et fichiers du projet avec un suffixe "MielPops_" pour éviter toute confusion avec les trappes.
- Nettoyage du code des journaux d'attaque.
- Ajout de badges et améliorations cosmétiques dans le footer.

### v0.5
- Suppression de la colonne `host`, maintenant affichée au survol de l'IP.
- Déplacement de la carte géographique en bas de page pour les statistiques.
- Ajout d'un compteur pour le nombre total de logs.
- Ajout d'une colonne pour suivre le nombre d'attaques par mois.
- Ajout d'un logo et d'un favicon.

### v0.4
- Refonte complète du code pour encapsuler tout dans des fonctions.
- Ajout du framework CSS NES pour le design de la page des journaux d'attaque.
- Suppression de l'emoji ⌚ pour l'horodatage.
- Ajout de la carte géographique des attaques.
- Ajout d'icônes pour les user-agents, avec tranchage à 25 caractères dans le tableau.
- Premier pull du projet sur le GitHub du HG2.0.

### v0.3
- Ajout de la pagination, du module de recherche, et mise en place d'un emoji '⌚' au survol pour afficher l'horodatage de l'attaque.

### v0.2
- Ajout des drapeaux avec la librairie [MaxMind GeoIP Legacy PHP API](https://github.com/maxmind/geoip-api-php/tree/main).

### v0.1
- Réécriture de la page des journaux d'attaque (`index.php`).
- Réécriture de la trappe et création d'une base de données SQL pour sauvegarder les logs.
- Suppression de `honeylogs.html`.

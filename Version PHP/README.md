# MielPops PHP, by Xyl

## 📌 WHAT’S NEW?

Donc voici ma version du honeypot en PHP.  
Toutes les fonctions pour faire le trapping de vulnérabilités (ainsi que les fonctions pour la lecture des logs) ont été mises dans le fichier [`MielPops_inc/functions.php`](src/MielPops_inc/functions.php)


La page de lecture des journaux d'attaque est ```index.php``` elle peut-être renommée en un autre nom au besoin.
La page par défaut pour trapé les attaquants est [`trappe.php`](src/trappe.php)


## 🎭 Pages de Trappe

MielPops propose plusieurs pages d'imitation pour attirer les attaquants :

### 🔹 Pages ciblant les CMS
Ces pages simulent des points d'entrée vulnérables couramment ciblés dans les CMS :

- [`wp-login.php`](src/wp-login.php) – Cette page imite l'interface de connexion WordPress
- [`wp-config-sample.php`](src/wp-config-sample.php) – Imitation du fichier wp-config-sample.php, fourni par défaut dans WordPress. 
- [`/wp-admin/setup-config.php`](src/wp-admin/setup-config.php) – Cette page simule l'assistant de configuration de WordPress.
- [`xmlrpc.php`](src/xmlrpc.php) – Endpoint XML-RPC fréquemment exploité (WordPress).
- [`administrator.php`](src/administrator.php) – Faux point d'entrée vers l'administration de Drupal.
- [`/install/install.php`](src/install/install.php) – Fausse page d'installation WHMCS

### 🔹 Backdoors courantes
Ces fichiers imitent des webshells souvent utilisés par les attaquants :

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

### 🔹 Outils d’administration détournés

- [`adminer.php`](src/adminer.php) – Fausse page Adminer ouverte.
- [`phpMyAdmin`](src/phpmyadmin/) – Faux phpMyAdmin avec plusieurs pages pour leurrer les attaquants.

### 🔹 Faux fichiers de configuration  
De faux fichiers sensibles, un .htaccess avec RewriteEngine les redirige sur des pages de trappe en PHP. 

- [`.env`](src/.env.php)
- [`serviceAccountKey.json`](src/serviceAccountKey.json.php)

### 🔹 Index de fichiers exposés 
Un répertoire de fichiers ouvert a été ajouté pour simuler des pages et des répertoires déjà compromis.
Un .htaccess avec RewriteEngine redirige les fichiers sensibles sur des trappes qui elle sont invisible dans le répertoire ouvert.

- [`api/v1/`](src/api/v1/)
- [`api/v1/config`](src/api/v1/config)
- [`api/v1/config/wp`](src/api/v1/config/wp)


Pour ajouter de nouvelles pages de trappe, il suffit d'utiliser la fonction **insert_log()** dans le fichier concerné.


## 📊 Technologies utilisées

Au niveau des technologies externes/tierces pour la lecture des journaux de trappe :

- [Google Charts](https://developers.google.com/chart/interactive/docs/gallery/geochart?hl=fr) pour lees graphiques de statistique.
- [NES.css](https://github.com/nostalgic-css/NES.css) pour le design.
- [Day.js](https://day.js.org/en/) pour l'horodatage des attaques.
- [MaxMind GeoIP](https://github.com/maxmind/geoip-api-php/tree/main) pour la géolocalisation des IPs (Ce module et en interne dans le projet).


## 🚀 BUILDING

Alors y'a un docker pour ceux qui ne veulent pas installer un wamp.
Sinon pour ceux qui veulent installé ça en local et bien il vous faudra le classique Apache, PHP, MySQL.
N'oublier pas d'édité le fichier ```inc/config.php``` pour faire la liaison a votre base de donnés, et d'importé le fichier **database.sql** pour créé la table de journalisation.


## 💡 TODO/PLANNED UPDATES

- Rien pour le moment.


## 🎯 CHANGELOG


## v0.10
- Ajout de constantes dans MielPops_inc/config.php pour harmoniser/personnaliser les pages fictives.

## v0.9
- Ajout d'un système de notification Telegram.

## v0.8
- Système d'API pour interroger la base et voir si une IP est connue dans MielPops. 

## v0.7
- Ajout d'un graphique en anneau pour faire un top 10 des chemins les plus exploités.
- Ajout du flux RSS pour les 40 dernières Attaques.
- Ajout d'un Export JSON
- Ajout d'un Export XML
- Ajout d'un Export SQL

## v0.6
- Ajout d'un graphique à secteurs en 3D pour faire un top 10 des attaquants.
- Ajout d'un Export CSV pour télécharger les logs sous format Excel.
- Renommage des dossiers et des fichiers du projet avec un suffixe "MielPops_" pour ne pas les confondre dans le futur avec les trappes s’il y en a beaucoup.
- Cleanup du code du journal d'attaque. 
- Badges/cosmétique dans le footer.

## v0.5
- Suppression de la colonne host pour mettre ça sous l'IP quand on le survol avec le curseur.
- Déplacement de la carte géographique en bas de page pour les statistiques.
- Ajout d'un compteur pour le nombre total de logs.
- Ajout d'une colonne de stats pour suivre le nombre d'attaques par mois.
- Ajout d'un logo et d'un favicon. 

## v0.4
- Refonte complète du code pour encapsuler tout en fonctions.
- Ajout du framework CSS NES pour le design de la page de journal d'attaque.
- Supression de l'emoji ⌚ pour l'horodatage.
- Ajout de la carte géographique des attaques.
- Ajout d'icônes pour les user-agents + tranchage a 25 caractères des user-agents dans le tableau.
- Premier pull du projet sur le GitHub du HG2.0

## v0.3
- Ajout de la pagination, du module de recherche, mise en place d'un émoji '⌚' à survoler au curseur pour avoir l'horodatage de l'attaque.

## v0.2
- Ajout des drapeaux avec la librairie [MaxMind GeoIP Legacy PHP API](https://github.com/maxmind/geoip-api-php/tree/main)

## v0.1
- Réécriture de la page de journal d'attaque (index.php)
- Réécriture de la trappe, création d'une BDD SQL pour sauvegarder les logs.
- Suppression du honeylogs.html

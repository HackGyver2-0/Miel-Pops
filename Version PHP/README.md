# MielPops PHP, by Xyl

## 📌 WHAT’S NEW?

Donc voici ma version du honeypot en PHP.  
Toutes les fonctions pour faire le trapping de vulnérabilités (ainsi que les fonctions pour la lecture des logs) ont été mises dans le fichier ```inc/functions.php```


La page de lecture des journaux d'attaque est ```index.php``` elle peut-être renommée en un autre nom au besoin.
La page par défaut pour trapé les attaquants est ```trappe.php```


Pour créer de nouvelles pages de trappe, il y a juste à utiliser **insert_log()** dans le nouveau fichier de trappe.
Les mises à jour pour les éléments a attrapé se font dans le fichier ```inc/functions.php``` de manière à ne pas devoir réécrire toutes les trappes à chaque fois que l'on veut faire une mise à jour.


Au niveau des technos externes pour la lecture des journaux de trappe, y'a du JS de google pour la [carte géographique](https://developers.google.com/chart/interactive/docs/gallery/geochart?hl=fr), j'utilise le framework CSS [NES](https://github.com/nostalgic-css/NES.css) pour le design, ainsi que [day.js](https://day.js.org/en/) pour l'horodatage des attaques.
Il y a aussi une librairie Maxmind pour faire le lien géographique avec les IPs des attaquants, cette librairie est par contre interne dans le projet.

## 🚀 BUILDING

Alors y'a un docker pour ceux qui ne veulent pas installer un wamp.
Sinon pour ceux qui veulent installé ça en local et bien il vous faudra le classique Apache, PHP, MySQL.
N'oublier pas d'édité le fichier ```inc/config.php``` pour faire la liaison a votre base de donnés, et d'importé le fichier database.sql pour créé la table de journalisation.


## 💡 TODO/PLANNED UPDATES

- Rien pour le moment.


## 🎯 CHANGELOG


## v0.9
- Ajout d'un système de notification Telegram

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

# Exercices JavaScript, PHP et MySQL

Téléchargez les exercices avec **Code → Download ZIP** sur GitHub. Extrayez l’archive avant d’ouvrir les fichiers. Avec Git, vous pouvez aussi utiliser `git clone https://github.com/Kiwhacks/exercices-javascript-php.git`.

## Classe JavaScript

Ouvrez `js/index.html` dans votre navigateur et `js/app.js` dans votre éditeur. Saisissez un prénom puis cliquez sur **Réserver**. Rechargez la page pour recommencer.

## Classe PHP

Utilisez PHP 8.6.0 pour reproduire les exemples du cours. Dans un terminal ouvert à la racine du projet, lancez :

```sh
cd php
php -v
php -S localhost:8000
```

Ouvrez [la fiche](http://localhost:8000/index.php) et [les essais de langage](http://localhost:8000/essais.php). Gardez le terminal ouvert pendant les exercices. Ctrl+C arrête le serveur.

Les exemples portent le nom de la notion étudiée. À la diapo 8, copiez le contenu de `php/bonjour.php` dans `php/index.php`. À la diapo 18, copiez `php/notions/boucle-while.php` dans `php/essais.php`. Enregistrez puis rechargez l’onglet correspondant. Les fichiers partagés tels que `fonctions.php` et `entete.php` restent à côté d’`index.php`.

| Diapo PHP | Fichier à copier dans `php/index.php` |
| --- | --- |
| 8 | `bonjour.php` |
| 27 | `places-libres.php` |
| 29 | `statut-atelier.php` |
| 30 | `fiche-atelier.php` |
| 31 | `inscription.php` |

## Classe PHP et MySQL

Suivez le [guide PHP/MySQL](php-mysql/README.md) pour préparer une base locale, configurer PDO et lancer le catalogue.

## Projet de réservation

Dans [projet](projet/README.md), réunissez les trois cours pour réserver une place dans un atelier, retrouver une confirmation et annuler une réservation. Les disponibilités sont partagées entre les navigateurs et conservées dans MySQL.

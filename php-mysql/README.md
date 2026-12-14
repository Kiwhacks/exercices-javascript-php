# Classe virtuelle PHP et MySQL

Ces exemples demandent PHP avec pdo_mysql et un serveur MySQL local. Le formateur peut partager son écran si ces outils ne sont pas installés sur les postes des apprenants.

## Préparer le jeu de données

Dans un terminal ouvert dans ce dossier, connectez-vous à MySQL avec un compte local autorisé à créer une base, puis importez le jeu de départ :

```sh
mysql -u root -p < base.sql
```

Le script ajoute trois lignes. Pour recommencer, utilisez une base de démonstration vide avant de le relancer.

Dans votre client MySQL connecté en administrateur, créez un compte local pour la démonstration. Choisissez un mot de passe personnel et remplacez `MOT_DE_PASSE_LOCAL` dans la commande :

```sql
CREATE USER 'classe'@'localhost' IDENTIFIED BY 'MOT_DE_PASSE_LOCAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON classe.* TO 'classe'@'localhost';
```

Renseignez ces identifiants dans le terminal qui lancera PHP :

```sh
export DB_USER='classe'
export DB_PASS='votre_mot_de_passe_local'
php -S localhost:8000
```

Dans PowerShell, utilisez `$env:DB_USER = 'votre_compte'` et `$env:DB_PASS = 'votre_mot_de_passe'`. Ces valeurs sont locales à la fenêtre du terminal. Ouvrez http://localhost:8000/index.php : HTML et PHP s’affichent, CSS est complet.

Dans PowerShell, pour importer le fichier, lancez `mysql -u root -p -e "source base.sql"` depuis ce dossier. Le serveur MySQL doit déjà être installé et démarré.

## Pendant le cours

La manipulation commence à la diapo 21. Les numéros des fichiers renvoient à la diapo qui explique chaque requête. Gardez ce guide ouvert jusqu’à la fin du projet.

1. **Lire le catalogue.** Dans votre client MySQL, sélectionnez la base avec `USE classe;`, puis lancez la requête de `lecture-8.sql`. Vous devez obtenir HTML et PHP. Dans le navigateur, ouvrez http://localhost:8000/index.php. La page affiche HTML avec deux places et PHP avec une place. CSS est complet et reste dans la base.
2. **Ajouter Photo.** Laissez le serveur PHP actif. Dans un second terminal ouvert dans le dossier `php-mysql`, définissez à nouveau `DB_USER` et `DB_PASS` comme indiqué ci-dessus. Lancez `php ajout-18.php` une seule fois et notez le numéro affiché. Rechargez la page : Photo apparaît avec trois places.
3. **Modifier Photo.** Lancez `php modification-19.php ID` en remplaçant `ID` par le numéro noté. Rechargez la page : Photo a maintenant deux places. Les autres ateliers gardent leur disponibilité.
4. **Annuler Photo.** Lancez `php suppression-20.php ID` avec le même numéro. Rechargez la page : le catalogue affiche de nouveau HTML et PHP. Pour vérifier ce qui reste dans la base, exécutez `SELECT id, titre, places FROM ateliers ORDER BY id;` dans votre client MySQL. CSS y figure toujours avec zéro place.

Utilisez uniquement une base d’essai. Les scripts de modification et suppression utilisent une requête préparée et visent l’identifiant fourni.

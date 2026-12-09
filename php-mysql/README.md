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

- Diapo 8 : exécutez la requête dans lecture-8.sql avec votre outil MySQL.
- Diapos 13 à 17 : lisez connexion.php et index.php, puis rechargez la page.
- Diapo 18 : dans un second terminal configuré avec les mêmes variables, lancez `php ajout-18.php` et notez l’identifiant affiché.
- Diapo 19 : lancez `php modification-19.php ID` en remplaçant ID par cet identifiant.
- Diapo 20 : lancez `php suppression-20.php ID` avec le même identifiant.

Utilisez uniquement une base d’essai. Les scripts de modification et suppression utilisent une requête préparée et visent l’identifiant fourni.

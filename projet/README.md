# Réserver un atelier de programmation

Choisissez JavaScript, PHP ou Python, saisissez votre prénom et réservez une place. Une fois inscrit, vous pouvez corriger votre prénom ou annuler. Chaque navigateur gère ses réservations grâce à sa session PHP. Les inscriptions sont enregistrées dans MySQL. Si la session est perdue, elles restent en base mais ce navigateur ne peut plus les gérer.

## Démarrage avec Docker (diapo 34)

Ouvrez Docker Desktop ou démarrez le moteur Docker. Depuis ce dossier `projet`, lancez `docker compose up -d --wait`. Compose prépare MySQL sur le port 3307 et importe les ateliers à la première utilisation. Le volume conserve ensuite les réservations.

Dans le même dossier, démarrez PHP avec l’extension pdo_mysql :

**PowerShell**
```powershell
$env:DB_PORT = '3307'
$env:DB_USER = 'classe'
$env:DB_PASS = 'DemoClasse42!'
php -S localhost:8001
```

**macOS ou Linux**
```sh
export DB_PORT='3307'
export DB_USER='classe'
export DB_PASS='DemoClasse42!'
php -S localhost:8001
```

Ouvrez http://localhost:8001. Pour terminer, arrêtez PHP avec Ctrl+C puis tapez `docker compose stop`.

## Démarrer en local

Il faut PHP avec pdo_mysql et un serveur MySQL. Ouvrez un terminal dans le dossier `projet`. Avec la base locale `classe` du cours, importez le fichier SQL avec un compte qui peut créer les tables :

```sh
mysql -u root -p -e "source base.sql"
```

Si vous partez de zéro, créez d’abord la base et le compte dans le client MySQL en tant qu’administrateur :

```sql
CREATE DATABASE classe CHARACTER SET utf8mb4;
CREATE USER 'classe'@'localhost' IDENTIFIED BY 'DemoClasse42!';
GRANT SELECT, INSERT, UPDATE, DELETE ON classe.* TO 'classe'@'localhost';
```

**Avec le conteneur mysql-classe du cours**, le compte de démonstration créé par l’image Docker possède déjà les droits nécessaires sur la base classe. Depuis le dossier projet, ces deux commandes fonctionnent sur Windows, macOS et Linux :

```sh
docker cp base.sql mysql-classe:/tmp/projet-reservation.sql
docker exec -it mysql-classe mysql -u classe -p -e "source /tmp/projet-reservation.sql"
```

Le script crée deux tables réservées au projet. Vous pouvez le relancer sans ajouter de doublons.

Dans **PowerShell**, lancez PHP avec le mot de passe de votre compte MySQL :

```powershell
$env:DB_USER = 'classe'
$env:DB_PASS = 'DemoClasse42!'
php -S localhost:8001
```

Sur **macOS ou Linux** :

```sh
export DB_USER='classe'
export DB_PASS='DemoClasse42!'
php -S localhost:8001
```

Ouvrez [la page de réservation](http://localhost:8001/index.php). Python dispose d’une seule place au départ.

## Suivre une réservation

1. **JavaScript** — Dans `app.js`, la saisie du prénom met à jour l’aperçu avec un événement et `textContent`. La soumission fonctionne aussi lorsque JavaScript est désactivé.
2. **PHP** — Dans `index.php`, le formulaire envoie une demande POST. Le serveur vérifie la session, le jeton du formulaire, l’identifiant et le prénom. Une redirection évite de répéter la demande au rechargement.
3. **MySQL** — PDO transmet les requêtes préparées. La page lit les disponibilités avec SELECT. La réservation ajoute une ligne avec INSERT, la correction du prénom utilise UPDATE et l’annulation retire la ligne avec DELETE. Dans `reservations.php`, une transaction verrouille l’atelier pendant la vérification des places et l’ajout.
4. **Essai à deux** — Ouvrez la page dans deux navigateurs. Réservez Python dans le premier, puis tentez de réserver depuis la page encore ouverte dans le second. Le serveur refuse la deuxième demande. Annulez dans le premier, puis rechargez le second : une place est de nouveau disponible.

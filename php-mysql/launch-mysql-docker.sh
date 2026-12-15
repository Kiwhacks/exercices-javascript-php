cd "$HOME/Documents/Limballe Consulting/Clients/Skill and You/classe_virtuelle/exercices-javascript-php/php-mysql"

export DB_USER='classe'
export DB_PASS='DemoClasse42!'

docker run -d --name mysql-classe \
  -p 127.0.0.1:3306:3306 \
  -e MYSQL_RANDOM_ROOT_PASSWORD=yes \
  -e MYSQL_DATABASE=classe \
  -e MYSQL_USER="$DB_USER" \
  -e MYSQL_PASSWORD="$DB_PASS" \
  -v mysql-classe-data:/var/lib/mysql \
  -v "$PWD/base.sql:/docker-entrypoint-initdb.d/01-base.sql:ro" \
  mysql:8.4
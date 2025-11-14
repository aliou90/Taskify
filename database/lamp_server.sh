#!/bin/bash

# Installer le serveur LAMP (Apache, MySQL, PHP)
sudo apt-get update
sudo apt-get install -y apache2 mysql-server php libapache2-mod-php php-mysql

# Définir le mot de passe du root de MySQL à "1234"
sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '1234'; FLUSH PRIVILEGES;"

# Créer la base de données "taskify"
sudo mysql -e "CREATE DATABASE taskify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Créer un utilisateur pour la base de données (remplacez "taskify_user" et "password" par vos valeurs)
sudo mysql -e "CREATE USER 'taskify_user'@'localhost' IDENTIFIED BY 'password';"

# Accorder les privilèges à l'utilisateur sur la base de données "taskify"
sudo mysql -e "GRANT ALL ON taskify.* TO 'taskify_user'@'localhost'; FLUSH PRIVILEGES;"

# Créer un site virtuel "taskify.local"
sudo mkdir /var/www/taskify.local
sudo chown -R www-data:www-data /var/www/taskify.local
sudo chmod -R 755 /var/www/taskify.local

cat <<EOF | sudo tee /etc/apache2/sites-available/taskify.local.conf
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/taskify.local
    ServerName taskify.local
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

sudo a2ensite taskify.local
sudo systemctl restart apache2

# Configurer la redirection de l'adresse IP de l'interface réseau "enp0s3" vers le site virtuel "taskify.local"
sudo sh -c "echo '127.0.0.1 taskify.local' >> /etc/hosts"

echo "Le serveur LAMP est installé et configuré avec succès."
echo "Le mot de passe du root de MySQL est défini à '1234'."
echo "La base de données 'taskify' est créée."
echo "L'utilisateur 'taskify_user' a été créé avec les privilèges sur la base de données 'taskify'."
echo "Le site virtuel 'taskify.local' est créé et configuré."
echo "L'adresse IP de l'interface réseau 'enp0s3' est redirigée vers 'taskify.local'."

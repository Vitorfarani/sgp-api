#!/bin/sh

service apache2 restart

# TODO: Composer bugando e só instalando alguns pacotes na segunda vez que roda ... ?
composer install --no-cache
composer update

php artisan migrate
php artisan db:seed

echo -e "\033[1;35m ------------------------ \033[0m"
echo -e "\033[1;35m | DEVCONTAINER PRONTO! | \033[0m"
echo -e "\033[1;35m ------------------------ \033[0m"
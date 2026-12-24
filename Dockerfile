FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql
COPY . /var/www/html/
RUN rm -rf /var/www/html/database /var/www/html/food-bank /var/www/html/manifests /var/www/html/Dockerfile /var/www/html/compose.yml /var/www/html/package.json /var/www/html/README.md

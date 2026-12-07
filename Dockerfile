FROM php:8.3-apache

# mysqli extension for MySQL
RUN docker-php-ext-install mysqli

COPY . /var/www/html/
RUN rm -rf /var/www/html/sql /var/www/html/Dockerfile /var/www/html/README.md /var/www/html/git-workflow.sh

# Render/other hosts may inject PORT; default Apache port is 80.
EXPOSE 80

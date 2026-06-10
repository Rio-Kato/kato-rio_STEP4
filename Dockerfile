FROM php:8.2-apache

COPY src/ /var/www/html/

RUN echo "DirectoryIndex form.php" >> /etc/apache2/apache2.conf

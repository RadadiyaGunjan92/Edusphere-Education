FROM php:8.2-apache

COPY . /var/www/html/

RUN a2enmod rewrite

# Render dynamic port support
RUN sed -i 's/80/10000/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

CMD ["apache2-foreground"]
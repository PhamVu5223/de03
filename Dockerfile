FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql
# Cho Apache nghe ở cổng $PORT (Render tự đặt biến này, mặc định là 80)
ENV PORT=80
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf
COPY index.php db.php /var/www/html/
EXPOSE 80

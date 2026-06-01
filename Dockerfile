# Gunakan image resmi PHP dengan Apache
FROM php:8.2-apache

# Salin seluruh isi direktori proyek ke direktori root Apache di container
COPY . /var/www/html/

# Atur kepemilikan file agar dapat dibaca oleh Apache (www-data)
RUN chown -R www-data:www-data /var/www/html

# Buka port 80 untuk lalu lintas web
EXPOSE 80

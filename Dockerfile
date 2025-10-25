# Gunakan image PHP 5.3 dengan Apache (legacy)
FROM php:5.3-apache

# Copy semua file project ke dalam /var/www/html
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html

# Aktifkan mod_rewrite untuk CodeIgniter (jika perlu .htaccess)
RUN a2enmod rewrite

# Ubah konfigurasi Apache agar AllowOverride aktif
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Expose port 80
EXPOSE 80

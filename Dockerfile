# Gunakan image resmi PHP dengan Apache sudah terpasang
FROM php:8.2-apache

# Install dependency sistem yang dibutuhkan (untuk ekstensi mysqli, ssl, dll)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite

# Install Composer (buat install SDK Midtrans dkk)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory ke folder root Apache
WORKDIR /var/www/html

# Copy seluruh project ke dalam container
COPY . .

# Install dependency PHP lewat Composer (kalau ada composer.json)
RUN if [ -f composer.json ]; then composer install --no-dev --optimize-autoloader; fi

# Kasih permission yang sesuai
RUN chown -R www-data:www-data /var/www/html

# Copy entrypoint script yang akan atur port secara dinamis saat container start
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Expose port (informatif saja, Render pakai env PORT secara dinamis)
EXPOSE 80

# Jalankan entrypoint yang akan sesuaikan port lalu start Apache
CMD ["/entrypoint.sh"]

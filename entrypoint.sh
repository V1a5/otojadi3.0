#!/bin/bash
set -e

# Render kasih env var PORT secara dinamis, default ke 80 kalau gak ada
PORT="${PORT:-80}"

# Ganti port di config Apache sesuai PORT dari Render
sed -i "s/80/${PORT}/g" /etc/apache2/sites-available/000-default.conf
sed -i "s/80/${PORT}/g" /etc/apache2/ports.conf

# Jalankan Apache di foreground
exec apache2-foreground

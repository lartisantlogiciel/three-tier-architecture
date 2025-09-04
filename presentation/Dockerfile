FROM nginx:latest

LABEL authors="Rémi"

COPY index.html /var/www/public/index.html
COPY favicon.ico /var/www/public/favicon.ico
COPY three-tier.conf /etc/nginx/conf.d/default.conf

RUN touch /var/www/public/index.php
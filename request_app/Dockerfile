# On part d'une image PHP avec Apache déjà prêt
FROM php:8.2-apache

# On active le module de réécriture pour les URLs de Laravel
RUN a2enmod rewrite

# On change le dossier racine d'Apache pour pointer sur /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# On copie tout le contenu du dossier actuel dans le conteneur
COPY . /var/www/html

# On donne les droits sur le dossier pour éviter les erreurs de logs
RUN chown -R www-data:www-data /var/www/html/storage || true
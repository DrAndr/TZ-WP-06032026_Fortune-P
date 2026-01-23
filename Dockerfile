FROM wordpress:6.9.0-php8.2-apache 

ARG CONF_D=/usr/local/etc/php/conf.d/

#
# Install basic requirements
#

RUN apt-get update && \
      apt-get -y install \ 
      sudo \
      zlib1g-dev \
      curl \
      mariadb-client \
      && docker-php-ext-install pdo \
      && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# stup and install wp-cli
RUN curl -o /usr/local/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
      && chmod +x /usr/local/bin/wp

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY ./wordpress/ /var/www/html/
COPY ./wp-content/themes/ /var/www/html/wp-content/themes/
COPY ./wp-content/plugins/ /var/www/html/wp-content/plugins/


# stup and install xdebug
COPY docker/config/xdebug.ini ${CONF_D}xdebug.ini
RUN pecl install xdebug && docker-php-ext-enable xdebug

# copy entrypoint in to the container
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]

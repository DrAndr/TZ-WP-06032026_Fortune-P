FROM wordpress:6.9.0-php8.2-apache 

ARG CONF_D=/usr/local/etc/php/conf.d/

RUN apt-get update && \
      apt-get -y install \ 
      sudo \
      zlib1g-dev \
      curl \
      mariadb-client 

RUN docker-php-ext-install pdo 
RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

RUN curl -o /usr/local/bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
      && chmod +x /usr/local/bin/wp

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY docker/config/xdebug.ini ${CONF_D}xdebug.ini
RUN pecl install xdebug && docker-php-ext-enable xdebug

COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
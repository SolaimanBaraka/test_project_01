FROM php:8.2-apache

ENV MARIADB_ROOT_PASSWORD=RootPassw0rd!
ENV MARIADB_DATABASE=db_test
ENV MARIADB_USER=test_user
ENV MARIADB_PASSWORD=test123

RUN apt update \
    && apt install -y mariadb-server mariadb-client \
    && docker-php-ext-install pdo pdo_mysql

COPY /TESTP.1/db/*.sql /docker-entrypoint-initdb.d/
COPY /TESTP.1/server/000-default.conf /etc/apache2/sites-available/000-default.conf

COPY /TESTP.1/ /var/www/html/
COPY /TESTP.1/server/000-default.conf /etc/apache2/sites-available/000-default.conf

RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && mkdir -p /var/www/html/public/images/items \
    && chown -R www-data:www-data /var/www/html/public/images/items \
    && chmod -R 755 /var/www/html/public/images/items \
    && mkdir -p /var/www/html/public/music/items \
    && chown -R www-data:www-data /var/www/html/public/music/items \
    && chmod -R 755 /var/www/html/public/music/items


CMD service mariadb start && \
    mariadb -e "ALTER USER 'root'@'localhost' IDENTIFIED BY '${MARIADB_ROOT_PASSWORD}';" && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} -e "CREATE DATABASE IF NOT EXISTS ${MARIADB_DATABASE};" && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} -e "CREATE USER IF NOT EXISTS '${MARIADB_USER}'@'localhost' IDENTIFIED BY '${MARIADB_PASSWORD}';" && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} -e "GRANT ALL PRIVILEGES ON ${MARIADB_DATABASE}.* TO '${MARIADB_USER}'@'localhost';" && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} -e "FLUSH PRIVILEGES;" && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} ${MARIADB_DATABASE} < /docker-entrypoint-initdb.d/01_init.sql && \
    mariadb -uroot -p${MARIADB_ROOT_PASSWORD} ${MARIADB_DATABASE} < /docker-entrypoint-initdb.d/02_seed.sql && \
    apache2-foreground


EXPOSE 3306
EXPOSE 80
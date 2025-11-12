ARG CI_REGISTRY

FROM ${CI_REGISTRY}/utilities/base-php74-fpm:latest

RUN install-php-extensions bcmath intl gd soap sysvmsg sysvsem sysvshm imagick calendar zip ffi pcntl shmop gmp gettext xsl mysqli pdo_mysql exif sockets opcache

WORKDIR /var/www
COPY --chown=www-data:www-data . /var/www

RUN cp .env.local .env

RUN --mount=type=ssh composer install -n --no-scripts

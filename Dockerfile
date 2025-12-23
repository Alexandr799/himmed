FROM php:8.2-fpm

# Аргументы для синхронизации пользователя
ARG USER_ID=1000
ARG GROUP_ID=1000

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libicu-dev \
    libmemcached-dev \
    zlib1g-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl opcache \
    && pecl install memcached \
    && docker-php-ext-enable memcached \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Создание пользователя с таким же UID/GID как на хосте
RUN set -eux; \
    if getent group ${GROUP_ID} > /dev/null; then \
        EXISTING_GROUP=$(getent group ${GROUP_ID} | cut -d: -f1); \
        if [ "$EXISTING_GROUP" != "appuser" ]; then \
            groupmod -n appuser $EXISTING_GROUP; \
        fi; \
    else \
        groupadd -g ${GROUP_ID} appuser; \
    fi; \
    if getent passwd ${USER_ID} > /dev/null; then \
        EXISTING_USER=$(getent passwd ${USER_ID} | cut -d: -f1); \
        if [ "$EXISTING_USER" != "appuser" ]; then \
            usermod -g ${GROUP_ID} -l appuser -d /home/appuser -m $EXISTING_USER || \
            (deluser $EXISTING_USER 2>/dev/null || true; \
             useradd -u ${USER_ID} -g ${GROUP_ID} -m -s /bin/bash appuser); \
        fi; \
    else \
        useradd -u ${USER_ID} -g ${GROUP_ID} -m -s /bin/bash appuser; \
    fi

# Настройка рабочей директории
WORKDIR /var/www/html

# Настройка PHP (выполняется от root)
RUN echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/docker-php-memlimit.ini

# Установка прав доступа (выполняется от root перед переключением)
RUN chown -R ${USER_ID}:${GROUP_ID} /var/www/html || true

# Переключение на пользователя
USER appuser


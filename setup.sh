#!/bin/bash

# Скрипт для автоматической настройки UID/GID

echo "Настройка Docker окружения для Yii2..."

# Получаем UID и GID текущего пользователя
USER_ID=$(id -u)
GROUP_ID=$(id -g)

echo "Обнаружен пользователь: UID=$USER_ID, GID=$GROUP_ID"

# Обновляем .env файл
if [ -f .env ]; then
    # Обновляем существующие значения
    sed -i.bak "s/^USER_ID=.*/USER_ID=$USER_ID/" .env
    sed -i.bak "s/^GROUP_ID=.*/GROUP_ID=$GROUP_ID/" .env
    # Добавляем PROJECT_PREFIX если его нет
    if ! grep -q "^PROJECT_PREFIX=" .env; then
        echo "" >> .env
        echo "# Префикс для имен контейнеров и сетей" >> .env
        echo "PROJECT_PREFIX=project" >> .env
    fi
    rm -f .env.bak
else
    # Создаем новый .env файл
    cat > .env << EOF
# User ID и Group ID для синхронизации с хостом
USER_ID=$USER_ID
GROUP_ID=$GROUP_ID

# Префикс для имен контейнеров и сетей
PROJECT_PREFIX=project

# MySQL настройки
MYSQL_ROOT_PASSWORD=rootpassword
MYSQL_DATABASE=db
MYSQL_USER=user
MYSQL_PASSWORD=password
EOF
fi

echo "✓ .env файл обновлен"
echo ""
echo "Теперь можно запустить: docker-compose up -d"


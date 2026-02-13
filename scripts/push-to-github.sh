#!/bin/bash
# Пуш в GitHub (alisher030/nutrient) с помощью токена.
# Как получить токен: GitHub → Settings → Developer settings → Personal access tokens → Generate new token (scope: repo).
# Запуск: GH_TOKEN=ваш_токен ./scripts/push-to-github.sh
# Или: export GH_TOKEN=ваш_токен && ./scripts/push-to-github.sh

set -e
cd "$(dirname "$0")/.."

if [ -z "$GH_TOKEN" ]; then
    echo "Укажите токен: GH_TOKEN=ваш_токен $0"
    exit 1
fi

git remote set-url origin "https://alisher030:${GH_TOKEN}@github.com/alisher030/nutrient.git"
git push -u origin main
git remote set-url origin "https://github.com/alisher030/nutrient.git"
echo "Готово: код отправлен в https://github.com/alisher030/nutrient"

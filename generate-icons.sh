#!/bin/bash

# Скрипт для генерации временных PWA иконок
# После создания дизайна замените их на настоящие

cd /var/www/nutrient.10k.kz/public/icons/

# Цвета бренда
BG_COLOR="#4F46E5"  # Primary color
TEXT_COLOR="white"

echo "🎨 Генерация PWA иконок..."

# Проверка наличия ImageMagick
if ! command -v convert &> /dev/null; then
    echo "❌ ImageMagick не установлен. Установите: sudo apt-get install imagemagick"
    exit 1
fi

# Генерация иконок всех размеров
for size in 72 96 128 144 152 192 384 512; do
    echo "   Создание icon-${size}x${size}.png..."
    
    # Создаем градиентный фон с буквой J
    convert -size ${size}x${size} \
        gradient:"#4F46E5-#60A5FA" \
        -gravity center \
        -pointsize $((size/2)) \
        -font Arial-Bold \
        -fill white \
        -annotate +0+0 "J" \
        -quality 100 \
        icon-${size}x${size}.png
done

echo "✅ Иконки успешно созданы в /public/icons/"
echo "💡 Замените их на дизайнерские иконки когда будут готовы"

# Создаем также favicon
if [ ! -f "../favicon.ico" ]; then
    convert icon-192x192.png -resize 32x32 ../favicon.ico
    echo "✅ Favicon создан"
fi

ls -lh

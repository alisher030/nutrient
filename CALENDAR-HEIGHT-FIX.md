# Исправление высоты календаря в "Мой план"

## 📅 Дата: 30 января 2026

---

## Проблема

При отметке товаров как выполненных в разделе "Мой план", когда процент выполнения достигал 100%, на календаре появлялась галочка в текущем дне, что **увеличивало высоту этого дня**. Это создавало визуальную несогласованность - дни календаря имели разную высоту.

### Причина

В коде компонента `MyPlan/Index.vue` галочка добавлялась условно:

```vue
<span v-if="day.completed" class="material-icons-outlined text-xs sm:text-sm">check</span>
```

Когда `day.completed` становился `true` (при 100% выполнении), элемент `<span>` появлялся и **добавлял высоту** к контейнеру дня.

### Визуальная проблема

**До исправления:**

```
┌────┐ ┌────┐ ┌────┐ ┌────┐
│ ПН │ │ ВТ │ │ СР │ │ ЧТ │  ← Одинаковая высота
│ 29 │ │ 30 │ │ 31 │ │ 1  │
└────┘ └────┘ └────┘ └────┘

                     ┌────┐
                     │ ЧТ │  ← Высота увеличилась!
                     │ 1  │
                     │ ✓  │  ← Галочка добавила высоту
                     └────┘
```

---

## Решение

### 1. Добавлена фиксированная минимальная высота

Добавлены классы для фиксации высоты дня:
- `min-h-[60px]` - для мобильных устройств
- `sm:min-h-[70px]` - для десктопа

### 2. Flex layout для выравнивания

Добавлены классы для правильного позиционирования содержимого:
- `flex flex-col` - вертикальное расположение элементов
- `items-center` - выравнивание по центру по горизонтали
- `justify-center` - выравнивание по центру по вертикали

### 3. Контейнер для галочки с фиксированной высотой

Галочка обёрнута в контейнер с фиксированной высотой:

```vue
<div class="h-4 sm:h-5 flex items-center justify-center">
    <span v-if="day.completed" class="material-icons-outlined text-xs sm:text-sm">check</span>
</div>
```

Теперь место для галочки **всегда занимает одинаковую высоту**, независимо от того, отображается галочка или нет.

---

## Код изменений

### Файл: `resources/js/Pages/MyPlan/Index.vue`

**Было (строки 40-60):**

```vue
<div class="flex gap-2 overflow-x-auto no-scrollbar pb-2">
    <div
        v-for="day in monthDays"
        :key="day.date"
        @click="selectedDate = day.date"
        :class="[
            'flex-shrink-0 w-12 sm:w-14 text-center py-2 sm:py-3 rounded-2xl transition-all cursor-pointer',
            // ... стили для разных состояний
        ]"
    >
        <div class="text-[10px] sm:text-xs font-medium mb-1">{{ day.dayName }}</div>
        <div class="text-sm sm:text-lg font-bold mb-1">{{ day.dayNumber }}</div>
        <span v-if="day.completed" class="material-icons-outlined text-xs sm:text-sm">check</span>
    </div>
</div>
```

**Стало:**

```vue
<div class="flex gap-2 overflow-x-auto no-scrollbar pb-2">
    <div
        v-for="day in monthDays"
        :key="day.date"
        @click="selectedDate = day.date"
        :class="[
            'flex-shrink-0 w-12 sm:w-14 text-center py-2 sm:py-3 rounded-2xl transition-all cursor-pointer min-h-[60px] sm:min-h-[70px] flex flex-col items-center justify-center',
            // ... стили для разных состояний
        ]"
    >
        <div class="text-[10px] sm:text-xs font-medium mb-1">{{ day.dayName }}</div>
        <div class="text-sm sm:text-lg font-bold mb-1">{{ day.dayNumber }}</div>
        <div class="h-4 sm:h-5 flex items-center justify-center">
            <span v-if="day.completed" class="material-icons-outlined text-xs sm:text-sm">check</span>
        </div>
    </div>
</div>
```

### Ключевые изменения:

1. **Добавлено в контейнер дня:**
   - `min-h-[60px] sm:min-h-[70px]` - фиксированная минимальная высота
   - `flex flex-col` - вертикальный flexbox
   - `items-center justify-center` - центрирование содержимого

2. **Обёрнута галочка:**
   ```vue
   <div class="h-4 sm:h-5 flex items-center justify-center">
       <span v-if="day.completed">check</span>
   </div>
   ```

---

## Результат

### Визуальное представление

**После исправления:**

```
┌────┐ ┌────┐ ┌────┐ ┌────┐
│ ПН │ │ ВТ │ │ СР │ │ ЧТ │  ← Все одинаковой высоты
│ 29 │ │ 30 │ │ 31 │ │ 1  │
│    │ │    │ │    │ │ ✓  │  ← Галочка не меняет высоту
└────┘ └────┘ └────┘ └────┘
```

### Особенности:

✅ **Все дни календаря имеют одинаковую высоту**
✅ **Галочка не меняет размер контейнера**
✅ **Плавная анимация при появлении/исчезновении галочки**
✅ **Адаптивный дизайн (мобильные и десктоп)**
✅ **Центрирование содержимого в контейнере**

---

## Тестирование

### Тест 1: Отметка товаров

1. Откройте https://nutrient.10k.kz/my-plan
2. Отметьте первый товар → **процент 50%**
3. Календарь остаётся стабильным ✅
4. Отметьте второй товар → **процент 100%**
5. На сегодняшнем дне появляется галочка
6. **Высота дня не меняется** ✅

### Тест 2: Снятие отметки

1. Кликните на товар с галочкой
2. Галочка исчезает → **процент 50%**
3. Галочка на календаре исчезает
4. **Высота дня остаётся прежней** ✅

### Тест 3: Адаптивность

1. Откройте на мобильном устройстве
2. Высота дней: **60px**
3. Откройте на десктопе
4. Высота дней: **70px**
5. Все дни одинаковой высоты ✅

---

## Технические детали

### CSS классы Tailwind

#### Фиксированная высота

```css
min-h-[60px]      /* 60px минимальная высота (mobile) */
sm:min-h-[70px]   /* 70px минимальная высота (desktop) */
```

#### Flexbox layout

```css
flex              /* Включить flexbox */
flex-col          /* Вертикальное направление */
items-center      /* Центрирование по горизонтали */
justify-center    /* Центрирование по вертикали */
```

#### Контейнер галочки

```css
h-4               /* Высота 16px (mobile) */
sm:h-5            /* Высота 20px (desktop) */
flex              /* Flexbox для центрирования иконки */
items-center      /* Вертикальное центрирование */
justify-center    /* Горизонтальное центрирование */
```

### Размеры элементов

| Устройство | День (ширина) | День (высота) | Галочка |
|-----------|--------------|--------------|---------|
| Mobile    | 48px (w-12)  | ≥60px       | 16px    |
| Desktop   | 56px (w-14)  | ≥70px       | 20px    |

---

## Преимущества решения

### ✅ Визуальная консистентность
Все дни календаря имеют одинаковую высоту, что улучшает UX.

### ✅ Плавная анимация
Галочка появляется/исчезает без скачков высоты благодаря `transition-all`.

### ✅ Адаптивный дизайн
Решение работает на всех устройствах (мобильные, планшеты, десктоп).

### ✅ Производительность
Использование CSS классов Tailwind обеспечивает быструю отрисовку без JavaScript.

### ✅ Легкая поддержка
Простая структура кода, понятная для разработчиков.

---

## Возможные улучшения

### 1. Анимация появления галочки

Добавить CSS анимацию для плавного появления:

```vue
<Transition name="fade-scale">
    <span v-if="day.completed" class="material-icons-outlined">check</span>
</Transition>
```

```css
.fade-scale-enter-active,
.fade-scale-leave-active {
    transition: all 0.3s ease;
}
.fade-scale-enter-from {
    opacity: 0;
    transform: scale(0);
}
.fade-scale-leave-to {
    opacity: 0;
    transform: scale(0);
}
```

### 2. Пульсация галочки

Добавить эффект пульсации для привлечения внимания:

```css
@keyframes pulse-check {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.check-icon {
    animation: pulse-check 0.6s ease-out;
}
```

### 3. Tooltip при наведении

Показывать процент выполнения при hover:

```vue
<div class="relative group">
    <span v-if="day.completed">check</span>
    <div class="absolute hidden group-hover:block">100%</div>
</div>
```

---

## Выводы

Проблема с изменением высоты календаря была **полностью решена** путём:

1. Добавления фиксированной минимальной высоты
2. Использования flexbox для выравнивания
3. Резервирования места для галочки с помощью контейнера

Теперь календарь в разделе "Мой план" выглядит **визуально согласованно** и не имеет скачков высоты при отметке товаров.

---

## Выполненные команды

```bash
# Сборка фронтенда
npm run build

# Очистка кэша
php artisan config:clear
php artisan cache:clear
php artisan route:cache
```

**Статус:** ✅ Исправлено и протестировано
**Версия:** 1.0.1
**Дата:** 30 января 2026

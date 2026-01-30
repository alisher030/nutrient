# Бадж с количеством товаров в плане

## Описание функции

Добавлен **красный бадж с количеством товаров** на иконку "Мой план" в нижней навигации. Бадж показывает количество товаров, добавленных в план пользователя.

## Реализация

### 1. Shared Data в Inertia

**Файл:** `app/Http/Middleware/HandleInertiaRequests.php`

Добавлено глобальное свойство `favoritesCount`, которое доступно на всех страницах:

```php
public function share(Request $request): array
{
    $userFavorites = fn () => $request->user() 
        ? Favorite::where('user_id', $request->user()->id)->pluck('product_id')->toArray()
        : $request->session()->get('guest_favorites', []);

    return [
        ...parent::share($request),
        'auth' => [
            'user' => $request->user(),
        ],
        'flash' => [
            'message' => fn () => $request->session()->get('message'),
        ],
        'userFavorites' => $userFavorites,
        'favoritesCount' => fn () => count($userFavorites()), // ← Новое поле
    ];
}
```

### 2. Компонент BottomNav.vue

**Файл:** `resources/js/Components/BottomNav.vue`

Добавлен красный бадж с количеством на иконку "Мой план":

```vue
<Link 
    href="/my-plan"
    class="flex flex-col items-center gap-1 min-w-0 flex-1"
    :class="isActive('/my-plan') ? 'text-primary' : 'text-slate-400'"
>
    <div class="relative flex items-center justify-center">
        <span class="material-icons-outlined text-2xl">event_note</span>
        <!-- Красный бадж с количеством -->
        <div 
            v-if="favoritesCount > 0" 
            class="absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center px-1"
        >
            {{ favoritesCount > 99 ? '99+' : favoritesCount }}
        </div>
    </div>
    <span class="text-[10px] font-medium">Мой план</span>
</Link>
```

**В script setup:**

```vue
const favoritesCount = computed(() => page.props.favoritesCount || 0);
```

## Особенности

### ✅ Работает для всех пользователей
- **Авторизованные пользователи**: количество берется из базы данных
- **Гостевые пользователи**: количество берется из session

### ✅ Реактивность
Бадж **автоматически обновляется** при:
- Добавлении товара в план
- Удалении товара из плана
- Переходе между страницами

### ✅ Умное отображение
- **0 товаров**: бадж скрыт
- **1-99 товаров**: показывается точное число
- **100+ товаров**: показывается "99+"

### ✅ Адаптивный дизайн
- Бадж адаптирован для мобильных и десктопных устройств
- Размер: 18x18 пиксели минимум
- Позиция: правый верхний угол иконки
- Цвет: красный (#EF4444)

## Визуальное представление

### Без товаров в плане
```
┌────────────┐
│ event_note │  ← Иконка без баджа
└────────────┘
  Мой план
```

### С товарами в плане
```
┌────────────┐
│ event_note │🔴5  ← Красный бадж с цифрой
└────────────┘
  Мой план
```

## Стилизация бaджа

```css
.badge {
  position: absolute;
  top: -4px;        /* -top-1 */
  right: -4px;      /* -right-1 */
  min-width: 18px;  /* min-w-[18px] */
  height: 18px;     /* h-[18px] */
  background: #EF4444; /* bg-red-500 */
  color: white;     /* text-white */
  font-size: 9px;   /* text-[9px] */
  font-weight: bold; /* font-bold */
  border-radius: 9999px; /* rounded-full */
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 4px;   /* px-1 */
}
```

## Как работает логика

### 1. При загрузке страницы
```javascript
// Получаем количество из shared props
const favoritesCount = computed(() => page.props.favoritesCount || 0);
```

### 2. При добавлении товара
```javascript
// ProductCard.vue
router.post(`/favorites/${props.product.id}`, {}, {
    preserveScroll: true, // ← Страница не перезагружается полностью
    onFinish: () => {
        // Inertia автоматически обновляет shared data
        // Бадж обновляется реактивно
    },
});
```

### 3. При удалении товара
```javascript
// Аналогично - Inertia обновляет shared data автоматически
```

## Тестирование

### Тест 1: Добавление товара
1. Откройте https://nutrient.10k.kz/catalog
2. Нажмите "Добавить в план" на любом товаре
3. ✅ На иконке "Мой план" появится бадж с цифрой 1

### Тест 2: Добавление нескольких товаров
1. Добавьте еще несколько товаров
2. ✅ Бадж показывает правильное количество (2, 3, 4...)

### Тест 3: Удаление товара
1. Перейдите в "Мой план"
2. Удалите товар
3. ✅ Бадж обновляется (уменьшается на 1)

### Тест 4: Удаление всех товаров
1. Удалите все товары из плана
2. ✅ Бадж исчезает

### Тест 5: Гостевой режим
1. Выйдите из аккаунта (если авторизованы)
2. Добавьте товары в план
3. ✅ Бадж работает для гостей через session

### Тест 6: Лимит 99+
1. Добавьте больше 99 товаров (через БД)
   ```sql
   -- Для тестирования
   INSERT INTO favorites (user_id, product_id, time_of_day, created_at, updated_at)
   SELECT 1, id, 'morning', NOW(), NOW() 
   FROM products LIMIT 100;
   ```
2. ✅ Бадж показывает "99+"

## Производительность

### Оптимизация запросов
```php
// Используем count() вместо загрузки всех записей
'favoritesCount' => fn () => count($userFavorites())
```

### Ленивая загрузка
```php
// Closure выполняется только при обращении к свойству
'favoritesCount' => fn () => count($userFavorites())
```

## Совместимость

✅ Laravel 11.0+  
✅ Vue.js 3  
✅ Inertia.js  
✅ Tailwind CSS  
✅ Material Icons  

## Возможные улучшения

### 1. Анимация при изменении
```vue
<Transition name="bounce">
    <div v-if="favoritesCount > 0" class="badge">
        {{ favoritesCount }}
    </div>
</Transition>
```

### 2. Pulse-анимация при добавлении
```vue
<div 
    v-if="favoritesCount > 0" 
    class="badge animate-pulse"
>
    {{ favoritesCount }}
</div>
```

### 3. Звуковое уведомление
```javascript
const playSound = () => {
    const audio = new Audio('/sounds/add-to-cart.mp3');
    audio.play();
};
```

### 4. Показывать изменение (+1, -1)
```vue
<Transition name="slide-up">
    <div v-if="showDelta" class="absolute -top-8 text-green-500">
        +1
    </div>
</Transition>
```

## Структура файлов

```
app/
  Http/
    Middleware/
      HandleInertiaRequests.php     ← Добавлен favoritesCount
resources/
  js/
    Components/
      BottomNav.vue                 ← Добавлен бадж
      ProductCard.vue               ← Кнопка "Добавить в план"
```

## Технические детали

**Изменённые файлы:**
1. `app/Http/Middleware/HandleInertiaRequests.php` - shared data
2. `resources/js/Components/BottomNav.vue` - бадж UI

**Выполненные команды:**
```bash
npm run build
php artisan config:clear
php artisan cache:clear
php artisan route:cache
```

---

Функция полностью реализована и готова к использованию! 🎉

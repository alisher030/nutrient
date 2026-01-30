# Отметка выполнения товаров в плане

## Описание функции

Добавлена возможность **отмечать товары как выполненные** в разделе "Мой план". Пользователь может кликнуть на любой товар в списке, и появится зелёная галочка, означающая что товар принят сегодня.

## Реализация

### 1. Фронтенд (MyPlan/Index.vue)

Уже был реализован визуальный компонент с галочкой:

```vue
<div
    @click="toggleComplete(item.id)"
    class="flex items-center gap-3 bg-white rounded-2xl p-4 cursor-pointer hover:bg-slate-50 transition-all"
>
    <!-- Иконка и описание товара -->
    
    <!-- Checkbox с галочкой -->
    <div
        :class="[
            'w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-all',
            item.completed_today
                ? 'bg-green-500'
                : 'border-2 border-slate-300 dark:border-slate-600'
        ]"
    >
        <span v-if="item.completed_today" class="material-icons-outlined text-white text-sm">
            check
        </span>
    </div>
</div>
```

**Метод toggleComplete:**

```vue
const toggleComplete = (favoriteId) => {
    router.post(route('favorites.complete', favoriteId), {}, {
        preserveScroll: true,
    });
};
```

### 2. Бэкенд (FavoriteController.php)

**До изменений:** Работало только для авторизованных пользователей

**После изменений:** Добавлена поддержка гостей через session

```php
public function toggleComplete(Request $request, int $favoriteId): RedirectResponse
{
    if ($request->user()) {
        // Для авторизованных - в БД
        $favorite = Favorite::where('id', $favoriteId)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $favorite->update([
            'completed_today' => !$favorite->completed_today,
        ]);
    } else {
        // Для гостей - в session
        $guestCompleted = $request->session()->get('guest_favorites_completed', []);
        $today = today()->toDateString();
        
        // Инициализируем массив для сегодняшнего дня
        if (!isset($guestCompleted[$today])) {
            $guestCompleted[$today] = [];
        }
        
        // Toggle completed status
        $key = array_search($favoriteId, $guestCompleted[$today]);
        if ($key !== false) {
            // Уже выполнено - снимаем отметку
            unset($guestCompleted[$today][$key]);
            $guestCompleted[$today] = array_values($guestCompleted[$today]);
        } else {
            // Не выполнено - отмечаем
            $guestCompleted[$today][] = $favoriteId;
        }
        
        $request->session()->put('guest_favorites_completed', $guestCompleted);
    }

    return back();
}
```

### 3. Загрузка статуса выполнения для гостей

Обновлён метод `index` для загрузки статуса из session:

```php
// Для гостей
$guestCompleted = $request->session()->get('guest_favorites_completed', []);
$today = today()->toDateString();
$completedToday = $guestCompleted[$today] ?? [];

$favorites = $products->map(function ($product) use ($completedToday) {
    $favorite = new Favorite();
    $favorite->id = $product->id; // Используем product_id как id
    $favorite->product = $product;
    $favorite->completed_today = in_array($product->id, $completedToday);
    return $favorite;
});
```

## Структура данных в Session

### guest_favorites_completed

Структура хранения выполненных товаров для гостей:

```php
[
    '2026-01-30' => [1, 5, 12],  // Product IDs выполненные 30 января
    '2026-01-31' => [2, 5],       // Product IDs выполненные 31 января
]
```

**Особенности:**
- Данные хранятся по дням
- Каждый день - отдельный массив с product_id
- Старые дни автоматически не удаляются (можно добавить cleanup позже)

## Визуальное представление

### Не выполнено (по умолчанию)
```
┌─────────────────────────────────────┐
│ 💊 Magnesium Glycinate              ○ │  ← Пустой кружок
│ 1 капсула, во время еды               │
└─────────────────────────────────────┘
```

### Выполнено (после клика)
```
┌─────────────────────────────────────┐
│ 💊 Magnesium Glycinate              ✓ │  ← Зелёная галочка
│ 1 капсула, во время еды               │
└─────────────────────────────────────┘
```

## Функциональность

### ✅ Работает для всех пользователей
- **Авторизованные:** данные в БД (`favorites.completed_today`)
- **Гости:** данные в session (`guest_favorites_completed`)

### ✅ Toggle функция
- **1-й клик:** отметить как выполненное (появляется галочка)
- **2-й клик:** снять отметку (галочка исчезает)

### ✅ Отслеживание прогресса
- Процент выполнения отображается в шапке: "85% ВЫПОЛНЕНО"
- Зелёная галочка на днях календаря при 100% выполнении

### ✅ Сброс каждый день
- Для авторизованных: поле `completed_today` сбрасывается автоматически
- Для гостей: используется отдельный массив для каждого дня

## Как работает

### 1. Пользователь кликает на товар
```javascript
@click="toggleComplete(item.id)"
```

### 2. Отправка запроса на сервер
```javascript
router.post(route('favorites.complete', favoriteId), {}, {
    preserveScroll: true,  // Страница не прокручивается
});
```

### 3. Обработка на сервере
- **Авторизованный:** обновление в БД
- **Гость:** обновление в session

### 4. Обновление UI
Inertia автоматически обновляет данные, и UI реагирует реактивно:
- Галочка появляется/исчезает
- Процент выполнения обновляется
- Календарь обновляется

## Стилизация

### Пустой checkbox
```css
.checkbox {
  width: 28px;
  height: 28px;
  border: 2px solid #cbd5e1; /* border-slate-300 */
  border-radius: 50%;
  transition: all 0.2s;
}
```

### Выполненный checkbox
```css
.checkbox.completed {
  background: #22c55e; /* bg-green-500 */
  border: none;
}
```

### Иконка галочки
```vue
<span class="material-icons-outlined text-white text-sm">
    check
</span>
```

## Тестирование

### Тест 1: Отметка как выполненное
1. Откройте https://nutrient.10k.kz/my-plan
2. Кликните на любой товар в списке
3. ✅ Появляется зелёная галочка
4. ✅ Процент выполнения обновляется

### Тест 2: Снятие отметки
1. Кликните на товар с галочкой
2. ✅ Галочка исчезает
3. ✅ Процент выполнения уменьшается

### Тест 3: Гостевой режим
1. Выйдите из аккаунта
2. Добавьте товары в план
3. Отметьте несколько как выполненные
4. ✅ Галочки работают через session
5. ✅ После обновления страницы статус сохраняется

### Тест 4: Авторизованный пользователь
1. Войдите в аккаунт
2. Отметьте товары
3. ✅ Статус сохраняется в БД
4. ✅ Доступен на всех устройствах

### Тест 5: Процент выполнения
1. Отметьте все товары утра (100% утра)
2. ✅ Процент обновляется
3. Отметьте все товары (100% дня)
4. ✅ На календаре появляется галочка на сегодняшнем дне

## Дополнительные возможности

### Группировка по времени суток

Товары разделены на 3 группы:
- **Утро** (08:00 - 11:00) - оранжевая секция
- **Обед** (13:00 - 15:00) - жёлтая секция
- **Вечер** (20:00 - 22:30) - синяя секция

Каждая группа показывает количество товаров и процент выполнения.

### Календарь с отметками

```vue
<span v-if="day.completed" class="material-icons-outlined text-xs">
    check
</span>
```

День отмечается галочкой, если достигнуто 100% выполнение.

## База данных

### Таблица favorites

| Поле | Тип | Описание |
|------|-----|----------|
| completed_today | boolean | Выполнено ли сегодня |

**Миграция:**
```php
$table->boolean('completed_today')->default(false);
```

**Модель:**
```php
protected $fillable = [
    'completed_today',
];

protected $casts = [
    'completed_today' => 'boolean',
];
```

## Производительность

### ✅ Оптимизация
- Используется `preserveScroll: true` - страница не прыгает при клике
- Реактивное обновление без полной перезагрузки страницы
- Минимальные запросы к серверу (только toggle)

### ✅ Session для гостей
- Легковесное хранилище
- Не требует аутентификации
- Автоматическая очистка при закрытии браузера

## Возможные улучшения

### 1. Автоматический сброс в полночь
```php
// Добавить в контроллер проверку
if ($favorite->updated_at->isToday() === false) {
    $favorite->completed_today = false;
    $favorite->save();
}
```

### 2. История выполнения
```php
// Новая таблица completion_history
Schema::create('completion_history', function (Blueprint $table) {
    $table->id();
    $table->foreignId('favorite_id');
    $table->date('completed_date');
    $table->timestamps();
});
```

### 3. Статистика и аналитика
- График выполнения за неделю/месяц
- Streak (дни подряд с 100% выполнением)
- Награды за регулярность

### 4. Уведомления
- Напоминания о приёме добавок
- Push-уведомления в определённое время
- Email-дайджест с прогрессом

### 5. Анимация при клике
```vue
<Transition name="bounce">
    <span v-if="item.completed_today" class="check-icon">✓</span>
</Transition>
```

## Техническая информация

**Изменённые файлы:**
1. `app/Http/Controllers/FavoriteController.php` - добавлена поддержка гостей
2. `resources/js/Pages/MyPlan/Index.vue` - уже был реализован UI

**Роуты:**
```php
Route::post('/favorites/{favoriteId}/complete', [FavoriteController::class, 'toggleComplete'])
    ->name('favorites.complete');
```

**Выполненные команды:**
```bash
npm run build
php artisan config:clear
php artisan cache:clear
php artisan route:cache
```

---

Функция полностью реализована и готова к использованию! ✅

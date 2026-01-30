# Функция загрузки аватара профиля

## Описание

Пользователи могут загружать и изменять свою фотографию профиля (аватар) с автоматическим превью и сохранением на сервере.

## Возможности

- ✅ Загрузка изображения через клик на кнопку камеры
- ✅ Поддержка форматов: JPG, JPEG, PNG, GIF, WebP
- ✅ Ограничение размера файла: 5MB
- ✅ Автоматическое превью перед загрузкой
- ✅ Мгновенная загрузка после выбора файла
- ✅ Удаление старого аватара при загрузке нового
- ✅ Возможность изменить аватар из модального окна редактирования профиля
- ✅ Валидация типа и размера файла на frontend и backend

## Где доступна функция

### 1. На странице профиля
- Кнопка с иконкой камеры в правом нижнем углу аватара
- Клик → выбор файла → автоматическая загрузка

### 2. В модальном окне редактирования
- Кнопка "Выбрать фото" рядом с превью аватара
- Клик → выбор файла → автоматическая загрузка

## Технические детали

### Frontend (Vue)

**Компонент:** `resources/js/Pages/Profile/Show.vue`

**Основные функции:**

```javascript
// Открыть диалог выбора файла
const triggerAvatarUpload = () => {
    avatarInput.value?.click();
};

// Обработка выбранного файла
const handleAvatarChange = (event) => {
    const file = event.target.files[0];
    // Валидация типа и размера
    // Создание превью
    // Автоматическая загрузка
};

// Загрузка на сервер
const uploadAvatar = () => {
    const formData = new FormData();
    formData.append('avatar', avatarFile.value);
    
    router.post('/profile/avatar', formData, {
        forceFormData: true,
        // ...
    });
};
```

**Валидация на frontend:**
- Проверка типа файла (image/*)
- Проверка размера (максимум 5MB)
- Показ alert при ошибках

### Backend (Laravel)

**Контроллер:** `app/Http/Controllers/ProfileController.php`

**Метод:** `uploadAvatar(Request $request)`

**Валидация:**

```php
$validated = $request->validate([
    'avatar' => [
        'required', 
        'image', 
        'mimes:jpeg,jpg,png,gif,webp', 
        'max:5120' // 5MB
    ],
]);
```

**Логика:**

1. Удаление старого аватара (если существует)
2. Сохранение нового файла в `storage/app/public/avatars/`
3. Обновление поля `avatar` в таблице `users`
4. Путь сохраняется как `/storage/avatars/filename.ext`

**Маршрут:**

```php
Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])
    ->name('profile.avatar')
    ->middleware(['auth', CheckProfileCompletion::class]);
```

### Хранилище

**Директория:** `storage/app/public/avatars/`

**Публичный доступ:** `/storage/avatars/`

**Символическая ссылка:** `public/storage` → `storage/app/public`

Создается командой:
```bash
php artisan storage:link
```

## База данных

Поле `avatar` в таблице `users`:

```sql
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL;
```

Хранится относительный путь: `/storage/avatars/filename.ext`

## Использование

### Для пользователя

1. **На странице профиля:**
   - Наведите на аватар
   - Нажмите на синюю кнопку с камерой
   - Выберите изображение
   - Аватар обновится автоматически

2. **В модальном окне:**
   - Нажмите "Изменить анкету"
   - Нажмите "Выбрать фото"
   - Выберите изображение
   - Аватар обновится автоматически

### Для разработчика

**Получить аватар пользователя:**

```php
$user = Auth::user();
$avatarUrl = $user->avatar; // /storage/avatars/filename.ext

// Или полный URL
$fullUrl = asset($user->avatar);
```

**Проверить наличие аватара:**

```php
if ($user->avatar) {
    // У пользователя есть аватар
}
```

**В Vue компоненте:**

```vue
<img 
    v-if="user.avatar" 
    :src="user.avatar" 
    :alt="user.name" 
/>
```

## Валидация

### Frontend

```javascript
// Тип файла
if (!file.type.startsWith('image/')) {
    alert('Пожалуйста, выберите изображение');
    return;
}

// Размер файла
if (file.size > 5 * 1024 * 1024) {
    alert('Размер файла не должен превышать 5MB');
    return;
}
```

### Backend

```php
'avatar' => [
    'required',           // Обязательно
    'image',              // Должно быть изображением
    'mimes:jpeg,jpg,png,gif,webp', // Разрешенные форматы
    'max:5120'            // Максимум 5MB (в килобайтах)
],
```

## UI/UX элементы

### Кнопка камеры на аватаре

```html
<button class="
    absolute bottom-0 right-0 
    w-8 h-8 
    bg-blue-500 hover:bg-blue-600 
    rounded-full 
    flex items-center justify-center 
    border-2 border-white
    transition-colors shadow-lg
">
    <span class="material-icons-outlined text-white text-sm">
        photo_camera
    </span>
</button>
```

**Особенности:**
- Синий фон (отличается от зеленого verified badge)
- Иконка камеры
- Абсолютное позиционирование в правом нижнем углу
- Белая рамка для контраста
- Hover эффект
- Тень для выделения

### Превью в модальном окне

```html
<div class="flex items-center gap-4">
    <!-- Круглый аватар 80x80px -->
    <div class="w-20 h-20 ... rounded-full">
        <img :src="avatarPreview || user.avatar" />
    </div>
    
    <!-- Кнопка выбора -->
    <button class="bg-blue-500 ...">
        Выбрать фото
    </button>
</div>
```

**Особенности:**
- Горизонтальная компоновка
- Превью 80x80px
- Синяя кнопка для выбора файла
- Подсказка о форматах и размере

## Обработка ошибок

### Frontend

```javascript
onError: (errors) => {
    console.error('Ошибка загрузки аватара:', errors);
    alert('Ошибка при загрузке аватара. Попробуйте еще раз.');
    avatarPreview.value = null; // Сброс превью
}
```

### Backend

При ошибках валидации Laravel автоматически возвращает:
- HTTP 422 (Unprocessable Entity)
- JSON с описанием ошибок

**Возможные ошибки:**

| Ошибка | Причина | Решение |
|--------|---------|---------|
| The avatar must be an image | Файл не является изображением | Выберите JPG, PNG или GIF |
| The avatar must not be greater than 5120 kilobytes | Файл слишком большой | Уменьшите размер или качество |
| The avatar field is required | Файл не передан | Выберите файл заново |

## Безопасность

### Защита от атак

1. **Валидация типа MIME**
   - Backend проверяет реальный MIME-тип файла
   - Не полагается только на расширение

2. **Ограничение размера**
   - Максимум 5MB на уровне валидации
   - Защита от DoS через большие файлы

3. **Аутентификация**
   - Только авторизованные пользователи
   - Middleware `auth` на маршруте

4. **Изоляция файлов**
   - Файлы хранятся в `storage/app/public`
   - Доступ только через символическую ссылку
   - Нет прямого доступа к PHP-файлам

5. **Уникальные имена**
   - Laravel автоматически генерирует уникальные имена
   - Защита от перезаписи файлов

## Оптимизация

### Рекомендации для продакшн

1. **Сжатие изображений**
   - Использовать пакет `intervention/image`
   - Изменять размер до 400x400px
   - Сжимать качество до 80-90%

2. **CDN**
   - Перенести хранение на S3/Cloudflare
   - Использовать CDN для быстрой загрузки

3. **Кеширование**
   - Добавить версионирование URL аватаров
   - Использовать Cache-Control заголовки

4. **Lazy Loading**
   - Добавить `loading="lazy"` для аватаров
   - Использовать placeholder

### Пример оптимизации

```php
use Intervention\Image\Facades\Image;

public function uploadAvatar(Request $request): RedirectResponse
{
    // ... валидация ...
    
    // Обработка изображения
    $image = Image::make($request->file('avatar'))
        ->fit(400, 400) // Обрезать до квадрата 400x400
        ->encode('jpg', 85); // Сжать с качеством 85%
    
    // Сохранить
    $filename = uniqid() . '.jpg';
    $path = 'avatars/' . $filename;
    Storage::disk('public')->put($path, $image);
    
    // ...
}
```

## Тестирование

### Ручное тестирование

1. **Загрузка нового аватара:**
   - ✅ Выбрать изображение → успешно загружается
   - ✅ Превью отображается корректно
   - ✅ Аватар сохраняется в базе данных

2. **Валидация:**
   - ✅ Попытка загрузить PDF → ошибка
   - ✅ Файл больше 5MB → ошибка
   - ✅ Некорректный формат → ошибка

3. **Замена аватара:**
   - ✅ Старый файл удаляется
   - ✅ Новый файл загружается
   - ✅ URL обновляется

### Unit тесты

```php
// tests/Feature/ProfileTest.php

public function test_user_can_upload_avatar()
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg')
        ]);
    
    $response->assertRedirect();
    $this->assertNotNull($user->fresh()->avatar);
}

public function test_avatar_validation_rejects_large_files()
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->create('avatar.jpg', 6000) // 6MB
        ]);
    
    $response->assertSessionHasErrors('avatar');
}
```

## Будущие улучшения

- [ ] Обрезка и изменение размера изображений на сервере
- [ ] Поддержка drag-and-drop для загрузки
- [ ] Встроенный редактор изображений (crop, rotate, filters)
- [ ] Поддержка аватаров из внешних источников (Gravatar, социальные сети)
- [ ] История аватаров (возможность вернуться к предыдущему)
- [ ] Анимированные GIF аватары
- [ ] Загрузка через вставку из буфера обмена
- [ ] WebP оптимизация для лучшего сжатия
- [ ] Модерация аватаров администратором

## Поддержка

При проблемах проверьте:

1. ✅ Символическая ссылка создана (`php artisan storage:link`)
2. ✅ Права доступа на `storage/app/public` (775)
3. ✅ Директория `avatars` существует
4. ✅ В `.env` правильно указан `APP_URL`
5. ✅ Размер файла не превышает лимит в php.ini

## Связанные файлы

- `resources/js/Pages/Profile/Show.vue` - Vue компонент профиля
- `app/Http/Controllers/ProfileController.php` - Контроллер профиля
- `routes/web.php` - Маршрут `/profile/avatar`
- `config/filesystems.php` - Настройки хранилища
- `storage/app/public/avatars/` - Директория аватаров
- `public/storage/` - Символическая ссылка

---

✅ **Функция загрузки аватара готова к использованию!**

Пользователи могут загружать свои фотографии профиля одним кликом.

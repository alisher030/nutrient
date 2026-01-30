<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Joozlet Marketplace') }}</title>

        <!-- PWA Meta Tags -->
        <meta name="application-name" content="Joozlet">
        <meta name="description" content="Научно-обоснованные добавки и персональные протоколы для здоровья">
        <meta name="theme-color" content="#4F46E5">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="Joozlet">
        
        <!-- PWA Manifest -->
        <link rel="manifest" href="/manifest.json">
        
        <!-- Favicon & Icons -->
        <link rel="icon" type="image/x-icon" href="/favicon.ico">
        <link rel="apple-touch-icon" sizes="180x180" href="/icons/icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/icons/icon-192x192.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/icons/icon-192x192.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700" rel="stylesheet" />

        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons&family=Material+Icons+Outlined" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
        
        <!-- PWA Service Worker Registration -->
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then(registration => {
                            console.log('✅ Service Worker registered:', registration);
                            
                            // Проверка обновлений каждые 60 секунд
                            setInterval(() => {
                                registration.update();
                            }, 60000);
                        })
                        .catch(error => {
                            console.error('❌ Service Worker registration failed:', error);
                        });
                });
            }

            // Показываем кнопку установки PWA
            let deferredPrompt;
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                console.log('💡 PWA installation available');
                
                // Можно показать кастомную кнопку установки
                window.showInstallPromotion = () => {
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        deferredPrompt.userChoice.then((choiceResult) => {
                            if (choiceResult.outcome === 'accepted') {
                                console.log('✅ User accepted PWA installation');
                            } else {
                                console.log('❌ User dismissed PWA installation');
                            }
                            deferredPrompt = null;
                        });
                    }
                };
            });

            // Отслеживание установки PWA
            window.addEventListener('appinstalled', () => {
                console.log('🎉 PWA successfully installed!');
            });
        </script>
    </head>
    <body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen pb-24">
        @inertia
    </body>
</html>

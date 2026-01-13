<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Accessibility controls available on auth pages -->
        <div class="hidden sm:flex accessibility-toggle fixed top-4 right-4 z-30 gap-2" aria-label="Ustawienia dostępności">
            <button type="button" data-font-smaller class="px-2 py-1 text-sm rounded-md border border-gray-300 bg-white hover:bg-gray-100" aria-label="Zmniejsz czcionkę">A-</button>
            <button type="button" data-font-reset class="px-2 py-1 text-sm rounded-md border border-gray-300 bg-white hover:bg-gray-100" aria-label="Domyślna czcionka">A</button>
            <button type="button" data-font-bigger class="px-2 py-1 text-sm rounded-md border border-gray-300 bg-white hover:bg-gray-100" aria-label="Zwiększ czcionkę">A+</button>
            <button type="button" data-contrast-toggle class="px-2 py-1 text-sm rounded-md border border-gray-300 bg-white hover:bg-gray-100" aria-pressed="false" aria-label="Tryb wysoki kontrast">HC</button>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
            <div>
                <a href="/">
                    <x-application-logo class="fill-current text-gray-500" style="height: 100px; width: auto;" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>

        <script>
        (() => {
            const fontKey = 'ui-font-scale';
            const contrastKey = 'ui-contrast';
            const root = document.documentElement;
            const body = document.body;
            const scales = ['90', '100', '110', '125'];

            const applyPrefs = () => {
                const storedScale = localStorage.getItem(fontKey) || '100';
                const scale = scales.includes(storedScale) ? storedScale : '100';
                root.classList.remove('font-scale-90', 'font-scale-100', 'font-scale-110', 'font-scale-125');
                root.classList.add(`font-scale-${scale}`);

                const contrastOn = localStorage.getItem(contrastKey) === 'on';
                body.classList.toggle('high-contrast', contrastOn);
                document.querySelectorAll('[data-contrast-toggle]').forEach(btn => {
                    btn.setAttribute('aria-pressed', contrastOn ? 'true' : 'false');
                });
            };

            const bumpFont = (direction) => {
                const current = localStorage.getItem(fontKey) || '100';
                const idx = scales.indexOf(current);
                if (direction === 'up' && idx < scales.length - 1) {
                    localStorage.setItem(fontKey, scales[idx + 1]);
                } else if (direction === 'down' && idx > 0) {
                    localStorage.setItem(fontKey, scales[idx - 1]);
                }
                applyPrefs();
            };

            document.addEventListener('DOMContentLoaded', () => {
                applyPrefs();
                document.querySelectorAll('[data-font-smaller]').forEach(btn => {
                    btn.addEventListener('click', () => bumpFont('down'));
                });
                document.querySelectorAll('[data-font-reset]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        localStorage.setItem(fontKey, '100');
                        applyPrefs();
                    });
                });
                document.querySelectorAll('[data-font-bigger]').forEach(btn => {
                    btn.addEventListener('click', () => bumpFont('up'));
                });
                document.querySelectorAll('[data-contrast-toggle]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const newVal = localStorage.getItem(contrastKey) === 'on' ? 'off' : 'on';
                        localStorage.setItem(contrastKey, newVal);
                        applyPrefs();
                    });
                });
            });
        })();
        </script>
    </body>
</html>

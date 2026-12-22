<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS Panel')</title>
    @if(setting('site_favicon'))
        <link rel="icon" href="{{ resolve_block_asset(setting('site_favicon')) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <!-- Initialize dark mode before page renders to prevent flash -->
    <script>
        (function() {
            function applyTheme() {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
            applyTheme();
        })();
    </script>
</head>
<body class="login-body text-[#111827] dark:text-[#FCFCFC] transition-colors duration-200 antialiased min-h-screen flex items-center justify-center p-4">
    <!-- Theme Toggle -->
    <div class="fixed top-8 right-8">
        <button
            id="themeToggleBtn"
            type="button"
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white dark:bg-[#272B30] text-[#6F767E] dark:text-[#FCFCFC] shadow-lg hover:bg-gray-50 dark:hover:bg-[#3a3f47] transition-all focus:outline-none border border-gray-200 dark:border-white/5"
            aria-label="Toggle dark mode">
            <span id="themeToggleIcon" class="material-symbols-outlined text-[24px]">dark_mode</span>
        </button>
    </div>

    <div class="w-full max-w-[440px]">
        <!-- Header Logo -->
        <div class="flex flex-col items-center mb-10 text-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white dark:bg-[#272B30] text-[#2563EB] dark:text-white mb-6 shadow-xl border border-gray-200 dark:border-white/5">
                <span class="material-symbols-outlined text-3xl">@yield('auth_icon', 'grid_view')</span>
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-[#111827] dark:text-white mb-2">@yield('auth_heading')</h1>
            <p class="text-[#6F767E] font-medium">@yield('auth_subheading')</p>
        </div>

        <!-- Card -->
        <div class="bg-white dark:bg-[#1A1A1A] rounded-3xl p-8 md:p-10 border border-gray-200 dark:border-[#272B30] shadow-2xl">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 text-green-600 dark:text-green-400 rounded-xl flex items-center gap-3">
                    <span class="material-symbols-outlined text-xl">check_circle</span>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-red-600 dark:text-red-400 rounded-xl flex items-center gap-3">
                    <span class="material-symbols-outlined text-xl">error</span>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-red-600 dark:text-red-400 rounded-xl">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-xl">error</span>
                        <span class="text-sm font-bold">There were errors with your submission</span>
                    </div>
                    <ul class="list-disc list-inside text-sm space-y-1 ml-8">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        @yield('footer')

        <!-- Copyright -->
        <p class="mt-4 text-center text-xs text-[#6F767E]/60">
            &copy; {{ date('Y') }} CMS Panel. All rights reserved.
        </p>
    </div>

    <script>
        (function() {
            // Password Visibility Toggles
            document.querySelectorAll('[data-password-toggle]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const targetId = btn.getAttribute('data-password-toggle');
                    const input = targetId ? document.getElementById(targetId) : null;
                    const icon = btn.querySelector('.material-symbols-outlined');
                    if (!input || !icon) return;

                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.textContent = isPassword ? 'visibility_off' : 'visibility';
                });
            });

            // Theme Toggle
            const themeBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeToggleIcon');

            function syncThemeIcon() {
                const isDark = document.documentElement.classList.contains('dark');
                if (themeIcon) {
                    themeIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
                }
            }

            syncThemeIcon();

            if (themeBtn) {
                themeBtn.addEventListener('click', function() {
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    syncThemeIcon();
                });
            }
        })();
    </script>
</body>
</html>

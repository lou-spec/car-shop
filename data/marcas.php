<?php
declare(strict_types=1);

require_once __DIR__ . '/cars.php';
$base = carshop_base_path();
$brands = carshop_brands();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marcas | CarShop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                const key = 'carshop-theme';
                const saved = localStorage.getItem(key);
                const theme = (saved === 'light' || saved === 'dark')
                    ? saved
                    : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.classList.toggle('dark', theme === 'dark');
                document.documentElement.dataset.theme = theme;
            } catch (e) { }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f8982a',
                            600: '#ea7f12',
                            700: '#c9600a',
                            800: '#9f4b0c',
                            900: '#7f3f0e'
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui']
                    },
                    boxShadow: {
                        soft: '0 10px 30px rgba(0,0,0,0.10)'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($base . '/index.css', ENT_QUOTES, 'UTF-8'); ?>">
    <script src="<?php echo htmlspecialchars($base . '/theme.js', ENT_QUOTES, 'UTF-8'); ?>" defer></script>
</head>
<body class="bg-white text-slate-900 antialiased">
    <?php include __DIR__ . '/../site/navbar.php'; ?>

    <main>
        <section class="relative overflow-hidden bg-slate-950">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-brand-500 blur-3xl"></div>
                <div class="absolute -right-24 -bottom-24 h-72 w-72 rounded-full bg-white blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-6 py-16 md:py-20">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold text-white/70">
                        <a class="hover:text-white" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
                        <span class="px-2">/</span>
                        <span class="text-white">Marcas</span>
                    </p>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">Escolhe uma marca</h1>
                    <p class="mt-4 text-lg leading-relaxed text-white/85">Clica numa marca para veres todos os carros disponíveis.</p>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($brands as $brand): ?>
                        <a href="<?php echo htmlspecialchars($base . '/data/carros.php?marca=' . urlencode($brand['slug']), ENT_QUOTES, 'UTF-8'); ?>" class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-soft dark:border-slate-800 dark:bg-slate-950">
                            <div class="absolute inset-0">
                                <div class="absolute inset-0 bg-cover bg-center opacity-90 transition duration-300 group-hover:scale-105" style="background-image:url('<?php echo htmlspecialchars($base . '/img/banner-img.png', ENT_QUOTES, 'UTF-8'); ?>')"></div>
                                <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/60 to-black/75"></div>
                            </div>
                            <div class="relative p-8">
                                <p class="text-xs font-extrabold tracking-wide text-white/80">Marca</p>
                                <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-white"><?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <div class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/15">
                                    Ver carros
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-90">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../site/footer.php'; ?>

    <script>
        const btn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                const isHidden = menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
            });
        }

        const yearEl = document.getElementById('footer-year');
        if (yearEl) yearEl.textContent = String(new Date().getFullYear());
    </script>
</body>
</html>

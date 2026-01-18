<?php
declare(strict_types=1);

require_once __DIR__ . '/cars.php';

$base = carshop_base_path();
$brandSlug = isset($_GET['marca']) && is_string($_GET['marca']) ? trim($_GET['marca']) : '';
$brand = $brandSlug !== '' ? carshop_brand_by_slug($brandSlug) : null;

$cars = $brand ? carshop_cars_by_brand($brandSlug) : [];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brand ? htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8') . ' | Carros' : 'Carros | CarShop'; ?></title>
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
        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-12">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                            <a class="hover:text-slate-900 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
                            <span class="px-2">/</span>
                            <a class="hover:text-slate-900 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>">Marcas</a>
                            <?php if ($brand): ?>
                                <span class="px-2">/</span>
                                <span class="text-slate-900 dark:text-white"><?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </p>
                        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            <?php echo $brand ? 'Carros ' . htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8') : 'Carros'; ?>
                        </h1>
                        <p class="mt-2 text-slate-600 dark:text-slate-300">Escolhe um modelo e clica em “Ver mais”.</p>
                    </div>
                    <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Trocar marca
                    </a>
                </div>

                <?php if (!$brand): ?>
                    <div class="mt-10 rounded-3xl border border-slate-200 bg-slate-50 p-8 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">Nenhuma marca selecionada.</p>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Escolhe uma marca para veres os carros disponíveis.</p>
                        <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="mt-5 inline-flex items-center justify-center rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-600">Ver marcas</a>
                    </div>
                <?php else: ?>
                    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($cars as $car): ?>
                            <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-soft dark:border-slate-800 dark:bg-slate-950">
                                <div class="relative">
                                    <img src="<?php echo htmlspecialchars($car['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Carro" class="h-44 w-full object-cover" loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/15 to-transparent"></div>
                                </div>
                                <div class="p-6">
                                    <p class="text-xs font-extrabold uppercase tracking-wide text-slate-500 dark:text-slate-400"><?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <h2 class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white"><?php echo htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                    <a href="<?php echo htmlspecialchars($base . '/data/carro.php?id=' . urlencode($car['id']), ENT_QUOTES, 'UTF-8'); ?>" class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                        Ver mais
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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

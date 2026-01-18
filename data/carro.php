<?php
declare(strict_types=1);

require_once __DIR__ . '/cars.php';

$base = carshop_base_path();
$id = isset($_GET['id']) && is_string($_GET['id']) ? trim($_GET['id']) : '';
$car = $id !== '' ? carshop_car_by_id($id) : null;
$brand = $car ? carshop_brand_by_slug($car['brand']) : null;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $car ? htmlspecialchars(($brand ? $brand['name'] . ' ' : '') . $car['model'], ENT_QUOTES, 'UTF-8') . ' | CarShop' : 'Carro | CarShop'; ?></title>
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
                <?php if (!$car || !$brand): ?>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">Carro não encontrado.</p>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Volta às marcas e escolhe um modelo.</p>
                        <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="mt-5 inline-flex items-center justify-center rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-600">Ver marcas</a>
                    </div>
                <?php else: ?>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                        <a class="hover:text-slate-900 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
                        <span class="px-2">/</span>
                        <a class="hover:text-slate-900 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>">Marcas</a>
                        <span class="px-2">/</span>
                        <a class="hover:text-slate-900 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/data/carros.php?marca=' . urlencode($brand['slug']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?></a>
                        <span class="px-2">/</span>
                        <span class="text-slate-900 dark:text-white"><?php echo htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </p>

                    <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:items-start">
                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-950">
                            <img src="<?php echo htmlspecialchars($car['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Carro" class="h-72 w-full object-cover sm:h-96" loading="lazy">
                        </div>

                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wide text-slate-500 dark:text-slate-400"><?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white"><?php echo htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8'); ?></h1>
                            <p class="mt-3 text-slate-600 dark:text-slate-300">Página de detalhe simples (podes adicionar preço, ano, km, combustível, etc.).</p>

                            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                                <a href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-600">Pedir contacto</a>
                                <a href="<?php echo htmlspecialchars($base . '/data/carros.php?marca=' . urlencode($brand['slug']), ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Voltar</a>
                            </div>
                        </div>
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

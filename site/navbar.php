<?php
declare(strict_types=1);

require_once __DIR__ . '/../data/cars.php';

$base = carshop_base_path();
$brands = carshop_brands();
?>
<header class="sticky top-0 z-50 bg-white/90 dark:bg-slate-950/90 backdrop-blur border-b border-slate-200 dark:border-slate-800">
    <div class="mx-auto max-w-7xl px-6 py-4">
        <div class="flex items-center justify-between gap-4">
            <a href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-soft">
                    <span class="text-sm font-extrabold">CS</span>
                </div>
                <div>
                    <p class="text-base font-extrabold leading-tight text-slate-900 dark:text-white">CarShop</p>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Carros com confiança</p>
                </div>
            </a>

            <nav class="hidden items-center gap-8 md:flex" aria-label="Menu principal">
                <a class="text-sm font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
                <a class="text-sm font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white" href="<?php echo htmlspecialchars($base . '/site/sobre.php', ENT_QUOTES, 'UTF-8'); ?>">Sobre</a>

                <div class="relative group/brands">
                    <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white" aria-haspopup="true">
                        Marcas
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-70 transition group-hover/brands:rotate-180">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>

                    <div class="invisible absolute left-1/2 top-full z-50 w-[min(520px,calc(100vw-3rem))] -translate-x-1/2 pt-3 opacity-0 transition duration-150 group-hover/brands:visible group-hover/brands:opacity-100">
                        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-5 shadow-soft">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-extrabold text-slate-900 dark:text-white">Marcas</p>
                                <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="text-xs font-bold text-brand-700 hover:text-brand-800">Ver todas</a>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <?php foreach ($brands as $brand): ?>
                                    <a href="<?php echo htmlspecialchars($base . '/data/carros.php?marca=' . urlencode($brand['slug']), ENT_QUOTES, 'UTF-8'); ?>" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900 hover:text-brand-700">
                                        <?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <a class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>">
                    Pedir contacto
                </a>

                <button data-theme-toggle type="button" aria-label="Ativar modo escuro" aria-pressed="false" class="inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-2 text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-900">
                    <svg data-icon="sun" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2"></path>
                        <path d="M12 20v2"></path>
                        <path d="m4.93 4.93 1.41 1.41"></path>
                        <path d="m17.66 17.66 1.41 1.41"></path>
                        <path d="M2 12h2"></path>
                        <path d="M20 12h2"></path>
                        <path d="m6.34 17.66-1.41 1.41"></path>
                        <path d="m19.07 4.93-1.41 1.41"></path>
                    </svg>
                    <svg data-icon="moon" class="hidden" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a7 7 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </button>
            </nav>

            <button id="mobileMenuBtn" class="inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-2 text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-900 md:hidden" aria-label="Abrir menu" aria-expanded="false" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="18" x2="20" y2="18"></line>
                </svg>
            </button>
        </div>

        <nav id="mobileMenu" class="hidden md:hidden" aria-label="Menu mobile">
            <div class="mt-4 grid gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-3 shadow-sm">
                <a class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
                <a class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900" href="<?php echo htmlspecialchars($base . '/site/sobre.php', ENT_QUOTES, 'UTF-8'); ?>">Sobre</a>
                <a class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900" href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>">Contactos</a>
                <a class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900" href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>">Marcas</a>

                <button data-theme-toggle type="button" aria-label="Ativar modo escuro" aria-pressed="false" class="mt-1 inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-900">
                    <svg data-icon="sun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2"></path>
                        <path d="M12 20v2"></path>
                        <path d="m4.93 4.93 1.41 1.41"></path>
                        <path d="m17.66 17.66 1.41 1.41"></path>
                        <path d="M2 12h2"></path>
                        <path d="M20 12h2"></path>
                        <path d="m6.34 17.66-1.41 1.41"></path>
                        <path d="m19.07 4.93-1.41 1.41"></path>
                    </svg>
                    <svg data-icon="moon" class="hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a7 7 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                    <span>Tema</span>
                </button>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 p-3">
                    <div class="flex items-center justify-between gap-3 px-1">
                        <p class="text-xs font-extrabold uppercase tracking-wide text-slate-600 dark:text-slate-300">Marcas</p>
                        <a href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>" class="text-xs font-bold text-brand-700 hover:text-brand-800">Ver todas</a>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <?php foreach ($brands as $brand): ?>
                            <a href="<?php echo htmlspecialchars($base . '/data/carros.php?marca=' . urlencode($brand['slug']), ENT_QUOTES, 'UTF-8'); ?>" class="rounded-xl bg-white dark:bg-slate-950 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 ring-1 ring-slate-200 dark:ring-slate-800 hover:text-brand-700 dark:hover:bg-slate-900">
                                <?php echo htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a class="mt-1 inline-flex items-center justify-center rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-600" href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>">Pedir contacto</a>
            </div>
        </nav>
    </div>
</header>

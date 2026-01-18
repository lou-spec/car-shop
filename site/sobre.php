<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$base = carshop_base_path();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre | CarShop</title>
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
    <?php include __DIR__ . '/navbar.php'; ?>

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
                        <span class="text-white">Sobre</span>
                    </p>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">Sobre a CarShop</h1>
                    <p class="mt-4 text-lg leading-relaxed text-white/85">
                        Somos uma equipa focada em tornar a compra do teu carro simples, transparente e segura — com uma seleção cuidada e apoio humano do início ao fim.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="<?php echo htmlspecialchars($base . '/index.php#ofertas', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:ring-offset-slate-950">
                            Ver ofertas
                        </a>
                        <a href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/15">
                            Falar connosco
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">A nossa missão</h2>
                        <p class="mt-4 text-slate-600 leading-relaxed">
                            Ajudar-te a escolher o carro certo com informação clara, revisão cuidada e um processo sem complicações.
                            Queremos que saias daqui com a certeza de que fizeste uma boa compra.
                        </p>

                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p class="text-sm font-semibold text-slate-900">Transparência</p>
                                <p class="mt-2 text-sm text-slate-600">Dados e histórico claros para uma decisão segura.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p class="text-sm font-semibold text-slate-900">Qualidade</p>
                                <p class="mt-2 text-sm text-slate-600">Seleção criteriosa e verificação do estado geral.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p class="text-sm font-semibold text-slate-900">Acompanhamento</p>
                                <p class="mt-2 text-sm text-slate-600">Apoio antes, durante e depois da compra.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p class="text-sm font-semibold text-slate-900">Rapidez</p>
                                <p class="mt-2 text-sm text-slate-600">Respostas rápidas e simulações sem burocracia.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                        <h3 class="text-sm font-extrabold tracking-wide text-slate-900">Como trabalhamos</h3>
                        <ol class="mt-6 grid gap-4">
                            <li class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="text-sm font-semibold text-slate-900">1) Entendemos o que procuras</p>
                                <p class="mt-1 text-sm text-slate-600">Orçamento, tipo de carro, combustível, km/ano e preferências.</p>
                            </li>
                            <li class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="text-sm font-semibold text-slate-900">2) Propomos opções</p>
                                <p class="mt-1 text-sm text-slate-600">Sugestões realistas com pontos fortes e pontos a ter em conta.</p>
                            </li>
                            <li class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="text-sm font-semibold text-slate-900">3) Fechamos com confiança</p>
                                <p class="mt-1 text-sm text-slate-600">Teste, documentação, financiamento e entrega — tudo alinhado.</p>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-slate-50">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Equipa & atendimento</h2>
                        <p class="mt-3 max-w-2xl text-slate-600">Uma equipa pequena, rápida e focada em resolver.</p>
                    </div>
                    <a href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Pedir contacto
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 ring-1 ring-brand-200">
                                <span class="text-sm font-extrabold">AM</span>
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">Atendimento</p>
                                <p class="text-sm text-slate-600">Respostas rápidas e acompanhamento</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-slate-600">Do primeiro contacto até à entrega, mantemos tudo claro e simples.</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 ring-1 ring-brand-200">
                                <span class="text-sm font-extrabold">QC</span>
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">Qualidade</p>
                                <p class="text-sm text-slate-600">Verificação e detalhe</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-slate-600">Focamos na seleção e no estado geral para reduzir riscos.</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 ring-1 ring-brand-200">
                                <span class="text-sm font-extrabold">FN</span>
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">Financiamento</p>
                                <p class="text-sm text-slate-600">Simulações sem complicações</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-slate-600">Ajudamos-te a encontrar prestações ajustadas ao teu orçamento.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="rounded-3xl bg-gradient-to-r from-brand-500 to-brand-600 p-8 text-white shadow-soft md:p-10">
                    <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                        <div>
                            <h2 class="text-3xl font-extrabold tracking-tight">Pronto para escolher o teu próximo carro?</h2>
                            <p class="mt-3 text-white/90">Diz-nos o que procuras e enviamos opções que fazem sentido.</p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">Transparência</span>
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">Confiança</span>
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">Apoio</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="<?php echo htmlspecialchars($base . '/index.php#ofertas', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-soft transition hover:bg-white/95">
                                Ver ofertas
                            </a>
                            <a href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Pedir contacto
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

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

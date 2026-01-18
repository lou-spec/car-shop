<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
    <link rel="stylesheet" href="index.css">
    <script src="theme.js" defer></script>
</head>
<body class="bg-white text-slate-900 antialiased">
    <?php
    include __DIR__ . '/site/navbar.php';
    ?>
    <main>
        <section class="relative isolate overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute inset-0 bg-[url('img/banner-img.png')] bg-cover bg-center"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-white"></div>
            </div>

            <div class="mx-auto max-w-7xl px-6 py-20 md:py-28 lg:py-32">
                <div class="max-w-3xl">
                    <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white ring-1 ring-white/20">
                        <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                        Ofertas novas todas as semanas
                    </p>
                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                        Encontra o teu próximo carro com confiança.
                    </h1>
                    <p class="mt-4 text-lg leading-relaxed text-white/90">
                        Seleção cuidada, preços competitivos e acompanhamento do início ao fim. Compra com segurança e sem complicações.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#ofertas" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                            Ver ofertas
                        </a>
                        <a href="site/contactos.php" class="inline-flex items-center justify-center rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15">
                            Pedir avaliação
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-2 gap-4 sm:max-w-xl sm:grid-cols-3">
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/20">
                            <p class="text-sm font-medium text-white/80">Garantia</p>
                            <p class="mt-1 text-lg font-bold text-white">Até 24 meses</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/20">
                            <p class="text-sm font-medium text-white/80">Financiamento</p>
                            <p class="mt-1 text-lg font-bold text-white">Rápido</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/20">
                            <p class="text-sm font-medium text-white/80">Inspeção</p>
                            <p class="mt-1 text-lg font-bold text-white">Check completo</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="ofertas" class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Destaques do momento</h2>
                        <p class="mt-3 max-w-2xl text-slate-600">Escolhas populares com excelente relação qualidade/preço. Marca visita e vem experimentar.</p>
                    </div>
                    <a href="#" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Ver catálogo
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-soft">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Hatchback Urbano</h3>
                                <p class="mt-1 text-sm text-slate-600">Económico • 5 portas • 1.2</p>
                            </div>
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-200">Disponível</span>
                        </div>
                        <div class="mt-6 grid grid-cols-3 gap-3 text-sm">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Ano</p>
                                <p class="mt-1 font-semibold">2022</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Km</p>
                                <p class="mt-1 font-semibold">34.000</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Comb.</p>
                                <p class="mt-1 font-semibold">Gasolina</p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center justify-between">
                            <p class="text-xl font-extrabold text-slate-900">12.490€</p>
                            <a href="site/contactos.php" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-600">Quero este</a>
                        </div>
                    </article>

                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-soft">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">SUV Familiar</h3>
                                <p class="mt-1 text-sm text-slate-600">Espaçoso • Conforto • 1.6</p>
                            </div>
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-200">Top venda</span>
                        </div>
                        <div class="mt-6 grid grid-cols-3 gap-3 text-sm">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Ano</p>
                                <p class="mt-1 font-semibold">2021</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Km</p>
                                <p class="mt-1 font-semibold">51.200</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Comb.</p>
                                <p class="mt-1 font-semibold">Diesel</p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center justify-between">
                            <p class="text-xl font-extrabold text-slate-900">18.990€</p>
                            <a href="site/contactos.php" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-600">Quero este</a>
                        </div>
                    </article>

                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-soft">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Desportivo Compacto</h3>
                                <p class="mt-1 text-sm text-slate-600">Performance • Design • 1.4 T</p>
                            </div>
                            <span class="rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">Reservas</span>
                        </div>
                        <div class="mt-6 grid grid-cols-3 gap-3 text-sm">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Ano</p>
                                <p class="mt-1 font-semibold">2020</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Km</p>
                                <p class="mt-1 font-semibold">62.800</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-slate-500">Comb.</p>
                                <p class="mt-1 font-semibold">Gasolina</p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center justify-between">
                            <p class="text-xl font-extrabold text-slate-900">16.750€</p>
                            <a href="site/contactos.php" class="inline-flex items-center justify-center rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-600">Quero este</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-slate-50">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Porquê escolher a CarShop?</h2>
                        <p class="mt-3 text-slate-600">Processo simples, suporte humano e transparência em cada passo.</p>

                        <div class="mt-8 grid gap-4">
                            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="font-semibold text-slate-900">Verificação e histórico</p>
                                <p class="mt-1 text-sm text-slate-600">Conferimos documentação, revisão e estado geral para evitar surpresas.</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="font-semibold text-slate-900">Financiamento à medida</p>
                                <p class="mt-1 text-sm text-slate-600">Simulações rápidas com prestações ajustadas ao teu orçamento.</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                                <p class="font-semibold text-slate-900">Apoio pós-venda</p>
                                <p class="mt-1 text-sm text-slate-600">Estamos disponíveis para ajudar mesmo depois da compra.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-slate-800 p-8 text-white shadow-soft">
                        <p class="text-sm font-semibold text-white/80">Números que contam</p>
                        <div class="mt-6 grid grid-cols-2 gap-6">
                            <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                <p class="text-3xl font-extrabold">+1.200</p>
                                <p class="mt-1 text-sm text-white/80">Clientes satisfeitos</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                <p class="text-3xl font-extrabold">48h</p>
                                <p class="mt-1 text-sm text-white/80">Resposta média</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                <p class="text-3xl font-extrabold">4.8/5</p>
                                <p class="mt-1 text-sm text-white/80">Avaliação</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                <p class="text-3xl font-extrabold">0</p>
                                <p class="mt-1 text-sm text-white/80">Complicações</p>
                            </div>
                        </div>

                        <div class="mt-8 rounded-2xl bg-white/10 p-6 ring-1 ring-white/15">
                            <p class="text-sm text-white/90">“Atendimento impecável e processo muito rápido. Recomendo!”</p>
                            <p class="mt-3 text-sm font-semibold">— Cliente CarShop</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contactos" class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="rounded-3xl bg-gradient-to-r from-brand-500 to-brand-600 p-8 text-white shadow-soft md:p-10">
                    <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                        <div>
                            <h2 class="text-3xl font-extrabold tracking-tight">Fala connosco hoje</h2>
                            <p class="mt-3 text-white/90">Diz-nos o que procuras e enviamos sugestões + simulação (sem compromisso).</p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">WhatsApp</span>
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">Telefone</span>
                                <span class="rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">Email</span>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white p-6 text-slate-900 shadow-soft">
                            <p class="text-sm font-semibold text-slate-900">Contacto rápido</p>
                            <p class="mt-2 text-sm text-slate-600">Usa o nosso formulário completo e nós tratamos do resto.</p>
                            <a href="site/contactos.php" class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Ir para contactos
                            </a>
                            <p class="mt-3 text-xs text-slate-500">Ao enviar, concordas em ser contactado pela CarShop.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php
    include __DIR__ . '/site/footer.php';
    ?>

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
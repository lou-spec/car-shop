<?php
declare(strict_types=1);

require_once __DIR__ . '/../site/app.php';

$base = carshop_base_path();
?>
<footer class="bg-slate-950 text-white" aria-label="Rodapé">
	<div class="mx-auto max-w-7xl px-6 py-14">
		<div class="grid gap-10 md:grid-cols-3">
			<div>
				<a href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>" class="inline-flex items-center gap-3">
					<div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-soft">
						<span class="text-sm font-extrabold">CS</span>
					</div>
					<span class="text-lg font-extrabold tracking-tight">CarShop</span>
				</a>
				<p class="mt-4 text-sm leading-relaxed text-white/80">
					Os melhores carros do mercado, com ofertas selecionadas e atendimento dedicado.
				</p>
			</div>

			<div>
				<h3 class="text-sm font-bold tracking-wide text-white">Sobre</h3>
				<p class="mt-4 text-sm leading-relaxed text-white/80">
					Na CarShop ajudamos-te a encontrar o carro ideal — novo ou usado — com transparência, segurança e as melhores condições.
				</p>
				<div class="mt-5 flex flex-wrap gap-2">
					<span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 ring-1 ring-white/15">Garantia</span>
					<span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 ring-1 ring-white/15">Financiamento</span>
					<span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 ring-1 ring-white/15">Assistência</span>
				</div>
			</div>

			<div>
				<h3 class="text-sm font-bold tracking-wide text-white">Menu</h3>
				<nav class="mt-4 grid gap-2" aria-label="Links do rodapé">
					<a class="text-sm font-semibold text-white/80 hover:text-white" href="<?php echo htmlspecialchars($base . '/index.php', ENT_QUOTES, 'UTF-8'); ?>">Home</a>
					<a class="text-sm font-semibold text-white/80 hover:text-white" href="<?php echo htmlspecialchars($base . '/site/sobre.php', ENT_QUOTES, 'UTF-8'); ?>">Sobre</a>
					<a class="text-sm font-semibold text-white/80 hover:text-white" href="<?php echo htmlspecialchars($base . '/data/marcas.php', ENT_QUOTES, 'UTF-8'); ?>">Marcas</a>
				</nav>
				<a href="<?php echo htmlspecialchars($base . '/site/contactos.php', ENT_QUOTES, 'UTF-8'); ?>" class="mt-6 inline-flex items-center justify-center rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600">
					Falar com a equipa
				</a>
			</div>
		</div>

		<div class="mt-12 border-t border-white/10 pt-6 text-center">
			<p class="text-xs text-white/70">&copy; <span id="footer-year">2026</span> CarShop. Todos os direitos reservados.</p>
		</div>
	</div>
</footer>

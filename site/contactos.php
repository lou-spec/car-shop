<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/app.php';
$base = carshop_base_path();

session_start();

require_once __DIR__ . '/../PHPMailer/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer-master/src/SMTP.php';

function ensure_csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $_SESSION['csrf_token'] === '') {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function get_post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }

    return trim($value);
}

$csrfToken = ensure_csrf_token();
$errors = [];
$success = false;

$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = get_post_string('name');
    $email = get_post_string('email');
    $subject = get_post_string('subject');
    $message = get_post_string('message');
    $honeypot = get_post_string('company');

    $postedToken = get_post_string('csrf_token');

    if (!hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'Pedido inválido. Recarrega a página e tenta novamente.';
    }

    if ($honeypot !== '') {
        // Bot submission: silently pretend success.
        $success = true;
    }

    if (!$success) {
        if (mb_strlen($name) < 2) {
            $errors[] = 'Indica o teu nome.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Indica um email válido.';
        }

        if (mb_strlen($subject) < 2 || mb_strlen($subject) > 120) {
            $errors[] = 'O assunto deve ter entre 2 e 120 caracteres.';
        }

        if (mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
            $errors[] = 'A mensagem deve ter entre 10 e 5000 caracteres.';
        }

        $smtpUser = getenv('CARSHOP_SMTP_USER') ?: getenv('GMAIL_USER') ?: '';
        $smtpPass = getenv('CARSHOP_SMTP_PASS') ?: getenv('GMAIL_APP_PASSWORD') ?: '';

        if ($smtpUser === '' || $smtpPass === '') {
            $errors[] = 'SMTP não configurado. Define as variáveis de ambiente CARSHOP_SMTP_USER e CARSHOP_SMTP_PASS no Apache/XAMPP.';
        }

        if (!$errors) {
            try {
                $mail = new PHPMailer(true);
                $mail->CharSet = 'UTF-8';

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = $smtpUser;
                $mail->Password = $smtpPass;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom($smtpUser, 'CarShop - Contactos');
                $mail->addAddress('lentonobrega2016@gmail.com', 'CarShop');
                $mail->addReplyTo($email, $name);

                $mail->Subject = '[CarShop] ' . $subject;
                $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
                $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
                $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

                $mail->isHTML(true);
                $emailDate = htmlspecialchars(date('d/m/Y H:i'), ENT_QUOTES, 'UTF-8');
                $replyHref = 'mailto:' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '?subject=' . rawurlencode('Re: ' . $subject);

                $mail->Body = '<!doctype html>'
                    . '<html lang="pt">'
                    . '<head>'
                    . '<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
                    . '<title>CarShop - Novo contacto</title>'
                    . '</head>'
                    . '<body style="margin:0;background:#f1f5f9;font-family:Poppins,Arial,Helvetica,sans-serif;color:#0f172a;">'
                    . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9;padding:28px 12px;">'
                    . '<tr><td align="center">'
                    . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;background:#ffffff;border:1px solid #e2e8f0;border-radius:18px;overflow:hidden;box-shadow:0 16px 40px rgba(15,23,42,0.10);">'

                    . '<tr><td style="background:linear-gradient(90deg,#f8982a,#ea7f12);padding:20px 24px;">'
                    . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0">'
                    . '<tr>'
                    . '<td style="font-size:18px;font-weight:800;color:#ffffff;letter-spacing:-0.2px;">CarShop</td>'
                    . '<td align="right" style="font-size:12px;color:rgba(255,255,255,0.9);font-weight:600;">' . $emailDate . '</td>'
                    . '</tr>'
                    . '</table>'
                    . '<div style="margin-top:6px;font-size:13px;color:rgba(255,255,255,0.95);">Novo pedido de contacto</div>'
                    . '</td></tr>'

                    . '<tr><td style="padding:24px;">'
                    . '<div style="font-size:16px;font-weight:800;margin:0 0 6px 0;">Detalhes do contacto</div>'
                    . '<div style="font-size:12px;color:#64748b;margin:0 0 16px 0;">Recebido via formulário do site.</div>'

                    . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:separate;border-spacing:0 10px;">'

                    . '<tr><td style="padding:12px 14px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc;">'
                    . '<div style="font-size:11px;color:#475569;font-weight:800;letter-spacing:0.2px;text-transform:uppercase;">Nome</div>'
                    . '<div style="margin-top:4px;font-size:14px;color:#0f172a;font-weight:600;">' . $safeName . '</div>'
                    . '</td></tr>'

                    . '<tr><td style="padding:12px 14px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc;">'
                    . '<div style="font-size:11px;color:#475569;font-weight:800;letter-spacing:0.2px;text-transform:uppercase;">Email</div>'
                    . '<div style="margin-top:4px;font-size:14px;color:#0f172a;font-weight:600;">' . $safeEmail . '</div>'
                    . '</td></tr>'

                    . '<tr><td style="padding:12px 14px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc;">'
                    . '<div style="font-size:11px;color:#475569;font-weight:800;letter-spacing:0.2px;text-transform:uppercase;">Assunto</div>'
                    . '<div style="margin-top:4px;font-size:14px;color:#0f172a;font-weight:600;">' . $safeSubject . '</div>'
                    . '</td></tr>'

                    . '<tr><td style="padding:14px 14px;border:1px solid #e2e8f0;border-radius:14px;background:#ffffff;">'
                    . '<div style="font-size:11px;color:#475569;font-weight:800;letter-spacing:0.2px;text-transform:uppercase;margin-bottom:8px;">Mensagem</div>'
                    . '<div style="font-size:14px;line-height:1.6;color:#0f172a;">' . $safeMessage . '</div>'
                    . '</td></tr>'

                    . '</table>'

                    . '<div style="margin-top:16px;">'
                    . '<a href="' . $replyHref . '" style="display:inline-block;background:#0f172a;color:#ffffff;text-decoration:none;font-weight:800;font-size:13px;padding:12px 16px;border-radius:12px;">Responder</a>'
                    . '<span style="display:inline-block;margin-left:10px;font-size:12px;color:#64748b;">(o Reply-To já está configurado)</span>'
                    . '</div>'

                    . '</td></tr>'

                    . '<tr><td style="padding:14px 22px;background:#0b1220;color:rgba(255,255,255,0.75);font-size:12px;">'
                    . 'Enviado automaticamente pelo formulário de contactos do site CarShop.'
                    . '</td></tr>'

                    . '</table>'
                    . '</td></tr>'
                    . '</table>'
                    . '</body></html>';

                $mail->AltBody = "Novo contacto via site CarShop\n\n"
                    . "Nome: {$name}\n"
                    . "Email: {$email}\n"
                    . "Assunto: {$subject}\n\n"
                    . "Mensagem:\n{$message}\n";

                $mail->send();
                $success = true;

                $name = '';
                $email = '';
                $subject = '';
                $message = '';
            } catch (Exception $e) {
                $errors[] = 'Não foi possível enviar agora. Confirma o SMTP (App Password) e tenta novamente.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos | CarShop</title>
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
                        <span class="text-white">Contactos</span>
                    </p>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">Contacta a CarShop</h1>
                    <p class="mt-4 text-lg leading-relaxed text-white/85">Envia-nos uma mensagem e respondemos o mais rápido possível.</p>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-16">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-stretch">
                    <div class="h-full rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Formulário</h2>
                        <p class="mt-3 text-sm text-slate-600">Os campos com * são obrigatórios.</p>

                        <?php if ($success): ?>
                            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                                <p class="text-sm font-semibold">Mensagem enviada com sucesso.</p>
                                <p class="mt-1 text-sm text-emerald-800/90">Obrigado! Vamos responder em breve.</p>
                            </div>
                        <?php endif; ?>

                        <?php if (!$success && $errors): ?>
                            <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                                <p class="text-sm font-semibold">Confere isto:</p>
                                <ul class="mt-2 list-disc pl-5 text-sm">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form class="mt-6 grid gap-4" action="" method="post" novalidate>
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                            <div class="hidden" aria-hidden="true">
                                <label class="text-sm font-semibold text-slate-700">Empresa</label>
                                <input class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none ring-brand-500 focus:ring-2" type="text" name="company" value="" autocomplete="off" tabindex="-1" />
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-700">Nome *</label>
                                <input class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none ring-brand-500 focus:ring-2" type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" placeholder="O teu nome" required />
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-700">Email *</label>
                                <input class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none ring-brand-500 focus:ring-2" type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="nome@exemplo.com" required />
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-700">Assunto *</label>
                                <input class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none ring-brand-500 focus:ring-2" type="text" name="subject" value="<?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex: Quero mais info sobre um carro" required />
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-700">Mensagem *</label>
                                <textarea class="mt-1 w-full min-h-[140px] rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none ring-brand-500 focus:ring-2" name="message" placeholder="Escreve a tua mensagem..." required><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Enviar mensagem
                            </button>

                        </form>
                    </div>

                    <div class="h-full">
                        <div class="h-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm flex flex-col">
                            <img src="<?php echo htmlspecialchars($base . '/img/banner-img.png', ENT_QUOTES, 'UTF-8'); ?>" alt="Carro" class="w-full object-cover h-64 sm:h-80 lg:flex-1 lg:h-auto" loading="lazy">
                            <div class="p-6">
                                <p class="text-sm font-extrabold tracking-wide text-slate-900">Atendimento rápido</p>
                                <p class="mt-2 text-sm text-slate-600">Explica o que procuras e respondemos com opções e próximos passos.</p>
                                <a href="<?php echo htmlspecialchars($base . '/index.php#ofertas', ENT_QUOTES, 'UTF-8'); ?>" class="mt-4 inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Ver ofertas</a>
                            </div>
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

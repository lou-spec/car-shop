# CarShop

Site em PHP (XAMPP) para uma loja de carros, com catálogo (marcas/modelos) e página de contactos com envio de email via SMTP (PHPMailer + Gmail App Password). Inclui Dark Mode com toggle na navbar (persistente em `localStorage`).

## Funcionalidades
- Página inicial (Home) com layout moderno
- Página “Sobre”
- Página “Contactos” com formulário real (validação + envio SMTP)
- Catálogo sem base de dados:
  - Lista de marcas
  - Lista de carros por marca
  - Página de detalhe do carro
- Dark Mode (toggle sol/lua na navbar), guardado em `localStorage`
- Email HTML “profissional” (com fallback texto)

## Stack
- PHP (projeto simples, sem framework)
- Tailwind CSS via CDN + estilos em `index.css`
- PHPMailer (incluído no repositório)

## Estrutura do projeto
- `index.php`: Home
- `site/`: páginas e componentes “institucionais”
  - `site/navbar.php`, `site/footer.php`: parciais
  - `site/sobre.php`: Sobre
  - `site/contactos.php`: Contactos (form + SMTP)
  - `site/app.php`: helpers (ex.: `carshop_base_path()`)
- `data/`: catálogo e dados
  - `data/cars.php`: “data layer” (arrays + helpers)
  - `data/marcas.php`: listagem de marcas
  - `data/carros.php`: carros por marca
  - `data/carro.php`: detalhe do carro
- `theme.js`: lógica do dark mode
- `index.css`: estilos adicionais
- `img/`: imagens
- `PHPMailer/`: biblioteca PHPMailer

> Nota: existem ficheiros “legacy” na raiz (ex.: `sobre.php`, `contactos.php`) que fazem redirect para as rotas canónicas em `site/`/`data/` para manter compatibilidade.

## Como correr (XAMPP)
1. Copiar a pasta para o htdocs:
   - `C:\xampp\htdocs\car-shop`
2. Iniciar o Apache no XAMPP Control Panel.
3. Abrir no browser:
   - `http://localhost/car-shop/`

## Configurar o envio de email (Gmail SMTP)
O formulário em `site/contactos.php` usa SMTP com credenciais por variáveis de ambiente:
- `CARSHOP_SMTP_USER` (email Gmail)
- `CARSHOP_SMTP_PASS` (Gmail App Password)

### Opção A — Definir no Apache (recomendado em XAMPP)
Editar o `httpd.conf` do Apache (ou o `httpd-vhosts.conf`) e adicionar:

```apache
SetEnv CARSHOP_SMTP_USER "teuemail@gmail.com"
SetEnv CARSHOP_SMTP_PASS "xxxx xxxx xxxx xxxx"
```

Depois reiniciar o Apache.

### Opção B — Definir no Windows (para CLI/serviços)
```powershell
setx CARSHOP_SMTP_USER "teuemail@gmail.com"
setx CARSHOP_SMTP_PASS "xxxx xxxx xxxx xxxx"
```
Fecha/abre o terminal e reinicia o Apache para garantir que apanha as vars.

### Gmail App Password
- Ativar 2FA na conta Google
- Criar uma App Password
- Usar a App Password em `CARSHOP_SMTP_PASS`

## Segurança e anti-spam (implementado)
- CSRF token em sessão
- Honeypot field (bots)
- Validação server-side (nome/email/assunto/mensagem)

## Troubleshooting
- **Não envia email / erro SMTP**: confirmar `CARSHOP_SMTP_USER` e `CARSHOP_SMTP_PASS`, e que estás a usar App Password (não a password normal).
- **Assets/imagens não aparecem**: garantir que o projeto está em `/car-shop` dentro do `htdocs` (ou ajustar `carshop_base_path()`).

## Roadmap (opcional)
- Imagens reais por carro (em vez de placeholder)
- Persistência em base de dados (MySQL) e backoffice
- ReCAPTCHA/Turnstile no formulário

---

**Autor / Projeto escolar**: CarShop (PT)

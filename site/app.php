<?php
declare(strict_types=1);

/**
 * Helpers partilhados entre páginas.
 */

function carshop_base_path(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (!is_string($script) || $script === '') {
        return '';
    }

    $parts = explode('/', trim($script, '/'));
    if (!$parts || $parts[0] === '') {
        return '';
    }

    // Se estiver a correr no root do domínio (ex: /index.php), não há base.
    if (strpos($parts[0], '.php') !== false) {
        return '';
    }

    return '/' . $parts[0];
}

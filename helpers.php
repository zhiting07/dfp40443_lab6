<?php
/** Papar teks dengan selamat | Display text safely */
function escape(string|int|null $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** Pindah ke halaman lain dan henti | Go to another page and stop */
function redirectTo(string $page): void
{
    header("Location: $page");
    exit;
}
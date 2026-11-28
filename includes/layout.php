<?php
/** Potongan layout bersama: <head>, navbar, footer. */

function layout_head(string $title, string $bodyClass = '', bool $withCsrfMeta = false): void
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
<?php if ($withCsrfMeta): ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
<?php
}

/** Navbar halaman setelah login (dashboard, materi, checklist, kuis, profil). */
function layout_navbar_app(string $active): void
{
    $items = [
        'dashboard' => ['dashboard.php', 'Dashboard'],
        'materi'    => ['materi.php', 'Materi'],
        'checklist' => ['checklist.php', 'Checklist'],
        'kuis'      => ['kuis.php', 'Kuis'],
    ];
    ?>
    <header class="navbar dashboard-navbar">
        <a href="dashboard.php" class="logo"><span class="logo-icon">A</span>AnakAman</a>
        <nav>
<?php foreach ($items as $key => [$href, $label]): ?>
            <a href="<?= $href ?>"<?= $active === $key ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
        </nav>
        <a href="profil.php" class="profile-nav-link<?= $active === 'profil' ? ' active' : '' ?>"<?= $active === 'profil' ? ' aria-current="page"' : '' ?>>
            <svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9.5"></circle>
                <circle cx="12" cy="9" r="3"></circle>
                <path d="M6.5 19c.8-2.8 2.7-4.3 5.5-4.3s4.7 1.5 5.5 4.3"></path>
            </svg>
            <span>Profil</span>
        </a>
    </header>
<?php
}

function layout_footer(string $logoHref = 'dashboard.php'): void
{
    ?>
    <footer>
        <a href="<?= e($logoHref) ?>" class="logo"><span class="logo-icon">A</span>AnakAman</a>
        <p>Platform edukasi keamanan digital anak untuk orang tua.</p>
        <span>© 2026 AnakAman. All rights reserved.</span>
    </footer>
<?php
}

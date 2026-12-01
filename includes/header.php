<?php
$pageTitle   = $pageTitle   ?? 'Webdev final';
$pageHeading = $pageHeading ?? $pageTitle;
$activePage  = $activePage  ?? '';

$navItems = [
    [
        'key'  => 'customer',
        'text' => 'Customer',
        'href' => 'customer_form.php',
        'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0 2c-3.33 0-8 1.67-8 5v1h16v-1c0-3.33-4.67-5-8-5z',
    ],
    [
        'key'  => 'product',
        'text' => 'Product',
        'href' => 'product_form.php',
        'icon' => 'M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z',
    ],
    [
        'key'  => 'order',
        'text' => 'Order',
        'href' => 'order_form.php',
        'icon' => 'M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z',
    ],
    [
        'key'  => 'payment',
        'text' => 'Payment',
        'href' => 'payment_form.php',
        'icon' => 'M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z',
    ],
];

function nav_e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$activeIcon = '';
foreach ($navItems as $item) {
    if ($item['key'] === $activePage) {
        $activeIcon = $item['icon'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= nav_e($pageTitle) ?></title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=<?= @filemtime(__DIR__ . '/../css/style.css') ?>" rel="stylesheet">

    <script>
        (function () {
            var phone = window.matchMedia('(max-width: 991.98px)').matches;
            var saved = null;
            try { saved = localStorage.getItem(phone ? 'nav:phone' : 'nav:desktop'); } catch (e) {}
            if (saved === null) { saved = phone ? 'closed' : 'open'; }
            if (saved === 'closed') { document.documentElement.classList.add('nav-collapsed'); }
        })();
    </script>
</head>

<body>

<div class="app-shell">

    <nav class="sidenav" id="sidenav" aria-label="Main menu">
<?php foreach ($navItems as $item): ?>
        <a class="sidenav-link" href="<?= nav_e($item['href']) ?>"<?= $item['key'] === $activePage ? ' aria-current="page"' : '' ?>>
            <svg class="sidenav-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="<?= nav_e($item['icon']) ?>"/></svg>
            <span><?= nav_e($item['text']) ?></span>
        </a>
<?php endforeach; ?>
    </nav>

    <div class="app-main">

        <header class="topbar">
            <button type="button" class="topbar-toggle" id="navToggle" aria-label="Show or hide the menu" aria-controls="sidenav" aria-expanded="true">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
            </button>
            <div class="topbar-title">
<?php if ($activeIcon !== ''): ?>
                <svg class="topbar-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="<?= nav_e($activeIcon) ?>"/></svg>
<?php endif; ?>
                <h1 class="page-title"><?= nav_e($pageHeading) ?></h1>
            </div>
        </header>

        <main class="page">

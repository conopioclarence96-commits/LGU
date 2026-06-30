<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

use App\Auth;

/**
 * Shared page header + top navigation. Set $pageTitle and $active
 * before including this file.
 *
 * @var string $pageTitle
 * @var string $active
 */
$pageTitle = $pageTitle ?? APP_NAME;
$active = $active ?? '';
$user = Auth::user();

$nav = [
    '/index.php'      => ['label' => 'Dashboard',         'key' => 'dashboard'],
    '/residents.php'  => ['label' => 'Residents',         'key' => 'residents'],
    '/officials.php'  => ['label' => 'Officials',         'key' => 'officials'],
    '/requests.php'   => ['label' => 'Document Requests', 'key' => 'requests'],
    '/complaints.php' => ['label' => 'Complaints',        'key' => 'complaints'],
];

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> &middot; <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand"><a href="/index.php"><?= e(APP_NAME) ?></a></div>
    <?php if ($user): ?>
        <nav class="mainnav">
            <?php foreach ($nav as $href => $item): ?>
                <a href="<?= e($href) ?>" class="<?= $active === $item['key'] ? 'active' : '' ?>">
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="userbox">
            <span><?= e($user['full_name']) ?></span>
            <a class="btn btn-sm btn-light" href="/logout.php">Logout</a>
        </div>
    <?php endif; ?>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

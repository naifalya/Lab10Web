<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Aplikasi') ?> - Lab10Web</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi Modular PHP</h1>
        <p>Praktikum 10: PHP OOP dan Framework Modular</p>
    </header>
    <div class="layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main>
            <?php tampilkanFlash(); ?>

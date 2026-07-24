<?php

declare(strict_types=1);

$project = 'Raphael Guerra';
$phpVersion = PHP_VERSION;

?><!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($project, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: Arial, sans-serif; background: #0d1220; color: #fff; }
        main { text-align: center; max-width: 760px; padding: 32px; }
        img { max-width: 100%; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,.35); }
        p { color: #c8d4e3; font-size: 18px; }
        code { color: #0dc2ff; }
    </style>
</head>
<body>
    <main>
        <img src="/banner.svg" alt="Banner Raphael Guerra">
        <p>Ambiente Docker com <code>PHP <?= htmlspecialchars($phpVersion, ENT_QUOTES, 'UTF-8') ?></code> pronto para local e VPS/CyberPanel.</p>
    </main>
</body>
</html>

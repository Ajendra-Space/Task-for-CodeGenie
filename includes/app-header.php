<?php
require_once __DIR__ . '/../config.php';
requireAuth();

$pageTitle = isset($pageTitle) ? $pageTitle . ' | Assessment Panel' : 'Assessment Panel';
$currentUser = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/style-responsive.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/font.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/font-awesome.css'); ?>">
    <?php if (!empty($extraStyles) && is_array($extraStyles)): ?>
        <?php foreach ($extraStyles as $styleHref): ?>
            <link rel="stylesheet" href="<?= $styleHref; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <script src="<?= asset('js/jquery2.0.3.min.js'); ?>"></script>
</head>
<body>
<section id="container">
    <header class="header fixed-top clearfix">
        <div class="brand">
            <a href="<?= asset('dashboard.php'); ?>" class="logo">
                Assessment
            </a>
            <div class="sidebar-toggle-box">
                <div class="fa fa-bars"></div>
            </div>
        </div>
        <div class="top-nav clearfix">
            <ul class="nav pull-right top-menu">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <img alt="avatar" src="<?= asset('images/1.png'); ?>">
                        <span class="username"><?= htmlspecialchars($currentUser['full_name'] ?? 'User'); ?></span>
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu extended logout">
                        <li><a href="<?= asset('dashboard.php'); ?>"><i class=" fa fa-suitcase"></i>Dashboard</a></li>
                        <li><a href="<?= asset('logout.php'); ?>"><i class="fa fa-key"></i> Log Out</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </header>


<?php
$pageTitle = $pageTitle ?? 'Smart Visitor Photo Wall';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">📸 Smart Photo Wall</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <a class="nav-link" href="register.php">Upload Photos</a>
                <a class="nav-link" href="index.php">Photo Wall</a>
                <a class="nav-link" href="removal-request.php">Request Removal</a>
                <a class="btn btn-outline-light btn-sm ms-lg-2" href="admin-login.php">Admin</a>
            </div>
        </div>
    </div>
</nav>
<main>

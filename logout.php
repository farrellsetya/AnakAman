<?php
require_once __DIR__ . '/includes/functions.php';

// Logout hanya lewat POST + token CSRF agar tidak bisa dipicu dari link luar.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid($_POST['csrf'] ?? null)) {
    logout_user();
    redirect('index.php');
}
redirect(current_user() ? 'profil.php' : 'index.php');

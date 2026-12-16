<?php
require __DIR__ . '/includes/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/compte.php');
csrf_check();

unset($_SESSION['client_id']);
session_regenerate_id(true);
flash('Vous êtes déconnectée. À bientôt sur les sentiers !');
redirect('/');
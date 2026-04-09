<?php
// admin/dashboard.php
session_start();

// default page
$page = 'home.php';

// allowed pages
$allowed_pages = ['category','food','order','user','admin'];

// load page from menu
if (isset($_GET['page']) && in_array($_GET['page'], $allowed_pages)) {
    $page = $_GET['page'] . '.php';
}

// layout
include 'header.php';
include $page;
include 'footer.php';

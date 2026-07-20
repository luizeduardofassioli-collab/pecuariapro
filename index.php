<?php
// index.php
require_once 'config/database.php';

if (isLoggedIn()) {
    header('Location: pages/home.php');
} else {
    header('Location: pages/login.php');
}
exit();
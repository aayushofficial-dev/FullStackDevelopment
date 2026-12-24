<?php
session_start();
$_SESSION['username'] = 'Aayush';
$_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
echo "Visit count: " . $_SESSION['visit_count'];

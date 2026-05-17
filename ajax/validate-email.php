<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$email = trim($_GET['email'] ?? '');
if (!$email) { echo json_encode(['exists' => false]); exit; }

$user = getUserByEmail($email);
echo json_encode(['exists' => (bool) $user]);

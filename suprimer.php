<?php
session_start();

// Protection admin
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: Admins.php');
    exit;
}

$id = (int) $_GET['id'];
$donnees = json_decode(file_get_contents('Data.json'), true);

$donnees = array_values(array_filter($donnees, function($p) use ($id) {
    return (int)($p['id'] ?? 0) !== $id;
}));


file_put_contents('Data.json', json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
header('Location: Admins.php?succes=supprime');
exit;
?>

<?php
// delete.php - delete a medicine
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM medicines WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view.php?msg=deleted");
exit;
?>
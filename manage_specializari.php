<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php#admin");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clinica_medicala");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$action = $_POST['action'] ?? '';
if ($action === 'add') {
    $nume = $_POST['nume'] ?? '';
    if (empty($nume)) die("Numele este obligatoriu");
    $stmt = $conn->prepare("INSERT INTO specializari (nume) VALUES (?)");
    $stmt->bind_param("s", $nume);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'edit') {
    $id = $_POST['id'] ?? 0;
    $nume = $_POST['nume'] ?? '';
    if (empty($nume) || $id <= 0) die("Date invalide");
    $stmt = $conn->prepare("UPDATE specializari SET nume = ? WHERE id = ?");
    $stmt->bind_param("si", $nume, $id);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    if ($id <= 0) die("ID invalid");
    $stmt = $conn->prepare("DELETE FROM specializari WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
header("Location: admin_panel.php");
?>
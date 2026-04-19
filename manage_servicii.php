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
    $specializare_id = $_POST['specializare_id'] ?? 0;
    $nume = $_POST['nume'] ?? '';
    $descriere = $_POST['descriere'] ?? '';
    $pret = $_POST['pret'] ?? 0;
    if ($specializare_id <= 0 || empty($nume) || $pret <= 0) die("Date invalide");
    $stmt = $conn->prepare("INSERT INTO servicii_medicale (specializare_id, nume, descriere, pret) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $specializare_id, $nume, $descriere, $pret);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'edit') {
    $id = $_POST['id'] ?? 0;
    $specializare_id = $_POST['specializare_id'] ?? 0;
    $nume = $_POST['nume'] ?? '';
    $descriere = $_POST['descriere'] ?? '';
    $pret = $_POST['pret'] ?? 0;
    if ($id <= 0 || $specializare_id <= 0 || empty($nume) || $pret <= 0) die("Date invalide");
    $stmt = $conn->prepare("UPDATE servicii_medicale SET specializare_id = ?, nume = ?, descriere = ?, pret = ? WHERE id = ?");
    $stmt->bind_param("issdi", $specializare_id, $nume, $descriere, $pret, $id);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    if ($id <= 0) die("ID invalid");
    $stmt = $conn->prepare("DELETE FROM servicii_medicale WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
header("Location: index.php#admin");
?>
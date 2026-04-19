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
    $specializare = $_POST['specializare'] ?? '';
    $descriere = $_POST['descriere'] ?? '';
    if (empty($nume) || empty($specializare)) die("Date invalide");
    $stmt = $conn->prepare("INSERT INTO medici (nume, specializare, descriere) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nume, $specializare, $descriere);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'edit') {
    $id = $_POST['id'] ?? 0;
    $nume = $_POST['nume'] ?? '';
    $specializare = $_POST['specializare'] ?? '';
    $descriere = $_POST['descriere'] ?? '';
    if ($id <= 0 || empty($nume) || empty($specializare)) die("Date invalide");
    $stmt = $conn->prepare("UPDATE medici SET nume = ?, specializare = ?, descriere = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nume, $specializare, $descriere, $id);
    $stmt->execute();
    $stmt->close();
} elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    if ($id <= 0) die("ID invalid");
    $stmt = $conn->prepare("DELETE FROM medici WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
header("Location: index.php#admin");
?>
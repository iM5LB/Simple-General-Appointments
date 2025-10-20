<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT patient_id FROM appointments WHERE id = :id");
$stmt->execute([':id' => $id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if ($appointment) {
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $_SESSION['success_message'] = "Appointment {$appointment['patient_id']} deleted successfully.";
} else {
    $_SESSION['success_message'] = "Appointment not found.";
}

header('Location: index.php');
exit;
?>
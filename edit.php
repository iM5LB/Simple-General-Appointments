<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    error_log("edit.php: No appointment ID provided");
    die("No appointment ID provided.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id");
$stmt->execute([':id' => $id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    error_log("edit.php: Appointment ID $id not found");
    die("Appointment not found.");
}

$statusArray = explode(',', $appointment['status']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = isset($_POST['status']) && is_array($_POST['status']) ? implode(',', $_POST['status']) : '';
    
    $stmt = $pdo->prepare("
        UPDATE appointments SET
            appointment_date = :appointment_date,
            day_of_week = :day_of_week,
            department = :department,
            patient_id = :patient_id,
            `procedure` = :procedure,
            status = :status
        WHERE id = :id
    ");
    $stmt->execute([
        ':appointment_date' => $_POST['appointment_date'],
        ':day_of_week' => date('l', strtotime($_POST['appointment_date'])),
        ':department' => $_POST['department'],
        ':patient_id' => $_POST['patient_id'],
        ':procedure' => $_POST['procedure'],
        ':status' => $status,
        ':id' => $id
    ]);

    $_SESSION['success_message'] = "Appointment {$appointment['patient_id']} updated successfully.";
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - Hospital Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4 mt-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary mb-0">✏️ Edit Appointment</h2>
            <button id="darkModeToggle" class="btn btn-outline-secondary">🌙</button>
        </div>
        <form method="POST" action="" class="row g-3 needs-validation" novalidate>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($appointment['id']); ?>">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="appointment_date" class="form-label">Appointment Date</label>
                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" value="<?php echo htmlspecialchars($appointment['appointment_date']); ?>" required min="<?php echo date('Y-m-d'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Select a future or current date" autofocus>
                    <div class="invalid-feedback">Please select a valid date.</div>
                </div>
                <div class="mb-4">
                    <label for="department" class="form-label">Department</label>
                    <select class="form-select" id="department" name="department" required data-bs-toggle="tooltip" data-bs-placement="top" title="Choose the relevant department">
                        <option value="ENT" <?php echo $appointment['department'] === 'ENT' ? 'selected' : ''; ?>>ENT</option>
                        <option value="Ophthalmic" <?php echo $appointment['department'] === 'Ophthalmic' ? 'selected' : ''; ?>>Ophthalmic</option>
                        <option value="Orthopedic" <?php echo $appointment['department'] === 'Orthopedic' ? 'selected' : ''; ?>>Orthopedic</option>
                        <option value="Urological" <?php echo $appointment['department'] === 'Urological' ? 'selected' : ''; ?>>Urological</option>
                        <option value="Vascular" <?php echo $appointment['department'] === 'Vascular' ? 'selected' : ''; ?>>Vascular</option>
                        <option value="Plastic" <?php echo $appointment['department'] === 'Plastic' ? 'selected' : ''; ?>>Plastic</option>
                        <option value="General Surgery (Adult)" <?php echo $appointment['department'] === 'General Surgery (Adult)' ? 'selected' : ''; ?>>General Surgery (Adult)</option>
                        <option value="General Surgery (Ped)" <?php echo $appointment['department'] === 'General Surgery (Ped)' ? 'selected' : ''; ?>>General Surgery (Ped)</option>
                        <option value="Gynecology Surgery" <?php echo $appointment['department'] === 'Gynecology Surgery' ? 'selected' : ''; ?>>Gynecology Surgery</option>
                        <option value="Gynecology (Non-Surgery)" <?php echo $appointment['department'] === 'Gynecology (Non-Surgery)' ? 'selected' : ''; ?>>Gynecology (Non-Surgery)</option>
                        <option value="Medicine (Adult)" <?php echo $appointment['department'] === 'Medicine (Adult)' ? 'selected' : ''; ?>>Medicine (Adult)</option>
                        <option value="Medicine (Ped)" <?php echo $appointment['department'] === 'Medicine (Ped)' ? 'selected' : ''; ?>>Medicine (Ped)</option>
                        <option value="Nephrology" <?php echo $appointment['department'] === 'Nephrology' ? 'selected' : ''; ?>>Nephrology</option>
                    </select>
                    <div class="invalid-feedback">Please select a department.</div>
                </div>
                <div class="mb-4">
                    <label for="patient_id" class="form-label">Patient ID</label>
                    <input type="text" class="form-control" id="patient_id" name="patient_id" value="<?php echo htmlspecialchars($appointment['patient_id']); ?>" required placeholder="e.g., P001" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter a patient ID">
                    <div class="invalid-feedback">Please enter a patient ID.</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="procedure" class="form-label">Procedure</label>
                    <input type="text" class="form-control" id="procedure" name="procedure" value="<?php echo htmlspecialchars($appointment['procedure']); ?>" required placeholder="e.g., Check-up" data-bs-toggle="tooltip" data-bs-placement="top" title="Describe the medical procedure">
                    <div class="invalid-feedback">Please enter a procedure.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Attended" id="statusAttended" <?php echo in_array('Attended', $statusArray) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusAttended">Attended</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Not Attended" id="statusNotAttended" <?php echo in_array('Not Attended', $statusArray) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusNotAttended">Not Attended</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Cancelled" id="statusCancelled" <?php echo in_array('Cancelled', $statusArray) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusCancelled">Cancelled</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Discharge" id="statusDischarge" <?php echo in_array('Discharge', $statusArray) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusDischarge">Discharge</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Admission" id="statusAdmission" <?php echo in_array('Admission', $statusArray) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusAdmission">Admission</label>
                    </div>
                    <div class="invalid-feedback">Please select at least one status.</div>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg">✔️ Update Appointment</button>
                <a href="index.php" class="btn btn-secondary btn-lg mt-3 mt-md-0 ms-md-2">❌ Cancel</a>
            </div>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        // Apply dark mode immediately on page load
        const isDarkMode = localStorage.getItem('darkMode') === 'enabled';
        if (isDarkMode) {
            document.body.classList.add('dark-mode');
        }

        // Set toggle button emoji using Unicode escape sequences
        const toggleButton = document.getElementById('darkModeToggle');
        toggleButton.textContent = isDarkMode ? '\u2600\uFE0F' : '\u{1F319}'; // ☀️ for light mode, 🌙 for dark mode

        // Dark Mode Toggle
        toggleButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDarkModeNow = document.body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDarkModeNow ? 'enabled' : 'disabled');
            toggleButton.textContent = isDarkModeNow ? '\u2600\uFE0F' : '\u{1F319}';
        });

        // Bootstrap form validation
        (function () {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
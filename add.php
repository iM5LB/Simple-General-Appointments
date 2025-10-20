<?php
require_once 'config.php';

$alertMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Handle multiple status values as comma-separated string
        $status = isset($_POST['status']) && is_array($_POST['status']) ? implode(',', $_POST['status']) : '';

        $stmt = $pdo->prepare("
            INSERT INTO appointments (
                appointment_date,
                day_of_week,
                department,
                patient_id,
                `procedure`,
                status
            ) VALUES (
                :appointment_date,
                :day_of_week,
                :department,
                :patient_id,
                :procedure,
                :status
            )
        ");

        $stmt->execute([
            ':appointment_date' => $_POST['appointment_date'],
            ':day_of_week' => date('l', strtotime($_POST['appointment_date'])),
            ':department' => $_POST['department'],
            ':patient_id' => $_POST['patient_id'],
            ':procedure' => $_POST['procedure'],
            ':status' => $status
        ]);

        $_SESSION['success_message'] = "Appointment {$_POST['patient_id']} added successfully.";
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $alertMessage = "Error adding appointment: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appointment - Hospital Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4 mt-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary mb-0">➕ Add New Appointment</h2>
            <button id="darkModeToggle" class="btn btn-outline-secondary">🌙</button>
        </div>
        <?php if ($alertMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($alertMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="row g-3 needs-validation" novalidate>
            <div class="col-md-6">
            <div class="mb-4">
                    <label for="appointment_date" class="form-label">Appointment Date</label>
                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Select a future or current date" autofocus>
                    <div class="invalid-feedback">Please select a valid date.</div>
                </div>
                <div class="mb-4">
                    <label for="department" class="form-label">Department</label>
                    <select class="form-select" id="department" name="department" required data-bs-toggle="tooltip" data-bs-placement="top" title="Choose the relevant department">
                        <option value="ENT">ENT</option>
                        <option value="Ophthalmic">Ophthalmic</option>
                        <option value="Orthopedic">Orthopedic</option>
                        <option value="Urological">Urological</option>
                        <option value="Vascular">Vascular</option>
                        <option value="Plastic">Plastic</option>
                        <option value="General Surgery (Adult)">General Surgery (Adult)</option>
                        <option value="General Surgery (Ped)">General Surgery (Ped)</option>
                        <option value="Gynecology Surgery">Gynecology Surgery</option>
                        <option value="Gynecology (Non-Surgery)">Gynecology (Non-Surgery)</option>
                        <option value="Medicine (Adult)">Medicine (Adult)</option>
                        <option value="Medicine (Ped)">Medicine (Ped)</option>
                        <option value="Nephrology">Nephrology</option>
                    </select>
                    <div class="invalid-feedback">Please select a department.</div>
                </div>
                <div class="mb-4">
                    <label for="patient_id" class="form-label">Patient ID</label>
                    <input type="text" class="form-control" id="patient_id" name="patient_id" required placeholder="e.g., P001" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter a patient ID">
                    <div class="invalid-feedback">Please enter a patient ID.</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="procedure" class="form-label">Procedure</label>
                    <input type="text" class="form-control" id="procedure" name="procedure" required placeholder="e.g., Check-up" data-bs-toggle="tooltip" data-bs-placement="top" title="Describe the medical procedure">
                    <div class="invalid-feedback">Please enter a procedure.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Attended" id="statusAttended">
                        <label class="form-check-label" for="statusAttended">Attended</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Not Attended" id="statusNotAttended">
                        <label class="form-check-label" for="statusNotAttended">Not Attended</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Cancelled" id="statusCancelled">
                        <label class="form-check-label" for="statusCancelled">Cancelled</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Discharge" id="statusDischarge">
                        <label class="form-check-label" for="statusDischarge">Discharge</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status[]" value="Admission" id="statusAdmission">
                        <label class="form-check-label" for="statusAdmission">Admission</label>
                    </div>
                    <div class="invalid-feedback">Please select at least one status.</div>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg">✔️ Add Appointment</button>
                <a href="index.php" class="btn btn-secondary btn-lg mt-3 mt-md-0 ms-md-2">⬅️ Back to List</a>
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
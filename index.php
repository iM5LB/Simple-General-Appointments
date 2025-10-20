<?php
require_once 'config.php';

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filters
$filterDate = isset($_GET['date']) ? $_GET['date'] : ''; // Full date, e.g., '2025-03-12'
$filterMonth = $filterDate ? date('m', strtotime($filterDate)) : ''; // Extract month, e.g., '03'
$filterYear = $filterDate ? date('Y', strtotime($filterDate)) : ''; // Extract year, e.g., '2025'
$department = isset($_GET['department']) ? $_GET['department'] : 'all';
$patient_id = isset($_GET['patient_id']) ? $_GET['patient_id'] : '';

// Build the query with filters
$query = "SELECT * FROM appointments WHERE 1=1";
$countQuery = "SELECT COUNT(*) FROM appointments WHERE 1=1";
$params = [];

if ($department !== 'all') {
    $query .= " AND department = :department";
    $countQuery .= " AND department = :department";
    $params[':department'] = $department;
}

if ($filterMonth && $filterYear) {
    $query .= " AND MONTH(appointment_date) = :month AND YEAR(appointment_date) = :year";
    $countQuery .= " AND MONTH(appointment_date) = :month AND YEAR(appointment_date) = :year";
    $params[':month'] = (int)$filterMonth; // Cast to integer to remove leading zero
    $params[':year'] = (int)$filterYear;
}

if ($patient_id) {
    $query .= " AND patient_id = :patient_id";
    $countQuery .= " AND patient_id = :patient_id";
    $params[':patient_id'] = $patient_id;
}

// Get total records for pagination
$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$totalRecords = $stmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// Fetch appointments with pagination
$query .= " ORDER BY appointment_date LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total patients (all, including duplicates)
$totalPatients = $pdo->query("SELECT COUNT(patient_id) as total_patients FROM appointments WHERE patient_id != 'TBD'")->fetch(PDO::FETCH_ASSOC)['total_patients'];

// Calculate totals by month and overall status counts
$totals = [];
$monthlyPatients = [];
$statusOptions = ['Admission', 'Attended', 'Not Attended', 'Cancelled', 'Discharge'];
$overallStatusTotals = array_fill_keys($statusOptions, 0);

foreach ($appointments as $appt) {
    $monthKey = date('Y-m', strtotime($appt['appointment_date']));
    if (!isset($totals[$monthKey])) {
        $totals[$monthKey] = array_fill_keys($statusOptions, 0);
        $totals[$monthKey]['patients'] = 0;
    }
    $statuses = explode(',', $appt['status']);
    foreach ($statuses as $status) {
        if (in_array($status, $statusOptions)) {
            $totals[$monthKey][$status]++;
            $overallStatusTotals[$status]++;
        }
    }
    if ($appt['patient_id'] != 'TBD') {
        $totals[$monthKey]['patients']++;
    }
    $monthlyPatients[$monthKey] = $totals[$monthKey]['patients'];
}

// Export to CSV
if (isset($_GET['export'])) {
    $exportStmt = $pdo->prepare(str_replace("LIMIT :limit OFFSET :offset", "", $query));
    foreach ($params as $key => $value) {
        $exportStmt->bindValue($key, $value);
    }
    $exportStmt->execute();
    $exportData = $exportStmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="appointments.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date', 'Day', 'Department', 'Patient ID', 'Procedure', 'Admission', 'Attended', 'Not Attended', 'Cancelled', 'Discharge']);
    foreach ($exportData as $row) {
        $statuses = explode(',', $row['status']);
        fputcsv($output, [
            $row['appointment_date'],
            $row['day_of_week'],
            $row['department'],
            $row['patient_id'],
            $row['procedure'],
            in_array('Admission', $statuses) ? 'Yes' : 'No',
            in_array('Attended', $statuses) ? 'Yes' : 'No',
            in_array('Not Attended', $statuses) ? 'Yes' : 'No',
            in_array('Cancelled', $statuses) ? 'Yes' : 'No',
            in_array('Discharge', $statuses) ? 'Yes' : 'No'
        ]);
    }
    fclose($output);
    exit;
}

// Get success message from session
$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
unset($_SESSION['success_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Dashboard - Hospital Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        th, td {
            text-align: center;
            vertical-align: middle;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        @media (max-width: 768px) {
            .btn-lg {
                font-size: 0.95rem;
                padding: 8px 16px;
            }
            .table {
                font-size: 0.85rem;
            }
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary mb-0">Appointments Dashboard</h2>
            <button id="darkModeToggle" class="btn btn-outline-secondary"></button>
        </div>
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($successMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <div class="card p-3 p-md-4 shadow-sm">
            <p class="lead total-patients" id="total-patients"><strong>Total Patients: <?php echo htmlspecialchars($totalPatients); ?></strong></p>
            <div class="row g-2 mb-4">
                <div class="col-12 col-md-auto">
                    <a href="add.php" class="btn btn-primary btn-lg w-100">➕ Add New Appointment</a>
                </div>
                <div class="col-12 col-md-auto">
                    <a href="?export=true<?php echo htmlspecialchars('&department=' . urlencode($department) . '&date=' . urlencode($filterDate) . '&patient_id=' . urlencode($patient_id)); ?>" class="btn btn-success btn-lg w-100">📊 Export to CSV</a>
                </div>
                <div class="col-12 col-md-auto ms-md-auto">
                    <a href="logout.php" class="btn btn-danger btn-lg w-100" onclick="return confirm('Are you sure you want to logout?')">🚪 Logout</a>
                </div>
            </div>

            <!-- Filters -->
            <form method="GET" action="" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="department" class="form-label">Department</label>
                        <select class="form-select" id="department" name="department" onchange="this.form.submit()">
                            <option value="all" <?php echo $department === 'all' ? 'selected' : ''; ?>>All</option>
                            <option value="Enrt" <?php echo $department === 'Enrt' ? 'selected' : ''; ?>>Enrt</option>
                            <option value="Ophthalmic" <?php echo $department === 'Ophthalmic' ? 'selected' : ''; ?>>Ophthalmic</option>
                            <option value="Orthopedic" <?php echo $department === 'Orthopedic' ? 'selected' : ''; ?>>Orthopedic</option>
                            <option value="Urological" <?php echo $department === 'Urological' ? 'selected' : ''; ?>>Urological</option>
                            <option value="Vascular" <?php echo $department === 'Vascular' ? 'selected' : ''; ?>>Vascular</option>
                            <option value="Plastic" <?php echo $department === 'Plastic' ? 'selected' : ''; ?>>Plastic</option>
                            <option value="General Surgery (Adult)" <?php echo $department === 'General Surgery (Adult)' ? 'selected' : ''; ?>>General Surgery (Adult)</option>
                            <option value="General Surgery (Ped)" <?php echo $department === 'General Surgery (Ped)' ? 'selected' : ''; ?>>General Surgery (Ped)</option>
                            <option value="Gynecology Surgery" <?php echo $department === 'Gynecology Surgery' ? 'selected' : ''; ?>>Gynecology Surgery</option>
                            <option value="Gynecology (Non-Surgery)" <?php echo $department === 'Gynecology (Non-Surgery)' ? 'selected' : ''; ?>>Gynecology (Non-Surgery)</option>
                            <option value="Medicine (Adult)" <?php echo $department === 'Medicine (Adult)' ? 'selected' : ''; ?>>Medicine (Adult)</option>
                            <option value="Medicine (Ped)" <?php echo $department === 'Medicine (Ped)' ? 'selected' : ''; ?>>Medicine (Ped)</option>
                            <option value="Neurology" <?php echo $department === 'Neurology' ? 'selected' : ''; ?>>Neurology</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="date" class="form-label">Month and Year</label>
                        <input type="date" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($filterDate); ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <label for="patient_id" class="form-label">Patient ID</label>
                        <input type="text" class="form-control" id="patient_id" name="patient_id" value="<?php echo htmlspecialchars($patient_id); ?>" placeholder="e.g., P001">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-lg">Filter</button>
                    </div>
                </div>
            </form>

            <!-- Appointments Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Department</th>
                            <th>Patient ID</th>
                            <th>Procedure</th>
                            <th>Admission</th>
                            <th>Attended</th>
                            <th>Not Attended</th>
                            <th>Cancelled</th>
                            <th>Discharge</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $currentMonth = '';
                        foreach ($appointments as $appt):
                            $monthKey = date('Y-m', strtotime($appt['appointment_date']));
                            if ($monthKey !== $currentMonth && $currentMonth !== '') {
                                echo "<tr><td colspan='11'><strong>Total for " . htmlspecialchars($currentMonth) . ":</strong> ";
                                foreach ($statusOptions as $status) {
                                    echo htmlspecialchars("$status: {$totals[$currentMonth][$status]}, ");
                                }
                                echo "Patients: " . htmlspecialchars($monthlyPatients[$currentMonth]) . "</td></tr>";
                            }
                            $currentMonth = $monthKey;
                            $statuses = explode(',', $appt['status']);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($appt['day_of_week']); ?></td>
                            <td><?php echo htmlspecialchars($appt['department']); ?></td>
                            <td><?php echo htmlspecialchars($appt['patient_id']); ?></td>
                            <td><?php echo htmlspecialchars($appt['procedure']); ?></td>
                            <td style="color: <?php echo in_array('Admission', $statuses) ? 'green' : 'red'; ?>;">
                                <?php echo in_array('Admission', $statuses) ? 'Yes' : 'No'; ?>
                            </td>
                            <td style="color: <?php echo in_array('Attended', $statuses) ? 'green' : 'red'; ?>;">
                                <?php echo in_array('Attended', $statuses) ? 'Yes' : 'No'; ?>
                            </td>
                            <td style="color: <?php echo in_array('Not Attended', $statuses) ? 'green' : 'red'; ?>;">
                                <?php echo in_array('Not Attended', $statuses) ? 'Yes' : 'No'; ?>
                            </td>
                            <td style="color: <?php echo in_array('Cancelled', $statuses) ? 'green' : 'red'; ?>;">
                                <?php echo in_array('Cancelled', $statuses) ? 'Yes' : 'No'; ?>
                            </td>
                            <td style="color: <?php echo in_array('Discharge', $statuses) ? 'green' : 'red'; ?>;">
                                <?php echo in_array('Discharge', $statuses) ? 'Yes' : 'No'; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo htmlspecialchars($appt['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete.php?id=<?php echo htmlspecialchars($appt['id']); ?>" class="btn btn-danger btn-sm ms-2" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if ($currentMonth): ?>
                        <tr><td colspan="11"><strong>Total for <?php echo htmlspecialchars($currentMonth); ?>:</strong> 
                            <?php 
                            foreach ($statusOptions as $status) {
                                echo htmlspecialchars("$status: {$totals[$currentMonth][$status]}, ");
                            }
                            echo "Patients: " . htmlspecialchars($monthlyPatients[$currentMonth]);
                            ?>
                        </td></tr>
                        <?php endif; ?>
                        <!-- Overall Totals -->
                        <tr><td colspan="11"><strong>Overall Totals:</strong> 
                            <?php 
                            foreach ($statusOptions as $status) {
                                echo htmlspecialchars("$status: {$overallStatusTotals[$status]}, ");
                            }
                            echo "Total Patients: " . htmlspecialchars($totalPatients);
                            ?>
                        </td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-4">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&department=<?php echo urlencode($department); ?>&date=<?php echo urlencode($filterDate); ?>&patient_id=<?php echo urlencode($patient_id); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        // Apply dark mode immediately on page load
        const isDarkMode = localStorage.getItem('darkMode') === 'enabled';
        const totalPatientsElement = document.getElementById('total-patients');
        if (isDarkMode) {
            document.body.classList.add('dark-mode');
            totalPatientsElement.style.color = '#ffffff'; 
        } else {
            totalPatientsElement.style.color = '#212529';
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
            totalPatientsElement.style.color = isDarkModeNow ? '#ffffff' : '#212529';
        });

        // Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
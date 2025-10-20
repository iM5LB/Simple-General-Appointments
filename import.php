<?php
require_once 'config.php';

// Function to clean and format date
function cleanDate($dateStr) {
    $date = DateTime::createFromFormat('Y-m-d H:i:s', trim($dateStr));
    return $date ? $date->format('Y-m-d') : null;
}

// Read the CSV file (adjust path as needed)
$file = 'schedule.csv';
if (($handle = fopen($file, 'r')) !== FALSE) {
    $header = fgetcsv($handle, 1000, "\t"); // Tab-separated values
    $row = 0;

    while (($cols = fgetcsv($handle, 1000, "\t")) !== FALSE) {
        $row++;
        if (count($cols) < 9) continue; // Skip incomplete rows
        if ($cols[0] === 'Date' || $cols[0] === '') continue; // Skip headers and empty rows

        $date = cleanDate($cols[0]);
        if (!$date) continue;

        $day = trim($cols[1]);
        $department = 'General';
        $patient_id = 'TBD';
        $procedure = 'TBD';
        $status = 'Scheduled';

        try {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (
                    appointment_date, day_of_week, department, patient_id, `procedure`, status, admission, discharge
                ) VALUES (
                    :appointment_date, :day_of_week, :department, :patient_id, :procedure, :status, :admission, :discharge
                )
            ");
            $stmt->execute([
                ':appointment_date' => $date,
                ':day_of_week' => $day,
                ':department' => $department,
                ':patient_id' => $patient_id,
                ':procedure' => $procedure,
                ':status' => $status,
                ':admission' => null,
                ':discharge' => null
            ]);
        } catch (PDOException $e) {
            echo "Error on row $row: " . $e->getMessage() . "<br>";
        }
    }
    fclose($handle);
    echo "Import completed successfully!";
} else {
    echo "Unable to open file.";
}
?>
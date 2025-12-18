<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csvFile'])) {
    $file = $_FILES['csvFile'];
    
    if ($file['error'] === 0) {
        $filename = $file['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (strtolower($ext) === 'csv') {
            echo "<div class='table-responsive'>";
            echo "<table style='width: 100%; border-collapse: collapse; font-size: 0.875rem;'>";
            if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                $isHeader = true;
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    echo "<tr>";
                    foreach ($data as $cell) {
                        if ($isHeader) {
                            echo "<th style='text-align: left; padding: 0.75rem; border-bottom: 2px solid #e8eaed; color: #6b7280; font-weight: 600;'>" . htmlspecialchars($cell) . "</th>";
                        } else {
                            echo "<td style='padding: 0.75rem; border-bottom: 1px solid #e8eaed;'>" . htmlspecialchars($cell) . "</td>";
                        }
                    }
                    echo "</tr>";
                    $isHeader = false;
                }
                fclose($handle);
            }
            echo "</table>";
            echo "</div>";
        } else {
            echo "<div class='error-msg' style='color: #ef4444; padding: 1rem; border: 1px solid #fee2e2; background: #fef2f2; border-radius: 8px; margin-top: 1rem;'>
                    <i class='fa-solid fa-circle-exclamation'></i> Please upload a valid CSV file.
                  </div>";
        }
    } else {
        echo "<div class='error-msg' style='color: #ef4444; padding: 1rem; border: 1px solid #fee2e2; background: #fef2f2; border-radius: 8px; margin-top: 1rem;'>
                <i class='fa-solid fa-circle-exclamation'></i> Error uploading file.
              </div>";
    }
}
?>

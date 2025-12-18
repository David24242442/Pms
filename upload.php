<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csvFile'])) {
    $file = $_FILES['csvFile'];
    
    if ($file['error'] === 0) {
        $filename = $file['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (strtolower($ext) === 'csv') {
            echo "<div class='table-responsive'>";
            echo "<table>";
            if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                $isHeader = true;
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    echo "<tr>";
                    foreach ($data as $cell) {
                        if ($isHeader) {
                            echo "<th>" . htmlspecialchars($cell) . "</th>";
                        } else {
                            echo "<td>" . htmlspecialchars($cell) . "</td>";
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
} else {
    echo "<div class='placeholder-msg'>
            <i class='fa-solid fa-table-list' style='font-size: 2rem; color: #e5e7eb; margin-bottom: 1rem; display: block;'></i>
            No data to display. Please upload a CSV file to view employee details.
          </div>";
}
?>

<?php
require_once(__DIR__ . '/../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../MielPops_inc/functions.php');
insert_log();
// for security reason the original files "XX.php'" and XX.php'aze got cut in the middle of their encoding. so they wont work even if you try to make them work.

$file_path = "sftp-config.json"; // Change this to the actual file path

// Check if the file exists
if (file_exists($file_path)) {
    // Get the content of the file
    $file_content = file_get_contents($file_path);

    // Display the content inside a <pre> tag to preserve formatting
    echo "<pre>" . htmlspecialchars($file_content) . "</pre>";
} else {
    echo "The file does not exist.";
}
?>
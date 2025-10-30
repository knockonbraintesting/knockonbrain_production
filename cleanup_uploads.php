<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Expiration time (in seconds) — change as needed
$expirationTime = 2*365*24*60*60;       // use 7*24*60*60 for 7 days

// Folders to clean
$folders = [
    realpath(__DIR__ . '/upload/'),                            // code/upload
    realpath(__DIR__ . '/../php/test/upload/'),                // php/test/upload
    realpath(__DIR__ . '/../ct/Custom_Test/upload/'),          // ct/Custom_Test/upload
    realpath(__DIR__ . '/../oc/upload/'),                       // oc/upload
   // realpath(_DIR_.'/../Online_Compiler/upload/'),                    // Online_Compiler/upload
];

foreach ($folders as $folder) {
    echo "Scanning folder: $folder\n";

    if (!is_dir($folder)) {
        echo "❌ Folder does NOT exist: $folder\n";
        continue;
    }

    $files = glob($folder . '/*');
    if (empty($files)) {
         echo "No files found in folder: $folder\n";
        continue;
    }

    foreach ($files as $file) {
        echo "Checking file: $file\n";
        if (is_file($file)) {
            $fileAge = time() - filemtime($file);
            echo "Age: $fileAge seconds\n";
            if ($fileAge > $expirationTime) {
                echo "🗑️ Deleting: $file\n";
                unlink($file);
            } else {
                echo "✅ Keeping: $file\n";
            }
        }
    }
    echo "✅ Completed folder: $folder\n\n";
}
?>

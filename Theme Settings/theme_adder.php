<?php
$uploadDir = __DIR__ . '/Theme List/';
$csvFile = __DIR__ . '/theme_names.csv';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['themeFile'])) {
    $file = $_FILES['themeFile'];

    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($fileExt !== 'css') {
        echo "<script>alert('Operation Aborted: Only .css files are allowed.'); window.location.href = '../Admin/admin_dashboard.php';</script>";
        exit;
    }

    $fileName = basename($file['name']);
    $targetPath = $uploadDir . $fileName;

    if (file_exists($targetPath)) {
        echo "<script>alert('Operation Aborted: Theme Name already exists!'); window.location.href = '../Admin/admin_dashboard.php';</script>";
        exit;
    }

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        echo "<script>alert('Operation Successful: Theme Added to Collection successfully!'); window.location.href = '../Admin/admin_dashboard.php';</script>";

        $cssFiles = array_filter(scandir($uploadDir), function($f) use ($uploadDir) {
            return is_file($uploadDir . $f) && pathinfo($f, PATHINFO_EXTENSION) === 'css';
        });
        $cssFiles = array_values($cssFiles);

        $csvHandle = fopen($csvFile, 'w');
        if ($csvHandle) {
            $lastIndex = count($cssFiles) - 1;
            foreach ($cssFiles as $index => $cssFile) {
                if ($index === $lastIndex) {
                    fwrite($csvHandle, $cssFile);
                } else {
                    fwrite($csvHandle, $cssFile . ",\n");
                }
            }
            fclose($csvHandle);
        } else {
            echo "<script>alert('Error writing to CSV file.'); window.location.href = '../Admin/admin_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Error uploading file.'); window.location.href = '../Admin/admin_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('No file uploaded.'); window.location.href = '../Admin/admin_dashboard.php';</script>";
}
?>

<?php
$uploadDir = __DIR__ . '/Story List/';
$csvFile = __DIR__ . '/story_names.csv';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['themeFile'])) {
    $file = $_FILES['themeFile'];

    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($fileExt !== 'txt') {
        echo "<script>alert('Operation Aborted: Only .txt files are allowed.'); window.location.href = '../Admin/admin_dashboard.php';</script>";
        exit;
    }

    $fileName = basename($file['name']);
    $targetPath = $uploadDir . $fileName;

    if (file_exists($targetPath)) {
        echo "<script>alert('Operation Aborted: Story Name already exists!'); window.location.href = '../Admin/admin_dashboard.php';</script>";
        exit;
    }

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        echo "<script>alert('Operation Successful: Story added to collection successfully!'); window.location.href = '../Admin/admin_dashboard.php';</script>";

        $storyFiles = array_filter(scandir($uploadDir), function($f) use ($uploadDir) {
            return is_file($uploadDir . $f) && pathinfo($f, PATHINFO_EXTENSION) === 'txt';
        });
        $storyFiles = array_values($storyFiles);

        $csvHandle = fopen($csvFile, 'w');
        if ($csvHandle) {
            $lastIndex = count($storyFiles) - 1;
            foreach ($storyFiles as $index => $storyFile) {
                if ($index === $lastIndex) {
                    fwrite($csvHandle, $storyFile);
                } else {
                    fwrite($csvHandle, $storyFile . ",\n");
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

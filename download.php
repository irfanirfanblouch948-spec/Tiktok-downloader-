<?php
if (isset($_GET['file']) && isset($_GET['name'])) {
    $fileUrl = urldecode($_GET['file']);
    $fileName = basename($_GET['name']);

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=\"$fileName\"");
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    readfile($fileUrl);
    exit;
} else {
    echo "Invalid download link.";
}
?>

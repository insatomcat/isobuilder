<?php
require_once 'config.php';
requireAuth();

// Release the session lock now: PHP holds it until the script ends, so a
// long readfile() would block every other request from the same user.
session_write_close();

$buildId = $_GET['id'] ?? '';
if (empty($buildId)) {
    die('Build ID manquant');
}

$buildPath = BUILDS_PATH . '/' . $buildId;
if (!is_dir($buildPath)) {
    die('Build introuvable');
}

$config = loadBuildConfig($buildPath);
$artifact = getBuildArtifactInfo($buildPath, $config);
$downloadType = $_GET['type'] ?? 'disk';

if ($downloadType === 'xml') {
    if ($artifact['target'] !== 'qcow2' || empty($artifact['has_xml'])) {
        die('XML libvirt non disponible');
    }
    if (!file_exists($artifact['file'])) {
        die('QCOW2 non disponible');
    }

    $libvirt = getLibvirtOptionsFromConfig($config, $buildId);
    sendLibvirtXmlDownload($libvirt, $buildId);
}

if (!file_exists($artifact['file'])) {
    die($artifact['target'] === 'qcow2' ? 'QCOW2 non disponible' : 'ISO non disponible');
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $artifact['download_filename'] . '"');
header('Content-Length: ' . filesize($artifact['file']));
while (ob_get_level() > 0) {
    ob_end_clean();
}
readfile($artifact['file']);
exit;

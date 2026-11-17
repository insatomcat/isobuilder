<?php
require_once 'config.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$buildId = $_POST['id'] ?? '';
$returnTo = ($_POST['return'] ?? '') === 'logs' ? 'logs' : 'dashboard';

if (!isValidBuildId($buildId) || !is_dir(BUILDS_PATH . '/' . $buildId)) {
    header('Location: dashboard.php?error=build_not_found');
    exit;
}

$buildPath = BUILDS_PATH . '/' . $buildId;
$config = loadBuildConfig($buildPath);
if (($config['user'] ?? null) !== $_SESSION['username']) {
    header('Location: dashboard.php?error=build_not_authorized');
    exit;
}

// L'annulation peut prendre quelques secondes (kill des processus et des
// conteneurs) : libérer le verrou de session pour ne pas bloquer les autres
// onglets de l'utilisateur.
$username = $_SESSION['username'];
session_write_close();

$cancelled = cancelBuild($buildId, $username);

if ($returnTo === 'logs') {
    header('Location: stream_logs.php?id=' . urlencode($buildId));
} else {
    header('Location: dashboard.php?' . ($cancelled ? 'cancelled=1' : 'error=build_not_cancellable'));
}
exit;

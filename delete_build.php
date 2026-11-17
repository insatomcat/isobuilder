<?php
require_once 'config.php';
requireAuth();

$buildId = $_GET['id'] ?? '';
if (empty($buildId)) {
    header('Location: dashboard.php?error=build_id_missing');
    exit;
}
if (!isValidBuildId($buildId)) {
    header('Location: dashboard.php?error=build_not_found');
    exit;
}

$buildPath = BUILDS_PATH . '/' . $buildId;
$configFile = $buildPath . '/config.json';

// Vérifier que la build existe
if (!is_dir($buildPath)) {
    header('Location: dashboard.php?error=build_not_found');
    exit;
}

// Vérifier que la build appartient à l'utilisateur actuel
$isUserBuild = false;
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true);
    if (isset($config['user']) && $config['user'] === $_SESSION['username']) {
        $isUserBuild = true;
    }
}

if (!$isUserBuild) {
    header('Location: dashboard.php?error=build_not_authorized');
    exit;
}

// Annuler la build si elle est en attente ou en cours (sans effet sinon),
// en attendant que run_build.sh ait fini avant de supprimer son répertoire
cancelBuild($buildId, $_SESSION['username'], true);

// Supprimer le répertoire de build
require_once 'auth.php'; // Pour avoir accès à deleteDirectory
deleteDirectory($buildPath);

header('Location: dashboard.php?deleted=1');
exit;
?>

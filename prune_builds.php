<?php
/**
 * Script CLI appliquant la politique de rétention des builds (pruneBuilds()).
 * Appelé par run_build.sh au début et à la fin de chaque build.
 */

require_once __DIR__ . '/config.php';

foreach (pruneBuilds() as $buildId) {
    echo "Pruned old build $buildId\n";
}
exit(0);

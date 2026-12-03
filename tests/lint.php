<?php

$racine  = dirname(__DIR__);
$ignores = ['.git', '.github', 'vendor', 'node_modules', 'tests'];
$erreurs = 0;
$total   = 0;

$it = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS),
        fn($f) => !($f->isDir() && in_array($f->getFilename(), $ignores, true))
    )
);

exec('node --version 2>&1', $o, $codeNode);
$nodeOk = ($codeNode === 0);

foreach ($it as $fichier) {
    if (!$fichier->isFile()) continue;
    $chemin = $fichier->getPathname();
    $nom    = substr($chemin, strlen($racine) + 1);
    $ext    = strtolower($fichier->getExtension());
    $ok     = true;
    $msg    = '';

    if ($ext === 'php') {
        exec('php -l ' . escapeshellarg($chemin) . ' 2>&1', $sortie, $code);
        $ok = ($code === 0);
        $msg = implode("\n", $sortie);
        $sortie = [];
    } elseif ($ext === 'js' && $nodeOk) {
        exec('node --check ' . escapeshellarg($chemin) . ' 2>&1', $sortie, $code);
        $ok = ($code === 0);
        $msg = implode("\n", $sortie);
        $sortie = [];
    } elseif ($ext === 'css') {
        $css = preg_replace('#/\*.*?\*/#s', '', file_get_contents($chemin)); 
        $ouvertes = substr_count($css, '{');
        $fermees  = substr_count($css, '}');
        $ok = ($ouvertes === $fermees);
        $msg = "accolades non equilibrees : $ouvertes '{' pour $fermees '}'";
    } else {
        continue;
    }

    $total++;
    if ($ok) {
        echo "OK     $nom\n";
    } else {
        echo "ERREUR $nom\n       $msg\n";
        $erreurs++;
    }
}

echo "\n$total fichier(s) verifie(s), $erreurs erreur(s).\n";
exit($erreurs > 0 ? 1 : 0);
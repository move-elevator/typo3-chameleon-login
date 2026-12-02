<?php

declare(strict_types=1);

use Composer\Autoload;
use ShipMonk\ComposerDependencyAnalyser;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

$rootPath = \dirname(__DIR__, 2);

/** @var Autoload\ClassLoader $loader */
$loader = require $rootPath.'/vendor/autoload.php';
$loader->register();

$configuration = new ComposerDependencyAnalyser\Config\Configuration();
$configuration
    ->addPathToScan($rootPath.'/Configuration', false)
    ->addPathsToExclude([
        $rootPath.'/Tests/CGL',
    ])
    // On TYPO3 v14 the upgrade wizard API of EXT:install is provided by EXT:core as a
    // deprecation layer, so no usage is found. TYPO3 v13 needs the package.
    ->ignoreErrorsOnPackage('typo3/cms-install', [ErrorType::UNUSED_DEPENDENCY])
;

return $configuration;

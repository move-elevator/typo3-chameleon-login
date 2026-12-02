<?php

declare(strict_types=1);

use MoveElevator\Typo3ChameleonLogin\Resource\ImageUriResolverInterface;
use MoveElevator\Typo3ChameleonLogin\Resource\Typo3V13\ImageUriResolver as ImageUriResolverV13;
use MoveElevator\Typo3ChameleonLogin\Resource\Typo3V14\ImageUriResolver as ImageUriResolverV14;
use MoveElevator\Typo3ChameleonLogin\Upgrades\Typo3V13\SeasonRootLevelMigration as SeasonRootLevelMigrationV13;
use MoveElevator\Typo3ChameleonLogin\Upgrades\Typo3V14\SeasonRootLevelMigration as SeasonRootLevelMigrationV14;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use TYPO3\CMS\Core\Information\Typo3Version;

/*
 * Registers the implementations that only exist for one TYPO3 version. The container
 * reflects every service it registers, so the non-matching ones must stay unregistered:
 * they reference core classes that the running version does not ship.
 */
return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->private();

    $isVersion14 = new Typo3Version()->getMajorVersion() >= 14;

    $services->set(
        ImageUriResolverInterface::class,
        $isVersion14 ? ImageUriResolverV14::class : ImageUriResolverV13::class,
    );
    $services->set(
        $isVersion14 ? SeasonRootLevelMigrationV14::class : SeasonRootLevelMigrationV13::class,
    );
};

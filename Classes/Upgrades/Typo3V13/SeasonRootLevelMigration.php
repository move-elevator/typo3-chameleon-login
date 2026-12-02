<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Upgrades\Typo3V13;

use MoveElevator\Typo3ChameleonLogin\Upgrades\SeasonRootLevelMigrationTrait;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\{DatabaseUpdatedPrerequisite, UpgradeWizardInterface};

#[UpgradeWizard(self::IDENTIFIER)]
final readonly class SeasonRootLevelMigration implements UpgradeWizardInterface
{
    use SeasonRootLevelMigrationTrait;

    public function getPrerequisites(): array
    {
        return [DatabaseUpdatedPrerequisite::class];
    }
}

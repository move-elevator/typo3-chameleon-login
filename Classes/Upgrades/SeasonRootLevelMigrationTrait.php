<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Upgrades;

use MoveElevator\Typo3ChameleonLogin\Season\SeasonRepository;
use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * The wizard interface and its prerequisites moved from EXT:install to EXT:core in TYPO3 v14,
 * so the logic is shared by one implementation per supported version.
 */
trait SeasonRootLevelMigrationTrait
{
    public const string IDENTIFIER = 'typo3ChameleonLogin_seasonRootLevelMigration';

    public function __construct(
        private readonly ConnectionPool $connectionPool,
    ) {}

    public function getTitle(): string
    {
        return 'Move login seasons to the root level';
    }

    public function getDescription(): string
    {
        return 'Login seasons are managed in the module "Login seasons" and no longer need a sys folder. '
            .'This moves all seasons and their file references to the root level (pid 0).';
    }

    public function updateNecessary(): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(SeasonRepository::TABLE);
        $queryBuilder->getRestrictions()->removeAll();

        return (int) $queryBuilder
            ->count('uid')
            ->from(SeasonRepository::TABLE)
            ->where($queryBuilder->expr()->neq('pid', 0))
            ->executeQuery()
            ->fetchOne() > 0;
    }

    public function executeUpdate(): bool
    {
        $this->moveToRootLevel(SeasonRepository::TABLE);
        $this->moveToRootLevel('sys_file_reference', SeasonRepository::TABLE);

        return true;
    }

    private function moveToRootLevel(string $table, ?string $foreignTable = null): void
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->getRestrictions()->removeAll();
        $queryBuilder
            ->update($table)
            ->set('pid', 0)
            ->where($queryBuilder->expr()->neq('pid', 0));
        if (null !== $foreignTable) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter($foreignTable)),
            );
        }
        $queryBuilder->executeStatement();
    }
}

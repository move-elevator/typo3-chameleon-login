<?php

declare(strict_types=1);

use MoveElevator\Typo3ChameleonLogin\Controller\SeasonModuleController;

return [
    SeasonModuleController::MODULE => [
        'parent' => 'site',
        'access' => 'user',
        'workspaces' => 'live',
        'path' => '/module/site/login-seasons',
        'icon' => 'EXT:typo3_chameleon_login/Resources/Public/Icons/module-seasons.svg',
        'labels' => [
            'title' => 'LLL:EXT:typo3_chameleon_login/Resources/Private/Language/module.xlf:title',
            'description' => 'LLL:EXT:typo3_chameleon_login/Resources/Private/Language/module.xlf:description',
            'shortDescription' => 'LLL:EXT:typo3_chameleon_login/Resources/Private/Language/module.xlf:short_description',
        ],
        'routes' => [
            '_default' => [
                'target' => SeasonModuleController::class.'::handleRequest',
            ],
        ],
    ],
];

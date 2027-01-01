<?php

declare(strict_types=1);

use KonradMichalik\PhpCsFixerPreset\Config;
use KonradMichalik\PhpCsFixerPreset\Rules\Set\RuleSet;
use Symfony\Component\Finder\Finder;

$rootPath = \dirname(__DIR__, 2);

return Config::create()
    ->withRule(
        RuleSet::fromArray([
            'global_namespace_import' => [
                'import_classes' => true,
                'import_functions' => true,
                'import_constants' => true,
            ],
            'native_function_invocation' => [
                'include' => ['@all'],
            ],
        ]),
    )
    ->withFinder(
        static fn (Finder $finder) => $finder->in($rootPath),
    );

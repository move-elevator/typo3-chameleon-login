<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Resource\FileType;

$ll = 'LLL:EXT:typo3_chameleon_login/Resources/Private/Language/locallang_db.xlf:';

// Only the focus area is used: the login delivers the original file, so a crop is not applied.
$backgroundImageChildTca = [
    'columns' => [
        'crop' => [
            'label' => $ll.'season.image.focusArea',
            'description' => $ll.'season.image.focusArea.description',
            'config' => [
                'cropVariants' => [
                    'default' => [
                        'title' => $ll.'season.image.focusArea',
                        'allowedAspectRatios' => [
                            'NaN' => [
                                'title' => 'LLL:EXT:core/Resources/Private/Language/locallang_wizards.xlf:imwizard.ratio.free',
                                'value' => 0.0,
                            ],
                        ],
                        'selectedRatio' => 'NaN',
                        'cropArea' => ['x' => 0.0, 'y' => 0.0, 'width' => 1.0, 'height' => 1.0],
                        'focusArea' => ['x' => 1 / 3, 'y' => 1 / 3, 'width' => 1 / 3, 'height' => 1 / 3],
                    ],
                ],
            ],
        ],
    ],
    'types' => [
        '0' => ['showitem' => 'crop, --palette--;;filePalette'],
        FileType::IMAGE->value => ['showitem' => 'crop, --palette--;;filePalette'],
    ],
];

return [
    'ctrl' => [
        'title' => $ll.'season',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'default_sortby' => 'priority DESC, uid ASC',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'iconfile' => 'EXT:typo3_chameleon_login/Resources/Public/Icons/season.svg',
        'rootLevel' => 1,
        'security' => [
            'ignoreRootLevelRestriction' => true,
        ],
    ],
    'columns' => [
        'title' => [
            'label' => $ll.'season.title',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'required' => true,
                'eval' => 'trim',
            ],
        ],
        'background_type' => [
            'label' => $ll.'season.backgroundType',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll.'season.backgroundType.image', 'value' => 'image'],
                    ['label' => $ll.'season.backgroundType.gradient', 'value' => 'gradient'],
                ],
                'default' => 'image',
            ],
        ],
        'image' => [
            'label' => $ll.'season.image',
            'description' => $ll.'season.image.description',
            'displayCond' => 'FIELD:background_type:=:image',
            'config' => [
                'type' => 'file',
                'allowed' => 'avif,webp',
                'maxitems' => 10,
                'overrideChildTca' => $backgroundImageChildTca,
            ],
        ],
        'background_cover' => [
            'label' => $ll.'season.backgroundCover',
            'description' => $ll.'season.backgroundCover.description',
            'displayCond' => 'FIELD:background_type:=:image',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'valid_from' => [
            'label' => $ll.'season.validFrom',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'required' => true,
                'searchable' => false,
            ],
        ],
        'valid_until' => [
            'label' => $ll.'season.validUntil',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'required' => true,
                'searchable' => false,
            ],
        ],
        'recurring' => [
            'label' => $ll.'season.recurring',
            'description' => $ll.'season.recurring.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'priority' => [
            'label' => $ll.'season.priority',
            'config' => [
                'type' => 'number',
                'default' => 0,
                'size' => 5,
            ],
        ],
        'background_color' => [
            'label' => $ll.'season.backgroundColor',
            'description' => $ll.'season.backgroundColor.description',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_1' => [
            'label' => $ll.'season.gradientColor1',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_2' => [
            'label' => $ll.'season.gradientColor2',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_3' => [
            'label' => $ll.'season.gradientColor3',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_4' => [
            'label' => $ll.'season.gradientColor4',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_speed' => [
            'label' => $ll.'season.gradientSpeed',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll.'season.gradientSpeed.slow', 'value' => 'slow'],
                    ['label' => $ll.'season.gradientSpeed.medium', 'value' => 'medium'],
                    ['label' => $ll.'season.gradientSpeed.fast', 'value' => 'fast'],
                ],
                'default' => 'medium',
            ],
        ],
        'effect' => [
            'label' => $ll.'season.effect',
            'description' => $ll.'season.effect.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll.'season.effect.none', 'value' => ''],
                    ['label' => $ll.'season.effect.snow', 'value' => 'snow'],
                    ['label' => $ll.'season.effect.leaves', 'value' => 'leaves'],
                    ['label' => $ll.'season.effect.blossoms', 'value' => 'blossoms'],
                    ['label' => $ll.'season.effect.confetti', 'value' => 'confetti'],
                    ['label' => $ll.'season.effect.hearts', 'value' => 'hearts'],
                ],
                'default' => '',
            ],
        ],
        'logo' => [
            'label' => $ll.'season.logo',
            'description' => $ll.'season.logo.description',
            'config' => [
                'type' => 'file',
                'allowed' => 'svg,avif,webp',
                'maxitems' => 1,
                'overrideChildTca' => [
                    'types' => [
                        '0' => ['showitem' => '--palette--;;filePalette'],
                        FileType::IMAGE->value => ['showitem' => '--palette--;;filePalette'],
                    ],
                ],
            ],
        ],
        'logo_alt' => [
            'label' => $ll.'season.logoAlt',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
            ],
        ],
        'highlight_color' => [
            'label' => $ll.'season.highlightColor',
            'description' => $ll.'season.highlightColor.description',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'footnote' => [
            'label' => $ll.'season.footnote',
            'description' => $ll.'season.footnote.description',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'image_dark' => [
            'label' => $ll.'season.imageDark',
            'description' => $ll.'season.imageDark.description',
            'displayCond' => 'FIELD:background_type:=:image',
            'config' => [
                'type' => 'file',
                'allowed' => 'avif,webp',
                'maxitems' => 10,
                'overrideChildTca' => $backgroundImageChildTca,
            ],
        ],
        'gradient_color_1_dark' => [
            'label' => $ll.'season.gradientColor1Dark',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_2_dark' => [
            'label' => $ll.'season.gradientColor2Dark',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_3_dark' => [
            'label' => $ll.'season.gradientColor3Dark',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'gradient_color_4_dark' => [
            'label' => $ll.'season.gradientColor4Dark',
            'displayCond' => 'FIELD:background_type:=:gradient',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'background_color_dark' => [
            'label' => $ll.'season.backgroundColorDark',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'highlight_color_dark' => [
            'label' => $ll.'season.highlightColorDark',
            'config' => [
                'type' => 'color',
                'default' => '',
                'searchable' => false,
            ],
        ],
        'hidden' => [
            'label' => $ll.'season.hidden',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => "
                --div--;{$ll}tab.general, title, priority,
                --div--;{$ll}tab.appearance, --palette--;;background, image, image_dark, --palette--;;gradientColors, --palette--;;backgroundColor, effect,
                --div--;{$ll}tab.branding, logo, logo_alt, --palette--;;highlightColor, footnote,
                --div--;{$ll}tab.period, valid_from, valid_until, recurring,
                --div--;{$ll}tab.access, hidden
            ",
        ],
    ],
    'palettes' => [
        'background' => [
            'showitem' => 'background_type, gradient_speed, background_cover',
        ],
        'gradientColors' => [
            'showitem' => '
                gradient_color_1, gradient_color_1_dark, --linebreak--,
                gradient_color_2, gradient_color_2_dark, --linebreak--,
                gradient_color_3, gradient_color_3_dark, --linebreak--,
                gradient_color_4, gradient_color_4_dark
            ',
        ],
        'backgroundColor' => [
            'showitem' => 'background_color, background_color_dark',
        ],
        'highlightColor' => [
            'showitem' => 'highlight_color, highlight_color_dark',
        ],
    ],
];

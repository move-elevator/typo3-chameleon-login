<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Resource\Typo3V13;

use MoveElevator\Typo3ChameleonLogin\Resource\ImageUriResolverInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Utility\{GeneralUtility, PathUtility};

use function is_file;
use function ltrim;
use function preg_match;

/**
 * Mirrors how the core resolves the configured login background image on TYPO3 v13.
 */
final readonly class ImageUriResolver implements ImageUriResolverInterface
{
    public function resolve(string $publicUrl, ServerRequestInterface $request): string
    {
        if (1 === preg_match('#^(https?:)?//#', $publicUrl)) {
            return $publicUrl;
        }

        $absolutePath = GeneralUtility::getFileAbsFileName(ltrim($publicUrl, '/'));
        if ('' === $absolutePath || false === is_file($absolutePath)) {
            return '';
        }

        return PathUtility::getAbsoluteWebPath($absolutePath);
    }
}

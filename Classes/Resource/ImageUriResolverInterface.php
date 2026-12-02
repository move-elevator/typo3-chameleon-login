<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Resource;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Turns the public URL of a FAL file into a URI usable in the login stylesheet.
 *
 * TYPO3 v14 publishes such files through the system resource API, v13 serves them
 * from the public path, so the implementation is picked in Configuration/Services.php.
 */
interface ImageUriResolverInterface
{
    /**
     * Returns an empty string if the file cannot be resolved.
     */
    public function resolve(string $publicUrl, ServerRequestInterface $request): string;
}

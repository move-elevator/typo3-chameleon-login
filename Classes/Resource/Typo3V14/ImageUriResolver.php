<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Resource\Typo3V14;

use MoveElevator\Typo3ChameleonLogin\Resource\ImageUriResolverInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\SystemResource\Exception\SystemResourceException;
use TYPO3\CMS\Core\SystemResource\Publishing\SystemResourcePublisherInterface;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;

final readonly class ImageUriResolver implements ImageUriResolverInterface
{
    public function __construct(
        private SystemResourceFactory $resourceFactory,
        private SystemResourcePublisherInterface $resourcePublisher,
    ) {}

    public function resolve(string $publicUrl, ServerRequestInterface $request): string
    {
        try {
            return (string) $this->resourcePublisher->generateUri(
                $this->resourceFactory->createPublicResource($publicUrl),
                $request,
            );
        } catch (SystemResourceException) {
            return '';
        }
    }
}

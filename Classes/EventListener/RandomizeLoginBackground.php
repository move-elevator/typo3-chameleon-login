<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\EventListener;

use MoveElevator\Typo3ChameleonLogin\Resource\ImageUriResolverInterface;
use MoveElevator\Typo3ChameleonLogin\Routing\LoginRoute;
use MoveElevator\Typo3ChameleonLogin\Settings\ExtensionSettings;
use MoveElevator\Typo3ChameleonLogin\Style\LoginStyles;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Page\Event\BeforeStylesheetsRenderingEvent;
use TYPO3\CMS\Core\Utility\GeneralUtility;

use function array_rand;
use function sprintf;

final readonly class RandomizeLoginBackground
{
    public function __construct(
        private ImageUriResolverInterface $imageUriResolver,
    ) {}

    /**
     * The core's login layout event is not dispatched on the password reset and MFA screens, so this
     * stylesheet event is used. Priority inline styles are rendered right after the core's background
     * image block in the head, so they override it without the core's image flashing up first.
     * Listening to the priority inline pass only also keeps the image from being picked several times.
     */
    #[AsEventListener('typo3-chameleon-login/randomize-background')]
    public function __invoke(BeforeStylesheetsRenderingEvent $event): void
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if (!$event->isInline() || !$event->isPriority()
            || !$request instanceof ServerRequestInterface || false === LoginRoute::matches($request)
        ) {
            return;
        }

        $settings = ExtensionSettings::fromGlobals();
        $cover = '1' === $settings->getString('loginBackgroundCover');
        $assetCollector = $event->getAssetCollector();

        $images = $settings->getArray('loginBackgroundImages');
        if ([] !== $images) {
            $this->addBackgroundImage($assetCollector, 'typo3-chameleon-login-random-background', $images, $request, $cover, false);
        }

        $darkImages = $settings->getArray('loginBackgroundImagesDark');
        if ([] !== $darkImages) {
            $this->addBackgroundImage($assetCollector, 'typo3-chameleon-login-random-background-dark', $darkImages, $request, $cover, true);
        }
    }

    /**
     * @param array<mixed> $images
     */
    private function addBackgroundImage(
        AssetCollector $assetCollector,
        string $name,
        array $images,
        ServerRequestInterface $request,
        bool $cover,
        bool $darkMode,
    ): void {
        $image = (array) $images[array_rand($images)];
        $uri = $this->imageUriResolver->resolve((string) ($image['url'] ?? ''), $request);
        if ('' === $uri) {
            return;
        }

        $css = sprintf('background-image: url("%s");', GeneralUtility::sanitizeCssVariableValue($uri));
        $position = (string) ($image['position'] ?? '');
        if (LoginStyles::isValidPosition($position)) {
            $css .= sprintf(' background-position: %s;', $position);
        }
        if ($cover) {
            $css .= ' background-size: cover;';
        }
        $css = sprintf('.typo3-login { %s }', $css);
        $assetCollector->addInlineStyleSheet($name, $darkMode ? LoginStyles::darkMode($css) : $css, [], ['priority' => true]);
    }
}

<?php

declare(strict_types=1);

namespace MoveElevator\Typo3ChameleonLogin\Middleware;

use MoveElevator\Typo3ChameleonLogin\Routing\LoginRoute;
use MoveElevator\Typo3ChameleonLogin\Settings\ExtensionSettings;
use Psr\Http\Message\{ResponseInterface, ServerRequestInterface};
use Psr\Http\Server\{MiddlewareInterface, RequestHandlerInterface};
use TYPO3\CMS\Core\Page\{JavaScriptModuleInstruction, PageRenderer};

use function in_array;

/**
 * The core's login layout event is not dispatched on the password reset and MFA screens, and the
 * stylesheet events come too late: the import map is already rendered then. So the module is added
 * before the controller runs.
 */
final readonly class AddLoginEffect implements MiddlewareInterface
{
    public const array EFFECTS = ['snow', 'leaves', 'blossoms', 'confetti', 'hearts'];

    public function __construct(
        private PageRenderer $pageRenderer,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $effect = ExtensionSettings::fromGlobals()->getString('effect');
        if (LoginRoute::matches($request) && in_array($effect, self::EFFECTS, true)) {
            $this->pageRenderer->getJavaScriptRenderer()->addJavaScriptModuleInstruction(
                JavaScriptModuleInstruction::create('@move-elevator/typo3-chameleon-login/login-effect.js')
                    ->invoke('init', $effect),
            );
        }

        return $handler->handle($request);
    }
}

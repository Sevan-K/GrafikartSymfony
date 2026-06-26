<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Event\LogoutEvent;

final class OidcLogoutListener
{
    private string $logoutEndpoint = "https://sso-dev.cirad.fr/oidc/oidcLogout";

    public function __construct(private readonly UrlGeneratorInterface $urlGeneratorInterface) {}

    #[AsEventListener(priority: 10)]
    public function onLogoutEvent(LogoutEvent $event): void
    {
        /*      $session = $event->getRequest()->getSession();

        // Get token from session before its removal
        $idToken = $session->get('oidc_id_token');

        $params = [
            // not needed
            // 'client_id' => "KqHKSaVRrt6HsXQyezGixU5afYot2S",
            'post_logout_redirect_uri' => $this->urlGeneratorInterface->generate('home', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ];

        if ($idToken) {
            $params['id_token_hint'] = $idToken;
        }

        $logoutUrl = $this->logoutEndpoint . '?' . http_build_query($params);

        // dd($logoutUrl);
        // $session->invalidate();

        // The event redirect to SSO
        $event->setResponse(new RedirectResponse($logoutUrl));
        // $event->stopPropagation(); */
    }
}

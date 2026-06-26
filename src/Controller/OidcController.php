<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class OidcController extends AbstractController
{
    // TODO: add to env
    private string $authUrl = "https://sso-dev.cirad.fr/oidc/oidcAuthorize";
    private string $logoutEndpoint = "https://sso-dev.cirad.fr/oidc/oidcLogout";

    #[Route('/login/oidc', name: 'oidc.login')]
    public function login(): Response
    {

        // Config to call OpenID Connect
        // TODO: pass it in env file
        $params = [
            'client_id' => "KqHKSaVRrt6HsXQyezGixU5afYot2S",
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'redirect_uri' => $this->generateUrl('oidc.callback', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ];

        return new RedirectResponse($this->authUrl . '?' . http_build_query($params));
    }

    #[Route('/login/check', name: 'oidc.callback')]
    public function callback(): Response
    {
        // Intercepted by the authenticator
        // Not executed if authentication succed
        // return new Response('Authentification en cours...');

        // TODO: try without using this route (only admin/recipe)
        return $this->redirectToRoute('admin.recipe.index');
    }

    #[Route('/oidc/initiate-logout', name: 'oidc.initiate_logout')]
    public function initiateLogout(Request $request)
    {
        $session = $request->getSession();
        $idToken = $session->get('oidc_id_token');

        return $this->redirectToRoute('oidc.logout', ['token' => $idToken]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/oidc/logout', name: 'oidc.logout')]
    public function oidcLogout(Request $request): Response
    {
        $idToken = $request->query->get('token');
        // dd($idToken);

        $params = [
            'post_logout_redirect_uri' => $this->generateUrl('app_logout', [], UrlGeneratorInterface::ABSOLUTE_URL),
        ];

        if ($idToken) {
            $params['id_token_hint'] = $idToken;
        }

        $logoutUrl = $this->logoutEndpoint . '?' . http_build_query($params);

        return new RedirectResponse($logoutUrl);
    }
}

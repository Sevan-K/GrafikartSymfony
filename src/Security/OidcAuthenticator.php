<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Override;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OidcAuthenticator extends AbstractAuthenticator implements AuthenticationEntryPointInterface
{

    // TODO: Env
    private string $tokenUrl = "https://sso-dev.cirad.fr/oidc/oidcAccessToken";
    private string $userinfoUrl = "https://sso-dev.cirad.fr/oidc/oidcProfile";

    public function __construct(
        private HttpClientInterface $httpClientInterface,
        private UrlGeneratorInterface $urlGeneratorInterface,
        private OidcUserProvider $oidcUserProvider,
    ) {}

    #[Override]
    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        return new RedirectResponse($this->urlGeneratorInterface->generate('oidc.login'));
    }

    #[Override]
    public function supports(Request $request): ?bool
    {
        // Intercept only callback route
        return 'oidc.callback' === $request->attributes->get('_route') && $request->query->has('code');
    }

    #[Override]
    public function authenticate(Request $request): Passport
    {
        $code = $request->query->get('code');
        $redirectUri = $this->urlGeneratorInterface->generate('oidc.callback', [], UrlGeneratorInterface::ABSOLUTE_URL);

        // TODO: env
        $params = [
            'body' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => $redirectUri,
                'client_id' => "KqHKSaVRrt6HsXQyezGixU5afYot2S",
                'client_secret' => "TNnTqT2WZ7b7A7ZzJDkXAdEn6KitAv",
            ],
        ];

        // Exchange access token vs code (client_id)
        $tokenResponse = $this->httpClientInterface->request('POST', $this->tokenUrl, $params);

        $tokenData = $tokenResponse->toArray();
        $accessToken = $tokenData['access_token'] ?? null;
        $idToken = $tokenData['id_token'] ?? null;

        if ($accessToken === null) {
            throw new AuthenticationException("Impossible de récupérer l'access token.");
        }

        $request->getSession()->set('oidc_id_token', $idToken);

        // Recover user data
        $userInfoResponse = $this->httpClientInterface->request('GET', $this->userinfoUrl, [
            'headers' => ['Authorization' => 'Bearer ' . $accessToken],
        ]);

        $userInfoData = $userInfoResponse->toArray();

        // Create Symfony passport
        return new SelfValidatingPassport(
            new UserBadge(
                $userInfoData['email'],
                fn() => $this->oidcUserProvider->loadUserFromOidc($userInfoData)
            ),
        );
    }

    #[Override]
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Redirect to the admin page
        return new RedirectResponse($this->urlGeneratorInterface->generate('admin.recipe.index'));
    }

    #[Override]
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        // TODO: renvoyer vers a page d'accrueil avec un message.
        // On auth failure an error is display
        return new Response('Erreur d\'authentification : ' . $exception->getMessage(), Response::HTTP_FORBIDDEN);
    }
}

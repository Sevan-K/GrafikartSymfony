<?php

namespace App\Controller;

use App\Security\OidcUserProvider;
use Drenso\OidcBundle\OidcClientInterface;
use LogicException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class OidcController extends AbstractController
{
    #[Route('/login/oidc', name: 'oidc.login')]
    #[IsGranted('PUBLIC_ACCESS')]
    /**
     * This controller forwards the user to the OIDC login
     *
     * @throws \Drenso\OidcBundle\Exception\OidcException
     */
    public function surfconext(OidcClientInterface $oidcClientInterface): RedirectResponse
    {
        // Redirect to authorization @ OIDC provider
        return $oidcClientInterface->generateAuthorizationRedirect(scopes: OidcUserProvider::SCOPES);
    }

    // public function login(): Response
    // {
    // return $this->redirectToRoute('admin.recipe.index');
    // }

    // #[Route('/login/check', name: 'oidc.callback')]
    // #[IsGranted('PUBLIC_ACCESS')]
    public function callback(): Response
    {
        return $this->redirectToRoute('admin.recipe.index');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}

// https://pmm-catalogue-sites.cirad.fr:8442/login/check?code=OC-123-HvrylLysx7671I9edhaC0IStxmbqTCKO-a49bcb03f06c&state=b9bf6a8ad08c06d5256f15743037e02f&nonce=226cf46516c92a17e912cddc150e1c39
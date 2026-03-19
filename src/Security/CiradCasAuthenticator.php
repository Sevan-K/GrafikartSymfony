<?php

namespace App\Security;

use Override;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;
use UnivLorraine\Bundle\SymfonyCasBundle\Event\CasAuthenticationFailureEvent;
use UnivLorraine\Bundle\SymfonyCasBundle\Services\CasAuthenticationService;

use UnivLorraine\Bundle\SymfonyCasBundle\Security\CasAuthenticator;

class CiradCasAuthenticator extends CasAuthenticator
{

    private CasAuthenticationService $casService;
    private EventDispatcherInterface $eventDispatcher;
    private Security $security;

    public function __construct(
        EventDispatcherInterface $eventDispatcher,
        CasAuthenticationService $casService,
        Security $security
    ) {
        // Can not use it since props are private (I do not want to modify bundle code)
        // parent::__construct();
        $this->casService = $casService;
        $this->security = $security;
        $this->eventDispatcher = $eventDispatcher;
    }


    #[Override]
    public function authenticate(Request $request): Passport
    {
        try {
            $username = $this->casService->authenticate();
            return new SelfValidatingPassport(new UserBadge((string) $username));
        } catch (\Exception $e) {
            throw new AuthenticationException('Cannot contact CAS Server');
        }
    }
}

<?php

namespace App\Security;

use App\Entity\OidcUser;
use App\Entity\User;
use App\Repository\OidcUserRepository;
use App\Security\Voter\AdminVoter;
use Doctrine\ORM\EntityManagerInterface;
use Drenso\OidcBundle\Exception\OidcException;
use Drenso\OidcBundle\Model\OidcTokens;
use Drenso\OidcBundle\Model\OidcUserData;
use Drenso\OidcBundle\Security\UserProvider\OidcUserProviderInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Throwable;

class OidcUserProvider implements UserProviderInterface, OidcUserProviderInterface
{
    /**
     * Summary of SCOPES
     * @var array
     */
    public const SCOPES = [
        'openid',
        'email',
        'profile',
        "cirad_assignment",
        "cirad_photo",
    ];

//     -userData: {#607 ▼
//     +"organism": "CIRAD"
//     +"name": "Sevan KABAKIAN"
//     +"nickname": "Sevan"
//     +"photo": "/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIy ▶"
//     +"department": "Dgdrd"
//     +"given_name": "Sevan"
//     +"family_name": "Kabakian"
//     +"organizational_unit": "Dgdrd - dsi"
//     +"email": "sevan.kabakian@cirad.fr"
//     +"sub": "kabakian"
//     +"service": "https://pmm-catalogue-sites.cirad.fr:8442/login/check"
//     +"auth_time": 1783329344
//     +"id": "kabakian"
//     +"client_id": "KqHKSaVRrt6HsXQyezGixU5afYot2S"
//   }

    /**
     * Summary of ALLOWED_USERS
     * @var array
     */
    private  const ALLOWED_USERS = [
        "sevan.kabakian@cirad.fr",
        "gilles.fournie@cirad.fr",
        "cyrille.gourment@cirad.fr",
        "caroline.farges@cirad.fr",
        "nicolas.noel@cirad.fr",
    ];

    public function __construct(
        private readonly OidcUserRepository $oidcUserRepository,
        private readonly EntityManagerInterface $entityManagerInterface
    ) {}

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        // Not used here, but needed with the UserProviderInterface
        return (new OidcUser())->setEmail($identifier);
    }


    public function ensureUserExists(string $userIdentifier, OidcUserData $userData, OidcTokens $tokens): void
    {
        try {
            $user = $this->oidcUserRepository->findOneBy(['email' => $userIdentifier]);

            if (!$user) {
                $user = (new OidcUser())
                    ->setEmail($userIdentifier)
                    ->setGivenName($userData->getGivenName())
                    ->setFamilyName($userData->getFamilyName());

                if (in_array($userIdentifier, self::ALLOWED_USERS)) {
                    $user->setRoles([AdminVoter::ADMIN]);
                }

                $this->entityManagerInterface->persist($user);
                $this->entityManagerInterface->flush();
            }
        } catch (Throwable $throwable) {
            throw new  OidcException('Cannot create user from OIDC', previous: $throwable);
        }
    }

    public function loadOidcUser(string $userIdentifier): UserInterface
    {
        $user = $this->oidcUserRepository->findOneBy(['email' => $userIdentifier]);

        if (!$user) {
            throw new UserNotFoundException(sprintf('User with id "%s" not found'));
        }

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        // if (!$this->supportsClass(get_class($user))) {
        //     throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        // }
        // if (!$user instanceof User) {
        //     throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        // }

        $refreshedUser = $this->oidcUserRepository->findOneBy(['email' => $user->getUserIdentifier()]);
        // if (!$refreshedUser) {
        //     throw new UserNotFoundException(sprintf('User with id "%s" not found', $user->getUserIdentifier()));
        // }

        return $refreshedUser;
    }

    public function supportsClass(string $class): bool
    {
        return OidcUser::class === $class;
    }
}

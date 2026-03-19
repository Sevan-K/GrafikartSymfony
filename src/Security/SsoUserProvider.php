<?php

namespace App\Security;

use App\Entity\SsoUser;
use App\Repository\SsoUserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use UnivLorraine\Bundle\SymfonyCasBundle\Services\CasAuthenticationService;

class SsoUserProvider implements UserProviderInterface
{
    public function __construct(
        private SsoUserRepository $ssoUserRepository,
        private EntityManagerInterface $em,
        private CasAuthenticationService $casService
    ) {}

    public function loadUserByIdentifier(string $uid): UserInterface
    {
        // uid and not ciradid
        $user = $this->ssoUserRepository->findOneBy(['uid' => $uid]);

        // TODO: Do it here ? create a custom authenticator from the one used in the bundle
        if (!$user) {
            // dd($this->casService->getAttributes());
            $attributes = $this->casService->getAttributes();
            // Create and populate new user
            $user = new SsoUser();

            $user->setUid($uid)
                ->setCiradId($attributes["ciradid"])
                ->setFirstName($attributes["first_name"])
                ->setLastName($attributes["last_name"])
                ->setEmail($attributes["email"])
                ->setCreatedAt(new \DateTimeImmutable());

            // Save new user in database
            $this->em->persist($user);
            $this->em->flush();
        }

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        // SK change (TODO: Find better exception)
        if (!($user instanceof SsoUser)) {
            throw new UserNotFoundException();
        }
        return $this->ssoUserRepository->find($user->getId())
            ?? throw new UserNotFoundException();
    }

    public function supportsClass(string $class): bool
    {
        return SsoUser::class === $class;
    }
}


// 
// CasAuthenticator.php on line 84:
// array:4 [▼
//   "last_name" => "Kabakian"
//   "ciradid" => "66734"
//   "first_name" => "Sevan"
//   "email" => "sevan.kabakian@cirad.fr"
// ]

// CasAuthenticator.php on line 86:
// Symfony\Component\Security\Http\Authenticator\Token\PostAuthenticationToken {#759 ▼
//   -user: App\Entity
// \
// SsoUser {
// #750 ▼
//     -id: 3
//     -ciradId: "kabakian"
//     -roles: []
//     -createdAt: DateTimeImmutable @1772835793 {#751 ▶}
//   }
//   -roleNames: array:1 [▶]
//   -attributes: array:4 [▼
//     "last_name" => "Kabakian"
//     "ciradid" => "66734"
//     "first_name" => "Sevan"
//     "email" => "sevan.kabakian@cirad.fr"
//   ]
//   -firewallName: "main"
// }
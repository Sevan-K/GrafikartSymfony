<?php

namespace App\Security;

use App\Entity\OidcUser;
use App\Repository\OidcUserRepository;
use App\Security\Voter\AdminVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class OidcUserProvider implements UserProviderInterface
{

    // TODO: add in a YAML config file. Add also roles to give (admin, super admin)
    // TODO: handle roles 
    private array $allowedUsers = [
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

    // The function we actually use to provide data from OpenID to the user
    // dd($userInfoData);
    // $userInfoData = [
    //     "email_verified" => "sevan.kabakian@cirad.fr",
    //     "name" => "Sevan KABAKIAN",
    //     "nickname" => "Sevan",
    //     "given_name" => "Sevan",
    //     "family_name" => "Kabakian",
    //     "email" => "sevan.kabakian@cirad.fr",
    //     "sub" => "kabakian",
    //     "service" => "https://pmm-catalogue-sites.cirad.fr:8442/login/check",
    //     "auth_time" => 1781250381,
    //     "id" => "kabakian",
    //     "client_id" => "KqHKSaVRrt6HsXQyezGixU5afYot2S",
    // ];
    public function loadUserFromOidc(array $userData): OidcUser
    {
        $email = $userData['email'];
        dump("email from oidc => $email");
        // $user = $this->oidcUserRepository->findOneBy(['email' => $email]);
        $user = $this->oidcUserRepository->findUserByEmail($email);

        if (!$user) {
            $user = (new OidcUser())
                ->setEmail($email)
                ->setGivenName($userData['given_name'])
                ->setFamilyName($userData['family_name']);

            if (in_array($email, $this->allowedUsers)) {
                $user->setRoles([AdminVoter::ADMIN]);
            }
            $this->entityManagerInterface->persist($user);
            $this->entityManagerInterface->flush();
        }
        dump($user);

        return $user;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        return $user;
    }

    public function supportsClass(string $class): bool
    {
        return OidcUser::class === $class;
    }
}

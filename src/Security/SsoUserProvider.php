<?php

namespace App\Security;

use App\Entity\SsoUser;
use App\Repository\SsoUserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class SsoUserProvider implements UserProviderInterface
{
    public function __construct(
        private SsoUserRepository $ssoUserRepository,
        private EntityManagerInterface $em
    ) {}

    // TODO: check if ciradId is send or only a token
    public function loadUserByIdentifier(string $ciradId): UserInterface
    {
        $user = $this->ssoUserRepository->findOneBy(['ciradId' => $ciradId]);

        if (!$user) {
            // Create and populate new user
            $user = new SsoUser();
            $user->setCiradId($ciradId);
            $user->setCreatedAt(new \DateTimeImmutable());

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

    private function getCasAttributes(): array
    {
        // Get from security token attributes (bundle injects them)
        // Override if needed in bundle config/events
        return $_ENV['CAS_ATTRIBUTES'] ?? [];  // Or inject via event
    }
}

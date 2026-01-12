<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Security\Voter\AdminVoter;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const ADMIN = 'ADMIN_USER';

    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {

        // Admin User
        $user = new User();
        $user->setRoles([AdminVoter::ADMIN])
            ->setEmail('admin@admin.fr')
            ->setUsername('admin')
            ->setIsVerified(true)
            ->setApiToken('admin_token')
            ->setPassword($this->hasher->hashPassword($user, 'admin'));
        $this->addReference(self::ADMIN, $user);
        $manager->persist($user);


        for ($i = 1; $i <= 10; $i++) {
            $user = new User();
            $user->setEmail("user{$i}@admin.fr")
                ->setUsername("user{$i}")
                ->setIsVerified(true)
                ->setApiToken("user{$i}")
                ->setPassword($this->hasher->hashPassword($user, "user{$i}"));
            $this->addReference("USER{$i}", $user);
            $manager->persist($user);
        }

        $manager->flush();
    }
}

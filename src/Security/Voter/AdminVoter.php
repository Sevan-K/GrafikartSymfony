<?php

namespace App\Security\Voter;

use App\Entity\OidcUser;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class AdminVoter extends Voter
{
    public const ADMIN = 'ROLE_ADMIN';
    protected function supports(string $attribute, mixed $subject): bool
    {
        return true;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        // if the user is anonymous, do not grant access
        if (!$user instanceof User && !$user instanceof OidcUser) {
            return false;
        }

        return in_array(self::ADMIN, $user->getRoles());
    }
}

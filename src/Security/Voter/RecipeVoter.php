<?php

namespace App\Security\Voter;

use App\Entity\OidcUser;
use App\Entity\Recipe;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
// use Symfony\Bundle\SecurityBundle\Security;

final class RecipeVoter extends Voter
{
    public const EDIT = 'RECIPE_EDIT';
    public const VIEW = 'RECIPE_VIEW';
    public const CREATE = 'RECIPE_CREATE';
    public const LIST = 'RECIPE_LIST';
    public const LIST_ALL = 'RECIPE_LIST_ALL';

    // public function __construct(
    //     private readonly Security $security
    // ) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::CREATE, self::LIST, self::LIST_ALL]) ||
            (
                in_array($attribute, [self::EDIT, self::VIEW])
                && $subject instanceof Recipe
            );
    }

    /**
     * @param string $attribute
     * @param Recipe|null $subject
     * @param TokenInterface $token
     * @return bool
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {

        $user = $token->getUser();

        // if the user is anonymous, do not grant access
        dump($user);
        dump($user instanceof User);
        if (!$user instanceof User && !$user instanceof OidcUser) {
            return false;
        }

        // if (!$subject instanceof Recipe) {
        //     return false;
        // }

        // ... (check conditions and return true to grant permission) ...
        switch ($attribute) {
            case self::EDIT:
                return $subject->getUser()->getId() === $user->getId();
                // case self::LIST_ALL:
                //     return $this->security->isGranted('ROLE_ADMIN');
            case self::VIEW:
            case self::CREATE:
            case self::LIST:
                return true;
        }

        return false;
    }
}

<?php

namespace App\DataFixtures;

use App\Entity\Ingredient;
use App\Entity\Quantity;
use Faker\Factory;
use App\Entity\Recipe;
use DateTimeImmutable;
use App\Entity\Category;
use App\DataFixtures\UserFixtures;
use App\Entity\User;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use FakerRestaurant\Provider\fr_FR\Restaurant;
use Symfony\Component\String\Slugger\SluggerInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class RecipeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly SluggerInterface $slugger) {}
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->addProvider(new Restaurant($faker));

        // Create ingredients
        $ingredientNames = [
            'farine de blé',
            'sucre roux',
            'beurre demi-sel',
            'œufs frais',
            'lait entier',
            'crème fraîche',
            'chocolat noir 70%',
            'levure de boulanger',
            'sel de mer',
            'huile d\'olive extra-vierge',
            'tomates San Marzano',
            'mozzarella di bufala',
            'basilic frais',
            'parmesan reggiano',
            'poulet fermier',
            'carottes nouvelles',
            'oignons jaunes',
            'ail rose de Lautrec',
            'thym frais',
            'poivre noir de Kampot',
            'saumon fumé',
            'aneth frais',
            'citron de Menton',
            'riz basmati',
            'curry de Madras',
            'lait de coco',
            'pomme de terre Ratte',
            'bacon fumé',
            'échalotes grises',
            'miel de lavande'
        ];
        $units = ['ml', 'L', 'g', 'kg', 'c. à soupe', 'c. à café', 'verre', 'pincée'];
        $ingredients = array_map(
            fn(string $name) => (new Ingredient())
                ->setName($name)
                ->setSlug(strtolower($this->slugger->slug($name))),
            $ingredientNames
        );
        foreach ($ingredients as $ingredient) {
            $manager->persist($ingredient);
            // $this->addReference($ingredient->getName(), $ingredient);
        }


        // Create categories
        $categories = ['Plats chaud', 'Dessert', 'Entrée', 'Goûter'];

        foreach ($categories as $categoryName) {
            $category = (new Category())->setName($categoryName)
                ->setSlug(strtolower($this->slugger->slug($categoryName)))
                ->setUpdatedAt(DateTimeImmutable::createFromMutable($faker->dateTime()))
                ->setCreatedAt(DateTimeImmutable::createFromMutable($faker->dateTime()));
            $manager->persist($category);
            $this->addReference($categoryName, $category);
        }


        // Create recipes
        for ($i = 1; $i <= 100; $i++) {
            $title = $faker->foodName();
            $recipe = (new Recipe())
                ->setTitle($title)
                ->setSlug(strtolower($this->slugger->slug($title)))
                ->setUpdatedAt(DateTimeImmutable::createFromMutable($faker->dateTime()))
                ->setCreatedAt(DateTimeImmutable::createFromMutable($faker->dateTime()))
                ->setContent($faker->paragraph(10, true))
                ->setDuration($faker->numberBetween(2, 60))
                ->setCategory($this->getReference($faker->randomElement($categories), Category::class))
                ->setUser($this->getReference('USER' . $faker->numberBetween(1, 10), User::class));

            // Add ingreddients to the recipe
            foreach ($faker->randomElements($ingredients, $faker->numberBetween(2, 5)) as $ingredient) {
                $recipe->addQuantity((new Quantity())
                        ->setQuantity($faker->numberBetween(1, 250))
                        ->setUnit($faker->randomElement($units))
                        ->setIngredient($ingredient)
                );
            }

            $manager->persist($recipe);
        }


        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}

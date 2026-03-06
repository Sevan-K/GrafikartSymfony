<?php

namespace App\Controller\Admin;

use App\Demo;
use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\User;
use App\Form\RecipeType;
use App\Repository\CategoryRepository;
use App\Repository\RecipeRepository;
use App\Security\Voter\RecipeVoter;
use \DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Stamp\ReceivedStamp;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\VarDumper\Cloner\Data;
use Symfony\UX\Turbo\TurboBundle;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

// #[IsGranted('ROLE_ADMIN')]
#[Route('/admin/recipes', 'admin.recipe.')]
final class RecipeController extends AbstractController
{
    public function __construct(private RecipeRepository $repository) {}

    // #[Route('/demo', name: 'recipe.demo')]
    // public function demo(Demo $demo)
    // {
    //     dd($demo);
    // }

    #[Route('/', name: 'index')]
    // #[IsGranted(RecipeVoter::LIST)]
    public function index(CategoryRepository $categoryRepository, Request $request, Security $security): Response
    {

        // $this->denyAccessUnlessGranted('ROLE_USER');

        // $rice = $this->repository->findOneBy(['slug' => 'riz-cantonais']);
        // $mainDish = $categoryRepository->findOneBy(['slug' => 'plat-principal']);
        // $rice->setCategory($mainDish);
        // $em->flush();
        // dd($rice);

        // dd($this->container->get('validator'));

        // dd($repository->findTotalDuration());
        // $recipes = $em->getRepository(Recipe::class)->findAll();
        // $recipes[0]->setTitle('Pâtes Bolognaises');

        // add recipe
        // $recipe = new Recipe();
        // $recipe
        //     ->setTitle('Barbe à papa')
        //     ->setSlug('barbe-papa')
        //     ->setContent('Ajouter le sucre dans la machine magique')
        //     ->setDuration(2)
        //     ->setCreateAt(new DateTimeImmutable())
        //     ->setUpdatedAt(new DateTimeImmutable());

        // $em->persist($recipe);

        // Remove a recipe
        // $em->remove($recipes[0]);
        // $em->flush();


        // $category = (new Category())->setCreatedAt(new DateTimeImmutable())
        //     ->setUpdatedAt(new DateTimeImmutable())
        //     ->setName('demo')
        //     ->setSlug('demo');



        // $recipes[0]->setCategory($category);
        // $em->flush();

        // $recipes = $this->repository->findWithDurationLowerThan(20);

        // $limit = 2;
        $page = $request->query->getInt('page', 1);
        $titleFilter = $request->query->getString('titleFilter', '');

        $userId = $security->getUser()->getId();
        $canListAll = true;
        // $canListAll = $security->isGranted(RecipeVoter::LIST_ALL);

        $recipes = $this->repository->paginateRecipes($page, $titleFilter, $canListAll ? null : $userId);
        // $pages = ceil($recipes->getTotalItemCount() / $limit);
        // dd($recipes->count());

        return $this->render(
            'admin/recipe/index.html.twig',
            [
                'recipes' => $recipes,
                // 'pages' => $pages,
                // 'page' => $page,
            ]
        );
    }

    #[Route('/{slug}-{id}', name: 'show', requirements: [
        'id' => '\d+',
        'slug' => '[a-z0-9-]+'
    ])]
    public function show(string $slug, int $id): Response
    {
        $recipe = $this->repository->find($id);

        if ($recipe->getSlug() !== $slug) {
            return $this->redirectToRoute('admin.recipe.show', [
                'slug' => $recipe->getSlug(),
                'id' => $recipe->getId(),
            ]);
        }

        return $this->render('admin/recipe/show.html.twig', [
            'recipe' => $recipe,
        ]);

        // return new JsonResponse(['slug' => $slug]);
        // return new Response('Recette : ' . $slug);
        // dd($slug, $id);
        // dd($request->attributes->get('slug'), $request->attributes->getInt('id'));
    }

    #[Route('/create', 'create')]
    // #[IsGranted(RecipeVoter::CREATE)]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $recipe = new Recipe();
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // $recipe->setCreateAt(new DateTimeImmutable());
            // $recipe->setUpdatedAt(new DateTimeImmutable());
            $em->persist($recipe);
            $em->flush();
            $this->addFlash('success', 'La recette a bien été crée');

            return $this->redirectToRoute('admin.recipe.index');
        }

        return $this->render('admin/recipe/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'edit', requirements: ['id' => Requirement::DIGITS], methods: ['GET', 'POST'])]
    // #[IsGranted(RecipeVoter::EDIT, subject: 'recipe')]
    public function edit(Recipe $recipe, Request $request, EntityManagerInterface $em): Response
    {
        // Symfony finds the recipe with the id
        // UploaderHelper $helper
        // dd($helper->asset($recipe, 'thumbnailFile'));

        $form = $this->createForm(RecipeType::class, $recipe);
        // Update the $recipe instance of Recipe Entity with form data
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // $recipe->setUpdatedAt(new DateTimeImmutable());
            // /**
            //  * @var UploadedFile
            //  */
            // $file = $form->get('thumbnailFile')->getData();
            // $fileName = $recipe->getId() . '.' . $file->getClientOriginalExtension();
            // // dd($this->getParameter('kernel.project_dir'));
            // $file->move($this->getParameter('kernel.project_dir') . '/public/images/recipes', $fileName);
            // $recipe->setThumbnail($fileName);
            // // dd($file->getClientOriginalName(), $file->getClientOriginalExtension());

            $em->flush();
            $this->addFlash('success', 'La recette a bien été modifiée');

            return $this->redirectToRoute('admin.recipe.index');
        }

        return $this->render('admin/recipe/edit.html.twig', [
            'recipe' => $recipe,
            'form' => $form,
        ]);
    }



    #[Route('/{id}', name: 'delete', requirements: ['id' => Requirement::DIGITS], methods: ['DELETE'])]
    // #[IsGranted(RecipeVoter::EDIT, subject: 'recipe')]
    public function remove(Request $request, Recipe $recipe, EntityManagerInterface $em)
    {
        $recipeId = $recipe->getId();
        $em->remove($recipe);
        $em->flush();

        $message = 'La recette a bien été supprimée';

        if ($request->getPreferredFormat() === TurboBundle::STREAM_FORMAT) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);

            return $this->render('admin/recipe/delete.html.twig', [
                'recipeId' => $recipeId,
                'message' => $message,
            ]);
        }

        $this->addFlash('success', $message);

        return  $this->redirectToRoute('admin.recipe.index');
    }
}

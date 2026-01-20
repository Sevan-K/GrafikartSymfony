<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Validator\Constraints\Image;

class RecipeType extends AbstractType
{

    public function __construct(private FormListenerFactory $formListenerFactory) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class,  [
                'label' => 'Titre',
                'empty_data' => '',
            ])
            ->add('slug', TextType::class, [
                'required' => false,
                // 'constraints'   =>
                // new Sequentially([
                //     new Length(min: 10),
                //     new Regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', message: 'Invalid slug')
                // ])
            ])
            ->add('thumbnailFile', FileType::class, [
                // 'mapped' => false,
                // 'constraints' => [new Image()],
                'required' => false,
            ])
            ->add('category', CategoryAutocompleteField::class)
            // ->add('category', EntityType::class, [
            // 'class' => Category::class,
            // 'choice_label' => 'name',
            // 'autocomplete' => true,
            // ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu',
                'empty_data' => '',
            ])
            // ->add('createAt', null, [
            //     'widget' => 'single_text',
            // ])
            // ->add('updatedAt', null, [
            //     'widget' => 'single_text',
            // ])
            ->add('duration', IntegerType::class, [
                'label' => 'Temps de préparation'
            ])
            ->add('quantities', CollectionType::class, [
                'entry_type' => QuantityType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'entry_options' => ['label' => false],
                'attr' => [
                    'data-controller' => 'form-collection',
                    'data-form-collection-add-label-value' => 'Ajouter un ingédient',
                    'data-form-collection-delete-label-value' => "Supprimer l'ingédient",
                ]
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Envoyer'
            ])
            ->addEventListener(FormEvents::PRE_SUBMIT, $this->formListenerFactory->autoSlug('title'))
            ->addEventListener(FormEvents::POST_SUBMIT, $this->formListenerFactory->timestamps())
        ;
    }

    // public function autoSlug(PreSubmitEvent $event)
    // {
    //     FormHelper::makeAutoSlugger()($event);
    // }

    // public function attachTimestamps(PostSubmitEvent $event)
    // {
    //     $data = $event->getData();

    //     if (!($data instanceof Recipe)) {
    //         return;
    //     }

    //     if (!$data->getCreateAt()) {
    //         $data->setCreateAt(new DateTimeImmutable());
    //     }
    //     $data->setUpdatedAt(new DateTimeImmutable());
    // }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
            // 'validation_groups' => ['Default', 'Extra']
        ]);
    }
}

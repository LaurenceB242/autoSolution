<?php

namespace App\Form;

use App\Entity\Galerie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;

class GalerieType extends AbstractType
{
    /**
     * C'est une fonction qui va utilisé FormBuilderInterface pour permettre l'ajous de champs dans le formulaire
     * avec un tableaux d'options
     * et retourne rien
     *
     * @param FormBuilderInterface $builder
     * @param array $options
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                'label' => false,
                'mapped' => false,
                'attr' => ['accept' => 'image/*'],
                'constraints' => [
                    new NotNull(message: "Veuillez choisir une image"),
                    new Image(
                        maxSize: '5M',
                        maxSizeMessage: "L'image ne doit pas dépasser 5 Mo",
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: "Formats acceptés : jpg, png, webp"
                    ),
                ],
            ])
        ;
    }
    /**
     * Options permettant de vérifier le formulaire retournant rien
     *
     * @param OptionsResolver $resolver
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Galerie::class]);
    }
}
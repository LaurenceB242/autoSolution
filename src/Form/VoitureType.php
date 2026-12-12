<?php

namespace App\Form;

use App\Entity\Voiture;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{   
    /**
    * Retourne le label (comme un titre), placeholder met un texte et un tableaux d'options puis retourne tout en tableaux
    *
    * @param string $label
    * @param string $placeholder
    * @param array $options
    * @return array
    */
    private function getConfiguration(string $label, string $placeholder, array $options = []): array
    {
        return array_merge_recursive([
            'label' => $label,
            'attr' => [
                'placeholder' => $placeholder,
            ]
        ], $options);
    }

    /**
     * Undocumented function
     * 
     * C'est une fonction permettant d'ajouter des champs dans un formulaire avec FormBuilder Interface
     * Un tableaux des options
     * et il retourne rien en dehors 
     *
     * @param FormBuilderInterface $builder
     * @param array $options
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, $this->getConfiguration('Marque', 'Ex : Renault'))
            ->add('modele', TextType::class, $this->getConfiguration('Modèle', 'Ex : Clio'))
            ->add('imageCoverFile', FileType::class, [
                    'label' => 'Image de couverture',
                    'mapped' => false,
                    'attr' => ['accept' => 'image/*'],
                    'constraints' => [
                        new NotNull(message: "Veuillez choisir une image de couverture"),
                        new Image(
                            maxSize: '5M',
                            maxSizeMessage: "L'image ne doit pas dépasser 5 Mo",
                            mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                            mimeTypesMessage: "Formats acceptés : jpg, png, webp"
                        ),
                    ],
                ])
            ->add('km', IntegerType::class, $this->getConfiguration('Kilométrage', 'Ex : 85000'))
            ->add('prix', MoneyType::class, $this->getConfiguration('Prix', 'Ex : 15900.00', [
                'currency' => 'EUR',
            ]))
            ->add('nbProprietaires', IntegerType::class, $this->getConfiguration('Nombre de propriétaire(s)', 'Ex : 2'))
            ->add('cylindre', IntegerType::class, $this->getConfiguration('Cylindrée (cm³)', 'Ex : 1600'))
            ->add('puissance', IntegerType::class, $this->getConfiguration('Puissance (ch)', 'Ex : 110'))
            ->add('carburant', ChoiceType::class, [
                'label' => 'Carburant',
                'choices' => [
                    'Essence' => 'Essence',
                    'Diesel' => 'Diesel',
                    'Hybride' => 'Hybride',
                    'Électrique' => 'Electrique',
                ],
            ])
            ->add('anneeCirculation', IntegerType::class, $this->getConfiguration('Année de mise en circulation', 'Ex : 2018'))
            ->add('transmission', ChoiceType::class, [
                'label' => 'Transmission',
                'choices' => [
                    'Manuelle' => 'Manuelle',
                    'Automatique' => 'Automatique',
                ],
            ])
            ->add('description', TextareaType::class, $this->getConfiguration('Description', 'Décrivez la voiture'))
            ->add('options', TextareaType::class, $this->getConfiguration('Options', 'Ex : GPS, climatisation, caméra de recul'))
            ->add('galeries', CollectionType::class, [
                'entry_type' => GalerieType::class,
                'allow_add' => true,
                'allow_delete' => true,
            ])
        ;
    }

    /**
     * C'est une fonction qui av utilisé Options Resolver pour vérifier le formulaire
     * et retourne rien dehors de sa fonction
     *
     * @param OptionsResolver $resolver
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
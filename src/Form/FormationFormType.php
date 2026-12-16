<?php

namespace App\Form;

use App\Entity\Formation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class FormationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('codeFormation', TextType::class, [
            //     'label' => 'Code de la formation',
            //     'attr' => [
            //         'class' => 'form-control',
            //         'placeholder' => 'Ex. : FORM-2026-001',
            //     ],
            // ])
            ->add('nomFormation', TextType::class, [
                'label' => 'Nom de la formation',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : Développement Web',
                ],
            ])
            ->add('descriptionFormation', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 5,
                    'placeholder' => 'Décrivez la formation...',
                ],
            ])
            ->add('niveauFormation', TextType::class, [
                'label' => 'Niveau',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : Débutant, Intermédiaire, Avancé',
                ],
            ])
            ->add('dateDebutF', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('dateFinF', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('fraisFormation', NumberType::class, [
                'label' => 'Frais de formation',
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : 250.00',
                ],
            ])
            ->add('typeFormation', TextType::class, [
                'label' => 'Type de formation',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : Présentiel, En ligne',
                ],
            ])
            ->add('dureeFormation', TextType::class, [
                'label' => 'Durée',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : 3 mois',
                ],
            ])
            ->add('domaineFormation', TextType::class, [
                'label' => 'Domaine',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : Informatique',
                ],
            ])
            ->add('capaciteMaxF', IntegerType::class, [
                'label' => 'Capacité maximale',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : 30',
                    'min' => 1,
                ],
            ])
            ->add('lieuFormation', TextType::class, [
                'label' => 'Lieu de la formation',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex. : Fianarantsoa, Antananarivo,....',
                ],
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Image de la formation',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => false,
                'image_uri' => true,
                'attr' => [
                    'class' => 'form-control',
                    'accept' => 'image/*',
                ],
            ])
            ->add('modePaiement', ChoiceType::class, [
                'label' => 'Mode de paiement',
                'choices' => [
                    'Espèces' => 'especes',
                    'Virement' => 'Mobile Money',
                    'Carte bancaire' => 'carte_bancaire',
                    'Chèque' => 'cheque',
                ],
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'attr' => [
                    'class' => 'form-select',
                ],
            ])
            ->add('statusFormation', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Ouverte' => 'ouverte',
                    'Fermée' => 'fermee',
                    'En cours' => 'en_cours',
                    'Annulée' => 'annulee',
                ],
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'attr' => [
                    'class' => 'form-select',
                ],
            ])
            // ->add('createdAt', DateTimeType::class, [
            //     'label' => 'Date de création',
            //     'widget' => 'single_text',
            //     'html5' => true,
            //     'attr' => [
            //         'class' => 'form-control',
            //     ],
            // ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}
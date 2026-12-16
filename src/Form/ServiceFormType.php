<?php

namespace App\Form;

use App\Entity\Services;
use App\Entity\Users;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType; 

class ServiceFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Nom du service
            ->add('nomService', TextType::class, [
                'label' => 'Nom du service',
                'required' => true,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom du service'
                ]
            ])

            // Type du service
            ->add('typeService', TextType::class, [
                'label' => 'Type du service',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Exemple : Hébergement, Transport, Guide...'
                ]
            ])

            // Description du service
            ->add('descriptionService', TextareaType::class, [
                'label' => 'Description du service',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Décrivez le service proposé...',
                    'rows' => 4
                ]
            ])

            // Prix du service
            ->add('prixService', NumberType::class, [
                'label' => 'Prix du service (Ar)',
                'required' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le prix en Ariary',
                    'min' => 0
                ]
            ])

            // Image du service
            ->add('imageFile', VichImageType::class, [
                'label' => 'Image du service',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => false,
                'image_uri' => true,
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            // Disponibilité du service
            ->add('disponibiliteService', ChoiceType::class, [
                'label' => 'Disponibilité',
                'required' => true,
                'choices' => [
                    'Disponible' => 'Disponible',
                    'Indisponible' => 'Indisponible'
                ],
                'placeholder' => 'Choisir la disponibilité',
                'attr' => [
                    'class' => 'form-select'
                ]
            ])

            // Statut du service
            ->add('statusService', ChoiceType::class, [
                'label' => 'Statut du service',
                'required' => true,
                'choices' => [
                    'Actif' => 'Actif',
                    'Inactif' => 'Inactif',
                    'En attente' => 'En attente'
                ],
                'placeholder' => 'Choisir le statut',
                'attr' => [
                    'class' => 'form-select'
                ]
            ])

            // Utilisateur associé au service
            ->add('user', EntityType::class, [
                'class' => Users::class,
                'choice_label'  => function (Users $user) {
                    return $user->getNom() . ' ' . $user->getPrenom();
                },
                'label' => 'Utilisateur responsable',
                'placeholder' => 'Sélectionnez un utilisateur',
                'required' => true,
                'attr' => [
                    'class' => 'form-select'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Services::class,
        ]);
    }
}

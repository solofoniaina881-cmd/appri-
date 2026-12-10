<?php

namespace App\Form;

use App\Entity\Users;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class EditUserFormType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {

        $builder

            // ==================================
            // INFORMATIONS PERSONNELLES
            // ==================================

            ->add('Nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom'
                ]
            ])

            ->add('Prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le prénom'
                ]
            ])

            ->add('DateNaiss', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => false,
                'input' => 'datetime',
                'empty_data' => null,
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            ->add('LieuNaiss', TextType::class, [
                'label' => 'Lieu de naissance',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Lieu de naissance'
                ]
            ])

            ->add('VilleNais', TextType::class, [
                'label' => 'Ville de naissance',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ville'
                ]
            ])

            // ==================================
            // INFORMATIONS CIN
            // ==================================

            ->add('Cinusers', TextType::class, [
                'label' => 'Numéro CIN',
                'required' => false,
                'empty_data' => null,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Numéro de CIN'
                ]
            ])

            ->add('LieuCin', TextType::class, [
                'label' => 'Lieu de délivrance CIN',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Lieu de délivrance'
                ]
            ])

            ->add('DateCin', DateType::class, [
                'label' => 'Date de délivrance CIN',
                'widget' => 'single_text',
                'required' => false,
                'input' => 'datetime',
                'empty_data' => null,
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            // ==================================
            // INFORMATIONS DE DOUBLON CIN
            // ==================================

            ->add('DuplicateCin', CheckboxType::class, [
                'label' => 'Possède un duplicata CIN',
                'required' => false,
                'false_values' => [null, '0', ''],
                'attr' => [
                    'class' => 'form-check-input'
                ]
            ])

            ->add('DateDuplicate', DateType::class, [
                'label' => 'Date du duplicata',
                'widget' => 'single_text',
                'required' => false,
                'input' => 'datetime',
                'empty_data' => null,
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            ->add('LieuDuplicateCin', TextType::class, [
                'label' => 'Lieu du duplicata CIN',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Lieu du duplicata'
                ]
            ])

            // ==================================
            // ADRESSE
            // ==================================

            ->add('AdresseUser', TextType::class, [
                'label' => 'Adresse',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Adresse actuelle'
                ]
            ])

            ->add('VilleUser', TextType::class, [
                'label' => 'Ville de résidence',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ville'
                ]
            ])

            ->add('DistrictUser', TextType::class, [
                'label' => 'District',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'District'
                ]
            ])

            ->add('ArondisementUser', TextType::class, [
                'label' => 'Arrondissement',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Arrondissement'
                ]
            ])

            // ==================================
            // INFORMATIONS PROFESSIONNELLES
            // ==================================

            ->add('ProfessionUser', TextType::class, [
                'label' => 'Profession',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Profession actuelle'
                ]
            ])

            ->add('PereUser', TextType::class, [
                'label' => 'Nom du père',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Nom du père'
                ]
            ])

            ->add('MereUser', TextType::class, [
                'label' => 'Nom de la mère',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Nom de la mère'
                ]
            ])

            // ==================================
            // PHOTO DE PROFIL
            // ==================================

            ->add('imageFile', VichImageType::class, [
                'label' => 'Photo de profil',
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
                'image_uri' => false,
                'attr' => [
                    'class' => 'form-control',
                    'accept' => 'image/jpeg,image/png,image/webp'
                ]
            ])

            // ==================================
            // INFORMATIONS DE CONTACT
            // ==================================

            ->add('EmailUser', EmailType::class, [
                'label' => 'Adresse e-mail',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@email.com'
                ]
            ])

            ->add('ContactUser', TextType::class, [
                'label' => 'Numéro de téléphone',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex : 0385207022'
                ]
            ])

            // ==================================
            // GESTION DES RÔLES
            // ==================================

            ->add('Roles', ChoiceType::class, [
                'label' => 'Rôle de l’utilisateur',
                'choices' => [
                    'Utilisateur' => 'ROLE_USER',
                    'Administrateur' => 'ROLE_ADMIN',
                    'Manager' => 'ROLE_MANAGER',
                    'Guide touristique' => 'ROLE_GUIDE',
                    'Prestataire' => 'ROLE_PRESTATAIRE',
                ],
                'multiple' => true,
                'expanded' => true,
                'required' => true,
                'attr' => [
                    'class' => 'form-check'
                ]
            ]);
    }

    public function configureOptions(
        OptionsResolver $resolver
    ): void {
        $resolver->setDefaults([
            'data_class' => Users::class,
            'method' => 'POST',
        ]);
    }
}

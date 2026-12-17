<?php

namespace App\Form;

use App\Entity\Inscription;
use App\Entity\Formation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class InscriptionFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            // Informations du participant
            ->add('nomParticipant', TextType::class, [
                'label' => 'Nom du participant',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrer le nom',
                ],
            ])

            ->add('prenomParticipant', TextType::class, [
                'label' => 'Prénom du participant',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrer le prénom',
                ],
            ])

            ->add('emailParticipant', EmailType::class, [
                'label' => 'Adresse e-mail',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@gmail.com',
                ],
            ])
    
            ->add('telephonParticipant', TelType::class, [
                'label' => 'Téléphone',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex : 0340000000',
                ],
            ])

            // Image du participant
        ->add('imageFile', VichImageType::class, [
            'required' => false,
            'label' => 'Photo du participant',
            'allow_delete' => true,
            'download_uri' => false,
            'image_uri' => true,
            'attr' => [
                'class' => 'form-control',
                'accept' => 'image/*',
            ],
        ])

            // Informations sur l'inscription
            ->add('dateInscription', DateTimeType::class, [
                'label' => 'Date d’inscription',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ]
            ])

            // ->add('statusInscription', ChoiceType::class, [
            //     'label' => 'Statut de l’inscription',
            //     'choices' => [
            //         'En attente' => 'En attente',
            //         'Validée' => 'Validée',
            //         'Refusée' => 'Refusée',
            //         'Annulée' => 'Annulée',
            //     ],
            //     'placeholder' => 'Choisir un statut',
            //     'attr' => [
            //         'class' => 'form-select',
            //     ],
            // ])

            // Informations financières
            ->add('fraisFormation', MoneyType::class, [
                'label' => 'Frais de formation',
                'currency' => 'MGA',
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Montant total',
                ],
            ]) 

            ->add('motantPayer', MoneyType::class, [
                'label' => 'Montant payé',
                'scale' => 2,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Montant déjà payé',
                ],
            ])

            ->add('restePayer', MoneyType::class, [
                'label' => 'Reste à payer',
                'scale' => 2,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Reste à payer',
                ],
            ])

            // Mode de paiement
            ->add('modePaiement', ChoiceType::class, [
                'label' => 'Mode de paiement',
                'choices' => [
                    'Espèces' => 'Espèces',
                    'Mobile Money - MVola' => 'MVola',
                    'Mobile Money - Orange Money' => 'Orange Money',
                    'Mobile Money - Airtel Money' => 'Airtel Money',
                    'Virement bancaire' => 'Virement bancaire',
                    'Chèque' => 'Chèque',
                ],
                'placeholder' => 'Sélectionner un mode de paiement',
                'required' => false,
                'attr' => [
                    'class' => 'form-select',
                ],
            ])

            ->add('referencePaiement', TextType::class, [
                'label' => 'Référence du paiement',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Numéro de transaction ou référence',
                ],
            ])

            ->add('statusPaiement', ChoiceType::class, [
                'label' => 'Statut du paiement',
                'choices' => [
                    'Non payé' => 'Non payé',
                    'Partiellement payé' => 'Partiellement payé',
                    'Payé' => 'Payé',
                    'En attente de vérification' => 'En attente',
                    'Remboursé' => 'Remboursé',
                ],
                'placeholder' => 'Choisir le statut du paiement',
                'attr' => [
                    'class' => 'form-select',
                ],
            ])

            // Observation
            ->add('observation', TextareaType::class, [
                'label' => 'Observation',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => 'Ajouter une observation...',
                ],
            ])

            // Formation concernée
            ->add('formation', EntityType::class, [
                'class' => Formation::class,
                'choice_label' => 'nomFormation',
                'label' => 'Formation concernée',
                'placeholder' => 'Sélectionner une formation',
                'required' => true,
                'attr' => [
                    'class' => 'form-select',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscription::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\Formation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FormationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('codeFormation')
            ->add('nomFormation')
            ->add('descriptionFormation')
            ->add('niveauFormation')
            ->add('dateDebutF')
            ->add('dateFinF')
            ->add('fraisFormation')
            ->add('typeFormation')
            ->add('dureeFormation')
            ->add('domaineFormation')
            ->add('capaciteMaxF')
            ->add('lieuFormation')
            ->add('imageFormation')
            ->add('modePaiement')
            ->add('statusFormation')
            ->add('createdAt', null, [
                'widget' => 'single_text'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}

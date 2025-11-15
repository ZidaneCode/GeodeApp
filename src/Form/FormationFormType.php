<?php

namespace App\Form;

use App\Entity\Formation;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FormationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre de la formation',
            ])
            ->add('institution', null, [
                'label' => 'Établissement',
            ])
            ->add('field', null, [
                'label' => 'Domaine',
                'required' => false,
            ])
            ->add('degree', null, [
                'label' => 'Diplôme / Certification',
                'required' => false,
            ])
            ->add('description', null, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('startDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de début',
            ])
            ->add('endDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de fin',
                'required' => false,
            ])
            ->add('isCurrent', CheckboxType::class, [
                'label' => 'Toujours en cours',
                'required' => false,
            ])
            ->add('isPublic', CheckboxType::class, [
                'label' => 'Visible publiquement',
                'required' => false,
            ])
            ->add('isVisibleInCV', CheckboxType::class, [
                'label' => 'Visible dans le CV ?',
                'required' => false,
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

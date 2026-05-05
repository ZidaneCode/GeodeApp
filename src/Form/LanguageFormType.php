<?php

namespace App\Form;

use App\Entity\Language;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LanguageFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', ChoiceType::class, [
                'label' => 'Langue',
                'choices' => [
                    'Allemand'    => 'Allemand',
                    'Anglais'     => 'Anglais',
                    'Arabe'       => 'Arabe',
                    'Chinois'     => 'Chinois',
                    'Espagnol'    => 'Espagnol',
                    'Français'    => 'Français',
                    'Italien'     => 'Italien',
                    'Japonais'    => 'Japonais',
                    'Kabyle'      => 'Kabyle',
                    'Néerlandais' => 'Néerlandais',
                    'Portugais'   => 'Portugais',
                    'Russe'       => 'Russe',
                    'Turc'        => 'Turc',
                ],
                'placeholder' => 'Choisissez une langue',
                'required' => true,
            ])
        
            ->add('level', ChoiceType::class, [
                'label' => 'Niveau',
                'choices' => [
                    'A1'    => 'A1',
                    'A2'    => 'A2',
                    'B1'    => 'B1',
                    'B2'    => 'B2',
                    'C1'    => 'C1',
                    'C2'    => 'C2',
                    'Maternelle' => 'Maternelle',
                ],
                'placeholder' => 'Choisissez un niveau',
                'required' => true,
            ])
            ->add('isVisibleInCV', CheckboxType::class, [
                'label'    => 'Afficher dans le CV',
                'required' => true,
            ])

            ->add('isPublic', CheckboxType::class, [
                'label'    => 'Visible publiquement',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Language::class,
        ]);
    }
}

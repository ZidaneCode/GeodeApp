<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('lastName')
            ->add('firstName')
            ->add('youtubeVideo')
            ->add('city')
            ->add('postalCode')
            ->add('numbrePhone')
            ->add('way')
            ->add('driverLicense', ChoiceType::class, [
                'label' => 'Permis de conduire',
                'choices' => [
                    'A' => 'A',
                    'A2' => 'A2',
                    'B' => 'B',
                    'C' => 'C',
                    'Pas de permis' => null,
                ],
                'required' => false,
                'placeholder' => 'Sélectionnez un permis',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}

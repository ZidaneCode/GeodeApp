<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\DBAL\Types\DateType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType as TypeDateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre du projet',
            ])
            ->add('description', null, [
                'label' => 'Description',
            ])
            ->add('technologies', null, [
                'label' => 'Technologies utilisées',
            ])
            ->add('startedAt', TypeDateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de début',
                'required' => true,
            ])
            ->add('endedAt', TypeDateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de fin',
                'required' => false,
            ])
            ->add('isOngoing', CheckboxType::class, [
                'label' => 'Projet en cours',
                'required' => false,
            ])
            ->add('demoLink', UrlType::class, [
                'label' => 'Lien de démonstration',
                'required' => false,
            ])
            ->add('gitHubLink', UrlType::class, [
                'label' => 'Lien GitHub',
                'required' => false,
            ])
            ->add('role', null, [
                'label' => 'Rôle dans le projet',
            ])
            ->add('image', FileType::class, [
                'label' => 'Image du projet',
                'mapped' => false,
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
            'data_class' => Project::class,
        ]);
    }
}

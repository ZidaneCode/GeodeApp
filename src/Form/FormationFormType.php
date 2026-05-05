<?php

namespace App\Form;

use App\Entity\Formation;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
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
            ]
        );
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            $data = $event->getData();
        
            $startDate = $data->getStartDate();
            $endDate   = $data->getEndDate();
            $today     = new \DateTimeImmutable('today');
        
            // Vérification 1 : startDate doit être ≤ aujourd'hui
            if ($startDate && $startDate > $today) {
                $form->get('startDate')->addError(
                    new FormError('La date de début ne peut pas être dans le futur.')
                );
            }
        
            // Vérification 2 : startDate < endDate seulement si endDate est rempli
            if ($startDate && $endDate && $startDate >= $endDate) {
                $form->get('startDate')->addError(
                    new FormError('La date de début doit être antérieure à la date de fin.')
                );
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}

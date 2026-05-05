<?php

namespace App\Form;

use App\Entity\Experience;
use App\Entity\User;
use Symfony\Component\Form\Extension\Core\Type\TextType; 
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExperienceFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Titre du poste
            ->add('title', TextType::class, [
                'label' => 'Titre du poste',
                'attr' => ['placeholder' => 'Ex : Développeur Symfony'],
            ])

            // Nom de l’entreprise
            ->add('company', TextType::class, [
                'label' => 'Entreprise',
                'attr' => ['placeholder' => 'Ex : Capgemini'],
            ])

            // Lieu de travail
            ->add('location', TextType::class, [
                'label' => 'Lieu',
                'required' => false,
                'attr' => ['placeholder' => 'Ex : Marseille, France'],
            ])

            // Date de début
            ->add('startDate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text', // affiche un input type="date"
                'input' => 'datetime_immutable', // si ton entité utilise DateTimeImmutable
            ])

            // Date de fin
            ->add('endDate', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'required' => false, // facultatif si le poste est en cours
                'input' => 'datetime_immutable',
            ])

            // Poste actuel
            ->add('isCurrent', CheckboxType::class, [
                'label' => 'Poste actuel',
                'required' => false,
            ])

            // Technologies utilisées
            ->add('technologies', TextType::class, [
                'label' => 'Technologies utilisées',
                'required' => false,
                'attr' => ['placeholder' => 'Ex : PHP, Symfony, MySQL, Docker'],
            ])

            // Description de l’expérience
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Décrivez votre rôle, vos missions, les résultats obtenus...',
                ],
            ])

            // Type de contrat
            ->add('contractType', ChoiceType::class, [
                'label' => 'Type de contrat',
                'required' => false,
                'choices' => [
                    'CDI' => 'CDI',
                    'CDD' => 'CDD',
                    'Stage' => 'Stage',
                    'Alternance' => 'Alternance',
                    'Freelance' => 'Freelance',
                    'Autre' => 'Autre',
                ],
                'placeholder' => 'Choisissez un type de contrat',
            ])
            ->add('isPublic', CheckboxType::class, [
                'label' => 'Visible publiquement',
                'required' => false,
            ])
            ->add('isVisibleInCV', CheckboxType::class, [
                'label' => 'Visible dans le CV ?',
                'required' => false,
            ])

            // Propriétaire de l’expérience (l’utilisateur)
        ;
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
            'data_class' => Experience::class,
        ]);
    }
}

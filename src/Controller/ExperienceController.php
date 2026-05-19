<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\ExperienceFormType;
use App\Repository\ExperienceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ExperienceController extends AbstractController
{
    #[Route('/experience', name: 'app_experience')]
    public function index(): Response
    {
        return $this->render('experience/index.html.twig', [
            'controller_name' => 'ExperienceController',
        ]);
    }
    #[Route('/experience/add', name: 'app_experience_add')]
    public function addExperience(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $experience = new Experience();
        $form = $this->createForm(ExperienceFormType::class, $experience);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $startDate = $form->get('startDate')->getData();
            $endDate   = $form->get('endDate')->getData();
             if ($endDate === null || $endDate === '') {
                // Cocher la case "En cours"
                $experience->setIsCurrent(true);
            } elseif ( $startDate >= $endDate) {
                $this->addFlash('error', 'La date de début doit être inférieure à la date de fin.');
                return $this->redirectToRoute('app_experiences_list');
            }
            $experience->setOwner($user);
            $em->persist($experience);
            $em->flush();

            $this->addFlash('success', 'L\'expérience "' . $experience->getTitle() . '" chez ' . $experience->getCompany() . ' a été ajoutée avec succès !');

            // Redirige pour éviter le double submit
            return $this->redirectToRoute('app_experiences_list');
        }

        return $this->render('experience/index.html.twig', [
            'experienceForm' => $form->createView(),
            'user' => $user,
        ]);
    }
    #[Route('/experience/update/{id}', name: 'app_experience_update')]
    public function updateExperience(int $id,Request $request,EntityManagerInterface $em,ExperienceRepository $experienceRepository): Response {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Récupérer l'expérience depuis la base de données
        $experience = $experienceRepository->find($id);

        // Vérifier que l'expérience existe et appartient à l'utilisateur
        if (!$experience || $experience->getOwner() !== $user) {
            $this->addFlash('danger', 'Expérience introuvable ou accès interdit.');
            return $this->redirectToRoute('app_experiences_list'); // redirection vers profil
        }

        // Créer le formulaire en liant l'objet existant
        $form = $this->createForm(ExperienceFormType::class, $experience);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($experience); // persist facultatif pour un objet existant
            $em->flush();

            $this->addFlash('success', 'L\'expérience "' . $experience->getTitle() . '" chez "' . $experience->getCompany() . '" a été mise à jour avec succès !');


            return $this->redirectToRoute('app_profile'); // ou la page de liste d'expériences
        }

        return $this->render('experience/update.html.twig', [
            'experienceForm' => $form->createView(),
            'user' => $user,
            'experience' => $experience,
        ]);
    }

    #[Route('/experience/delete/{id}', name: 'app_experience_delete')]
    public function deleteExperience(int $id , Request $request,EntityManagerInterface $entityManager, ExperienceRepository $experienceRepository) : Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash('danger',"Vous devez être connecté pour accéder à cette page.");
            return $this->redirectToRoute("app_login");
        }
        $experience=$experienceRepository->find($id);

        if (!$experience || $experience->getOwner()!==$user) {
            
            $this->addFlash('danger', 'Expérience introuvable ou accès interdit.');
            return $this->redirectToRoute('app_experiences_list'); 
        }

        $entityManager->remove($experience);
        $entityManager->flush();
        $this->addFlash('warning', 'L\'expérience "' . $experience->getTitle() . '" chez "' . $experience->getCompany() . '" vient d\'être supprimée.');

        return $this->redirectToRoute('app_experiences_list');
        
    }
}

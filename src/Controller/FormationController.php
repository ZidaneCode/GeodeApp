<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Form\FormationFormType;
use App\Repository\FormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FormationController extends AbstractController
{
    #[Route('/formation', name: 'app_formation')]
    public function index(): Response
    {
        return $this->render('formation/index.html.twig', [
            'controller_name' => 'FormationController',
        ]);
    }
    #[Route('/formation/add', name: 'app_formation_add')]
    public function addFormation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }
        $formation = new Formation;
        $formatioForm = $this->createForm(FormationFormType::class, $formation);
        $formatioForm->handleRequest($request);
        if ($formatioForm->isSubmitted() && $formatioForm->isValid()) {

            $startDate = $formatioForm->get('startDate')->getData();
            $endDate   = $formatioForm->get('endDate')->getData();

            if ($endDate === null || $endDate === '') {
                // Cocher la case "En cours"
                $formation->setIsCurrent(true);
            } elseif ($startDate >= $endDate) {
                $this->addFlash('error', 'La date de début doit être antérieure à la date de fin.');
                return $this->redirectToRoute('app_formations_list');
            }

            $formation->setUser($user);
            $entityManager->persist($formation);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'La formation "' . $formation->getTitle() . ' à ' . $formation->getInstitution() . '" est bien ajoutée'
            );

            return $this->redirectToRoute('app_formations_list');
        }

        return $this->render('formation/index.html.twig', [
            'formationForm' => $formatioForm->createView(),
            'user' => $user,
            'formation' => $formation = null,
        ]);
    }

    #[Route('/formation/update/{id}', name: 'app_formation_update')]
    public function updateFormation(int $id, Request $request, EntityManagerInterface $entityManager, FormationRepository $formationRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }
        $formation = $formationRepository->find($id);

        if (!$formation || $formation->getUser() !== $user) {
            $this->addFlash('danger', 'Formation introuvable ou accès interdit.');
            return $this->redirectToRoute('app_formations_list');
        }
        $formatioForm = $this->createForm(FormationFormType::class, $formation);
        $formatioForm->handleRequest($request);
        if ($formatioForm->isSubmitted() && $formatioForm->isValid()) {

            $entityManager->persist($formation);
            $entityManager->flush();

            $this->addFlash('success', 'la formation: "' . $formation->getTitle() . ' à ' . $formation->getInstitution() . '" a été mise à jour avec succès !');
            return $this->redirectToRoute('app_formations_list');
        }
        return $this->render('formation/index.html.twig', [
            'formationForm' => $formatioForm->createView(),
            'user' => $user,
            'formation' => $formation,
        ]);
    }

    #[Route('/formation/delete/{id}', name: 'app_formation_delete')]
    public function deleteFormation(int $id, Request $request, EntityManagerInterface $entityManager, FormationRepository $formationRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }
        $formation = $formationRepository->find($id);

        if (!$formation || $formation->getUser() !== $user) {
            $this->addFlash('danger', 'Formation introuvable ou accès interdit.');
            return $this->redirectToRoute('app_formations_list');
        }

        $entityManager->remove($formation);
        $entityManager->flush();

        $this->addFlash('warning', 'la formation: "' . $formation->getTitle() . ' à ' . $formation->getInstitution() . '" a été supprimée avec succès !');
        return $this->redirectToRoute('app_formations_list');
    }
}

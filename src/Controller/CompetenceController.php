<?php

namespace App\Controller;

use App\Entity\Competence;
use App\Form\CompetenceFormType;
use App\Repository\CompetenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CompetenceController extends AbstractController
{


    #[Route('/competence/add', name: 'app_competence_add')]
    public function addCompetence(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }
        $competence = new Competence;
        $competenceForm = $this->createForm(CompetenceFormType::class, $competence);
        $competenceForm->handleRequest($request);
        if ($competenceForm->isSubmitted() && $competenceForm->isValid()) {
            $competence->setOwner($user);
            $entityManager->persist($competence);
            $entityManager->flush();
            $this->addFlash('success', 'La compétence "' . $competence->getName() . '" a été ajoutée avec succès !');
            return $this->redirectToRoute('app_profile');
        }
        return $this->render('competence/index.html.twig', [
            'competenceForm' => $competenceForm->createView(),
            'user' => $user,
        ]);
    }
    #[Route('/competence/update/{id}', name: 'app_competence_update')]
    public function updateCompetence(int $id, Request $request, EntityManagerInterface $entityManager, CompetenceRepository $competenceRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }

        $competence = $competenceRepository->find($id);
        // Vérifier que la compétance existe et appartient à l'utilisateur
        if (!$competence || $competence->getOwner() !== $user) {
            $this->addFlash('danger', 'Compétence introuvable ou accès interdit.');
            return $this->redirectToRoute('app_competences_list'); // redirection vers profil
        }

        $competenceForm = $this->createForm(CompetenceFormType::class, $competence);
        $competenceForm->handleRequest($request);
        if ($competenceForm->isSubmitted() && $competenceForm->isValid()) {
            $entityManager->persist($competence);
            $entityManager->flush();
            $this->addFlash('success', 'La compétence "' . $competence->getName() . '" a été mise à jour avec succès !');
            return $this->redirectToRoute('app_competences_list');
        }
        return $this->render('competence/update.html.twig', [
            'competenceForm' => $competenceForm->createView(),
            'user' => $user,
            'competence' => $competence,
        ]);
    }

    #[Route('/competence/delete/{id}', name: 'app_competence_delete')]
    public function deleteCompetence(int $id, Request $request, EntityManagerInterface $entityManager, CompetenceRepository $competenceRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter ');
            return $this->redirectToRoute('app_login');
        }

        $competence = $competenceRepository->find($id);
        // Vérifier que la compétance existe et appartient à l'utilisateur
        if (!$competence || $competence->getOwner() !== $user) {
            $this->addFlash('danger', 'Compétence introuvable ou accès interdit.');
            return $this->redirectToRoute('app_competences_list'); // redirection vers profil
        }

        $entityManager->remove($competence);
        $entityManager->flush();

        
        $this->addFlash('warning', 'La compétence "' . $competence->getName() . '" a été supprimée avec succès !');
            return $this->redirectToRoute('app_competences_list');
    }
}

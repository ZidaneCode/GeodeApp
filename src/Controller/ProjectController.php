<?php

namespace App\Controller;

use App\Entity\Project;
use App\Form\ProjectFormType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/project/add', name: 'app_project_add')]
    public function addProject(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter');
            return $this->redirectToRoute("app_login");
        }
        $project = new Project;
        $projectForm = $this->createForm(ProjectFormType::class, $project);
        $projectForm->handleRequest($request);
        if ($projectForm->isSubmitted() && $projectForm->isValid()) {
            $startDate = $projectForm->get('startedAt')->getData();
            $endDate   = $projectForm->get('endedAt')->getData();

            if ($endDate === null || $endDate === '') {
                
                $project->setIsOngoing(true);
            } elseif ($startDate >= $endDate) {
                $this->addFlash('error', 'La date de début doit être antérieure à la date de fin.');
                return $this->redirectToRoute('app_projects_list');
            }
            $project->setOwner($user);
            $entityManager->persist($project);
            $entityManager->flush();
            $this->addFlash('success', 'Le projet "' . $project->getTitle() . '" a été ajouté avec succès !');
            return $this->redirectToRoute('app_projects_list');
        }
        return $this->render('project/index.html.twig', [
            'projectForm' => $projectForm->createView(),
            'user' => $user,

        ]);
    }

    #[Route('/project/update/{id}', name: 'app_project_update')]
    public function updateProject(int $id, Request $request, EntityManagerInterface $entityManager, ProjectRepository $projectRepository): Response

    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter');
            return $this->redirectToRoute("app_login");
        }
        $project = $projectRepository->find($id);

        if (!$project || $project->getOwner()!==$user) {
            $this->addFlash('danger', 'Projet introuvable ou accès interdit.');
            return $this->redirectToRoute('app_projects_list'); 
        }

        $projectForm = $this->createForm(ProjectFormType::class, $project);
        $projectForm->handleRequest($request);

        if ($projectForm->isSubmitted() && $projectForm->isValid()) {
            $startDate = $projectForm->get('startedAt')->getData();
            $endDate   = $projectForm->get('endedAt')->getData();
        
            if ($startDate >= $endDate) {
                $this->addFlash('error', 'La date de début doit être antérieure à la date de fin.');
                return $this->redirectToRoute('app_project_update');
            }
            $entityManager->persist($project);
            $entityManager->flush();
            $this->addFlash('success', 'Le projet "' . $project->getTitle() . '" a été mis à jour avec succès !');
            return $this->redirectToRoute('app_projects_list');
        }
        return $this->render('project/update.html.twig', [
            'projectForm' => $projectForm->createView(),
            'user' => $user,
            'project'=>$project,

        ]);
    }

    #[Route('/project/delete/{id}', name: 'app_project_delete')]
    public function deleteProject(int $id, Request $request, EntityManagerInterface $entityManager, ProjectRepository $projectRepository): Response

    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'vous devez vous connecter');
            return $this->redirectToRoute("app_login");
        }
        $project = $projectRepository->find($id);

        if (!$project || $project->getOwner()!==$user) {
            $this->addFlash('danger', 'Projet introuvable ou accès interdit.');
            return $this->redirectToRoute('app_projects_list'); 
        }

        $entityManager->remove($project);
        $entityManager->flush();
        $this->addFlash('warning', 'Le projet "' . $project->getTitle() . '" a été supprimé avec succès !');
            return $this->redirectToRoute('app_projects_list');
    }

}

<?php

namespace App\Controller;

use App\Entity\Hobby;
use App\Form\HobbyFormType;
use App\Repository\HobbyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HobbyController extends AbstractController
{
    #[Route('/hobby/add', name: 'app_hobby_add')]
    public function addHobby(Request $request,EntityManagerInterface $em): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter !");
            return $this->redirectToRoute("app_login");
        }
        $hobby=new Hobby;
        $HobbyForm=$this->createForm(HobbyFormType::class,$hobby);   
        $HobbyForm->handleRequest($request);

        if ($HobbyForm->isSubmitted()&&$HobbyForm->isValid()) {
            $hobby->setCreatedAt(new \DateTimeImmutable());
            $hobby->setUpdatedAt(new \DateTimeImmutable());
            $hobby->setUser($user);
            $em->persist($hobby);
            $em->flush();
            $this->addFlash("success", "Centre d'intérêt ajouté !");
            return $this->redirectToRoute("app_hobbies_list");
        }
        return $this->render('hobby/index.html.twig', [
            'user' => $user,
            'form'=>$HobbyForm->createView(),
        ]);
    }

    #[Route('/hobby/update/{id}', name: 'app_hobby_update')]
    public function updateHobby(int $id,Request $request,EntityManagerInterface $em,HobbyRepository $hobbyRepository): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter !");
            return $this->redirectToRoute("app_login");
        }
        $hobby= $hobbyRepository->find($id);
        
        if (!$hobby || $hobby->getUser()!==$user) {
            $this->addFlash('danger', 'Centre d\'intérêt introuvable ou accès interdit.');
            return $this->redirectToRoute('app_hobbies_list');
        }
        $HobbyForm=$this->createForm(HobbyFormType::class,$hobby);   
        $HobbyForm->handleRequest($request);

        if ($HobbyForm->isSubmitted()&&$HobbyForm->isValid()) {
            $hobby->setCreatedAt(new \DateTimeImmutable());
            $hobby->setUpdatedAt(new \DateTimeImmutable());
            $hobby->setUser($user);
            $em->persist($hobby);
            $em->flush();
            $this->addFlash("success", "Centre d'intérêt mis à jour !");
            return $this->redirectToRoute("app_hobbies_list");
        }
        return $this->render('hobby/index.html.twig', [
            'user' => $user,
            'form'=>$HobbyForm->createView(),
        ]);
    }

    #[Route('/hobby/delete/{id}', name: 'app_hobby_delete')]
    public function delete(int $id, EntityManagerInterface $em,HobbyRepository $hobbyRepository): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter !");
            return $this->redirectToRoute("app_login");
        }
        $hobby= $hobbyRepository->find($id);
        
        if (!$hobby || $hobby->getUser()!==$user) {
            $this->addFlash('danger', 'Centre d\'intérêt introuvable ou accès interdit.');
            return $this->redirectToRoute('app_hobbies_list');
        }
        $em->remove($hobby);
        $em->flush();

        $this->addFlash("warning", "Centre d'intérêt supprimé !");
        return $this->redirectToRoute("app_hobbies_list");
    }
}

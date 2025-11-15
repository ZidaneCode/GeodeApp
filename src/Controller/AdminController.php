<?php

namespace App\Controller;

use App\Repository\UserRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_users')]
    public function index(UserRepository $userRepository): Response
    {
        $user=$this->getUser();
        
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $this->addFlash('danger', 'Accès non autorisé');
            return $this->redirectToRoute('app_profil');
        }

        $users=$userRepository->findAll();
        return $this->render('admin/user/index.html.twig', [
            'user' => $user,
            'users'=>$users,
        ]);
    }

    #[Route('/admin/user/delete/{id}', name: 'app_admin_users_delete')]
    public function updateUser(int $id ,UserRepository $userRepository,EntityManagerInterface $em): Response
    {
        $user=$this->getUser();
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $this->addFlash('danger', 'Accès non autorisé');
            return $this->redirectToRoute('app_profil');
        }

        $user=$userRepository->find($id);
        if (!$user) {
            $this->addFlash('danger','l\'utilisateur n\'éxiste pas ');
            return $this->redirectToRoute('app_profil');
        }else {
            $em->remove($user);
            $em->flush();

        $this->addFlash('warning','L\'utilisateur "'.$user->getLastName().' '.$user->getFirstName().'" est Suprimé');
        return $this->redirectToRoute("app_Admin_users");
        }
        
    }
}

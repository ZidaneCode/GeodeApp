<?php

namespace App\Controller;

use App\Form\UserFormType;
use App\Repository\UserRepository;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin/user/', name: 'app_admin_users')]
    public function index(UserRepository $userRepository): Response
    {
        $user=$this->getUser();
        
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $this->addFlash('danger', 'Accès non autorisé');
            return $this->redirectToRoute('app_profile');
        }

        $users=$userRepository->findAll();
        return $this->render('admin/user/index.html.twig', [
            'user' => $user,
            'users'=>$users,
        ]);
    }

    #[Route('/admin/user/delete/{id}', name: 'app_admin_users_delete')]
    public function deleteUser(int $id ,UserRepository $userRepository,EntityManagerInterface $em,PictureService $pictureService): Response
    {
        $user=$this->getUser();
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $this->addFlash('danger', 'Accès non autorisé');
            return $this->redirectToRoute('app_profile');
        }

        $userD=$userRepository->find($id);
        if (!$userD) {
            $this->addFlash('danger','l\'utilisateur n\'éxiste pas ');
            return $this->redirectToRoute('app_profile');
        }else {
            $pictur=$userD->getPhoto();
            $folder = 'pic_profile';
            $nameFile = str_replace('300x300-', '', $pictur);
            $pictureService->delete($nameFile, $folder, 300, 300);
            $em->remove($userD);
            $em->flush();

        $this->addFlash('warning','L\'utilisateur "'.$userD->getLastName().' '.$userD->getFirstName().'" est Suprimé');
        return $this->redirectToRoute("app_admin_users");
        }
        
    }

    #[Route('/admin/user/update/{id}', name: 'app_admin_users_update')]
    public function updateUser(Request $request,int $id ,UserRepository $userRepository,EntityManagerInterface $em): Response
    {
        $user=$this->getUser();
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $this->addFlash('danger', 'Accès non autorisé');
            return $this->redirectToRoute('app_profile');
        }

        $user=$userRepository->find($id);
        
        if (!$user) {
            $this->addFlash('danger','l\'utilisateur n\'éxiste pas ');
            return $this->redirectToRoute('app_profile');
        }else {
            $userForm=$this->createForm(UserFormType::class,$user);
            $userForm->handleRequest($request);
            if ($userForm->isSubmitted()&&$userForm->isValid()) {
                $em->persist($user);
                $em->flush();
                $this->addFlash('success',"l'utilisateur es mis à jour !");
                return $this->redirectToRoute('app_admin_users');
            }
            return $this->render('user/index.html.twig',[
                'userForm'=>$userForm
            ]);
        }
        
    }
}

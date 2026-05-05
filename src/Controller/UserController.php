<?php

namespace App\Controller;

use App\Form\UserFormType;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{

    #[Route('/user/update', name: 'app_user_update')]
    public function updatePersonnalInfo(Request $request,EntityManagerInterface $em): Response
    {
        $user=$this->getUser();
        if(!$user){
            $this->addFlash('danger','vous devez vous connecter pour continuer');
            return $this->redirectToRoute('app_login');
        }
        $userForm=$this->createForm(UserFormType::class,$user);
        $userForm->handleRequest($request);
        if ($userForm->isSubmitted()&&$userForm->isValid()) {
            $em->persist($user);
            $em->flush();
            $this->addFlash('success','vous informations sont mise a jour');
            return $this->redirectToRoute('app_profile');
        }
        return $this->render('user/index.html.twig', [
            'userForm' => $userForm->createView(),
            'user'=>$user,
        ]);
    }
}

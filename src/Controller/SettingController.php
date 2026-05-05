<?php

namespace App\Controller;

use App\Form\ResetPassFormType;
use App\Repository\UserRepository;
use App\Service\AccessTokenGeneratorService;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security as SecurityBundleSecurity;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\Security\Core\User\UserInterface;

final class SettingController extends AbstractController
{
    #[Route('/settings/generate-new-token', name: 'app_setting_generate_new_token')]
    public function updateToken(AccessTokenGeneratorService $tokenGen,UserRepository $userRepository,EntityManagerInterface $em): Response
    {
        $user=$userRepository->find($this->getUser());
        if (!$user) {

            $this->addFlash('danger',"vous devez vous connecter!");
            return $this->redirectToRoute('app_login');
        }else {
            $geodeToken = $tokenGen->generateRandomToken(
                $user->getFirstName(),
                $user->getLastName(),
                $user->getEmail()
            );
            $user->setGeodeAccessToken($geodeToken);
            $em->persist($user);
            $em->flush();
            $this->addFlash("success",'Un nouveau token a été générié ');
            return $this->redirectToRoute("app_profile");

        }
        
    }
    #[Route('/setting/modifier/maile', name: 'app_setting_update_mail')]
    public function updateMail(): Response
    {
        return $this->render('setting/index.html.twig', [
            'controller_name' => 'SettingController',
        ]);
    }
    #[Route('/setting/modifier/mot_de_passe ', name: 'update_passe')]
    public function resetPasse(UserPasswordHasherInterface $passwordHasher,Request $request,UserRepository $userRepository,EntityManagerInterface $em) : Response
    {
        $user=$userRepository->find($this->getUser());
        if ($user) {
            $formPassReset=$this->createForm(ResetPassFormType::class);
            $formPassReset->handleRequest($request);
            if ($formPassReset->isSubmitted()&&$formPassReset->isValid()) {
                $user->setPassword($passwordHasher->hashPassword($user,$formPassReset->get('plainPassword')->getData()));
                $em->persist($user);
                $em->flush();

                $this->addFlash('success','mot de pass modifié !');
                return $this->redirectToRoute('app_profile');

            }
            return $this->render('security/reset_password.html.twig', [
                'form' => $formPassReset->createView()
            ]);
        }
        $this->addFlash('danger','un problème est survenu !');
        return $this->redirectToRoute('app_login');
        
    }

    #[Route('supprimer-mon-profile', name: 'delete_my_profil')]
    public function deleteUser(UserRepository $userRepository,EntityManagerInterface $em,PictureService $pictureService,SecurityBundleSecurity $security): Response
    {

        $user=$userRepository->find($this->getUser());
        if (!$user) {
            $this->addFlash('danger','l\'utilisateur n\'éxiste pas ');
            return $this->redirectToRoute('app_profile');
        }else {
            $pictur=$user->getPhoto();
            $folder = 'pic_profile';
            $nameFile = str_replace('300x300-', '', $pictur);
            $pictureService->delete($nameFile, $folder, 300, 300);
            $em->remove($user);
            $em->flush();
            $security->logout(true);

        $this->addFlash('warning'," votre compte est Supprimé");
        return $this->redirectToRoute("app_admin_users");
        }
        
    }

#[Route('/preferences/export-json', name: 'app_export_user_json')]
public function exportJson(UserInterface $user,UserRepository $userRepository): Response
{

    // Récupère toutes les informations utilisateur
    $user=$userRepository->find($this->getUser());
        if (!$user) {
            $this->addFlash('danger','l\'utilisateur n\'éxiste pas ');
            return $this->redirectToRoute('app_profile');
        }else {
            $data = [
                'id' => $user->getId(),
                 'email' => $user->getEmail(),
                 'nom' => $user->getLastName(),
                 'prenom' => $user->getFirstName(),
                 'roles' => $user->getRoles(),
                // Ajoute ici toutes les autres données pertinentes
            ];


                $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

                $response = new Response($json);
                $response->headers->set('Content-Type', 'application/json');
                $response->headers->set('Content-Disposition', 'attachment; filename="mes_donnees.json"');
        }
    return $response;
}

}

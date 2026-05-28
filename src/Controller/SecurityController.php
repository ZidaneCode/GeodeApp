<?php

namespace App\Controller;

use App\Form\RestPasswordFormType;
use App\Form\ResetPassFormType;
use App\Repository\UserRepository;
use App\Service\SendMailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\TokenGenerator\TokenGeneratorInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Config\Security\PasswordHasherConfig;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(path: '/mot-de-passe_oublié', name: 'forgotten_passe')]
    public function resetPassword(TokenGeneratorInterface $tokenGenerator,Request $request,UserRepository $userRepository,EntityManagerInterface $em,SendMailService $mail): Response
    {
        $formPasse=$this->createForm(RestPasswordFormType::class);
        $formPasse->handleRequest($request);

        if ($formPasse->isSubmitted()&&$formPasse->isValid()) {
           $user=$userRepository->findOneByEmail($formPasse->get('email')->getData());

           if ($user) {
                //on génére un token
                $token=$tokenGenerator->generateToken();
                $user->setResetPassword($token);
                $em->persist($user);
                $em->flush();
                //génération d'un url
                $url=$this->generateUrl('reste_passe',['token'=>$token],UrlGeneratorInterface::ABSOLUTE_URL);
                // on envoie le mail 
                $context=compact('url','user');
                $mail->send(
                    'redjdalzidane02@gmail.com',
                    $user->getEmail(),
                    'réinitialisation de mot de passe',
                    'passwordReset',
                    $context
                );
                $this->addFlash('success','e-mail envoyé !');
                return $this->redirectToRoute('app_login');
           }
           $this->addFlash('danger','un problème est survenu');
           return $this->redirectToRoute('app_login');
        }
       return $this->render('/security/resetPassword.html.twig',[
                                'form'=>$formPasse,
                            ]);
    }
    #[Route(path: '/mot-de-passe_oublié/{token}', name: 'reste_passe')]
    public function resetPasse(UserPasswordHasherInterface $passwordHasher,Request $request,$token,UserRepository $userRepository,EntityManagerInterface $em) : Response
    {
        $user=$userRepository->findOneBy(["resetPassword"=>$token]);
        if ($user) {
            $formPassReset=$this->createForm(ResetPassFormType::class);
            $formPassReset->handleRequest($request);
            if ($formPassReset->isSubmitted()&&$formPassReset->isValid()) {
                $user->setResetPassword("");
                $user->setPassword($passwordHasher->hashPassword($user,$formPassReset->get('plainPassword')->getData()));
                $em->persist($user);
                $em->flush();

                $this->addFlash('success','mot de pass modifié !');
                return $this->redirectToRoute('app_login');

            }
            return $this->render('security/reset_password.html.twig', [
                'form' => $formPassReset->createView()
            ]);
        }
        $this->addFlash('danger','un problème est survenu !');
        return $this->redirectToRoute('app_login');
        
    }
}

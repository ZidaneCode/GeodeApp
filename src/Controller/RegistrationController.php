<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use App\Security\LoginFormAuthenticator;
use App\Service\AccessTokenGeneratorService;
use App\Service\JWTService;
use App\Service\SendMailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(SendMailService $mail,JWTService $jwt,Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager,AccessTokenGeneratorService $tokenGen): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setLastName($form->get('lastName')->getData());
            $user->setFirstName($form->get('firstName')->getData());
            $user->setPhoto('default.png');


            // encode the plain password
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $geodeToken = $tokenGen->generateRandomToken(
                $user->getFirstName(),
                $user->getLastName(),
                $user->getEmail()
            );
            $user->setGeodeAccessToken($geodeToken);

            $entityManager->persist($user);
            $entityManager->flush();

            /*$this->addFlash('info','Geode vous souhaite la bien veneau');
            return $this->render('profil/index.html.twig', [
                'user'=>$user,
            ]

            );*/

            // do anything else you need here, like send an email
             //creation de JWT de l'utilisateur
            //on va cree le header 
            /////////////////////////////////////////////////////////////////
            $header=[
                'typ'=>'JWT',
                'alg'=>'HS256'
            ];
            //on va cree le payload
            $payload=[
                'user_id'=>$user->getId(),
                'role'=>"user"
            ];
            //on génére le token
            $token=$jwt->generate($header,$payload,$this->getParameter('app.jwtsecret'));
           
            //dd($tokenValidation);
            // do anything else you need here, like send an email
            //on envoi un email pour validé son compte 
            $mail->send(
                "redjdalzidane02@gmail.com",
                $user->getEmail(),
                "Activation de votre compte sur notre Site Geode",
                "complementRegister",
                compact('user','token')

            );
            ///////////////////////////////////////////////////////////////////
            return $security->login($user, LoginFormAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    ////////////////////////////////////////////////////////////////////////////
    //une autre méthode pour completer et valider l'inscription de l'utilisateur

    #[Route("/Valider_Mon_Compte/{token}",name:'app_user_activation',requirements: ['token' => '.+'])]
    public function verify( $token ,JWTService $jwt,UserRepository $userRepository,EntityManagerInterface $entityManager):Response
    {
        
       //on verife si le token est valide ,na pas expiré,n'est pas modifié
       if ($jwt->isValid($token)&& !$jwt->isExpired($token)&&$jwt->check($token,$this->getParameter('app.jwtsecret'))) {
            //on recuper le payload
            $payload=$jwt->getPayload($token);
            //on recuper  l'utilisateur de token
            $user=$userRepository->find($payload['user_id']);
            //on vérife que l'utilisateur existe et n'a pas encour validé son compte 
            if ($user && !$user->isValide()) {

                    $user=$userRepository->find($payload['user_id']);
                    
                    $user->setIsValide(true);
                    $entityManager->flush($user);
                    $this->addFlash('success','votre  compte est validé !');
                    return $this->redirectToRoute('app_profile');

            }
                
                
        }
       $this->addFlash('danger','le token est invalide ou a expiré');
       return $this->redirectToRoute('app_login');
        
    }
   

//on renvoie le lien de vérification
#[Route('/renvoiverif', name:'app_resend_verif')]
public function resendVerif(SendMailService $mail,JWTService $jwt,UserRepository $userRepository,SendMailService $mailer): Response
{
    $user = $this->getUser();
    if (!$user) {
        $this->addFlash('danger','vous devez étre connecté pour accéder a cette page');
        return $this->redirectToRoute('app_login');
    }
    if ($user->isValide()) {
        $this->addFlash('warning','votre compte est déja validé');
        return $this->redirectToRoute('app_profile');
    }
    //creation de JWT de l'utilisateur
    $header=[
        'typ'=>'JWT',
        'alg'=>'HS256'
    ];
    //on va cree le payload
    $payload=[
        'user_id'=>$user->getId(),
        'role'=>"user"
    ];
    //on génére le token
    $token=$jwt->generate($header,$payload,$this->getParameter('app.jwtsecret'));
   
    //on envoi un email pour validé son compte 
    $mail->send(
        "redjdalzidane02@gmail.com",
        $user->getEmail(),
        "Activation de votre compte sur notre Site Geode",
        "complementRegister",
        compact('user','token')

    );
     $this->addFlash('success','email de vérification envoyé ');
    return $this->redirectToRoute('app_profile');

}

}

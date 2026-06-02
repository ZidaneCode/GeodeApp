<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\SendMailService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $user=$this->getUser();
        return $this->render('home/index.html.twig', [
            'user' => $user,
        ]);
    }
    #[Route('/search/token', name: 'app_search_token')]
    public function searchByToken(Request $request ,UserRepository $userRepository): Response
    {
        $token = $request->query->get('token');

        if (!$token) {
            $this->addFlash('warning', 'Veuillez saisir un token.');
            return $this->redirectToRoute('app_home');
        }

        $user = $userRepository->findOneBy(['GeodeAccessToken' => $token]);
        if ($user) {
            $this->addFlash('success', 'Candidat trouvé :"'.$user->getLastName().' '.$user->getfirstName());
            return $this->render("home/detailsCandidat.html.twig",[
                "candidate"=>$user,
            ]
        );
        } else {
            $this->addFlash('danger', 'Aucun candidat trouvé pour ce token.');
        }

        return $this->redirectToRoute('app_home');
    }
  #[Route('/candidate/send-email', name: 'candidate_send_email', methods: ['POST'])]
public function sendEmail(
    Request $request,
    SendMailService $mail
): JsonResponse {

    $data = json_decode($request->getContent(), true);
    dd($data);

    $senderEmail = $data['senderEmail'] ?? null;
    $message = $data['message'] ?? null;
    $candidateEmail = $data['candidateEmail'] ?? null;

    if (!$senderEmail || !$message || !$candidateEmail) {
        return $this->json([
            'success' => false,
            'message' => 'Données manquantes'
        ], 400);
    }

    $mail->send(
        'redjdalzidane02@gmail.com', // ou ton email système
        $candidateEmail,
        'Un recruteur vous a contacté',
        'contactCandidate',
        compact('senderEmail', 'message')
    );

    return $this->json([
        'success' => true,
        'message' => 'Votre message a été envoyé.'
    ]);

    }
}
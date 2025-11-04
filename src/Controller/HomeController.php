<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
    #[Route('/search/token', name: 'app_search_token')]
    public function searchByToken(Request $request): Response
    {
        $token = $request->query->get('token');

        if (!$token) {
            $this->addFlash('warning', 'Veuillez saisir un token.');
            return $this->redirectToRoute('app_home');
        }

        // 👉 Ici, tu mettras ta logique pour rechercher le candidat via son token
        // Exemple : $candidate = $candidateRepository->findOneBy(['token' => $token]);

        // Pour l’instant, on fait une simulation
        if ($token === '12345') {
            $this->addFlash('success', 'Candidat trouvé : Jean Dupont');
        } else {
            $this->addFlash('danger', 'Aucun candidat trouvé pour ce token.');
        }

        return $this->redirectToRoute('app_home');
    }
}

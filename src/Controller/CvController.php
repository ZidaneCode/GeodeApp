<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CvController extends AbstractController
{
    #[Route('/cv', name: 'app_cv')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'Connectez-vous pour accéder à votre CV.');
            return $this->redirectToRoute('app_login');
        }

        // On rend une version spéciale du CV sans layout global
        return $this->render('cv/cv.html.twig', [
            'user' => $user,
        ]);
    }
}

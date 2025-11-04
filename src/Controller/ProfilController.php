<?php

namespace App\Controller;

use App\Service\MultiService;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'app_profil')]
    public function index(Request $request, MultiService $multiService, PictureService $pictureService, EntityManagerInterface $entityManager)
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'Vous devez d\'abord vous connecter !');
            return $this->redirectToRoute('app_login');
        }

        // On récupère le formulaire depuis le service
        $formPicture = $multiService->updatePicture($user, $pictureService, $request, $entityManager);

        // Si le formulaire est soumis et valide, on redirige ici
        if ($formPicture->isSubmitted() && $formPicture->isValid()) {
            $this->addFlash('success', 'Photo de profil mise à jour !');
            return $this->redirectToRoute('app_profil');
        }

        return $this->render('profil/index.html.twig', [
            'formPicture' => $formPicture->createView(),
            'user' => $user,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\ExperienceFormType;
use App\Service\MultiService;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
        $experience=new Experience;
        // On récupère le formulaire depuis le service
        $pictureForm = $multiService->updatePicture($user, $pictureService, $request, $entityManager);
        //$experienceForm=$this->createForm(ExperienceFormType::class,$experience);

        // Si le formulaire est soumis et valide, on redirige ici
        if ($pictureForm->isSubmitted() && $pictureForm->isValid()) {
            $this->addFlash('success', 'Photo de profil mise à jour !');
            return $this->redirectToRoute('app_profil');
        }

        return $this->render('profil/index.html.twig', [
            'pictureForm' => $pictureForm->createView(),
           // 'experienceForm'=>$experienceForm->createView(),
            'user' => $user,
        ]);
    }
}

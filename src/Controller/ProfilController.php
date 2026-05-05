<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\ExperienceFormType;
use App\Service\MultiService;
use App\Service\PictureService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'app_profile')]
    public function index(Request $request, MultiService $multiService, PictureService $pictureService, EntityManagerInterface $entityManager)
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('danger', 'Vous devez d\'abord vous connecter !');
            return $this->redirectToRoute('app_login');
        }
       
        // On récupère le formulaire depuis le service
        $pictureForm = $multiService->updatePicture($user, $pictureService, $request, $entityManager);
        //$experienceForm=$this->createForm(ExperienceFormType::class,$experience);

        // Si le formulaire est soumis et valide, on redirige ici
        if ($pictureForm->isSubmitted() && $pictureForm->isValid()) {
            $this->addFlash('success', 'Photo de profil mise à jour !');
            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profile/index.html.twig', [
            'pictureForm' => $pictureForm->createView(),
           // 'experienceForm'=>$experienceForm->createView(),
            'user' => $user,
        ]);
    }
     /**
     * Page de liste des expériences
     */
    #[Route('/profil/experiences', name: 'app_experiences_list')]
    #[IsGranted('ROLE_USER')]
    public function experiencesList(): Response
    {
        $user = $this->getUser();
        $experiences = $user->getExperiences();
        
        return $this->render('profile/experiences_list.html.twig', [
            'experiences' => $experiences
        ]);
    }
    
    /**
     * Page de liste des compétences
     */
    #[Route('/profil/competences', name: 'app_competences_list')]
    #[IsGranted('ROLE_USER')]
    public function competencesList(): Response
    {
        $user = $this->getUser();
        $competences = $user->getCompetences();
        
        return $this->render('profile/competences_list.html.twig', [
            'competences' => $competences
        ]);
    }
    
    /**
     * Page de liste des projets
     */
    #[Route('/profil/projets', name: 'app_projects_list')]
    #[IsGranted('ROLE_USER')]
    public function projectsList(): Response
    {
        $user = $this->getUser();
        $projects = $user->getProjects();
        
        return $this->render('profile/projets_list.html.twig', [
            'projets' => $projects
        ]);
    }
    
    /**
     * Page de liste des formations
     */
    #[Route('/profil/formations', name: 'app_formations_list')]
    #[IsGranted('ROLE_USER')]
    public function formationsList(): Response
    {
        $user = $this->getUser();
        $formations = $user->getFormations();
        
        return $this->render('profile/formations_list.html.twig', [
            'formations' => $formations
        ]);
    }
    
    /**
     * Page de liste des langues
     */
    #[Route('/profil/langues', name: 'app_languages_list')]
    #[IsGranted('ROLE_USER')]
    public function languagesList(): Response
    {
        $user = $this->getUser();
        $languages = $user->getLanguages(); // Adaptez selon votre entité
        
        return $this->render('profile/langues_list.html.twig', [
            'langues' => $languages
        ]);
    }
    
    /**
     * Page de liste des centres d'intérêt
     */
    #[Route('/profil/hobbies', name: 'app_hobbies_list')]
    #[IsGranted('ROLE_USER')]
    public function hobbiesList(): Response
    {
        $user = $this->getUser();
        $hobbies = $user->getHobbies(); // Adaptez selon votre entité
        
        return $this->render('profile/hobbies_list.html.twig', [
            'hobbies' => $hobbies
        ]);
    }
}

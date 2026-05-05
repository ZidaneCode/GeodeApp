<?php

namespace App\Controller;

use App\Entity\Language;
use App\Form\LanguageFormType;
use App\Repository\LanguageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LanguageController extends AbstractController
{
    #[Route('/language', name: 'app_language')]
    public function index(): Response
    {
        return $this->redirectToRoute("app_languages_list");
    }
    #[Route('/language/add', name: 'app_language_add')]
    public function addLanguage(Request $request ,EntityManagerInterface $em): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter!");
            return $this->redirectToRoute("app_login");
        }
        $language=new Language;
        $languageForm=$this->createForm(LanguageFormType::class,$language);
        $languageForm->handleRequest($request);
        if ($languageForm->isSubmitted()&&$languageForm->isValid()) {
            $language->setUser($user);
            $em->persist($language);
            $em->flush();
            $this->addFlash('success', 'La Langue "' . $language->getName() . '" a été ajoutée avec succès !');
            return $this->redirectToRoute('app_languages_list');
        }
        return $this->render('language/index.html.twig', [
            'user' => $user,
            'form'=>$languageForm,
        ]);
    }
    #[Route('/language/update/{id}', name: 'app_language_update')]
    public function updateLanguage(int $id,Request $request ,EntityManagerInterface $em,LanguageRepository $languageRepository): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter!");
            return $this->redirectToRoute("app_login");
        }
        $language=$languageRepository->find($id);
        if (!$language || $language->getUser()!==$user) {
            $this->addFlash('danger', 'Langue introuvable ou accès interdit.');
            return $this->redirectToRoute('app_languages_list'); 
        }
        $languageForm=$this->createForm(LanguageFormType::class,$language);
        $languageForm->handleRequest($request);
        if ($languageForm->isSubmitted()&&$languageForm->isValid()) {
            $em->persist($language);
            $em->flush();
            $this->addFlash('success', 'La Langue "' . $language->getName() . '" a été mis à jour avec succès !');
            return $this->redirectToRoute('app_languages_list');
        }
        return $this->render('language/index.html.twig', [
            'user' => $user,
            'form'=>$languageForm,
        ]);
    }

    #[Route('/language/delete/{id}', name: 'app_language_delete')]
    public function deleteLanguage(int $id,EntityManagerInterface $em,LanguageRepository $languageRepository): Response
    {
        $user=$this->getUser();
        if (!$user) {
            $this->addFlash("danger","vous devez vous connecter!");
            return $this->redirectToRoute("app_login");
        }
        $language=$languageRepository->find($id);
        if (!$language || $language->getUser()!==$user) {
            $this->addFlash('danger', 'Langue introuvable ou accès interdit.');
            return $this->redirectToRoute('app_languages_list'); 
        }
        
        $em->remove($language);
        $em->flush();
        $this->addFlash('warning', 'La Langue "' . $language->getName() . '" a été supprimée avec succès !');
        return $this->redirectToRoute('app_languages_list');
    }
}

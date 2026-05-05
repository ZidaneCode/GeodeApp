<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\HttpFoundation\Request;

class MultiService extends AbstractController
{
    public function updatePicture(User $user, PictureService $pictureService, Request $request, EntityManagerInterface $entityManager)
    {


        $formPicture = $this->createFormBuilder($user)
            ->add('photo', FileType::class, [

                'required' => false, // Permet de ne pas rendre obligatoire ce champ
                'mapped' => false, // Indique à Symfony de ne pas mapper ce champ à une propriété de l'entité $user
            ])
            ->getForm();
        $formPicture->handleRequest($request);
        //on test si l'utilisateur a soumis sa photo
        if ($formPicture->isSubmitted() && $formPicture->isValid()) {

            $picture = $formPicture->get('photo')->getData();
            if ($picture) {
                $oldPic = $user->getPhoto();
                $folder = 'pic_profile';
                if ($oldPic) {
                    $nameFile = str_replace('300x300-', '', $oldPic);
                    $pictureService->delete($nameFile, $folder, 300, 300);
                }
                
                //on appel de service d'ajout
                $fichier = $pictureService->add($picture, $folder, 300, 300);

                $user->setPhoto('300x300-' . $fichier);
                $entityManager->flush($user);
                $this->addFlash('success', 'Votre Nouvelle Photo de profil est prise en compte ');
            }
        }
        return $formPicture;
    }
}

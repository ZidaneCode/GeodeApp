<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WebController extends AbstractController
{
    #[Route('/mentions-legales', name: 'app_web_legal_notice')]
    public function mentionsLegales(): Response
    {
        return $this->render('web/mentions-legales.html.twig');
    }

    #[Route('/politique-confidentialite', name: 'app_web_privacy_policy')]
    public function politiqueConfidentialite(): Response
    {
        return $this->render('web/politique-confidentialite.html.twig');
    }
    #[Route('/conditions générales d’utilisation', name: 'app_cgu')]
    public function Cgu(): Response
    {
        return $this->render('web/CGU.html.twig');
    }
    
}

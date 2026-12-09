<?php

namespace App\Controller\Utilisateur;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UtilisateurController extends AbstractController
{   
    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/utilisateur', name: 'app_utilisateur')]
    public function index(): Response
    {
        $utilisateur = $this->getUser();
        return $this->render('utilisateur/index.html.twig', [
            'user' => $utilisateur,
            'titrepage'=> 'Bienvenue dans la page de l\'Utilisateur',
        ]);
    }
}

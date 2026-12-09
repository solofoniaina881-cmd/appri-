<?php

namespace App\Controller\Admin;

use App\Repository\UsersRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdministrateurController extends AbstractController
{   
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur', name: 'app_administrateur')]
    public function index(): Response
    {
        $user = $this->getUser();

        return $this->render('administrateur/index.html.twig', [
            'titrepage' => 'Bienvenue dans la page administrateur',
            'user' => $user,
        ]);
    }

    //profiles administrateur
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/profile', name: 'app_administrateur_profile')]
    public function profile(): Response
    {
        $user = $this->getUser();

        return $this->render('administrateur/profile.html.twig', [
            'titleprofile' => 'Profile page',
            'user' => $user
        ]);
    }

    //listes des utilisateur
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/utilisateur', name: 'app_administrateur_utilisateur')]
    public function utilisateurs(UsersRepository $usersRepository): Response
    {
        $user = $this->getUser();
        $users = $usersRepository->findAll();

        return $this->render('administrateur/utilisateur.html.twig', [
            'titleprofile' => 'Utilisateur page',
            'user' => $user,
            'users' => $users
        ]);
    }


}

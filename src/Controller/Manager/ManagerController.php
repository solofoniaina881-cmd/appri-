<?php

namespace App\Controller\Manager;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ManagerController extends AbstractController
{
    #[IsGranted('ROLE_MANAGER')]
    #[Route('/manager', name: 'app_manager')]
    public function index(): Response
    {
        $manager = $this->getUser();
        return $this->render('manager/index.html.twig', [
            'titrepage' => 'Bienvenue dans page la Manager',
            'user' => $manager
        ]);
    }
}

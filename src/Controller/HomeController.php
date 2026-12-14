<?php

namespace App\Controller;

use App\Entity\Users;
use App\Repository\UsersRepository;
use App\Repository\ServicesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(UsersRepository $usersRepository, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        // Récupérer les 3 derniers utilisateurs enregistrés
        $users = $entityManager->getRepository(Users::class)
            ->createQueryBuilder('u')
            ->orderBy('u.id', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        return $this->render('home/index.html.twig', [
                'titrepage' => 'Bienevenue dans notre application appri+ trek',
                'user' => $user,
                'users' => $users
            ]);
    }

    //About
    #[Route('/about', name: 'app_about')]
    public function about(): Response{
        return $this->render('home/about.html.twig', [
            'titrepage' => 'Appri+.Trek about'
        ]);
    }

    //Activite
    #[Route('/activite', name: 'app_activite')]
    public function activite(): Response{
        return $this->render('home/activite.html.twig', [
            'titrepage' => 'Appri+.Trek Activite'
        ]);
    }

    //blog
    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response{
        return $this->render('home/blog.html.twig', [
            'titrepage' => 'Appri+.Trek blog'
        ]);
    }

    //services
    #[Route('/service', name: 'app_service')]
    public function services(
        ServicesRepository $serviceRepository
    ): Response
    {
        // Récupérer tous les services
        $services = $serviceRepository->findAll();

        return $this->render('home/service.html.twig', [
            'titrepage' => 'Nos services',
            'services' => $services,
        ]);
    }

    // ==========================================
    // AFFICHER LES DÉTAILS D'UN SERVICE
    // ==========================================
    #[Route(
        '/service/{id}',
        name: 'app_service_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function servicesShow(
        int $id,
        ServicesRepository $serviceRepository
    ): Response {

        // Récupérer le service selon son ID
        $service = $serviceRepository->find($id);

        // Vérifier si le service existe
        if (!$service) {
            throw $this->createNotFoundException('Service introuvable.');
        }

        // Afficher les détails du service
        return $this->render('home/showservice.html.twig', [
            'titrepage' => 'Détails du service',
            'service' => $service,
        ]);
    }



    //contact
    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response{
        return $this->render('home/contact.html.twig', [
            'titrepage' => 'Appri+.Trek contact'
        ]);
    }
    
}

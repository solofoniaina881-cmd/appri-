<?php

namespace App\Controller;

use App\Entity\Users;
use App\Entity\Formation;
use App\Entity\Inscription;
use App\Repository\FormationRepository;
use App\Repository\InscriptionRepository;
use App\Repository\UsersRepository;
use App\Repository\ServicesRepository;
use App\Form\InscriptionFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;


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
            'titrepage' => 'Apri+.Trek about'
        ]);
    }

    // Activité
#[Route('/activite', name: 'app_activite', methods: ['GET'])]
    public function activite(
        Request $request,
        FormationRepository $formationRepository,
        PaginatorInterface $paginator
    ): Response {

        // Récupérer les formations depuis la base de données
        $query = $formationRepository
            ->createQueryBuilder('f')
            ->orderBy('f.id', 'DESC')
            ->getQuery();

        // Pagination des formations
        $formations = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            9
        );

        return $this->render('home/activite.html.twig', [
        'titrepage' => 'Bienvenue dans notre page d\'activité',     
        'formation' => $formations,
        ]);
    }

    //blog
    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response{
        return $this->render('home/blog.html.twig', [
            'titrepage' => 'Apri+.Trek blog'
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
            'titrepage' => 'Apri+.Trek contact'
        ]);
    }


    //==========================================
    // INSCRIPTION AUX FORMATIONS
    //==========================================

#[Route('/inscription/{id}', name: 'app_inscription',
    requirements: ['id' => '\d+'],
    methods: ['GET', 'POST']
)]
public function inscription(
    Request $request,
    EntityManagerInterface $entityManager,
    FormationRepository $formationRepository,
    int $id
): Response {

    // 1. Récupérer la formation
    $formation = $formationRepository->find($id);

    if (!$formation) {
        throw $this->createNotFoundException(
            'Formation introuvable.'
        );
    }

    // 2. Initialiser une nouvelle inscription
    $inscription = new Inscription();

    $frais = (float) $formation->getFraisFormation();

    $inscription->setFormation($formation);
    $inscription->setFraisFormation(
        number_format($frais, 2, '.', '')
    );
    $inscription->setMotantPayer('0.00');
    $inscription->setStatusInscription('En attente');

    // Initialiser le reste et le statut
    $inscription->actualiserStatutPaiement();

    // 3. Créer le formulaire
    $form = $this->createForm(
        InscriptionFormType::class,
        $inscription
    );

    $form->handleRequest($request);

    // 4. Vérifier la soumission
    if ($form->isSubmitted() && $form->isValid()) {

        // Toujours conserver la formation récupérée depuis la base
        $inscription->setFormation($formation);

        // Récupérer les montants
        $frais = (float) $formation->getFraisFormation();
        $paye = (float) ($inscription->getMotantPayer() ?? 0);

        // 5. Vérifier les montants
        if (
            !is_finite($frais) ||
            !is_finite($paye) ||
            $frais < 0 ||
            $paye < 0 ||
            $paye > $frais
        ) {
            $this->addFlash(
                'danger',
                'Le montant payé doit être compris entre 0 et les frais de formation.'
            );

            return $this->render('home/inscription.html.twig', [
                'titrepage' => 'Inscription à une formation',
                'form' => $form->createView(),
                'formation' => $formation,
            ]);
        }

        // 6. Enregistrer les montants officiels
        $inscription->setFraisFormation(
            number_format($frais, 2, '.', '')
        );

        $inscription->setMotantPayer(
            number_format($paye, 2, '.', '')
        );

        // 7. Calculer automatiquement le reste et le statut
        $inscription->actualiserStatutPaiement();

        // 8. Initialiser le statut et la date
        $inscription->setStatusInscription('En attente');
        $inscription->setDateInscription(new \DateTime());

        // 9. Enregistrer dans la base de données
        $entityManager->persist($inscription);
        $entityManager->flush();

        // 10. Message de confirmation
        $this->addFlash(
            'success',
            'Votre inscription à la formation a été effectuée avec succès.'
        );

        return $this->redirectToRoute('app_inscription',[
            'id' => $formation->getId()
        ] );
    }

    // 11. Afficher le formulaire
    return $this->render('home/inscription.html.twig', [
        'titrepage' => 'Inscription à une formation',
        'form' => $form->createView(),
        'formation' => $formation,
    ]);
}

    
}

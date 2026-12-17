<?php

namespace App\Controller\Admin;

use App\Entity\Users;
use App\Entity\Services;
use App\Entity\Offre;
use App\Entity\Formation;
use App\Entity\Inscription;
use App\Form\EditUserFormType;
use App\Repository\UsersRepository;
use App\Repository\ServicesRepository;
use App\Repository\OffreRepository;
use App\Repository\FormationRepository;
use App\Repository\InscriptionRepository;
use App\Form\ServiceFormType;
use App\Form\OffreFormType;
use App\Form\FormationFormType;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
final class AdministrateurController extends AbstractController
{
    // ==========================================
    // PAGE ADMINISTRATEUR
    // ====================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur', name: 'app_administrateur')]
    public function index(): Response
    {
        return $this->render('administrateur/index.html.twig', [
            'titrepage' => 'Bienvenue dans la page administrateur',
            'user' => $this->getUser(),
        ]);
    }

    // ==========================================
    // PROFIL ADMINISTRATEUR
    // ====================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/profile', name: 'app_administrateur_profile')]
    public function profile(): Response
    {
        return $this->render('administrateur/profile.html.twig', [
            'titrepage' => 'Profile page',
            'user' => $this->getUser(),
        ]);
    }

    // ==========================================
    // LISTE DES UTILISATEURS
    // ====================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/utilisateur', name: 'app_administrateur_utilisateur')]
    public function utilisateurs(UsersRepository $usersRepository): Response
    {
        $users = $usersRepository->findAll();

        return $this->render('administrateur/utilisateur.html.twig', [
            'titrepage' => 'Liste des utilisateurs',
            'user' => $this->getUser(),
            'users' => $users,
        ]);
    }

    // ==========================================
    // AFFICHER LES DÉTAILS D'UN UTILISATEUR
    // ====================
    #[IsGranted('ROLE_ADMIN')]
    #[Route(
        '/administrateur/utilisateurs/{id}',
        name: 'app_administrateur_utilisateurs',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function showutilisateur(
        int $id,
        UsersRepository $usersRepository
    ): Response {
        $utilisateur = $usersRepository->find($id);

        if (!$utilisateur) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        return $this->render(
            'administrateur/showutilisateur.html.twig',
            [
                'titrepage' => 'Détails utilisateur',
                'utilisateur' => $utilisateur,
            ]
        );
    }

    // ==========================================
    // MODIFIER UN UTILISATEUR
    // ====================
    #[IsGranted('ROLE_ADMIN')]
    #[Route(
        '/administrateur/utilisateurs/{id}/modifier',
        name: 'app_administrateur_utilisateursedit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function editutilisateur(
        Request $request,
        EntityManagerInterface $entityManager,
        UsersRepository $usersRepository,
        TokenStorageInterface $tokenStorage,
        int $id
    ): Response {
        // ==========================================
        // RECHERCHER L'UTILISATEUR
        // ==========================================

        $utilisateur = $usersRepository->find($id);

        if (!$utilisateur) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        // Mémoriser si l'on édite l'utilisateur actuellement connecté
        $utilisateurConnecte = $this->getUser();
        $estUtilisateurCourant = $utilisateurConnecte instanceof Users
            && $utilisateurConnecte->getId() === $utilisateur->getId();

        // ==========================================
        // CRÉER LE FORMULAIRE
        // ==========================================

        $form = $this->createForm(EditUserFormType::class, $utilisateur);

        // ==========================================
        // TRAITER LA REQUÊTE
        // ==========================================

        $form->handleRequest($request);

        // ==========================================
        // VALIDATION ET ENREGISTREMENT
        // ==========================================

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // VichUploaderBundle traite automatiquement
                // le téléchargement de la nouvelle photo lors du flush.
                $entityManager->flush();

                // Nettoyer le fichier temporaire APRÈS le flush
                // pour éviter l'erreur de sérialisation UploadedFile.
                $utilisateur->setImageFile(null);

                // Si l'admin modifie son propre compte, on rafraîchit
                // le token pour que getUser() renvoie les nouvelles données.
                if ($estUtilisateurCourant) {
                    $token = new UsernamePasswordToken(
                        $utilisateur,
                        'main',
                        $utilisateur->getRoles()
                    );
                    $tokenStorage->setToken($token);
                }

                $this->addFlash(
                    'success',
                    'Les informations de l’utilisateur ont été modifiées avec succès.'
                );

                return $this->redirectToRoute('app_administrateur_utilisateur');

            } catch (\Throwable $e) {
                error_log(
                    'Erreur lors de la modification de l’utilisateur : '
                    . $e->getMessage()
                );

                $this->addFlash(
                    'danger',
                    'Une erreur est survenue lors de la modification de l’utilisateur.'
                );
            }

        } elseif ($form->isSubmitted() && !$form->isValid()) {
            // Si le formulaire est invalide et que l'utilisateur édité est
            // le connecté, on recharge ses données depuis la base.
            // Sinon les modifications partielles resteraient en session.
            if ($estUtilisateurCourant) {
                $entityManager->refresh($utilisateur);
            }

            $this->addFlash(
                'danger',
                'Veuillez vérifier les informations saisies dans le formulaire.'
            );
        }

        // ==========================================
        // AFFICHER LE FORMULAIRE
        // ==========================================

        return $this->render(
            'administrateur/editutilisateur.html.twig',
            [
                'titrepage' => 'Modifier un utilisateur',
                'utilisateur' => $utilisateur,
                'form' => $form->createView(),
                'user' => $this->getUser(),
            ]
        );
    }

    // ==========================================
    // SUPPRIMER UN UTILISATEUR
    // ==========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route(
        '/administrateur/utilisateurs/{id}/supprimer',
        name: 'app_administrateur_utilisateursdelete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function deleteutilisateur(
        Request $request,
        EntityManagerInterface $entityManager,
        UsersRepository $usersRepository,
        int $id
    ): Response {

        // Rechercher l'utilisateur par son ID
        $utilisateur = $usersRepository->find($id);

        if (!$utilisateur) {
            $this->addFlash('danger', 'Utilisateur introuvable.');

            return $this->redirectToRoute('app_administrateur_utilisateur');
        }

        // Récupérer l'utilisateur connecté
        $utilisateurConnecte = $this->getUser();

        // Empêcher la suppression de son propre compte
        if (
            $utilisateurConnecte instanceof Users
            && $utilisateurConnecte->getId() === $utilisateur->getId()
        ) {
            $this->addFlash(
                'warning',
                'Vous ne pouvez pas supprimer votre propre compte.'
            );

            return $this->redirectToRoute('app_administrateur_utilisateur');
        }

        // Vérification du jeton CSRF
        $submittedToken = $request->request->get('_token');

        if (
            !$submittedToken ||
            !$this->isCsrfTokenValid('delete-user-' . $id, $submittedToken)
        ) {
            $this->addFlash('danger', 'Jeton CSRF invalide.');

            return $this->redirectToRoute('app_administrateur_utilisateur');
        }

        try {

            // Supprimer l'utilisateur
            $entityManager->remove($utilisateur);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'L’utilisateur a été supprimé avec succès.'
            );

        } catch (\Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException $e) {

            // L'utilisateur est lié à d'autres données
            $this->addFlash(
                'danger',
                'Impossible de supprimer cet utilisateur car il possède des données associées.'
            );

        } catch (\Throwable $e) {

            // Autres erreurs
            error_log('Erreur suppression utilisateur : ' . $e->getMessage());

            $this->addFlash(
                'danger',
                'Une erreur est survenue lors de la suppression de cet utilisateur.'
            );
        }

        return $this->redirectToRoute('app_administrateur_utilisateur');
    }

    // ==========================================
    // PARTIE SERVICE DANS LA PAGE ADMINISTRATEURS
    // ==========================================
    // find all liste des service

    // ==========================================
    // LISTER TOUS LES SERVICES
    // =========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/services/services', name: 'app_administrateur_service_service')]
    public function services(ServicesRepository $servicesRepository): Response
    {
        $services = $servicesRepository->findAll();

        return $this->render('administrateur/services/services.html.twig', [
            'titrepage' => 'Liste des services',
            'user' => $this->getUser(),
            'service' => $services
        ]);
    }

    // ==========================================
    // AJOUTER UN NOUVEAU SERVICE
    // =========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/services/new', name: 'app_administrateur_service_new', methods: ['GET', 'POST'])]
    public function servicesNew(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Créer une nouvelle instance de Services
        $service = new Services();

        // Créer le formulaire
        $form = $this->createForm(ServiceFormType::class, $service);

        // Traiter les données envoyées
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Associer le service à l'utilisateur connecté
            $service->setUser($this->getUser());

            // Enregistrer dans la base de données
            $entityManager->persist($service);
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash('success', 'Le service a été ajouté avec succès.');

            // Redirection
            return $this->redirectToRoute('app_administrateur_service_service');
        }

        return $this->render('administrateur/services/new.html.twig', [
            'titrepage' => 'Ajouter un nouveau service',
            'form' => $form->createView(),
        ]);
    }

    // ==========================================
    // AFFICHER LES DÉTAILS D'UN SERVICE
    // =========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/service/show/{id}', name: 'app_administrateur_service_show',
        requirements: ['id' => '\d+'],
        methods: ['GET'])]
    public function showService(
        int $id,
        ServicesRepository $servicesRepository
    ): Response 
    {
        $service = $servicesRepository->find($id);

        if (!$service) {
            throw $this->createNotFoundException('Service introuvable.');
        }

        return $this->render('administrateur/services/show.html.twig', [
            'titrepage' => 'Détails de service',
            'service' => $service,
        ]);
    }

    // ==========================================
    // MODIFIER UN SERVICE
    // ==========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/service/edit/{id}', name: 'app_administrateur_service_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        ServicesRepository $serviceRepository,
        TokenStorageInterface $tokenStorage,
    ): Response
    {
        $service = $serviceRepository->find($id);

        if (!$service) {
            throw $this->createNotFoundException('Service introuvable.');
        }

        // Création du formulaire
        $form = $this->createForm(ServiceFormType::class, $service);

        // Traitement du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement des modifications
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash(
                'success',
                'Le service a été modifié avec succès.'
            );

            // Redirection après modification
            return $this->redirectToRoute(
                'app_administrateur_service_service'
            );
        }

        return $this->render('administrateur/services/edit.html.twig', [
            'titrepage' => 'Modification de service',
            'service' => $service,
            'form' => $form->createView(),
        ]);
    }

    // ==========================================
    // SUPPRIMER UN SERVICE
    // =========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/service/delete/{id}', name: 'app_administrateur_service_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function delete(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        ServicesRepository $serviceRepository,
    ) : Response
    {
        // Rechercher le service par son ID
        $service = $serviceRepository->find($id);

        if (!$service) {
            $this->addFlash('danger', 'Service introuvable.');

            return $this->redirectToRoute('app_administrateur_service_service');
        }

        try {

            // Supprimer le service
            $entityManager->remove($service);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Service a été supprimé avec succès.'
            );

        } catch (\Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException $e) {

            // Le service est lié à d'autres données
            $this->addFlash(
                'danger',
                'Impossible de supprimer cet Service car il possède des données associées.'
            );

        } catch (\Throwable $e) {

            // Autres erreurs
            error_log('Erreur suppression service : ' . $e->getMessage());

            $this->addFlash(
                'danger',
                'Une erreur est survenue lors de la suppression de cet service.'
            );
        }

        return $this->redirectToRoute('app_administrateur_service_service');
    }

    // ==========================================
    // CONTROLLEUR SUR L' OFFRE
    // ==========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/offre', name: 'app_administrateur_offre')]
    public function offre(OffreRepository $offreRepository) : Response
    {
        $offre = $offreRepository->findAll();
        return $this->render('administrateur/offre/index.html.twig', [
            'titrepage' => 'Créer une offre promotionnelle',
            'user' => $this->getUser(),
            'offre' => $offre
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/offre/new', name: 'app_administrateur_offre_new')]
    public function newOffre(
        Request $request,
        EntityManagerInterface $entityManager
    ) : Response
    {
        $offre = new Offre();

        $form =$this->createForm(OffreFormType::class, $offre);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $entityManager->persist($offre);
            $entityManager->flush();

            $this->addFlash('success', 'L\'Offre a été ajouté avec succes');

            return $this->redirectToRoute('app_administrateur_offre');
        }

        return $this->render('administrateur/offre/new.html.twig', [
            'titrepage' => 'Creation d\'une offre',
            'form' => $form->createView()
        ]);
    }


    // Afficher les détails d'une offre
    #[IsGranted('ROLE_ADMIN')]
    #[Route(
        '/administrateur/offre/show/{id}',
        name: 'app_administrateur_offre_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function showOffre(
        int $id,
        OffreRepository $offreRepository
    ): Response
    {
        // Récupérer l'offre par son identifiant
        $offre = $offreRepository->find($id);

        if (!$offre) {
            throw $this->createNotFoundException(
                'L\'offre est introuvable.'
            );
        }

        return $this->render('administrateur/offre/show.html.twig', [
            'titrepage' => 'Détails de l\'offre',
            'offre' => $offre
        ]);
    }


    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/offre/edit/{id}', name: 'app_administrateur_offre_edit',         
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST'])]
    public function editOffre(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        OffreRepository $offreRepository,
    ): Response
    { 
        $offre = $offreRepository->find($id);

        if(!$offre){
            throw $this->createNotFoundException('l\'Offre Introuvable.');
        }
       // Création du formulaire
        $form = $this->createForm(OffreFormType::class, $offre);

        // Traitement du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement des modifications
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash(
                'success',
                'L\'offre a été modifié avec succès.'
            );

            // Redirection après modification
            return $this->redirectToRoute(
                'app_administrateur_offre'
            );
        }

        return $this->render('administrateur/offre/edit.html.twig', [
            'titrepage' => 'Modifier un offre',
            'offre' => $offre,
            'form' => $form->createView(),
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/offre/delete/{id}', name: 'app_administrateur_offre_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function deleteOffre(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        OffreRepository $offreRepository,
    ) : Response
    {
        // Rechercher les offres par son ID
        $offre = $offreRepository->find($id);

        if (!$offre) {
            $this->addFlash('danger', 'L\'Offre introuvable.');

            return $this->redirectToRoute('app_administrateur_offre');
        }

        try {

            // Supprimer le offre
            $entityManager->remove($offre);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'L\'offre a été supprimé avec succès.'
            );

        } catch (\Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException $e) {

            // Le offre est lié à d'autres données
            $this->addFlash(
                'danger',
                'Impossible de supprimer cet Offre car il possède des données associées.'
            );

        } catch (\Throwable $e) {

            // Autres erreurs
            error_log('Erreur suppression offre : ' . $e->getMessage());

            $this->addFlash(
                'danger',
                'Une erreur est survenue lors de la suppression de cet offre.'
            );
        }

        return $this->redirectToRoute('app_administrateur_offre');
    }


     //====================================
    // PARTIE SUR FORMATION DANS APRI+.TREK
    //====================================
    // GET ALL FORMATION
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/formation', name: 'app_administrateur_formation')]
    public function formation(FormationRepository $formationRepository): Response
    {
        $formation = $formationRepository->findAll();
        return $this->render('administrateur/formation/index.html.twig', [
            'titrepage' => 'Bienvenue sur la page de formation',
            'user' => $this->getUser(),
            'formation' => $formation
        ]);
    }

    //SHOW FORMATION VIA ID
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/formation/show/{id}', name:'app_administrateur_formation_show',         
        requirements: ['id' => '\d+'],
        methods: ['GET'])]
    public function showFormation(int $id, FormationRepository $formationRepository, ) : Response
    {
        $formation = $formationRepository->find($id);

        if (!$formation) {
            throw $this->createNotFoundException(
                'Le formation est introuvable.'
            );
        }

        return $this->render('administrateur/formation/show.html.twig', [
            'titrepage' => 'Details de formation',
            'formation' => $formation
        ]);
    }

    //ADD NEW FORMATION
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/formation/new', name: 'app_administrateur_formation_new')]
    public function newFormation(
        Request $request,
        EntityManagerInterface $entityManager,
        FormationRepository $formationRepository
    ): Response {
        $formation = new Formation();

        $form = $this->createForm(FormationFormType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $formation->setCodeFormation(
                $this->generateCodeFormation($formationRepository)
            );

            $entityManager->persist($formation);
            $entityManager->flush();

            $this->addFlash('success', 'La formation a été ajoutée avec succès.');

            return $this->redirectToRoute('app_administrateur_formation');
        }

        return $this->render('administrateur/formation/new.html.twig', [
            'titrepage' => 'Création d\'une formation',
            'form' => $form->createView(),
        ]);
    }

    //code de formation
    private function generateCodeFormation(FormationRepository $formationRepository): string
    {
        $annee = (new \DateTimeImmutable())->format('Y');
        $prefixe = sprintf('FORM-%s-', $annee);

        $derniereFormation = $formationRepository->createQueryBuilder('f')
            ->where('f.codeFormation LIKE :prefixe')
            ->setParameter('prefixe', $prefixe . '%')
            ->orderBy('f.codeFormation', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($derniereFormation === null) {
            $numero = 1;
        } else {
            $dernierCode = $derniereFormation->getCodeFormation();
            $numero = (int) substr($dernierCode, strlen($prefixe)) + 1;
        }

        return $prefixe . str_pad((string) $numero, 3, '0', STR_PAD_LEFT);
    }

    //EDIT FORMATION
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/formation/edit/{id}', name: 'app_administrateur_formation_edit',         
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST'])]
    public function editFormation(int $id,Request $request, FormationRepository $formationRepository, EntityManagerInterface $entityManager) : Response
    {
        $formation = $formationRepository->find($id);
        if (!$formation) {
            throw $this->createNotFoundException(
                'Le formation est introuvable.'
            );
        }

        // Création du formulaire
        $form = $this->createForm(FormationFormType::class, $formation);

        // Traitement du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement des modifications
            $entityManager->flush();

            // Message de confirmation
            $this->addFlash(
                'success',
                'Le service a été modifié avec formation.'
            );

            // Redirection après modification
            return $this->redirectToRoute(
                'app_administrateur_formation'
            );
        }

        return $this->render('administrateur/formation/edit.html.twig', [
            'titrepage' => 'Modification de formation',
            'formation' => $formation,
            'form' => $form->createView(),
        ]);

    }

    //DELETE FORMATION
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/formation/delete/{id}', name: 'app_administrateur_formation_delete',  
        requirements: ['id' => '\d+'],
        methods: ['POST'])]
    public function deleteFormation(        
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        FormationRepository $formationRepository,) : Response
    {
        // Rechercher les offres par son ID
        $formation = $formationRepository->find($id);

        if (!$formation) {
            $this->addFlash('danger', 'Le formation introuvable.');
            return $this->redirectToRoute('app_administrateur_formation');
        }

        try {

            // Supprimer le formation
            $entityManager->remove($formation);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le formation a été supprimé avec succès.'
            );

        } catch (\Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException $e) {

            // Le formation est lié à d'autres données
            $this->addFlash(
                'danger',
                'Impossible de supprimer cet formation car il possède des données associées.'
            );

        } catch (\Throwable $e) {

            // Autres erreurs
            error_log('Erreur suppression formation : ' . $e->getMessage());

            $this->addFlash(
                'danger',
                'Une erreur est survenue lors de la suppression de cet formation.'
            );
        }

        return $this->redirectToRoute('app_administrateur_formation');
    }


    //========================================
   // Liste des participant a la FORMATION
  //==========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/participant', name: 'app_administrateur_participant', methods: ['GET'])]
    public function participant(InscriptionRepository $inscriptionRepository): Response
    {
        $participants = $inscriptionRepository->findBy(
            [],
            ['id' => 'DESC']
        );

        return $this->render('administrateur/participant/index.html.twig', [
            'titrepage' => 'Liste des participants aux formations',
            'participants' => $participants,
        ]);
    }

    //======================================
   //Show et valider le status inscription
  //========================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/administrateur/participant/{id}/show', name: 'app_administateur_participant_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showParticipant(int $id, InscriptionRepository $participantRepository): Response
    {
        $participant = $participantRepository->find($id);
        if (!$participant) {
            throw $this->createNotFoundException(
                'Le participant est introuvable.'
            );
        }
        return $this->render('administrateur/participant/show.html.twig', [
            'titrepage' => 'Details de participant',
            'participant' => $participant
        ]);

    }

    // ==============================================
    // VALIDER L'INSCRIPTION D'UN PARTICIPANT
    // ==============================================

    #[IsGranted('ROLE_ADMIN')]
    #[Route(
        '/administrateur/participant/{id}/valider',
        name: 'app_admin_participant_valider',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function validerParticipant(
        #[MapEntity(id: 'id')] Inscription $participant,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Vérification du jeton CSRF
        if (!$this->isCsrfTokenValid(
            'valider'.$participant->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }

        // Vérifier si l'inscription est déjà acceptée
        if ($participant->getStatusInscription() === 'Validée') {

            $this->addFlash(
                'info',
                'Cette inscription est déjà validée.'
            );

            return $this->redirectToRoute(
                'app_administateur_participant_show',
                ['id' => $participant->getId()]
            );
        }

        
        // Vérifier si l'inscription a déjà été refusée
        if ($participant->getStatusInscription() === 'Refusée') {

            $this->addFlash(
                'warning',
                'Cette inscription a déjà été refusée.'
            );

            return $this->redirectToRoute(
                'app_administateur_participant_show',
                ['id' => $participant->getId()]
            );
        }


        // Modifier le statut de l'inscription
        $participant->setStatusInscription('Validée');

        // Enregistrer les modifications
        $entityManager->flush();

        // Message de confirmation
        $this->addFlash(
            'success',
            'L’inscription du participant a été validée avec succès.'
        );

        // Redirection vers les détails du participant
        return $this->redirectToRoute(
            'app_administateur_participant_show',
            ['id' => $participant->getId()]
        );
    }


     // ==========================================
    // REFUSER UNE INSCRIPTION
   // ==========================================

    #[Route(
        '/administrateur/participant/{id}/refuser',
        name: 'app_admin_participant_refuser',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function refuserParticipant(
        InscriptionFormation $participant,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'refuser'.$participant->getIdInscription(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton de sécurité invalide.'
            );
        }

        $participant->setStatutInscription('Refusée');

        $entityManager->flush();

        $this->addFlash(
            'success',
            'L’inscription a été refusée.'
        );

        return $this->redirectToRoute(
            'app_administateur_participant_show',
            ['id' => $participant->getIdInscription()]
        );
    }



}
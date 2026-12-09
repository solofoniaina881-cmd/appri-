<?php

namespace App\Controller;

use App\Entity\Users;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $user = new Users();

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            // Récupération du fichier uploadé
            // $photoFile = $form->get('PhotoUser')->getData();

            // if ($photoFile instanceof UploadedFile) {
            //         $user->setPhotoFile($photoFile);
            // }

            // Attribution automatique du rôle utilisateur
            $user->setRoles(['ROLE_MANAGER']);

            // Récupération du mot de passe non chiffré
            $plainPassword = $form->get('plainPassword')->getData();

            // Hachage du mot de passe
            $hashedPassword = $userPasswordHasher->hashPassword(
                $user,
                $plainPassword
            );

            $user->setMotpasse($hashedPassword);

            // Enregistrement dans la base de données
            $entityManager->persist($user);
            $entityManager->flush();

            // Redirection vers la page de connexion
            $this->addFlash(
                'success',
                'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}

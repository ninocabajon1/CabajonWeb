<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * RegistrationController handles user registration
 * 
 * @Route("/register", name="app_register")
 */
#[Route('/register', name: 'app_register')]
class RegistrationController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    /**
     * Display registration form and handle registration
     * 
     * @Route("", name="", methods={"GET", "POST"})
     */
    #[Route('', name: '', methods: ['GET', 'POST'])]
    public function register(Request $request): Response
    {
        // If user is already logged in, redirect to dashboard
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hash the password
            $hashedPassword = $this->passwordHasher->hashPassword(
                $user,
                $form->get('plainPassword')->getData()
            );
            $user->setPassword($hashedPassword);

            // Set admin role for all registrations
            $user->setRoles(['ROLE_ADMIN']);

            // Set email (using username as email for simplicity)
            // Note: Email must be unique, so we use username + timestamp to ensure uniqueness
            $user->setEmail($user->getUsername() . '_' . time() . '@onins.local');

            // Save user
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Registration successful! You can now login.');

            // Redirect to login page
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}


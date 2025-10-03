<?php

namespace App\Controller\Agenda;

use App\Entity\Agenda\Contact;
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/signup', name: 'app_SignUp', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Hash the password
                $hashedPassword = $passwordHasher->hashPassword(
                    $contact,
                    $contact->getPassword()
                );
                $contact->setPassword($hashedPassword);

                $entityManager->persist($contact);
                $entityManager->flush();

                $this->addFlash('success', 'Account created successfully!');
                return $this->redirectToRoute('index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Error creating account: ' . $e->getMessage());
            }
        }

        return $this->render('agenda/app_SignUp.html.twig', [
            'form' => $form->createView()
        ]);
    }
}

<?php

namespace App\Controller\Agenda;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Agenda\CList;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(AuthenticationUtils $authenticationUtils): Response
    {
        // Redirect if user is already logged in
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        // Get login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // Get last username entered
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('Agenda/default/index.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    public function dashboard(EntityManagerInterface $em, LoggerInterface $logger): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('index');
        }

        $logger->info('Dashboard (DefaultController): user', [
            'class' => get_class($user),
            'id' => method_exists($user, 'getId') ? $user->getId() : null
        ]);

        $contacts = [];
        try {
            $qb = $em->createQueryBuilder()
                ->select('c')
                ->from(CList::class, 'c')
                ->andWhere('c.contact = :contact')
                ->setParameter('contact', $user)
                ->orderBy('c.id', 'DESC');

            $contacts = $qb->getQuery()->getResult();
            $logger->info('Dashboard: contacts fetched', ['count' => count($contacts)]);
        } catch (\Throwable $e) {
            $logger->error('Dashboard: error fetching contacts: ' . $e->getMessage());
        }

        return $this->render('Agenda/MainDashboard/dashboard.html.twig', [
            'contacts' => $contacts,
            'user' => $user,
        ]);
    }
}

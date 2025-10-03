<?php

namespace App\Controller\Agenda;

use App\Entity\Agenda\CList;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function dashboard(EntityManagerInterface $em, LoggerInterface $logger): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('index');
        }

        $logger->info('Dashboard: current user', [
            'class' => get_class($user),
            'id' => method_exists($user, 'getId') ? $user->getId() : null
        ]);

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
            $contacts = [];
        }

        return $this->render('Agenda/MainDashboard/dashboard.html.twig', [
            'contacts' => $contacts,
            'user' => $user,
        ]);
    }
}

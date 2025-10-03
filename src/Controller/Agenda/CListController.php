<?php

namespace App\Controller\Agenda;

use App\Entity\Agenda\CList;
use App\Form\CListType;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class CListController extends AbstractController
{
    // ...existing new() method...

    #[Route('/contacts/{id}/edit', name: 'app_contact_edit', methods: ['GET','POST'])]
    public function edit(CList $clist, Request $request, EntityManagerInterface $em, LoggerInterface $logger): Response
    {
        $form = $this->createForm(CListType::class, $clist, [
            'action' => $this->generateUrl('app_contact_edit', ['id' => $clist->getId()])
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // ensure relation with current authenticated Contact (if needed)
            $current = $this->getUser();
            if ($current && method_exists($clist, 'setContact')) {
                $clist->setContact($current);
            }

            $em->persist($clist);
            $em->flush();
            $logger->info('CList updated', ['id' => $clist->getId()]);

            if ($request->isXmlHttpRequest()) {
                return new JsonResponse(['success' => true]);
            }

            return $this->redirectToRoute('app_dashboard');
        }

        if ($request->isXmlHttpRequest()) {
            return $this->render('Agenda/CList/edit.html.twig', [
                'form' => $form->createView(),
                'clist' => $clist
            ]);
        }

        return $this->render('Agenda/CList/edit.html.twig', [
            'form' => $form->createView(),
            'clist' => $clist
        ]);
    }

    #[Route('/contacts/{id}/delete', name: 'app_contact_delete', methods: ['POST'])]
    public function delete(CList $clist, Request $request, EntityManagerInterface $em, CsrfTokenManagerInterface $csrf): Response
    {
        $token = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('delete' . $clist->getId(), $token)) {
            return $this->redirectToRoute('app_dashboard');
        }

        $em->remove($clist);
        $em->flush();

        if ($request->isXmlHttpRequest()) {
            return new JsonResponse(['success' => true]);
        }

        return $this->redirectToRoute('app_dashboard');
    }
}

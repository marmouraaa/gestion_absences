<?php

namespace App\Controller;

use App\Entity\SessionCours;
use App\Form\SessionCoursType;
use App\Repository\SessionCoursRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/session/cours')]
final class SessionCoursController extends AbstractController
{
    #[Route(name: 'app_session_cours_index', methods: ['GET'])]
    public function index(SessionCoursRepository $sessionCoursRepository): Response
    {
        return $this->render('session_cours/index.html.twig', [
            'session_cours' => $sessionCoursRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_session_cours_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sessionCour = new SessionCours();
        $form = $this->createForm(SessionCoursType::class, $sessionCour);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sessionCour);
            $entityManager->flush();

            return $this->redirectToRoute('app_session_cours_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('session_cours/new.html.twig', [
            'session_cour' => $sessionCour,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_session_cours_show', methods: ['GET'])]
    public function show(SessionCours $sessionCour): Response
    {
        return $this->render('session_cours/show.html.twig', [
            'session_cour' => $sessionCour,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_session_cours_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SessionCours $sessionCour, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SessionCoursType::class, $sessionCour);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_session_cours_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('session_cours/edit.html.twig', [
            'session_cour' => $sessionCour,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_session_cours_delete', methods: ['POST'])]
    public function delete(Request $request, SessionCours $sessionCour, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$sessionCour->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($sessionCour);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_session_cours_index', [], Response::HTTP_SEE_OTHER);
    }
}

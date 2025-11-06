<?php

namespace App\Controller;

use App\Entity\Absence;
use App\Entity\SessionCours;
use App\Entity\Etudiant;
use App\Form\MarquageAbsenceType;
use App\Repository\SessionCoursRepository;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AbsenceMarquageController extends AbstractController
{
    #[Route('/marquage-absences', name: 'app_marquage_absences')]
    public function index(SessionCoursRepository $sessionRepository): Response
    {
        $sessions = $sessionRepository->findAll();

        return $this->render('absence_marquage/index.html.twig', [
            'sessions' => $sessions,
        ]);
    }

    #[Route('/marquage-absences/session/{id}', name: 'app_marquage_absences_session')]
    public function marquerAbsences(
        SessionCours $session,
        EtudiantRepository $etudiantRepository,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        // Récupérer la classe de la session
        $classe = $session->getCours()->getClasse();
        $etudiants = $etudiantRepository->findBy(['classe' => $classe]);

        if ($request->isMethod('POST')) {
            // Traitement du formulaire
            $absencesData = $request->request->all()['absences'] ?? [];

            foreach ($etudiants as $etudiant) {
                $etudiantId = $etudiant->getId();
                $statut = $absencesData[$etudiantId]['statut'] ?? 'present';
                $justifiee = isset($absencesData[$etudiantId]['justifiee']);
                $motif = $absencesData[$etudiantId]['motif'] ?? '';

                // Vérifier si l'étudiant est absent ou en retard
                if ($statut !== 'present') {
                    $absence = new Absence();
                    $absence->setEtudiant($etudiant);
                    $absence->setSessionCours($session);
                    $absence->setDateSaisie(new \DateTime());
                    $absence->setStatut($statut);
                    $absence->setJustifiee($justifiee);
                    $absence->setMotif($motif);

                    $entityManager->persist($absence);
                }
            }

            $entityManager->flush();

            $this->addFlash('success', 'Absences enregistrées avec succès !');
            return $this->redirectToRoute('app_marquage_absences');
        }

        return $this->render('absence_marquage/marquer.html.twig', [
            'session' => $session,
            'etudiants' => $etudiants,
        ]);
    }
}
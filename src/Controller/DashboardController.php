<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\EnseignantRepository;
use App\Repository\ClasseRepository;
use App\Repository\EtudiantRepository;
use App\Repository\CoursRepository;
use App\Repository\AbsenceRepository;
use App\Repository\SessionCoursRepository;
use Doctrine\ORM\EntityManagerInterface;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    #[Route('/', name: 'app_dashboard')]
public function index(
    EnseignantRepository $enseignantRepository,
    ClasseRepository $classeRepository,
    EtudiantRepository $etudiantRepository,
    CoursRepository $coursRepository,
    AbsenceRepository $absenceRepository
): Response
{
    return $this->render('dashboard/index.html.twig', [
        'enseignants_count' => $enseignantRepository->count([]),
        'classes_count' => $classeRepository->count([]),
        'etudiants_count' => $etudiantRepository->count([]),
        'cours_count' => $coursRepository->count([]),
        'absences_count' => $absenceRepository->getTotalAbsences(),
    ]);
}

    #[Route('/api/statistics/absences-par-classe', name: 'api_absences_par_classe')]
    public function getAbsencesParClasse(AbsenceRepository $absenceRepository): JsonResponse
    {
        $data = $absenceRepository->getAbsencesParClasse();
        
        return $this->json($data);
    }

    #[Route('/api/statistics/repartition-statuts', name: 'api_repartition_statuts')]
    public function getRepartitionStatuts(AbsenceRepository $absenceRepository): JsonResponse
    {
        $data = $absenceRepository->getRepartitionStatuts();
        
        return $this->json($data);
    }

    #[Route('/api/statistics/evolution-mensuelle', name: 'api_evolution_mensuelle')]
    public function getEvolutionMensuelle(AbsenceRepository $absenceRepository): JsonResponse
    {
        $data = $absenceRepository->getEvolutionMensuelle();
        
        return $this->json($data);
    }

    #[Route('/api/statistics/top-etudiants-absents', name: 'api_top_etudiants_absents')]
    public function getTopEtudiantsAbsents(AbsenceRepository $absenceRepository): JsonResponse
    {
        $data = $absenceRepository->getTopEtudiantsAbsents();
        
        return $this->json($data);
    }
}
<?php

namespace App\Repository;

use App\Entity\Absence;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Absence>
 */
class AbsenceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Absence::class);
    }

    /**
     * Retourne les absences groupées par classe
     */
    public function getAbsencesParClasse(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "
            SELECT c.nom as classe, COUNT(a.id) as nb_absences
            FROM absence a
            INNER JOIN etudiant e ON a.etudiant_id = e.id
            INNER JOIN classe c ON e.classe_id = c.id
            GROUP BY c.id, c.nom
            ORDER BY nb_absences DESC
        ";
        
        $result = $conn->executeQuery($sql);
        $data = $result->fetchAllAssociative();
        
        $formattedData = [];
        foreach ($data as $row) {
            $formattedData[$row['classe']] = (int)$row['nb_absences'];
        }
        
        return $formattedData;
    }

    /**
     * Retourne la répartition des statuts d'absence
     */
    public function getRepartitionStatuts(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "
            SELECT 
                statut,
                COUNT(id) as count
            FROM absence
            GROUP BY statut
        ";
        
        $result = $conn->executeQuery($sql);
        $data = $result->fetchAllAssociative();
        
        // Initialiser avec des zéros
        $formattedData = [
            'Présents' => 0,
            'Absents' => 0,
            'Retards' => 0
        ];

        foreach ($data as $row) {
            $count = (int)$row['count'];
            switch ($row['statut']) {
                case 'present':
                    $formattedData['Présents'] = $count;
                    break;
                case 'absent':
                    $formattedData['Absents'] = $count;
                    break;
                case 'retard':
                    $formattedData['Retards'] = $count;
                    break;
                default:
                    // Si d'autres statuts existent
                    $formattedData[$row['statut']] = $count;
                    break;
            }
        }

        return $formattedData;
    }

    /**
     * Retourne l'évolution mensuelle des absences
     */
    public function getEvolutionMensuelle(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "
            SELECT 
                DATE_FORMAT(date_saisie, '%Y-%m') as mois,
                COUNT(id) as nb_absences
            FROM absence
            WHERE date_saisie >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(date_saisie, '%Y-%m')
            ORDER BY mois ASC
        ";
        
        $result = $conn->executeQuery($sql);
        $data = $result->fetchAllAssociative();

        $moisFr = [
            '01' => 'Jan', '02' => 'Fév', '03' => 'Mar', '04' => 'Avr',
            '05' => 'Mai', '06' => 'Juin', '07' => 'Juil', '08' => 'Aoû',
            '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Déc'
        ];

        $formattedData = [];
        foreach ($data as $row) {
            [$annee, $mois] = explode('-', $row['mois']);
            $label = $moisFr[$mois] . ' ' . substr($annee, 2);
            $formattedData[$label] = (int)$row['nb_absences'];
        }

        return $formattedData;
    }

    /**
     * Retourne le top des étudiants les plus absents
     */
    public function getTopEtudiantsAbsents(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "
            SELECT 
                e.prenom,
                e.nom,
                COUNT(a.id) as nb_absences
            FROM absence a
            INNER JOIN etudiant e ON a.etudiant_id = e.id
            WHERE a.statut = 'absent'
            GROUP BY e.id, e.prenom, e.nom
            ORDER BY nb_absences DESC
            LIMIT 5
        ";
        
        $result = $conn->executeQuery($sql);
        $data = $result->fetchAllAssociative();

        $formattedData = [];
        foreach ($data as $row) {
            $nomComplet = $row['prenom'] . ' ' . substr($row['nom'], 0, 1) . '.';
            $formattedData[$nomComplet] = (int)$row['nb_absences'];
        }

        return $formattedData;
    }

    /**
     * Retourne le nombre total d'absences pour le dashboard
     */
    public function getTotalAbsences(): int
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "SELECT COUNT(id) as total FROM absence WHERE statut = 'absent'";
        $result = $conn->executeQuery($sql);
        $data = $result->fetchAssociative();
        
        return (int)$data['total'];
    }
}
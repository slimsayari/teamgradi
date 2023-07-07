<?php

namespace App\Services;

use App\Entity\Events;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Sport;
use App\Entity\Session;
use App\Entity\Cour;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Doctrine\DBAL\Types\Types;
use function _PHPStan_532094bc1\RingCentral\Psr7\str;

class SessionImportService
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function importFromFile(string $filePath, int $eventId)
    {
        $event = $this->entityManager->getRepository(Events::class)->find($eventId);
        $spreadsheet = IOFactory::load($filePath);

        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
            $sportName = $worksheet->getTitle();

            // Recherche du sport, si non trouvé, on le crée
            $sport = $this->entityManager->getRepository(Sport::class)->findOneBy(['name' => $sportName, 'event' => $eventId]);
            if (!$sport) {
                $sport = new Sport();
                $sport->setName($sportName);
                $this->entityManager->persist($sport);
                $this->entityManager->flush();
            }

            // Pour chaque ligne de la feuille, crée une session
            foreach ($worksheet->getRowIterator() as $key => $row) {
                // Configuration de la session à partir des données de la ligne
                $cells = $row->getCellIterator();
                $cells->setIterateOnlyExistingCells(false);

                if($key === 1 || $cells->current()->getValue() == "") continue;
                $session = new Session();

                try {
                    $session->setEvent($event);
                    $session->setDesign($sport);
                    $session->setDesignationSession($cells->current()->getValue()); $cells->next();
                    $session->setCodeSession($cells->current()->getValue()); $cells->next();
                    $excelDate = $cells->current()->getFormattedValue();
                    $date = \DateTime::createFromFormat('d/m/y', $excelDate);
                    $session->setDate($date); $cells->next();
                    $timeString = $cells->current()->getValue();
                    if ($timeString instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                        $timeString = $timeString->getPlainText();
                    }
                    $start = $end = null;
                    $hours = explode("\n", trim($timeString, '"""'));
                    if (count($hours) === 1 && $hours[0] != "") {
                        $start = \DateTime::createFromFormat('H\hi', $hours[0]);
                    } elseif (count($hours) === 2) {
                        $start = \DateTime::createFromFormat('H\hi', $hours[0]);
                        $end = \DateTime::createFromFormat('H\hi', $hours[1]);
                    } elseif(strpos($timeString, '   ') !== false) {
                        list($start, $end) = explode("   ", $hours[0]);
                        $start = \DateTime::createFromFormat('H\hi', $start);
                        $end = \DateTime::createFromFormat('H\hi', $end);
                    }
                    $session->setHeureStart($start);
                    $session->setHeureEnd($end); $cells->next();
                    $session->setTypeSession($cells->current()->getValue()); $cells->next();
                    $session->setDescription($cells->current()->getValue()); $cells->next();
                    $session->setFirst($cells->current()->getValue()); $cells->next();
                    $session->setCatA($cells->current()->getValue()); $cells->next();
                    $session->setCatB($cells->current()->getValue()); $cells->next();
                    $session->setCatC($cells->current()->getValue()); $cells->next();
                    $session->setCatD($cells->current()->getValue()); $cells->next();
                    $courName = $cells->current()->getValue();
                    $cour = $this->entityManager->getRepository(Cour::class)->findOneBy(['nom' => $courName, 'event' => $eventId]);
                    if (!$cour) {
                        $cour = new Cour();
                        $cour->setNom($courName);
                        $this->entityManager->persist($cour);
                        $this->entityManager->flush();
                    }
                    $session->setCour($cour);

                    $this->entityManager->persist($session);
                } catch (\Exception $e) {
                    throw new FileException('Erreur lors du traitement de la ligne : ' . $e->getMessage());
                }
            }
        }

        $this->entityManager->flush();
    }
}

<?php

namespace App\Services;

use App\Entity\Billet;
use App\Entity\SerieBillet;
use Doctrine\ORM\EntityManagerInterface;

class SerieBilletManager
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function updateSerieBillet(SerieBillet $serieBillet): void
    {
        $qty = $serieBillet->getNbr();
        $nbmax = 999 - $qty;

        if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
            if (is_null($serieBillet->getEscalier())) {
                $randomEscalierNumber = random_int(100, $nbmax);
                $randomEscalier = 'X-' . $randomEscalierNumber;
                $serieBillet->setEscalier($randomEscalier);
            } else {
                $randomEscalierNumber = $serieBillet->getEscalierNumber();
            }
            if (is_null($serieBillet->getRang())) {
                $randomRangNumber = random_int(100, $nbmax);
                $randomRang = 'Y-' . $randomRangNumber;
                $serieBillet->setRang($randomRang);
            } else {
                $randomRangNumber = $serieBillet->getRangNumber();
            }
            if (is_null($serieBillet->getPlace())) {
                $randomPlaceNumber = random_int(100, $nbmax);
                $randomPlace = 'Z-' . $randomPlaceNumber;
                $serieBillet->setPlace($randomPlace);
            } else {
                $randomPlaceNumber = $serieBillet->getPlaceNumber();
            }
        }

        if (is_null($serieBillet->getId()) || empty($serieBillet->getId()) || $serieBillet->getBillets()->count() == 0) {
            $places = '';
            for ($i = 1; $i <= $qty; $i++) {
                $billet = new Billet();
                $billet->setSerieBillet($serieBillet)
                    ->setAcheteur($serieBillet->getAcheteur())
                    ->setActive($serieBillet->isActive())
                    ->setCategory($serieBillet->getCategory())
                    ->setCommision($serieBillet->getCommision())
                    ->setCour($serieBillet->getCour())
                    ->setDateAchat($serieBillet->getDateAchat())
                    ->setNbr(1)
                    ->setNote($serieBillet->getNote())
                    ->setPapier($serieBillet->isPapier())
                    ->setSession($serieBillet->getSession())
                    ->setTarif($serieBillet->getTarif())
                    ->setTribune($serieBillet->getTribune());
                if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                    $billet->setEscalier('X-' . $randomEscalierNumber)
                        ->setPlace('Z-' . $randomPlaceNumber + $i)
                        ->setRang('Y-' . $randomRangNumber);
                    if($places == '') $places .= $billet->getPlace();
                    else $places .= ', '.$billet->getPlace();
                } else {
                    $placeExplode = explode(',', $serieBillet->getPlace());
                    $billet->setEscalier($serieBillet->getEscalier())
                        ->setRang($serieBillet->getRang())
                        ->setPlace($placeExplode[$i-1]);
                }
                $this->entityManager->persist($billet);
            }
            if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                $serieBillet->setPlace($places);
            }
        } else {
            $newPlaces = explode(',', $serieBillet->getPlace());
            $nbrPlaces = count($newPlaces);
            if($nbrPlaces != $serieBillet->getBillets()->count()) {
                if ($serieBillet->getBillets()->count() > $nbrPlaces) {
                    foreach ($serieBillet->getBillets() as $billet) {
                        if(!in_array($billet->getPlace(), $newPlaces)) {
                            $billet->setSerieBillet(null);
                            $this->entityManager->remove($billet);
                        }
                    }
                    $serieBillet->setNbr($nbrPlaces);
                    $this->entityManager->flush();
                } else {
                    foreach ($newPlaces as $place) {
                        $billet = $this->entityManager->getRepository(Billet::class)->findOneBy([
                            'serieBillet' => $serieBillet->getId(),
                            'place' => $place
                        ]);
                        if(is_null($billet)) {
                            $billet = new Billet();
                            $billet->setSerieBillet($serieBillet)
                                ->setAcheteur($serieBillet->getAcheteur())
                                ->setActive($serieBillet->isActive())
                                ->setCategory($serieBillet->getCategory())
                                ->setCommision($serieBillet->getCommision())
                                ->setCour($serieBillet->getCour())
                                ->setDateAchat($serieBillet->getDateAchat())
                                ->setNbr(1)
                                ->setNote($serieBillet->getNote())
                                ->setPapier($serieBillet->isPapier())
                                ->setSession($serieBillet->getSession())
                                ->setTarif($serieBillet->getTarif())
                                ->setTribune($serieBillet->getTribune())
                                ->setEscalier($serieBillet->getEscalier())
                                ->setRang($serieBillet->getRang())
                                ->setPlace($place)
                            ;
                            $this->entityManager->persist($billet);
                        }
                    }
                    $serieBillet->setNbr(count($newPlaces));
                    $this->entityManager->flush();
                }
            } elseif($serieBillet->getBillets()->count() != $serieBillet->getNbr()) {
                if ($serieBillet->getNbr() < $serieBillet->getBillets()->count()) {
                    $elements = array_reverse($serieBillet->getBillets()->toArray());
                    $diff = $serieBillet->getBillets()->count() - $serieBillet->getNbr();
                    for ($i = 1; $i <= $diff; $i++) {
                        $this->entityManager->remove($elements[$i-1]);
                        unset($elements[$i-1]);
                    }
                    $places = '';
                    foreach ($elements as $billet) {
                        if($places == '') $places .= $billet->getPlace();
                        else $places .= ', '.$billet->getPlace();
                    }
                    $serieBillet->setPlace($places);
                    $this->entityManager->flush();
                } elseif ($serieBillet->getNbr() > $serieBillet->getBillets()->count()) {
                    $diff = $serieBillet->getNbr() - $serieBillet->getBillets()->count();
                    $newPlaces = explode(',', $serieBillet->getPlace());
                    $lastPLace = end($newPlaces);
                    if (preg_match('/(\d+)/', $lastPLace, $lastPLace)) {
                        $lastPLace = intval($lastPLace[1]);
                    }
                    for ($i = 1; $i <= $diff; $i++) {
                        $lastPLace++;
                        $billet = new Billet();
                        $billet->setSerieBillet($serieBillet)
                            ->setAcheteur($serieBillet->getAcheteur())
                            ->setActive($serieBillet->isActive())
                            ->setCategory($serieBillet->getCategory())
                            ->setCommision($serieBillet->getCommision())
                            ->setCour($serieBillet->getCour())
                            ->setDateAchat($serieBillet->getDateAchat())
                            ->setNbr(1)
                            ->setNote($serieBillet->getNote())
                            ->setPapier($serieBillet->isPapier())
                            ->setSession($serieBillet->getSession())
                            ->setTarif($serieBillet->getTarif())
                            ->setTribune($serieBillet->getTribune());
                        if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                            $billet->setEscalier($serieBillet->getEscalier())
                                ->setPlace('Z-' . $lastPLace)
                                ->setRang($serieBillet->getRang());
                            $serieBillet->setPlace($serieBillet->getPlace().', '.'Z-' . $lastPLace);
                        } else {
                            $billet->setEscalier($serieBillet->getEscalier())
                                ->setRang($serieBillet->getRang())
                                ->setPlace($lastPLace);
                            $serieBillet->setPlace($serieBillet->getPlace().', '. $lastPLace);
                        }
                        $this->entityManager->persist($billet);
                    }
                    $this->entityManager->flush();
                }
            }
        }
    }
}
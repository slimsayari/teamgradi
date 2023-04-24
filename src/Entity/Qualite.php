<?php

namespace App\Entity;

use App\Repository\QualiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QualiteRepository::class)]
class Qualite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\OneToMany(mappedBy: 'qualite', targetEntity: Acheteur::class)]
    private Collection $acheteurs;

    public function __construct()
    {
        $this->acheteurs = new ArrayCollection();
    }
    public function __toString()
    {
       return $this->getTitre();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * @return Collection<int, Acheteur>
     */
    public function getAcheteurs(): Collection
    {
        return $this->acheteurs;
    }

    public function addAcheteur(Acheteur $acheteur): self
    {
        if (!$this->acheteurs->contains($acheteur)) {
            $this->acheteurs->add($acheteur);
            $acheteur->setQualite($this);
        }

        return $this;
    }

    public function removeAcheteur(Acheteur $acheteur): self
    {
        if ($this->acheteurs->removeElement($acheteur)) {
            // set the owning side to null (unless already changed)
            if ($acheteur->getQualite() === $this) {
                $acheteur->setQualite(null);
            }
        }

        return $this;
    }
}

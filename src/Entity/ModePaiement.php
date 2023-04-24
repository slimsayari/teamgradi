<?php

namespace App\Entity;

use App\Repository\ModePaiementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModePaiementRepository::class)]
class ModePaiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\OneToMany(mappedBy: 'modePaiement', targetEntity: Acheteur::class)]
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
            $acheteur->setModePaiement($this);
        }

        return $this;
    }

    public function removeAcheteur(Acheteur $acheteur): self
    {
        if ($this->acheteurs->removeElement($acheteur)) {
            // set the owning side to null (unless already changed)
            if ($acheteur->getModePaiement() === $this) {
                $acheteur->setModePaiement(null);
            }
        }

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\CourRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CourRepository::class)]
class Cour
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\OneToMany(mappedBy: 'cour', targetEntity: Tribune::class)]
    private Collection $tribunes;

    public function __construct()
    {
        $this->tribunes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }
    public function __toString()
    {
        return $this->getNom();
    }

    /**
     * @return Collection<int, Tribune>
     */
    public function getTribunes(): Collection
    {
        return $this->tribunes;
    }

    public function addTribune(Tribune $tribune): self
    {
        if (!$this->tribunes->contains($tribune)) {
            $this->tribunes->add($tribune);
            $tribune->setCour($this);
        }

        return $this;
    }

    public function removeTribune(Tribune $tribune): self
    {
        if ($this->tribunes->removeElement($tribune)) {
            // set the owning side to null (unless already changed)
            if ($tribune->getCour() === $this) {
                $tribune->setCour(null);
            }
        }

        return $this;
    }
}

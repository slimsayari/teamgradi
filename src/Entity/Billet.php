<?php

namespace App\Entity;

use App\Repository\BilletRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BilletRepository::class)]
class Billet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'billets')]
    private ?Stade $stade = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tribune = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $escalier = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $rang = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $siege = null;

    #[ORM\ManyToOne(inversedBy: 'billets')]
    private ?CategoryBillet $category = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date = null;

    #[ORM\ManyToOne(inversedBy: 'billets')]
    private ?Acheteur $acheteur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStade(): ?Stade
    {
        return $this->stade;
    }

    public function setStade(?Stade $stade): self
    {
        $this->stade = $stade;

        return $this;
    }

    public function getTribune(): ?string
    {
        return $this->tribune;
    }

    public function setTribune(?string $tribune): self
    {
        $this->tribune = $tribune;

        return $this;
    }

    public function getEscalier(): ?string
    {
        return $this->escalier;
    }

    public function setEscalier(?string $escalier): self
    {
        $this->escalier = $escalier;

        return $this;
    }

    public function getRang(): ?string
    {
        return $this->rang;
    }

    public function setRang(?string $rang): self
    {
        $this->rang = $rang;

        return $this;
    }

    public function getSiege(): ?string
    {
        return $this->siege;
    }

    public function setSiege(?string $siege): self
    {
        $this->siege = $siege;

        return $this;
    }

    public function getCategory(): ?CategoryBillet
    {
        return $this->category;
    }

    public function setCategory(?CategoryBillet $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(?\DateTimeInterface $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getAcheteur(): ?Acheteur
    {
        return $this->acheteur;
    }

    public function setAcheteur(?Acheteur $acheteur): self
    {
        $this->acheteur = $acheteur;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\SessionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: SessionRepository::class)]
#[UniqueEntity(fields: ['annee'])]
class Session
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Sport $design = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heure_start = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heure_end = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne]
    private ?SessionType $type = null;

    #[ORM\ManyToOne]
    private ?Cour $cour = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDesign(): ?Sport
    {
        return $this->design;
    }

    public function setDesign(?Sport $design): self
    {
        $this->design = $design;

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

    public function getHeureStart(): ?\DateTimeInterface
    {
        return $this->heure_start;
    }

    public function setHeureStart(?\DateTimeInterface $heure_start): self
    {
        $this->heure_start = $heure_start;

        return $this;
    }

    public function getHeureEnd(): ?\DateTimeInterface
    {
        return $this->heure_end;
    }

    public function setHeureEnd(?\DateTimeInterface $heure_end): self
    {
        $this->heure_end = $heure_end;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getType(): ?SessionType
    {
        return $this->type;
    }

    public function setType(?SessionType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getCour(): ?Cour
    {
        return $this->cour;
    }

    public function setCour(?Cour $cour): self
    {
        $this->cour = $cour;

        return $this;
    }


}

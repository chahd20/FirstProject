<?php

namespace App\Entity;

use App\Repository\AnimalChahdRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnimalChahdRepository::class)]
class AnimalChahd
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $sexe = null;

    #[ORM\ManyToOne(inversedBy: 'ferme')]
    private ?FermeChahd $fermeChahd = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getFermeChahd(): ?FermeChahd
    {
        return $this->fermeChahd;
    }

    public function setFermeChahd(?FermeChahd $fermeChahd): static
    {
        $this->fermeChahd = $fermeChahd;

        return $this;
    }
}

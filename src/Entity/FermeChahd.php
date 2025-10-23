<?php

namespace App\Entity;

use App\Repository\FermeChahdRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FermeChahdRepository::class)]
class FermeChahd
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $nbr = null;

    /**
     * @var Collection<int, AnimalChahd>
     */
    #[ORM\OneToMany(targetEntity: AnimalChahd::class, mappedBy: 'fermeChahd')]
    private Collection $ferme;

    public function __construct()
    {
        $this->ferme = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbr(): ?int
    {
        return $this->nbr;
    }

    public function setNbr(int $nbr): static
    {
        $this->nbr = $nbr;

        return $this;
    }

    /**
     * @return Collection<int, AnimalChahd>
     */
    public function getFerme(): Collection
    {
        return $this->ferme;
    }

    public function addFerme(AnimalChahd $ferme): static
    {
        if (!$this->ferme->contains($ferme)) {
            $this->ferme->add($ferme);
            $ferme->setFermeChahd($this);
        }

        return $this;
    }

    public function removeFerme(AnimalChahd $ferme): static
    {
        if ($this->ferme->removeElement($ferme)) {
            // set the owning side to null (unless already changed)
            if ($ferme->getFermeChahd() === $this) {
                $ferme->setFermeChahd(null);
            }
        }

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\AuthorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuthorRepository::class)]
class Author
{
    //cle primaire
    #[ORM\Id]
    //authoincrement 
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null; 

    #[ORM\Column(length: 255)]
    private ?string $email = null; 

    #[ORM\Column]
    private ?int $nb_books = 0; 

    /**
     * @var Collection<int, Book>
     */
    //nahfdhouha hethi
    #[ORM\OneToMany(targetEntity: Book::class, mappedBy: 'author',orphanRemoval:true)]
    private Collection $books;


        public function __construct()
    {
        $this->books = new ArrayCollection();
        $this->nb_books = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static // Retirer ?string
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static // Retirer ?string
    {
        $this->email = $email;

        return $this;
    }

    public function getNbBooks(): ?int
    {
        return $this->nb_books;
    }

    public function setNbBooks(int $nb_books): static // Retirer ?int
    {
        $this->nb_books = $nb_books;

        return $this;
    }

    // AJOUTEZ CETTE MÉTHODE IMPORTANTE
    public function incrementNbBooks(): static
    {
        $this->nb_books++;
        return $this;
    }

    // AJOUTEZ LA MÉTHODE __toString() POUR L'AFFICHAGE
    public function __toString(): string
    {
        return $this->username . ' (' . $this->email . ')';
    }

    /**
     * @return Collection<int, Book>
     */
    public function getBooks(): Collection
    {
        return $this->books;
    }

    public function addBook(Book $book): static
    {
        if (!$this->books->contains($book)) {
            $this->books->add($book);
            $book->setAuthor($this);
        }

        return $this;
    }

    public function removeBook(Book $book): static
    {
        if ($this->books->removeElement($book)) {
            if ($book->getAuthor() === $this) {
                $book->setAuthor(null);
            }
        }

        return $this;
    }
}
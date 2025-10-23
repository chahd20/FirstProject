<?php

namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Book;
use App\Form\BookType;
use App\Entity\Author;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->redirectToRoute('app_addBooks');
    }

    #[Route('/new', name: 'app_book_new', methods: ['GET', 'POST'])]
    #[Route('/addBooks', name: 'app_addBooks')]
    public function addBooks(ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $book = new Book();
        
        // CORRECTION : Déclarer $author AVANT de l'utiliser
        $author = $em->getRepository(Author::class)->find(1); // Exemple
        
        // Vérifier si l'auteur existe
        if (!$author) {
            $this->addFlash('error', 'Aucun auteur trouvé avec ID 1');
            return $this->redirectToRoute('app_addBooks');
        }
        
        $book->setTitle("Cendrillon");
        $book->setPublicationDate(new \DateTime('2021-07-09'));
        $book->setPublished(true);
        $book->setAuthor($author); 
        
        
        // Incrémenter le compteur de livres de l'auteur
        if (method_exists($author, 'incrementNbBooks')) {
            $author->incrementNbBooks();
        } else {
            $author->setNbBooks($author->getNbBooks() + 1);
        }
        
        $em->persist($book);
        $em->flush();

        $this->addFlash('success', 'Livre ajouté avec succès!');
        return $this->redirectToRoute('app_showBooks');
    }

    #[Route('/addBook', name: 'app_addBook')]
    public function addBook(Request $req, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            // 1. Initialiser l'attribut "published" à True
             
            // 2. Incrémenter l'attribut "nb_books" de l'auteur
            $author = $book->getAuthor();
            if ($author) {
                // Si la méthode incrementNbBooks existe
                if (method_exists($author, 'incrementNbBooks')) {
                    $author->incrementNbBooks();
                } else {
                    // Sinon, incrémenter manuellement
                    $author->setNbBooks($author->getNbBooks() + 1);
                }   
            }
            
            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Livre ajouté avec succès!');
            return $this->redirectToRoute('app_showBooks');
        }

        return $this->render('book/addBook.html.twig', [
            'f' => $form->createView()
        ]);
    }
    #[Route('/book/show/{id}', name: 'app_book_show')]
public function showBook(ManagerRegistry $m, int $id): Response
{
    $em = $m->getManager();
    $book = $em->getRepository(Book::class)->find($id);

    if (!$book) {
        throw $this->createNotFoundException('Livre non trouvé');
    }

    return $this->render('book/show.html.twig', [
        'book' => $book
    ]);
}
    #[Route('/showBooks', name: 'app_showBooks')]
public function showBooks(BookRepository $bookRepository): Response
{
    $books = $bookRepository->findAll();
    
    // Ajoutez ces lignes pour calculer les compteurs
    $publishedCount = $bookRepository->count(['published' => true]);
    $unpublishedCount = $bookRepository->count(['published' => false]);

    return $this->render('book/showBooks.html.twig', [
        'books' => $books,
        'published_count' => $publishedCount, 
        'unpublished_count' => $unpublishedCount,
    ]);
}
  #[Route('/book/delete/{id}', name: 'app_book_delete')]
public function deleteBook(ManagerRegistry $m, int $id, AuthorRepository $authorRepo): Response
{
    $em = $m->getManager();
    $book = $em->getRepository(Book::class)->find($id);

    if (!$book) {
        throw $this->createNotFoundException('Livre non trouvé');
    }

    // 1. Décrémenter le compteur de l'auteur avant de supprimer le livre
    $author = $book->getAuthor();
    if ($author) {
        if (method_exists($author, 'decrementNbBooks')) {
            $author->decrementNbBooks();
        } else {
            $author->setNbBooks(max(0, $author->getNbBooks() - 1));
        }
    }

    // 2. Supprimer le livre
    $em->remove($book);
    $em->flush();

    // 3. Supprimer les auteurs dont le nb_books = 0
    $this->deleteAuthorsWithZeroBooks($authorRepo, $em);

    $this->addFlash('success', 'Livre supprimé avec succès!');
    return $this->redirectToRoute('app_showBooks');
}

// Méthode pour supprimer les auteurs avec nb_books = 0
private function deleteAuthorsWithZeroBooks(AuthorRepository $authorRepo, $em): void
{
    $authorsWithZeroBooks = $authorRepo->findBy(['nb_books' => 0]);
    
    foreach ($authorsWithZeroBooks as $author) {
        $em->remove($author);
    }
    
    if (count($authorsWithZeroBooks) > 0) {
        $em->flush();
    }
}
#[Route('/book/edit/{id}', name: 'app_book_edit', methods: ['GET', 'POST'])]
public function editBook(Request $req, ManagerRegistry $m, int $id): Response
{
    $em = $m->getManager();
    $book = $em->getRepository(Book::class)->find($id);

    if (!$book) {
        throw $this->createNotFoundException('Livre non trouvé');
    }

    // Sauvegarder l'ancien auteur pour la gestion du compteur
    $oldAuthor = $book->getAuthor();

    $form = $this->createForm(BookType::class, $book);
    $form->handleRequest($req);

    if ($form->isSubmitted() && $form->isValid()) {
        $newAuthor = $book->getAuthor();

        // Gérer le changement d'auteur
        if ($oldAuthor && $oldAuthor->getId() !== $newAuthor->getId()) {
            // Décrémenter l'ancien auteur
            if (method_exists($oldAuthor, 'decrementNbBooks')) {
                $oldAuthor->decrementNbBooks();
            } else {
                $oldAuthor->setNbBooks(max(0, $oldAuthor->getNbBooks() - 1));
            }

            // Incrémenter le nouvel auteur
            if (method_exists($newAuthor, 'incrementNbBooks')) {
                $newAuthor->incrementNbBooks();
            } else {
                $newAuthor->setNbBooks($newAuthor->getNbBooks() + 1);
            }
        }

        $em->flush();

        $this->addFlash('success', 'Livre modifié avec succès!');
        return $this->redirectToRoute('app_showBooks');
    }

    return $this->render('book/edit.html.twig', [
        'form' => $form->createView(),
        'book' => $book
    ]);
}
}
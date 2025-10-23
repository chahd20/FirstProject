<?php

namespace App\Controller;
use App\Entity\Book;
use PhpParser\Internal\DiffElem;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
//hethi nahfdhouha
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
//hethi 
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Author;
use App\Form\AuthorType;
use App\service\authorService;

final class CrudController extends AbstractController
{
    #[Route('/crud', name: 'app_crud')]
    public function index(): Response
    {
        // tu peux rediriger vers ton formulaire ici si tu veux
        return $this->redirectToRoute('app_addformAuthors');
    }
 

#[Route('/showAuthors', name: 'app_showAuthors')]
public function showAuthors(AuthorRepository $authorrep): Response
{
    // MODIFICATION : N'afficher que les auteurs avec nb_books > 0
    $a = $authorrep->findBy(['nb_books' => ['$gt' => 0]]);
    //appel lil requete 
    $a=$authorrep->findbyemail();
    //var_dump($a).die();

    return $this->render('crud/showAuthors.html.twig', [
        'listauthor' => $a,
    ]);
}

    #[Route('/deleteAuthors/{id}', name: 'app_deleteAuthors')]
    public function deleteAuthors($id, AuthorRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        //$a = $authorrep->find($id);
        $a =$authorrep->findbookbyid( $id);
        var_dump( $a ).Die();
        if ($a) {
            $em->remove($a);
            $em->flush();
        }

        return $this->redirectToRoute('app_showAuthors');
    }

    #[Route('/addAuthors', name: 'app_addAuthors')]
public function addAuthors(ManagerRegistry $m): Response
{
    $em = $m->getManager();
    $a = new Author();
    $a->setUsername("chahd");
    $a->setEmail("chahd@esprit.tn");
    $a->setNbBooks(0); // MODIFICATION : Initialiser nb_books à 0
    
    $em->persist($a);
    $em->flush();

    return $this->redirectToRoute('app_showAuthors');
}

    #[Route('/addformAuthors', name: 'app_addformAuthors')]
public function addformAuthors(Request $req, ManagerRegistry $m): Response
{
    $em = $m->getManager();
    $a = new Author();
    $form = $this->createForm(AuthorType::class, $a);
    $form->handleRequest($req);

    if ($form->isSubmitted() && $form->isValid()) {
        // MODIFICATION : Initialiser nb_books à 0 pour les nouveaux auteurs
        $a->setNbBooks(0);
        
        $em->persist($a);
        $em->flush();

        $this->addFlash('success', 'Auteur ajouté avec succès!');
        return $this->redirectToRoute('app_showAuthors');
    }

    return $this->render('crud/addforumAuthor.html.twig', [
        'f' => $form->createView()
    ]);
}



    #[Route('/updateAuthor/{id}', name: 'app_updateAuthor', methods: ['GET', 'POST'])]
    public function updateAuthor(ManagerRegistry $doctrine, Request $request, int $id): Response
    {
        $author = $doctrine->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Author not found with id ' . $id);
        }

        // Create the form for this specific author
        $form = $this->createForm(AuthorType::class, $author);
        //le form recupere request and send it to object that will send it to the database
        $form->handleRequest($request);
        //assuer si tu a clique sur le bouton"
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->flush();

            $this->addFlash('success', 'Author updated successfully!');
            // Redirect to the author list after update
            return $this->redirectToRoute('app_showAuthors');
        }

        // Render a dedicated template for the update form
        return $this->render('crud/updateAuthor.html.twig', [
            'f' => $form->createView(),
            'author' => $author,
        ]);
    }
  
}
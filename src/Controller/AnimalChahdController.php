<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnimalChahdRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\AnimalChahd;
use Symfony\Component\HttpFoundation\Request;
use App\Form\AnimaType;
final class AnimalChahdController extends AbstractController
{
   
      #[Route('/showAnimalChahd', name: 'app_showAnimalChahd')]
public function showAuthors(AnimalChahdRepository $authorrep): Response
{
    
    $a = $authorrep->findAll();
   

    return $this->render('animal_chahd/index.html.twig', [
        'listauthor' => $a,
    ]);
}
 #[Route('/addAnimal', name: 'app_addAnimal')]
public function addAnimal(ManagerRegistry $m): Response
{
    $em = $m->getManager();
    $a = new AnimalChahd();
    $a->setname("chahd");
    $a->setsexe("F");
    
    
    
    $em->persist($a);
    $em->flush();

    return $this->redirectToRoute('app_showAnimalChahd');
}

    #[Route('/addformAnimal', name: 'app_addformAnimal')]
public function addformAuthors(Request $req, ManagerRegistry $m): Response
{
    $em = $m->getManager();
    $a = new AnimalChahd();
    $form = $this->createForm(AnimaType::class, $a);
    $form->handleRequest($req);

    if ($form->isSubmitted() && $form->isValid()) {
      
        
        $em->persist($a);
        $em->flush();

        $this->addFlash('success', 'Animal ajouté avec succès!');
        return $this->redirectToRoute('app_showAnimalChahd');
    }

    return $this->render('animal_chahd/addAnimal.html.twig', [
        'f' => $form->createView()
    ]);
}
#[Route('/animal_chahd/show/{id}', name: 'app_animal_show')]
public function show(AnimalChahd $book): Response
{
   

    return $this->render('animal_chahd/show.html.twig', [
        'book' => $book,
    ]);
}


}

<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\FermeChahdRepository;
use Doctrine\Persistence\ManagerRegistry;
final class FermeChahdController extends AbstractController
{
   
    #[Route('/deleteFermeChahd/{id}', name: 'app_deleteFermeChahd')]
    public function deleteAuthors($id, FermeChahdRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $a = $authorrep->find($id);
        if ($a) {
            $em->remove($a);
            $em->flush();
        }

        return $this->redirectToRoute('app_showFermeChahd');
    }
    #[Route('/showFermeChahd', name: 'app_showFermeChahd')]
public function showAuthors(FermeChahdRepository $authorrep): Response
{
    
    $a = $authorrep->findAll();
   

    return $this->render('ferme_chahd/index.html.twig', [
        'ListAuthor' => $a,
    ]);
}

}

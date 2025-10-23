<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Author>
 */
class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }

//    /**
//     * @return Author[] Returns an array of Author objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Author
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

//requette sql
public function findbyemail(){
    $em=$this->getEntityManager();
    //  (a.email :hetha bsh yaaref eli ena nahki aal email f wost l entite et le : pour declarer )
    $query=$em->createQuery("SELECT a FROM App\Entity\Author a WHERE a.email LIKE :email")
    //(%esprit.tn maaneha youfa b %esprit.tn ken je yabda % twali filekher)
    ->setParameter("email", '%esprit.tn');
    return $query->getResult();
}
//select by dql
public function findbyemailQB(){
    return $this->createQueryBuilder('n')
     ->where('n.email LIKE :email')
    ->setParameter("email", '%esprit.tn')
     ->getQuery()
    ->getResult();
}
//trie by dql
public function trieASC(){
    $em=$this->getEntityManager();
    $query=$em->createQuery("SELECT a FROM App\Entity\Author a ORDER BY a.username ASC");
    return $query->getResult();
}
//trie by QB
public function trieDesc(){
    

    return $this->createQueryBuilder('n')
    ->orderBy('n.username','DESC')
    ->getQuery()
    ->getResult();
}

//requette sql 
public function findbookbyid($id){

    $em=$this->getEntityManager();
    $query=$em->createQuery("SELECT a FROM App\Entity\Author a JOIN  a.books b WHERE b.author = :id")
    ->setParameter('id', $id);
    return $query->getResult();
}
//requette DQL join
public function findbookbyidQB($id){

    return $this->createQueryBuilder('a')
   ->join('a.book','b')
    ->where('b.author=id')
    ->setParameter('id', $id) 
    ->getQuery()
    ->getResult();}

}
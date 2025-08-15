<?php

namespace App\Controller;

use Doctrine\ORM\Entitymanager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\SmallEntity;
use App\Entity\BigEntity;
use BigEntity\Model\BigEntityDto;
use SmallEntity\Model\SmallEntityDto;
//use App\Entity\Endpoint;
use OpenApi\Attributes as OA;

use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

#[Route('/api', name: 'api_', format: 'json')]
#[OA\Tag(name: 'BigEntity')]

final class BigEntityController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
{
    $this->entityManager = $entityManager;

}


#[Route('/bigEntity/{id}', name: 'app_big' , methods: ['GET'])]
public function get(EntityManagerInterface $entityManager, string $id):  Response
{
    $bigEntity = $entityManager->getRepository(BigEntity::class);
    
        return $this->json($bigEntity->find($id));
 }
  
 
#[Route('/bigEntity', name: 'app_bigall' , methods: ['GET'])]
public function getAll(EntityManagerInterface $entityManager,):  Response
{
    $bigEntity = $entityManager->getRepository(BigEntity::class);
    
        return $this->json($bigEntity->findAll());
    }
            

    #[Route('/bigEntity', name: 'app_products_create' , methods: ['POST'])]
    public function create( #[MapRequestPayload] BigEntityDto $payload, ): JsonResponse
    {
        $bigEntity = new BigEntity();
        $smallEntityRepo = $this->entityManager->getRepository(BigEntity::class);

        $smallEntity = $smallEntityRepo->find($payload->ageId);
        $bigEntity->setQuantity($payload->quantity);
        $bigEntity->setAge($smallEntity );
       
        $this->entityManager->persist($bigEntity);
        $this->entityManager->flush();

      return new jsonResponse(['message' => 'smallentity created successfully']);
    }


   #[Route('/bigentity/{id}', name: 'bigentity_update' , methods: ['PUT'])]
    public function update( #[MapRequestPayload] BigEntityDto $payload, string $id, ): JsonResponse
{
    $bigEntity = $this->entityManager->getRepository(BigEntity::class)->find($id);

    if (!$bigEntity) {
        return new JsonResponse(['message => No customer with tjis id was found '], Response::HTTP_NOT_FOUND);
    }
    $bigEntity = new BigEntity();
    $smallEntityRepo = $this->entityManager->getRepository(BigEntity::class);

    $smallEntity = $smallEntityRepo->find($payload->ageId);
    $bigEntity->setQuantity($payload->quantity);
    $bigEntity->setAge($smallEntity );
   
      
     $this->entityManager->persist($bigEntity);
     $this->entityManager->flush();

     return new JsonResponse(['message' => 'SmallEntity updated succesfully']);
}
#[Route('/bigEntity/{id}', name: 'bigEntity_delete' , methods: ['DELETE'])]
public function delete(string $id): JsonResponse
{
    $bigEntity = $this->entityManager->getRepository(BigEntity::class);
    
    if(!$bigEntity) {
        return new JsonResponse(['message => No customer with this id was found'], Response::HTTP_NOT_FOUND);

    }
   $this->entityManager->remove($bigEntity->find($id));
   $this->entityManager->flush();

   return new JsonResponse(['message' => 'SmallEntity deleted succesfully']);

    
}
    
    
} 
    


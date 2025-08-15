<?php

namespace App\Controller;

use Doctrine\ORM\Entitymanager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\SmallEntity;
use SmallEntity\Model\SmallEntityDto;
//use App\Entity\Endpoint;
use OpenApi\Attributes as OA;

use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

#[Route('/api', name: 'api_', format: 'json')]
#[OA\Tag(name: 'smallentity')]

final class SmallEntityController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
{
    $this->entityManager = $entityManager;

}


#[Route('/smallEntity/{id}', name: 'app_product' , methods: ['GET'])]
public function get(EntityManagerInterface $entityManager, string $id):  Response
{
    $smallEntity = $entityManager->getRepository(SmallEntity::class);
    
        return $this->json($smallEntity->find($id));
 }
  
 
#[Route('/smallEntity', name: 'app_manage' , methods: ['GET'])]
public function getAll(EntityManagerInterface $entityManager,):  Response
{
    $smallEntity = $entityManager->getRepository(SmallEntity::class);
    
        return $this->json($smallEntity->findAll());
    }
            

    #[Route('/smallEntity', name: 'app_product_create' , methods: ['POST'])]
    public function create( #[MapRequestPayload] SmallEntityDto $payload, ): JsonResponse
    {
        $smallEntity = new SmallEntity();


        
        $smallEntity->setName($payload->name);
        $smallEntity->setPrice($payload->price);
        $smallEntity->setDescription($payload->description);
        
        $this->entityManager->persist($smallEntity);
        $this->entityManager->flush();

      return new jsonResponse(['message' => 'smallentity created successfully']);
    }


   #[Route('/smallentity/{id}', name: 'smallentity_update' , methods: ['PUT'])]
    public function update( #[MapRequestPayload] SmallEntityDto $payload, string $id, ): JsonResponse
{
    $smallEntity = $this->entityManager->getRepository(SmallEntity::class)->find($id);

    if (!$smallEntity) {
        return new JsonResponse(['message => No customer with tjis id was found '], Response::HTTP_NOT_FOUND);
    }

     $smallEntity->setname($payload->name);
     $smallEntity->setprice($payload->price);
     $smallEntity->setdescription($payload->description);
      
     $this->entityManager->persist($smallEntity);
     $this->entityManager->flush();

     return new JsonResponse(['message' => 'SmallEntity updated succesfully']);
}
#[Route('/smallEntity/{id}', name: 'smallEntity_delete' , methods: ['DELETE'])]
public function delete(string $id): JsonResponse
{
    $smallEntity = $this->entityManager->getRepository(SmallEntity::class);
    
    if(!$smallEntity) {
        return new JsonResponse(['message => No customer with this id was found'], Response::HTTP_NOT_FOUND);

    }
   $this->entityManager->remove($smallEntity->find($id));
   $this->entityManager->flush();

   return new JsonResponse(['message' => 'SmallEntity deleted succesfully']);

    
}
    
    
} 
    


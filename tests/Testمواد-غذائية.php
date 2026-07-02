<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MaterialsController;
use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class Testمواد_غذائية extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MaterialsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new MaterialsController($this->repository, $this->entityManager);
    }

    public function testGetMaterials(): void
    {
        $materials = [
            new Materials('Material 1'),
            new Materials('Material 2'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($materials);

        $response = $this->controller->getMaterials();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostMaterials(): void
    {
        $material = new Materials('Material 3');
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($material);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request([], [], ['material' => 'Material 3']);
        $response = $this->controller->postMaterials($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutMaterials(): void
    {
        $material = new Materials('Material 3');
        $this->entityManager->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($material);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($material);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request([], [], ['material' => 'Material 3']);
        $response = $this->controller->putMaterials(1, $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteMaterials(): void
    {
        $material = new Materials('Material 3');
        $this->entityManager->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($material);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($material);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->deleteMaterials(1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }
}



// MaterialsController.php
namespace App\Controller;

use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class MaterialsController
{
    private $repository;
    private $entityManager;

    public function __construct(MaterialsRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getMaterials(): JsonResponse
    {
        $materials = $this->repository->findAll();
        return new JsonResponse($materials);
    }

    public function postMaterials(Request $request): JsonResponse
    {
        $material = new Materials($request->get('material'));
        $this->entityManager->persist($material);
        $this->entityManager->flush();
        return new JsonResponse($material, 201);
    }

    public function putMaterials(int $id, Request $request): JsonResponse
    {
        $material = $this->entityManager->find(Materials::class, $id);
        $material->setName($request->get('material'));
        $this->entityManager->persist($material);
        $this->entityManager->flush();
        return new JsonResponse($material);
    }

    public function deleteMaterials(int $id): JsonResponse
    {
        $material = $this->entityManager->find(Materials::class, $id);
        $this->entityManager->remove($material);
        $this->entityManager->flush();
        return new JsonResponse();
    }
}
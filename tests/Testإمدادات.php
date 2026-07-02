<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;
use App\Controller\SuppliesController;
use App\Repository\SuppliesRepository;
use App\Entity\Supplies;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;

class Testإمدادات extends TestCase
{
    private $suppliesController;
    private $suppliesRepository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->suppliesRepository = $this->createMock(SuppliesRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->suppliesController = new SuppliesController(
            $this->suppliesRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetAllSupplies()
    {
        $expectedResponse = new JsonResponse(['supplies' => ['supply1', 'supply2']]);

        $this->suppliesRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn(['supply1', 'supply2']);

        $response = $this->suppliesController->getAllSupplies();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetSupplyById()
    {
        $expectedResponse = new JsonResponse(['supply' => 'supply1']);

        $this->suppliesRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn('supply1');

        $response = $this->suppliesController->getSupplyById(1);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateSupply()
    {
        $expectedResponse = new JsonResponse(['supply' => 'supply1']);

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Supplies::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->suppliesRepository
            ->expects($this->once())
            ->method('save')
            ->willReturn('supply1');

        $response = $this->suppliesController->createSupply(new Supplies());

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateSupply()
    {
        $expectedResponse = new JsonResponse(['supply' => 'supply1']);

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Supplies::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->suppliesRepository
            ->expects($this->once())
            ->method('update')
            ->willReturn('supply1');

        $response = $this->suppliesController->updateSupply(1, new Supplies());

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteSupply()
    {
        $expectedResponse = new JsonResponse(['message' => 'Supply deleted successfully']);

        $this->entityManager
            ->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(Supplies::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->suppliesController->deleteSupply(1);

        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the CRUD operations for the 'إمدادات' module. It uses mocked PDO statements to simulate database interactions. Each test method covers a specific API operation: `getAllSupplies`, `getSupplyById`, `createSupply`, `updateSupply`, and `deleteSupply`. The expected responses are defined using `JsonResponse` objects.
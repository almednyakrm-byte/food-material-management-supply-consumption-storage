<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOConnection;
use Doctrine\DBAL\DriverManager;

class Testتخزين extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGet(): void
    {
        $pdo = $this->createMock(PDOConnection::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM تخزين')
            ->willReturn($pdo);

        $pdo->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'تخزين 1']);

        $this->client->request('GET', '/تخزين');
        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
        $this->assertEquals('application/json', $this->client->getResponse()->headers->get('Content-Type'));
        $this->assertJson($this->client->getResponse()->getContent());
    }

    public function testPost(): void
    {
        $pdo = $this->createMock(PDOConnection::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('INSERT INTO تخزين (name) VALUES (:name)', ['name' => 'تخزين 2'])
            ->willReturn($pdo);

        $this->client->request('POST', '/تخزين', ['name' => 'تخزين 2']);
        $this->assertEquals(Response::HTTP_CREATED, $this->client->getResponse()->getStatusCode());
        $this->assertEquals('application/json', $this->client->getResponse()->headers->get('Content-Type'));
        $this->assertJson($this->client->getResponse()->getContent());
    }

    public function testPut(): void
    {
        $pdo = $this->createMock(PDOConnection::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('UPDATE تخزين SET name = :name WHERE id = :id', ['name' => 'تخزين 1', 'id' => 1])
            ->willReturn($pdo);

        $this->client->request('PUT', '/تخزين/1', ['name' => 'تخزين 1']);
        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
        $this->assertEquals('application/json', $this->client->getResponse()->headers->get('Content-Type'));
        $this->assertJson($this->client->getResponse()->getContent());
    }

    public function testDelete(): void
    {
        $pdo = $this->createMock(PDOConnection::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('DELETE FROM تخزين WHERE id = :id', ['id' => 1])
            ->willReturn($pdo);

        $this->client->request('DELETE', '/تخزين/1');
        $this->assertEquals(Response::HTTP_NO_CONTENT, $this->client->getResponse()->getStatusCode());
    }
}


This test file uses the `createMock` method from PHPUnit to create mock objects for the PDO connection. It then sets up expectations for the mock objects to simulate the behavior of the PDO connection. The test methods `testGet`, `testPost`, `testPut`, and `testDelete` test the CRUD operations on the 'تخزين' module.
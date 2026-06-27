<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\EngineersController;
use App\Repository\EngineersRepository;
use App\Entity\Engineer;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestEngineers extends TestCase
{
    private $engineersController;
    private $engineersRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->engineersRepository = $this->createMock(EngineersRepository::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->engineersController = new EngineersController($this->engineersRepository, $this->pdo);
    }

    public function testGetEngineers()
    {
        $engineers = [
            new Engineer('John Doe', 'john@example.com'),
            new Engineer('Jane Doe', 'jane@example.com'),
        ];

        $this->engineersRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($engineers);

        $response = $this->engineersController->getEngineers();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostEngineer()
    {
        $engineer = new Engineer('John Doe', 'john@example.com');
        $this->engineersRepository->expects($this->once())
            ->method('save')
            ->with($engineer);

        $request = new Request([], [], ['json' => ['name' => 'John Doe', 'email' => 'john@example.com']]);
        $response = $this->engineersController->postEngineer($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutEngineer()
    {
        $engineer = new Engineer('John Doe', 'john@example.com');
        $this->engineersRepository->expects($this->once())
            ->method('update')
            ->with($engineer);

        $request = new Request([], [], ['json' => ['name' => 'John Doe', 'email' => 'john@example.com']]);
        $response = $this->engineersController->putEngineer(1, $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteEngineer()
    {
        $this->engineersRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->engineersController->deleteEngineer(1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}
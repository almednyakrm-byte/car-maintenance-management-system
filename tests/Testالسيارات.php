<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CarController;
use App\Repository\CarRepository;
use Mockery;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالسيارات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = Mockery::mock('PDO');
        $this->repository = new CarRepository($this->pdo);
        $this->controller = new CarController($this->repository);
    }

    public function testGetAllCars()
    {
        $this->pdo->shouldReceive('query')->with('SELECT * FROM cars')->andReturn(Mockery::mock('PDOStatement'));
        $this->pdo->shouldReceive('query')->with('SELECT * FROM cars')->andReturn(Mockery::mock('PDOStatement'))->times(1);

        $response = $this->controller->getAllCars();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateCar()
    {
        $request = new Request([], [], ['name' => 'Car 1', 'price' => 10000]);
        $this->pdo->shouldReceive('exec')->with('INSERT INTO cars (name, price) VALUES (?, ?)', 'Car 1', 10000)->andReturn(1);

        $response = $this->controller->createCar($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateCar()
    {
        $request = new Request([], [], ['name' => 'Car 1', 'price' => 20000]);
        $this->pdo->shouldReceive('exec')->with('UPDATE cars SET name = ?, price = ? WHERE id = ?', 'Car 1', 20000, 1)->andReturn(1);

        $response = $this->controller->updateCar(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteCar()
    {
        $this->pdo->shouldReceive('exec')->with('DELETE FROM cars WHERE id = ?', 1)->andReturn(1);

        $response = $this->controller->deleteCar(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses Mockery to mock the PDO statements and the CarRepository. It tests the CRUD operations on the 'السيارات' module, including GET, POST, PUT, and DELETE requests.
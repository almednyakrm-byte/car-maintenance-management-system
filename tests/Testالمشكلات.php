<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProblemsController;
use App\Repository\ProblemsRepository;
use App\Entity\Problem;
use App\Service\ProblemService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestProblemsController extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ProblemsRepository::class);
        $this->service = $this->createMock(ProblemService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new ProblemsController($this->repository, $this->service, $this->router);
    }

    public function testGetAllProblems()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Problem()]);

        $response = $this->controller->getAllProblems();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateProblem()
    {
        $problem = new Problem();
        $problem->setTitle('Test Problem');
        $problem->setDescription('Test Description');

        $this->service->expects($this->once())
            ->method('createProblem')
            ->with($problem)
            ->willReturn($problem);

        $request = new Request();
        $request->request->set('title', 'Test Problem');
        $request->request->set('description', 'Test Description');

        $response = $this->controller->createProblem($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateProblem()
    {
        $problem = new Problem();
        $problem->setId(1);
        $problem->setTitle('Test Problem');
        $problem->setDescription('Test Description');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($problem);

        $this->service->expects($this->once())
            ->method('updateProblem')
            ->with($problem)
            ->willReturn($problem);

        $request = new Request();
        $request->request->set('title', 'Test Problem');
        $request->request->set('description', 'Test Description');

        $response = $this->controller->updateProblem(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProblem()
    {
        $problem = new Problem();
        $problem->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($problem);

        $this->service->expects($this->once())
            ->method('deleteProblem')
            ->with($problem)
            ->willReturn($problem);

        $response = $this->controller->deleteProblem(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}
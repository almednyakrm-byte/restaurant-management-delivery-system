<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\OrdersController;
use App\Repository\OrdersRepository;
use App\Entity\Order;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class Testالطلبات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;
    private $mockPDO;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(OrdersRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->mockPDO = $this->createMock(\PDO::class);

        $this->controller = new OrdersController($this->repository, $this->entityManager);
    }

    public function testGetAllOrders(): void
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Order()]);

        $response = $this->controller->getAllOrders($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetOrderById(): void
    {
        $orderId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn(new Order());

        $response = $this->controller->getOrder($this->request, [$orderId]);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetOrderByIdNotFound(): void
    {
        $orderId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->getOrder($this->request, [$orderId]);
    }

    public function testCreateOrder(): void
    {
        $order = new Order();
        $this->repository->expects($this->once())
            ->method('save')
            ->with($order);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'John Doe', 'email' => 'john@example.com']);

        $response = $this->controller->createOrder($this->request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateOrder(): void
    {
        $orderId = 1;
        $order = new Order();
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn($order);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($order);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'John Doe', 'email' => 'john@example.com']);

        $response = $this->controller->updateOrder($this->request, [$orderId]);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateOrderNotFound(): void
    {
        $orderId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->updateOrder($this->request, [$orderId]);
    }

    public function testDeleteOrder(): void
    {
        $orderId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn(new Order());

        $this->repository->expects($this->once())
            ->method('remove')
            ->with(new Order());

        $response = $this->controller->deleteOrder($this->request, [$orderId]);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteOrderNotFound(): void
    {
        $orderId = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($orderId)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->deleteOrder($this->request, [$orderId]);
    }
}


Note: This code assumes that the `OrdersController` class has methods for each CRUD operation, and that the `OrdersRepository` class has methods for interacting with the database. The `EntityManagerInterface` is used to mock the database interactions. The `Request` object is used to mock the HTTP request. The `PDO` object is used to mock the database connection.
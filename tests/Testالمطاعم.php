<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Repository\RestaurantRepository;
use App\Entity\Restaurant;
use App\Controller\RestaurantController;
use PHPUnit\Framework\MockObject\MockObject;

class Testالمطاعم extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(RestaurantRepository::class);
        $this->controller = new RestaurantController($this->repository);
    }

    public function testGetRestaurants()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Restaurant()]);

        $response = $this->controller->getRestaurants();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetRestaurant()
    {
        $restaurant = new Restaurant();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($restaurant);

        $response = $this->controller->getRestaurant(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetRestaurantNotFound()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->getRestaurant(1);
    }

    public function testCreateRestaurant()
    {
        $data = ['name' => 'Restaurant 1', 'address' => 'Address 1'];
        $this->repository->expects($this->once())
            ->method('create')
            ->with(new Restaurant($data))
            ->willReturn(new Restaurant($data));

        $response = $this->controller->createRestaurant($data);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateRestaurant()
    {
        $data = ['name' => 'Restaurant 1', 'address' => 'Address 1'];
        $restaurant = new Restaurant($data);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($restaurant);

        $this->repository->expects($this->once())
            ->method('update')
            ->with($restaurant, $data)
            ->willReturn($restaurant);

        $response = $this->controller->updateRestaurant(1, $data);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateRestaurantNotFound()
    {
        $data = ['name' => 'Restaurant 1', 'address' => 'Address 1'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->updateRestaurant(1, $data);
    }

    public function testDeleteRestaurant()
    {
        $restaurant = new Restaurant();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($restaurant);

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($restaurant);

        $response = $this->controller->deleteRestaurant(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteRestaurantNotFound()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->controller->deleteRestaurant(1);
    }
}


Note: This code assumes that the `RestaurantController` and `RestaurantRepository` classes are already defined and that the `Restaurant` entity has a constructor that takes an array of data. You may need to modify the code to fit your specific use case.
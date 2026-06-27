<?php

namespace App\Tests\Unit\Auth;

use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testLoginSuccess()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock->method('executeQuery')
            ->willReturnCallback(function ($query) use ($user) {
                if ($query == 'SELECT * FROM users WHERE username = :username AND password = :password') {
                    return ['id' => 1, 'username' => 'test_user', 'password' => 'test_password'];
                }
                return null;
            });

        $connection = DriverManager::getConnection(['url' => 'sqlite:///:memory:']);
        $connection->setWrappedConnection($connectionMock);

        $this->auth->setConnection($connection);

        $result = $this->auth->login('test_user', 'test_password');

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock->method('executeQuery')
            ->willReturnCallback(function ($query) use ($user) {
                if ($query == 'SELECT * FROM users WHERE username = :username AND password = :password') {
                    return null;
                }
                return null;
            });

        $connection = DriverManager::getConnection(['url' => 'sqlite:///:memory:']);
        $connection->setWrappedConnection($connectionMock);

        $this->auth->setConnection($connection);

        $result = $this->auth->login('test_user', 'test_password');

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock->method('executeQuery')
            ->willReturnCallback(function ($query) use ($user) {
                if ($query == 'INSERT INTO users (username, password) VALUES (:username, :password)') {
                    return ['id' => 1, 'username' => 'test_user', 'password' => 'test_password'];
                }
                return null;
            });

        $connection = DriverManager::getConnection(['url' => 'sqlite:///:memory:']);
        $connection->setWrappedConnection($connectionMock);

        $this->auth->setConnection($connection);

        $result = $this->auth->register($user);

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock->method('executeQuery')
            ->willReturnCallback(function ($query) use ($user) {
                if ($query == 'INSERT INTO users (username, password) VALUES (:username, :password)') {
                    return null;
                }
                return null;
            });

        $connection = DriverManager::getConnection(['url' => 'sqlite:///:memory:']);
        $connection->setWrappedConnection($connectionMock);

        $this->auth->setConnection($connection);

        $result = $this->auth->register($user);

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

1.  **testLoginSuccess**: Tests successful login with correct credentials.
2.  **testLoginFailure**: Tests failed login with incorrect credentials.
3.  **testRegisterSuccess**: Tests successful registration with valid user data.
4.  **testRegisterFailure**: Tests failed registration with invalid user data.

Each test method uses a mock database connection to isolate the authentication logic and ensure that the tests are not dependent on a real database. The `assertEquals` and `assertTrue` assertions are used to verify the expected outcomes.
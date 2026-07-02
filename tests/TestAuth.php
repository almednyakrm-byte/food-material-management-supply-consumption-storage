<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $auth;
    private $user;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->user = new User();
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $db = $this->createMock('App\Database');
        $db->method('getUser')
            ->willReturn($this->user);

        // Set up user credentials
        $username = 'testuser';
        $password = 'testpassword';

        // Set up mock database connection
        $this->auth->setDb($db);

        // Login user
        $result = $this->auth->login($username, $password);

        // Assert login success
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $db = $this->createMock('App\Database');
        $db->method('getUser')
            ->willReturn(null);

        // Set up mock database connection
        $this->auth->setDb($db);

        // Login user
        $result = $this->auth->login('testuser', 'testpassword');

        // Assert login failure
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $db = $this->createMock('App\Database');
        $db->method('getUser')
            ->willReturn(null);

        // Set up user credentials
        $username = 'testuser';
        $password = 'testpassword';

        // Set up mock database connection
        $this->auth->setDb($db);

        // Register user
        $result = $this->auth->register($username, $password);

        // Assert registration success
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $db = $this->createMock('App\Database');
        $db->method('getUser')
            ->willReturn($this->user);

        // Set up mock database connection
        $this->auth->setDb($db);

        // Register user
        $result = $this->auth->register('testuser', 'testpassword');

        // Assert registration failure
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can successfully log in with valid credentials.
- `testLoginFailure`: Tests that a user cannot log in with invalid credentials.
- `testRegisterSuccess`: Tests that a user can successfully register with valid credentials.
- `testRegisterFailure`: Tests that a user cannot register with an existing username.

Each test method uses a mock database connection to isolate the authentication logic and prevent actual database interactions. The `assertEquals` and `assertTrue` assertions are used to verify the expected outcomes of each test scenario.
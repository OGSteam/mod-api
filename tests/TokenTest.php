<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
require_once __DIR__ . '/../core/token.php';

final class TokenTest extends TestCase
{
    public function testAcceptsMatchingUnexpiredToken(): void
    {
        $token = (new ReflectionClass(token::class))->newInstanceWithoutConstructor();
        $value = str_repeat('a', 40) . '____' . (time() + 60);

        self::assertTrue($token->checkToken($value, $value));
    }

    public function testRejectsExpiredToken(): void
    {
        $token = (new ReflectionClass(token::class))->newInstanceWithoutConstructor();
        $value = str_repeat('a', 40) . '____' . (time() - 60);

        self::assertFalse($token->checkToken($value, $value));
    }
}

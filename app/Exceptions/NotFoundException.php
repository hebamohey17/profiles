<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class NotFoundException extends HttpException
{
    public function __construct(string $message = 'Resource not found', int $statusCode = 404)
    {
        parent::__construct($statusCode, $message);
    }
}

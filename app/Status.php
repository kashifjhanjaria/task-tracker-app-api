<?php

namespace App;

namespace Ap;

enum Status: int
{
    case SUCCESS = 200;
    case ERROR = 500;
    case NOT_FOUND = 404;

    public function message(): string
    {
        return match($this) {
            self::SUCCESS => 'Request successful',
            self::ERROR => 'Something went wrong',
            self::NOT_FOUND => 'Resource not found',
        };
    }
}

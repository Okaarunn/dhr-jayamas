<?php

namespace App\Exceptions;

use CodeIgniter\Exceptions\FrameworkException;

class PageForbiddenException extends FrameworkException
{
    protected $code = 403;
    protected $message = 'Forbidden';
}

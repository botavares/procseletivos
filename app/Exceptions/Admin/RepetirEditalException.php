<?php

declare(strict_types=1);

namespace App\Exceptions\Admin;

class RepetirEditalException extends DomainException
{
    protected int $statusCode = 400;
}

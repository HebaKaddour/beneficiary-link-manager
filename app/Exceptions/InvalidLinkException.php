<?php

namespace App\Exceptions;

use Exception;
use App\Enums\Link\LinkErrorReason;

class InvalidLinkException extends Exception
{
    public function __construct(LinkErrorReason $reason)
    {
        parent::__construct($reason->message());
    }

    public function render($request)
    {
        return response()->view('errors.link', [
            'message' => $this->getMessage(),
        ], 403);
    }
}

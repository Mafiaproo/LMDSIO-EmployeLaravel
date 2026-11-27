<?php

namespace App\Exceptions;

use Exception;

class UserException extends Exception
{
    protected $userMessage;

    public function __construct($usermessage, $message = "", int $code = 0)
    {
        $this->userMessage = $usermessage;
        parent::__construct($message, $code);
    }

    public function getUserMessage()
    {
        return $this->userMessage;
    }
}

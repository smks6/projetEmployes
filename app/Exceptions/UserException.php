<?php
namespace App\Exceptions;
use Exception;

class UserException extends Exception
{
    protected $userMessage;

    public function __construct($userMessage ,$message="", $code = 0)
    {
        $this->userMessage = $message;
        parent::__construct($message, $code);
    }
    public function getUserMessage(){
        return $this->userMessage;
    }
}

<?php

namespace App\DTO;

class ServiceResult
{
    public bool $success;
    public string $message;
    public $data;

    public function __construct(bool $success, string $message, $data = null)
    {
        $this->success = $success;
        $this->message = $message;
        $this->data = $data;
    }
}
<?php

namespace app;

class Settings
{
    public string $host = 'http://localhost:9000';

    public function __construct()
    {
        $this->db = $this->host = getenv("HOST_URL") ? getenv("HOST_URL") : 'http://localhost:9000';
    }
}
<?php

namespace App\Components;

use GuzzleHttp\Client;

class ApiHttpValuta
{
    
    public $clients;

    public function __construct()
    {
        $this->clients = new Client([
            'base_uri'=>'https://www.cbr-xml-daily.ru/daily_json.js',
            'timeout'=>2.0,
            'verify'=>false,
        ]);
    }
}

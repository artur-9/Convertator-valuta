<?php

namespace App\Console\Commands\Commands;

use App\Components\ApiHttpValuta;
use App\Models\Valuta;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:Api')]
#[Description('Get of some Api')]
class ApiHttpValutaCommand extends Command
{
  
    public function handle()
    {
        $import = new ApiHttpValuta();

        $response = $import->clients->get('https://www.cbr-xml-daily.ru/daily_json.js');

        $data = json_decode($response->getBody()->getContents());

        foreach($data->Valute as $elem){
            $value_valuta = str_replace(',', '.', $elem->Value);
            Valuta::updateOrCreate(
                [
                'name'=>$elem->Name,
                'value'=>$value_valuta,
            ],
            [
                'name'=>$elem->Name,
                'value'=>$value_valuta,
            ]);
        }
    }
}

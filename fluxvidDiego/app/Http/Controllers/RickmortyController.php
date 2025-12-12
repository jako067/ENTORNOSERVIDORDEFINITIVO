<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;

class RickmortyController extends Controller
{
    public function rickmorty(): View
    {
        $response = Http::get('https://rickandmortyapi.com/api/character');
        $characters =collect($response->json('results'))
        ->map(fn($item)=>(object)$item);

        //la parte de arriba funciona

        do{

            $next=collect($response->json('info'));
            //esta parte no está terminada :3

        }while(!$next==null);



        return view('rickmorty.getCharacters',compact('characters'));
    }
}

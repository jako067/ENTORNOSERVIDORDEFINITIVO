
    @extends('layout.layout')

    @section('title','characters')
    @section('body')

    <h1>Disfruta de estas películas: </h1>
    <div style="display:flex; width: 1500px; flex-wrap:wrap">

        @forelse ($characters as $character )

        <div style="display: flex" >

            {{$character->name}}

            <img src="{{$character->image}}" alt="{{$character->name}}">

        </div>


    @empty
    No hay personajes;

    @endforelse
    </div>
    @endsection


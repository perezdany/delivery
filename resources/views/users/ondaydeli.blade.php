@extends("layouts.main_user")

    @section("content")
        @php
            $day = Date('Y-m-d');
        @endphp
        @livewire('mlivraisons', ['onday' => $day]);
    @endsection
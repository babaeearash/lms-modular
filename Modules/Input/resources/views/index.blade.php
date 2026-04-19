@extends('input::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('input.name') !!}</p>
@endsection

@extends('layouts.app')
@section('app.content')
    <x-banner/>
    <x-shop::categories-on-index/>
    <x-about/>
    <x-news::last-news-component/>
@endsection

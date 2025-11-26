
@extends('front.layout.app')
@section('title', 'About Us')
@section('content')

    <h1>{{ $heading }}</h1>

    @if($day == 'Sun')
        {{ 'This is Sunday' }}
    @elseif($day =='Mon')
        {{ 'This is monday' }}
    @elseif($day =='Tue')
        {{ 'This is Tuesday' }}
    @elseif($day =='Wed')
        {{ 'This is Wednesday' }}
    @elseif($day =='Thu')
        {{ 'This is Thuresday' }}
    @else
        {{ 'This is holiday' }}
    @endif

@endsection

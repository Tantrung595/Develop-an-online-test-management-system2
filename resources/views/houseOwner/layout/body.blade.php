@extends('houseOwner/index')
@section('header')
    @include('houseOwner/display/Char')
@stop

@section('body')
    @include('houseOwner/display/ListRoom')
@stop
 @section('Account')
    @include('houseOwner/display/Account')
@stop  
 @section('Message')
    @include('houseOwner/display/Message')
@stop  
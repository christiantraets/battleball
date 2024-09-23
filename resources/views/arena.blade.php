@extends('layout.app')

@section('title','Recent Matches')

@section('content')
    <livewire:arena-matches :id="$id" />
@endsection

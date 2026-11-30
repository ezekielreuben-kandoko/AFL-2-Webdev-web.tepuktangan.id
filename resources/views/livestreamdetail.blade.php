@extends('layouts.app')

@section('title', $client->client_name)

@section('body-class', 'page-dark')

@section('content')
    @include('components.client-detail', ['client' => $client, 'listingRoute' => 'livestreaming'])
@endsection

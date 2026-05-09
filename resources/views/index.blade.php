@extends('layouts.main')
@section('content')
<div class="container mt-5 text-center">
    <h1 class="display-4">Welcome to the app</h1>
    <p class="lead">This is your home page. From here, you can navigate to the various sections.</p>

    <hr class="my-4">

    <p>Use the top menu to access the available features.</p>

    <a href="{{ route('read_products') }}" class="btn btn-outline-primary btn-lg mt-3">
        Go to the Products CRUD
    </a>
</div>
@endsection

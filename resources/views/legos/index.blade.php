@extends('layouts.app')

@section('content')
    <h1>Legos</h1>
    <p>Welcome to the Lego index page! Here you can find a list of all available Lego sets.</p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Exclusive</th>
                <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($legos as $lego)
                <tr>
                    <td>{{ $lego->name }}</td>
                    <td>{{ $lego->description }}</td>
                    <td>${{$lego->price, 2 }}</td>
                    <td>{{ $lego->stock }}</td>
                    <td>{{ $lego->exclusive ? 'Yes' : 'No' }}</td>
                    <td><a>View</a></td>
                    <td><a>Edit</a></td>
                    <td><a>Delete</a></td>
                </tr>
            @endforeach
        </tbody>
@endsection
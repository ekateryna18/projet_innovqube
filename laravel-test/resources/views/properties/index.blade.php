@extends('layouts.app')

@section('title', 'Properties')

@section('content')
<h2 class="text-2xl font-bold mb-4">Properties</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach ($properties as $property)
        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-xl font-semibold">{{ $property->name }}</h3>
            <p class="text-gray-700">{{ $property->description }}</p>
            <p class="text-gray-900 font-bold mt-2">${{ $property->price_per_night }} / night</p>
            <div class="mt-4 flex gap-2">
                <a href="#" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Edit</a>
                <a href="#" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</a>
            </div>
        </div>
    @endforeach
</div>
@endsection

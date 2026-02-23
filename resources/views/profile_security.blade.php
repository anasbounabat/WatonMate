@extends('layouts.app')

@section('content')
<div class="h-screen w-screen flex flex-col">
    <!-- Header -->
    <div class="bg-indigo-600 text-white p-4 text-center font-bold text-lg">
        Profile & Security
    </div>

    <!-- Profile Form -->
    <div class="flex-1 overflow-y-auto p-4">
        <h2 class="text-lg font-semibold mb-4">Edit Profile</h2>
        <form action="/profile" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" id="phone" name="phone" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg">Save Changes</button>
        </form>
    </div>

    <!-- Favorite Addresses -->
    <div class="p-4 bg-gray-100">
        <h2 class="text-lg font-semibold mb-2">Favorite Addresses</h2>
        <ul class="divide-y divide-gray-200">
            <li class="p-4 flex justify-between items-center">
                <span>Home</span>
                <button class="text-red-600">Delete</button>
            </li>
            <li class="p-4 flex justify-between items-center">
                <span>Work</span>
                <button class="text-red-600">Delete</button>
            </li>
        </ul>
        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg mt-4">Add Address</button>
    </div>

    <!-- Ghost Mode -->
    <div class="p-4">
        <h2 class="text-lg font-semibold mb-2">Ghost Mode</h2>
        <label class="flex items-center space-x-4">
            <span>Enable Ghost Mode</span>
            <input type="checkbox" class="form-checkbox h-6 w-6 text-indigo-600">
        </label>
    </div>
</div>
@endsection
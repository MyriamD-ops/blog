@extends('layouts.app')

@section('content')

<table class="min-w-full border-collapse border border-gray-300 shadow-lg rounded-lg">
    <thead class="bg-blue-600 text-white">
        <tr>
            <th class="px-4 py-2 text-left">Nom</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr id="user-row-{{ $user->id }}" class="hover:bg-blue-50">
            <td class="border px-4 py-2">{{ $user->id }}</td>
            <td class="border px-4 py-2">{{ $user->name }}</td>
            <td class="border px-4 py-2">{{ $user->role }}</td>
            <td class="border px-4 py-2">{{ $user->email }}</td>
            <td class="border px-4 py-2">
                <a href="{{ route('users.show', $user) }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium">
                   Voir posts & commentaires
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@extends('layouts.app')

@section('title', $student['nama'])

@section('content')
    <div class="max-w-md mx-auto mt-10 p-8 border border-gray-300 rounded-lg shadow-md bg-white">
        <div class="flex flex-col items-center space-y-4">

            <img src="{{ asset($student['foto']) }}" alt="Foto {{ $student['nama'] }}" 
                class="w-32 h-32 rounded-full border-2 border-gray-200 shadow">

            <p class="text-gray-600 text-sm">{{ '@' . $student['username'] }}</p>

            <h2 class="text-2xl font-bold text-gray-800">{{ $student['nama'] }}</h2>

            <p class="text-gray-700 text-base">{{ $student['kelas'] }} | {{ $student['hobi'] }}</p>

            <p class="text-center text-gray-700 text-sm px-4 leading-relaxed">
                {{ $student['deskripsi'] }}
            </p>

            <div class="flex space-x-4 mt-4">
                <x-button>Edit Profile</x-button>
                <x-button type="button" class="bg-red-600 border-red-700 hover:bg-red-700 hover:border-red-800">
                    Delete Account
                </x-button>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="p-8">
        <h1 class="text-2xl font-bold mb-6">Daftar Siswa</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($students as $student)
                <a href="{{ url('/students/' . $student['id']) }}" 
                   class="block rounded-xl p-6 bg-white border border-gray-200 shadow-md transition hover:shadow-lg focus:outline-none focus:ring-0">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $student['foto'] }}" alt="Avatar" class="w-16 h-16 rounded-full">
                        <div>
                            <p class="text-black-600 font-bold">{{ $student['nama'] }}</p>
                            <p class="text-gray-700 font-semibold">{{ '@' . $student['username'] }}</p>
                            <p class="text-gray-600">{{ $student['deskripsi'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection

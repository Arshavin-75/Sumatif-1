<div class="flex items-start gap-4 p-4 bg-white rounded-xl shadow border hover:shadow-lg transition">
    <img src="{{ asset($photo) }}" alt="{{ $name }}" class="w-14 h-14 rounded-full object-cover">
    <div>
        <h2 class="text-lg font-bold">{{ $nama }}</h2>
        <p class="text-sm text-gray-500">{{ '@' . $username }}</p>
        <p class="text-sm mt-1 text-gray-700">{{ $deskripsi }}</p>
    </div>
</div>

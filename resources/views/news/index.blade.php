<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naujienos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 text-gray-800">
    <div class="max-w-4xl mx-auto">
        
    @if(session('success'))
    <div id="status-message" class="relative mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm rounded flex justify-between items-center transition-opacity duration-500">
        <div class="flex items-center">
            <span class="mr-2 text-lg">✅</span>
            <p class="font-medium text-sm md:text-base">{{ session('success') }}</p>
        </div>
        
        <button onclick="closeMessage()" class="text-green-700 hover:bg-green-200 rounded-full p-1 transition-colors outline-none focus:ring-2 focus:ring-green-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <script>
        const messageElement = document.getElementById('status-message');

        function closeMessage() {
            if (messageElement) {
                messageElement.style.opacity = '0';
                setTimeout(() => messageElement.remove(), 500);
            }
        }

        setTimeout(closeMessage, 2000);
    </script>
@endif

        <div class="flex items-center space-x-3">
            <a href="{{ route('news.trashed') }}" class="bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg font-semibold hover:bg-gray-300 transition text-sm">
                🗑️ Šiukšliadėžė
            </a>
            
            <a href="{{ route('news.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 shadow-md transition text-sm">
                + Pridėti naujieną
            </a>
        </div>

        <div class="space-y-6">
            @forelse ($news as $item)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 transition hover:shadow-md">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $item->title }}</h2>
                    
                    <p class="text-gray-600 mt-3 leading-relaxed italic">
                        {{ Str::limit($item->content, 150) }}
                    </p>
                    
                    <div class="mt-6 pt-4 border-t border-gray-50 flex flex-wrap justify-between items-center gap-4 text-sm">
                        <span class="text-gray-400 font-medium">
                            🗓️ Sukūrimo data: {{ $item->created_at->format('Y-m-d H:i') }}
                        </span>
                        
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('news.edit', $item) }}" class="text-indigo-600 font-semibold hover:text-indigo-800 transition">
                                Redaguoti
                            </a>
                            
                            <form action="{{ route('news.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Ar tikrai norite ištrinti šią naujieną?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 font-semibold hover:text-red-700 transition">
                                    Ištrinti
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white p-12 rounded-xl border-2 border-dashed border-gray-300 text-center">
                    <p class="text-gray-500 text-lg">Šiuo metu naujienų nėra. Sukurkite pirmąją!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $news->links() }}
        </div>
    </div>
</body>
</html>
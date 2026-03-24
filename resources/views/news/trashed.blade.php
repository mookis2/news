<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Ištrintos naujienos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 text-gray-800">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('news.index') }}" class="text-blue-600 hover:underline">← Atgal į aktyvias naujienas</a>
        </div>

        <h1 class="text-3xl font-bold mb-8 text-gray-700">🗑️ Ištrintų naujienų archyvas</h1>

        <div class="space-y-4">
            @forelse ($news as $item)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center opacity-80">
                    <div>
                        <h2 class="text-xl font-bold text-gray-500 line-through">{{ $item->title }}</h2>
                        <p class="text-xs text-gray-400 mt-1 uppercase font-semibold italic">
                            Ištrinta: {{ $item->deleted_at->format('Y-m-d H:i') }}
                        </p>
                    </div>

                    <form action="{{ route('news.restore', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-green-700 shadow-md transition active:scale-95">
                            🔄 Atstatyti
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white p-10 rounded-xl text-center border-2 border-dashed border-gray-300">
                    <p class="text-gray-500">Šiuo metu šiukšliadėžė tuščia.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
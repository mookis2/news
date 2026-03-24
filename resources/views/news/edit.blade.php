<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redaguoti naujieną</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 text-gray-800">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('news.index') }}" class="text-blue-600 hover:text-blue-800 font-medium transition flex items-center gap-2 text-sm">
                ← Atšaukti ir grįžti
            </a>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-2 tracking-tight">✏️ Redaguoti naujieną</h1>
            <p class="text-gray-400 text-sm mb-6">Redaguojamas įrašas: <span class="italic">"{{ $news->title }}"</span></p>

            <form action="{{ route('news.update', $news) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-1 uppercase tracking-wider">Pavadinimas</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $news->title) }}" 
                           class="w-full px-4 py-3 rounded-lg border @error('title') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-lg">
                    @error('title') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-bold text-gray-700 mb-1 uppercase tracking-wider">Turinys</label>
                    <textarea name="content" id="content" rows="8" 
                              class="w-full px-4 py-3 rounded-lg border @error('content') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition leading-relaxed">{{ old('content', $news->content) }}</textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-3.5 rounded-lg font-bold hover:bg-indigo-700 shadow-lg transition-all active:scale-[0.98] uppercase tracking-widest text-sm">
                        Atnaujinti duomenis
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsRequest;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::latest()->paginate(10);

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json($news);
        }

        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(StoreNewsRequest $request)
    {
        $news = News::create($request->validated());

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Naujiena sukurta sėkmingai!',
                'data' => $news
            ], 201);
        }

        return redirect()->route('news.index')->with('success', 'Naujiena sukurta sėkmingai!');
    }

    public function show(Request $request, News $news)
    {
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json($news);
        }

        return view('news.show', compact('news'));
    }

    public function edit(News $news)
    {
        return view('news.edit', compact('news'));
    }

    public function update(StoreNewsRequest $request, News $news)
    {
        $news->update($request->validated());

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Naujiena atnaujinta sėkmingai!',
                'data' => $news
            ]);
        }

        return redirect()->route('news.index')->with('success', 'Naujiena atnaujinta sėkmingai!');
    }

    public function destroy(Request $request, News $news)
    {
        $news->delete();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json(['message' => 'Naujiena ištrinta sėkmingai!']);
        }

        return redirect()->route('news.index')->with('success', 'Naujiena ištrinta sėkmingai!');
    }

    public function trashed()
    {
        $news = News::onlyTrashed()->latest()->get();
        return view('news.trashed', compact('news'));
    }

    public function restore($id)
    {
        $news = News::onlyTrashed()->findOrFail($id);
        $news->restore();
    
        return redirect()->route('news.index')
            ->with('success', 'Naujiena sėkmingai sugrąžinta į sąrašą!');
    }
}
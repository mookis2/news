<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

abstract class Controller
{
    //
}
// class NewsController extends Controller
// {
//     // Čia bus tavo metodai: index, create, store, show, edit, update, destroy
//     public function index()
//     {
//         $news = News::latest()->paginate(10); // Pasiimame naujausias naujienas, 10 per puslapį
//         return view('news.index', compact('news'));
//     }

//     public function create()
//     {
//         return view('news.create');
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'title' => 'required|max:255',
//             'content' => 'required',
//         ]);

//         News::create($request->only('title', 'content'));

//         return redirect()->route('news.index')->with('success', 'Naujiena sukurta sėkmingai!');
//     }

//     public function show(News $news)
//     {
//         return view('news.show', compact('news'));
//     }

//     public function edit(News $news)
//     {
//         return view('news.edit', compact('news'));
//     }

//     public function update(Request $request, News $news)
//     {
//         $request->validate([
//             'title' => 'required|max:255',
//             'content' => 'required',
//         ]);

//         $news->update($request->only('title', 'content'));

//         return redirect()->route('news.index')->with('success', 'Naujiena atnaujinta sėkmingai!');
//     }

//     public function destroy(News $news)
//     {
//         $news->delete();
//         return redirect()->route('news.index')->with('success', 'Naujiena ištrinta sėkmingai!');
//     }


// }

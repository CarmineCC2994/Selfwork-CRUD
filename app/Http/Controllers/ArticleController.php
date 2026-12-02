<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(ArticleRequest $request)
    {
        $validated = $request->validated();

        $imgPath = null;
        if ($request->hasFile('img')) {
            $imgPath = $request->file('img')->store('articles', 'public');
        }

        Article::create([
            'title'   => $validated['title'],
            'author'  => $validated['author'],
            'content' => $validated['content'],
            'img'     => $imgPath,
        ]);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Ricambio 3D aggiunto con successo!');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article)
    {
        $validated = $request->validated();

        if ($request->hasFile('img')) {
            if ($article->img) {
                Storage::disk('public')->delete($article->img);
            }
            $validated['img'] = $request->file('img')->store('articles', 'public');
        }

        $article->update($validated);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Ricambio 3D aggiornato con successo!');
    }

    public function destroy(Article $article)
    {
        if ($article->img) {
            Storage::disk('public')->delete($article->img);
        }

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Ricambio 3D eliminato con successo!');
    }
}
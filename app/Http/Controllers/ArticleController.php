<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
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
            'user_id' => Auth::id(),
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
        if ($article->user_id == Auth::user()->id) {
            return view('articles.edit', compact('article'));
        } else {
            return redirect()->route('homepage')->with('errorMessage', 'Non puoi vedere questa pagina');
        }
    }

    public function update(ArticleRequest $request, Article $article)
    {
        if ($article->user_id == Auth::user()->id) {
            $validated = $request->validated();

            $article->update([
                'title'   => $validated['title'],
                'author'  => $validated['author'],
                'content' => $validated['content'],
            ]);

            if ($request->hasFile('img')) {
                if ($article->img) {
                    Storage::disk('public')->delete($article->img);
                }

                $article->update([
                    'img' => $request->file('img')->store('articles', 'public'),
                ]);
            }

            return redirect()->route('homepage')->with('successMessage', 'Hai correttamente modificato il ricambio');
        } else {
            return redirect()->route('homepage')->with('errorMessage', 'Non puoi vedere questa pagina');
        }
    }

    public function destroy(Article $article)
    {
        if ($article->user_id == Auth::user()->id) {
            if ($article->img) {
                Storage::disk('public')->delete($article->img);
            }

            $article->delete();

            return redirect()->route('homepage')->with('successMessage', 'Hai correttamente eliminato il ricambio');
        } else {
            return redirect()->route('homepage')->with('errorMessage', 'Non puoi vedere questa pagina');
        }
    }
}
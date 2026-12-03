<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Article;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public $users = [
        ['name' => 'Valerio', 'surname' => 'Scanu', 'role' => 'Specialista Hotend & Ugelli'],
        ['name' => 'Carlo', 'surname' => 'Magno', 'role' => 'Tecnico Estrusori & Cinematica'],
        ['name' => 'Walter', 'surname' => 'White', 'role' => 'Responsabile Controllo Qualità Ricambi'],
    ];

    public function homepage()
    {
        $latestArticles = Article::latest()->take(3)->get();

        return view('homepage', compact('latestArticles'));
    }

    public function aboutUs()
    {
        return view('about-us', ['users' => $this->users]);
    }

    public function aboutUsDetail(string $name)
    {
        foreach ($this->users as $user) {
            if ($name == $user['name']) {
                return view('about-us-detail', ['user' => $user]);
            }
        }

        abort(404);
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function submitContact(Request $request)
    {
        $userData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        try {
            Mail::to($userData['email'])->send(new ContactMail($userData));
        } catch (Exception $e) {
            return redirect()
                ->route('homepage')
                ->with('emailError', "C'è stato un problema con l'invio dell'email. Per favore, riprova più tardi.");
        }

        return redirect()
            ->route('homepage')
            ->with('emailSent', 'Grazie, il tuo messaggio è stato inviato!');
    }

    public function userPanel()
    {
        return view('user.panel', ['user' => Auth::user()]);
    }

    public function profile()
{
    return view('user.profile');
}
}


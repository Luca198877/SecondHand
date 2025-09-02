<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;



class UserController extends Controller
{
// Metodo per la registrazione dell'utente
    public function registaForm (Request $request)
    {
        // Validazione dei dati ricevuti in ingresso
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'profile_image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Salva l'immagine se presente
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('images', 'public');
        }

        // crea un nuovo utente
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']), // Assicurati di criptare la password
            'profile_image' => $validatedData['profile_image']->store('images', 'public'), // Salva l'immagine nel filesystem
        ]);

        // Invia un'email di benvenuto all'utente  
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
            Log::info('Email inviata con successo a: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Errore durante l\'invio dell\'email: ' . $e->getMessage());
        }      

        // Effettua il login dell'utente dopo la registrazione
        Auth::login($user); // Effettua il login dell'utente dopo la registrazione

        // Restituisci una risposta JSON
    return response()->json([
        'message' => 'Registrazione completata con successo!',
        'user' => $user,
    ], 201); // Codice HTTP 201 indica che una risorsa è stata creata   
    }


    // Api per la registrazione
    public function store(Request $request)
    {
        // Valida i dati ricevuti
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Salva l'immagine se presente
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('images', 'public');
        }

        // Crea un nuovo utente
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'profile_image' => $imagePath,
        ]);

        // Restituisci una risposta JSON
        return response()->json([
            'message' => 'Utente registrato con successo!',
            'user' => $user,
        ], 201); // Codice HTTP 201 indica che una risorsa è stata creata
    }

    //Metodo per il login 
    public function login(Request $request)
    {
        $credentials= $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Trova l'utente tramite l'email
    $user = User::where('email', $credentials['email'])->first();

    // Verifica se l'utente esiste e la password è corretta
    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json(['message' => 'Credenziali non valide'], 401);
    }

    // Genera un token per l'utente (se stai usando Sanctum o Passport e questa è la parte del metodo dedicata al token e alla sessione e la parte di codice utile per l'api del login)
    $token = $user->createToken('auth_token')->plainTextToken;

    // Restituisci una risposta con il token
    return response()->json([
        'message' => 'Login effettuato con successo',
        'token' => $token,
        'user' => $user,
    ]);
}

    // Metodo per l'Api per la visualizzazione di un singolo utente
    public function show($id)
    {
        // Trova l'utente tramite l'id
        $user = User::find($id);

        // Verifica se l'utente esiste
        if (!$user) {
            return response()->json(['message' => 'Utente non trovato'], 404);
        }

        // Aggiungi il percorso completo per l'immagine
    $user->profile_image = $user->profile_image 
    ? url('storage/images/' . basename($user->profile_image)) // Aggiungi il percorso completo per l'immagine con basename altrimenti non prende l'immagine
    : null;


        // Restituisci una risposta JSON con i dati dell'utente
        return response()->json($user,200);
    }
}
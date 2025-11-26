<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyRequestController;
use App\Http\Controllers\ClientPropertyController;
use App\Http\Controllers\Admin\PurchasedPropertyController;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Redirection logique pour "Trouvez votre maison de rêve"
Route::get('/start', function () {
    if (Auth::check()) {
        $adminEmails = ['donaagbenu2000@gmail.com', 'herve0391@gmail.com'];
        if (in_array(strtolower(Auth::user()->email), $adminEmails)) {
            return redirect()->route('client.properties.index');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('register');
})->name('start');

// Authentification
require __DIR__.'/auth.php';

// Routes publiques pour les demandes de contact
Route::prefix('contact')->name('contact.')->group(function () {
    Route::get('/property/{property}', [ContactController::class, 'showContactForm'])->name('form');
    Route::post('/property/{property}', [ContactController::class, 'submitRequest'])->name('submit');
    Route::get('/success', [ContactController::class, 'showSuccess'])->name('success');
    Route::get('/whatsapp/{property}', [ContactController::class, 'showWhatsAppLink'])->name('whatsapp');
    Route::get('/email/{property}', [ContactController::class, 'showEmailForm'])->name('email');
});

// Routes protégées (authentifié + email vérifié)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard avec propriétés dynamiques
    Route::get('/dashboard', function () {
        $properties = Property::with(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }])->latest()->paginate(12);
        return view('dashboard', compact('properties'));
    })->name('dashboard');

    // Gestion du profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::post('/profile/contact', [ProfileController::class, 'updateContact'])->name('profile.contact');

    // Routes pour les propriétés client
    Route::prefix('client')->name('client.')->group(function () {
        Route::resource('properties', ClientPropertyController::class);
    });

    // CRUD des propriétés (authentifié + email vérifié) - seulement la consultation
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

    // Routes supplémentaires pour les images des propriétés
    Route::post('/properties/{property}/images', [PropertyController::class, 'storeImages'])->name('property.images.store');
    Route::put('/property-images/{image}', [PropertyController::class, 'updateImage'])->name('property.images.update');
    Route::delete('/property-images/{image}', [PropertyController::class, 'destroyImage'])->name('property.images.destroy');

    // Gestion des clients
    Route::resource('clients', ClientController::class);

    // Gestion des demandes de propriétés
    Route::resource('property-requests', PropertyRequestController::class);
    Route::patch('/property-requests/{propertyRequest}/status', [PropertyRequestController::class, 'updateStatus'])->name('property-requests.status');
});

// CORRECTION : Routes réservées aux administrateurs (séparées)
Route::middleware(['auth'])->group(function () {
    // Routes pour la création et gestion des propriétés
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
    
    // Gestion des contrats
    Route::resource('contracts', ContractController::class);
    Route::patch('/contracts/{contract}/sign', [ContractController::class, 'sign'])->name('contracts.sign');
    Route::patch('/contracts/{contract}/activate', [ContractController::class, 'activate'])->name('contracts.activate');
    Route::get('/contracts/{contract}/pdf', [ContractController::class, 'generatePDF'])->name('contracts.pdf');
    
    // Gestion des paiements
    Route::resource('payments', PaymentController::class);
    Route::patch('/payments/{payment}/validate', [PaymentController::class, 'validate'])->name('payments.validate');
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'generateReceipt'])->name('payments.receipt');

    // Routes admin pour les propriétés achetées
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/purchased-properties', [PurchasedPropertyController::class, 'index'])->name('purchased-properties.index');
        Route::patch('/properties/{property}/mark-purchased', [PurchasedPropertyController::class, 'markAsPurchased'])->name('properties.mark-purchased');
        Route::patch('/properties/{property}/mark-available', [PurchasedPropertyController::class, 'markAsAvailable'])->name('properties.mark-available');
        Route::get('/purchased-properties/export', [PurchasedPropertyController::class, 'export'])->name('purchased-properties.export');
    });
});

// Biens immobiliers affichés au public (comme un blog)
Route::prefix('biens')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/creer', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/{id}', [BlogController::class, 'show'])->name('blog.show');
});

// Routes de test (facultatives)
Route::get('/foo', '\App\Http\Controllers\TestController@foo');
Route::get('/bar', '\App\Http\Controllers\TestController@bar');

// Test route admin
Route::middleware(['auth'])->get('/test-admin', function() {
    $user = auth()->user();
    if ($user && $user->email === 'admin@agence.com') {
        return 'Admin access OK - ' . $user->email;
    }
    return 'Accès refusé - ' . ($user ? $user->email : 'Non connecté');
});

// Route pour afficher le formulaire (GET)
Route::get('/properties/{property}/rent', [PropertyController::class, 'showRentForm'])
     ->name('properties.rent.form')
     ->middleware('auth');

// Route pour traiter la demande (POST)
Route::post('/properties/{property}/rent', [PropertyController::class, 'processRent'])
     ->name('properties.rent')
     ->middleware('auth');

// Route pour afficher le formulaire d'achat
Route::get('/properties/{property}/buy', [PropertyController::class, 'showBuyForm'])
     ->name('properties.buy')
     ->middleware('auth');

// Route pour traiter l'achat
Route::post('/properties/{property}/buy', [PropertyController::class, 'processBuy'])
     ->name('properties.buy.process')
     ->middleware('auth');

// Routes admin pour les demandes
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/requests', [PropertyRequestController::class, 'index'])->name('admin.requests.index');
    Route::get('/requests/{request}', [PropertyRequestController::class, 'show'])->name('admin.requests.show');
    Route::post('/requests/{request}/status', [PropertyRequestController::class, 'updateStatus'])->name('admin.requests.update-status');
    Route::get('/requests/{request}/download', [PropertyRequestController::class, 'download'])->name('admin.requests.download');
});

// Routes pour les demandes d'achat et de location (clients)
Route::post('/properties/{property}/buy-request', [PropertyRequestController::class, 'storeBuy'])->name('properties.buy.request');
Route::post('/properties/{property}/rent-request', [PropertyRequestController::class, 'storeRent'])->name('properties.rent.request');
<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Property;
use Illuminate\Support\Facades\Schema;

echo "=== Vérification de la structure de la base de données ===\n";

// Vérifier les colonnes de la table properties
$columns = Schema::getColumnListing('properties');
echo "Colonnes de la table properties:\n";
foreach($columns as $column) {
    echo "  - $column\n";
}

echo "\n=== Vérification des propriétés ===\n";

$properties = Property::with('images')->get();

foreach($properties as $property) {
    echo "Propriété ID: {$property->id}\n";
    echo "  Titre: {$property->titre}\n";
    echo "  Location: " . ($property->location ?? 'NULL') . "\n";
    echo "  Rooms: " . ($property->rooms ?? 'NULL') . "\n";
    echo "  Surface: " . ($property->surface ?? 'NULL') . "\n";
    echo "  Images: {$property->images->count()}\n";
    if($property->images->count() > 0) {
        echo "  Première image: {$property->images->first()->image_path}\n";
        echo "  URL complète: " . asset('storage/' . $property->images->first()->image_path) . "\n";
    }
    echo "\n";
} 
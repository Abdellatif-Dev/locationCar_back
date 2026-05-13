<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable =['car_id', 'client_nom', 'client_telephone', 'date_debut', 'date_fin', 'prix_total', 'statut'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}

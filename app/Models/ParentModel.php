<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class ParentModel extends Authenticatable
{
    use HasApiTokens;

    // Ne jamais exposer le mot de passe dans une réponse JSON.
    protected $hidden = ['mot_de_passe', 'remember_token'];

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe';
    }

    protected $table = 'parent';

    protected $primaryKey = 'id_parent';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'mot_de_passe'
    ];

    public function eleves()
    {
        return $this->belongsToMany(
            Eleve::class,
            'parent_eleve',
            'id_parent',
            'id_eleve',
            'id_parent',
            'id_eleve'
        )->withPivot('lien_parente');
    }
}
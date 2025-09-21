<?php namespace App\Models;
use CodeIgniter\Model;

class PowerModel extends Model {
    protected $table = 'powers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['superhero_id','power_name','description'];

    public function getByHero(int $heroId) {
        return $this->where('superhero_id', $heroId)->findAll();
    }
}

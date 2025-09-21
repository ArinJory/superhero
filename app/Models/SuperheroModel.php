<?php namespace App\Models;
use CodeIgniter\Model;

class SuperheroModel extends Model {
    protected $table = 'superheroes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','alias','description'];

    public function searchByName(string $q, int $limit = 20) {
        return $this->builder()
                    ->select('id, name, alias, description')
                    ->groupStart()
                      ->like('name', $q)
                      ->orLike('alias', $q)
                    ->groupEnd()
                    ->limit($limit)
                    ->get()
                    ->getResultArray();
    }
}

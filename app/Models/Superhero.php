<?php namespace App\Controllers;
use App\Models\SuperheroModel;
use App\Models\PowerModel;
use CodeIgniter\Controller;

class Superhero extends Controller
{
    public function index()
    {
        
        echo view('templates/header');
        echo view('superheroes/search'); 
        echo view('templates/footer');
    }

    
    public function ajaxSearch()
    {
        $q = $this->request->getGet('q');
        if (!$q) return $this->response->setJSON([]);

        $model = new SuperheroModel();
        $results = $model->searchByName($q, 30);
        return $this->response->setJSON($results);
    }


    public function powers($id = null)
    {
        if (!$id) return $this->response->setStatusCode(400, 'Missing id');
        $pm = new PowerModel();
        $powers = $pm->getByHero((int)$id);
        return $this->response->setJSON($powers);
    }


    public function print($id = null)
    {
        if (!$id) return redirect()->back();
        $sm = new SuperheroModel();
        $pm = new PowerModel();

        $hero = $sm->find($id);
        $powers = $pm->getByHero((int)$id);

        if (!$hero) return redirect()->back();

        return view('superheroes/print', ['hero' => $hero, 'powers' => $powers]);
    }
}

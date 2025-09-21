<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HeroModel;

class Heroes extends BaseController
{
    protected $heroModel;

    public function __construct()
    {
        $this->heroModel = new HeroModel();
    }

    public function index()
    {
        
        $search = $this->request->getGet('search') ?? null;
        $publisher = $this->request->getGet('publisher') ?? null;

       
        $publishers = $this->heroModel->getPublishers();
        $heroes = $this->heroModel->searchHeroes($search, $publisher);

       
        return view('heroes/index', [
            'heroes'     => $heroes,
            'publishers' => $publishers,
            'search'     => $search,
            'publisher'  => $publisher
        ]);
    }
}

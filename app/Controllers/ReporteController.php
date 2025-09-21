<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Exception;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

class ReporteController extends BaseController{
  
  protected $db;
  public function __construct(){
    $this->db_=\Config\Database::connect();
  }
  public function getReport1(){
    $html = view('reportes/reporte1'); // Datos a convertir en PDF

    $html2PDF = new Html2Pdf(); // librería
    $html2PDF->writeHTML($html); // contenido
    // definir el tipo de archivo que deberá renderizar la vista
    $this->response->setHeader('Content-Type', 'application/pdf');
    $html2PDF->output(); // generación del PDF
  }

  public function getReport2(){
    $data = [
      "area"=> "Finanzas",
      "autor" =>"Angie Cubilla Mendoza",
      "productos" =>[
        ["id"=>1,"descripcion"=>"Monitor","precio"=>750],
        ["id"=>2,"descripcion"=>"Impresora","precio"=>500],
        ["id"=>3,"descripcion"=>"Webcam","precio"=>220]
      ]
    ];

    $html = view('reportes/reporte2', $data);

    try {
      // Creación de la instancia de Html2Pdf
      $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
      $html2PDF->writeHTML($html); // contenido HTML a PDF

      // Definir los encabezados para el PDF
      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-Finanzas.pdf'); // salida del PDF
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }
  public function getReport3(){
    $cn = \Config\Database::connect();
    $query ="
    SELECT
      SH.id,
      SH.superhero_name,
      SH.full_name,
      PB.publisher_name,
      AL.alignment
      FROM superhero SH
      LEFT JOIN publisher PB ON SH.publisher_id = PB.id
      LEFT JOIN alignment AL ON SH.alignment_id = AL.id
      ORDER BY 4
      LIMIT 150;  
    ";
    $rows= $cn->query("$query");

    $data = ["rows"=> $rows->getResultArray()];

    $html = view('reportes/reporte3', $data);

    try {
      // Creación de la instancia de Html2Pdf
      $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
      $html2PDF->writeHTML($html); // contenido HTML a PDF

      // Definir los encabezados para el PDF
      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-superhero.pdf'); // salida del PDF
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }

    public function getReport4()
{
    // Consultar las casas (publishers) disponibles para el desplegable
    $queryPublishers = "SELECT id, publisher_name FROM publisher ORDER BY publisher_name";
    $publishers = $this->db_->query($queryPublishers)->getResultArray();

    // Inicializar el array de superhéroes
    $heroes = [];

    // Si se recibe un publisher_id por POST (cuando el formulario se envía)
    if ($this->request->getMethod() == 'post') {
        $publisher_id = $this->request->getPost('publisher_id');

        // Realizar la consulta de superhéroes si se seleccionó una casa
        if (!empty($publisher_id)) {
            $queryHeroes = "
                SELECT
                    SH.id,
                    SH.superhero_name,
                    SH.full_name,
                    PB.publisher_name,
                    AL.alignment
                FROM superhero SH
                LEFT JOIN publisher PB ON SH.publisher_id = PB.id
                LEFT JOIN alignment AL ON SH.alignment_id = AL.id
                WHERE SH.publisher_id = ?
                ORDER BY SH.superhero_name;
            ";
            $heroes = $this->db_->query($queryHeroes, [$publisher_id])->getResultArray();
        }
    }

    // Pasar los datos a la vista
    $data = [
        'publishers' => $publishers,
        'heroes' => $heroes
    ];

    // Mostrar la vista reporte4.php
    return view('reportes/reporte4', $data);
 
}

public function getReport5()
{
    // Inicializar
    $heroes = [];
    $search = '';

    // Si se envió el formulario
    if ($this->request->getMethod() == 'post') {
        $search = $this->request->getPost('search');

        if (!empty($search)) {
            $query = "
                SELECT 
                    id,
                    superhero_name,
                    full_name,
                    powers
                FROM superhero
                WHERE superhero_name LIKE ?
                ORDER BY superhero_name
            ";
            $heroes = $this->db_->query($query, ['%' . $search . '%'])->getResultArray();
        }
    }

    // Pasar datos a la vista
    $data = [
        'heroes' => $heroes,
        'search' => $search
    ];

    return view('reportes/reporte5', $data);
}




}



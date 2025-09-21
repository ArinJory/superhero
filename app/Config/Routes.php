<?php

use App\Controllers\ReporteController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
//reportes
$routes->get('/reportes/r1','ReporteController::getReport1');
$routes->get('/reportes/r2','ReporteController::getReport2');
$routes->get('/reportes/r3','ReporteController::getReport3');
$routes->get('/reportes/r4','ReporteController::getReport4');
$routes->get('/reportes/r5','ReporteController::getReport5');

<?php
//$routes->get('/', 'Dht11Controller::index');
//$routes->get('listar', 'Dht11Controller::listar');

$routes->get('/', 'Home::index');
$routes->get('api', 'Dht11Controller::index');
$routes->get('registros-recientes', 'Dht11Controller::listarRecientes');
$routes->post('insertar', 'Dht11Controller::insertar');
$routes->get('ultimo-registro', 'Dht11Controller::ultimoRegistro');
$routes->get('listar', 'Dht11Controller::listar');
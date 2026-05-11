<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Dht11Model;

class Dht11Controller extends BaseController
{
    public function index()
    {
        return $this->response->setStatusCode(200)->setJSON([
            'status' => 'ok',
            'message' => 'Bienvenido a la API de DHT11'
        ]);

    }

    public function listar()
    {
        $model = new Dht11Model();
        $data = $model->findAll();
        return $this->response->setJSON($data);
    }

    public function insertar()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Método no permitido'
                ]);
        }

        $temperatura = $this->request->getPost('temperatura');
$humedad = $this->request->getPost('humedad');


// ESTADO TEMPERATURA
if ($temperatura < 18) {
    $estadoTemp = 'Baja';
} elseif ($temperatura <= 30) {
    $estadoTemp = 'Normal';
} else {
    $estadoTemp = 'Alta';
}


// ESTADO HUMEDAD
if ($humedad < 30) {
    $estadoHum = 'Baja';
} elseif ($humedad <= 70) {
    $estadoHum = 'Normal';
} else {
    $estadoHum = 'Alta';
}

// ESTADO INDICE
$indice = $this->request->getPost('indice');

if ($indice < 27) {
    $estadoIndice = 'Baja';
} elseif ($indice > 35) {
    $estadoIndice = 'Alta';
} else {
    $estadoIndice = 'Normal';
}

        $model = new Dht11Model();
        $data = [
    'temperatura' => $temperatura,
    'humedad' => $humedad,
    'indice' => $this->request->getPost('indice'),
    'fecha' => date('Y-m-d H:i:s'),

    'estado_indice' => $estadoIndice,
    'estado_temperatura' => $estadoTemp,
    'estado_humedad' => $estadoHum
];

        try {
            $model->insert($data);

            return $this->response->setStatusCode(201)
                ->setJSON([
                    'status' => 'ok',
                    'data' => $data
                ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)
                ->setJSON([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
        }
    }

    public function listarRecientes()
    {
        $model = new Dht11Model();
        $data = $model->orderBy('id', 'DESC')->limit(15)->findAll();
        $data = array_reverse($data);
        return $this->response->setJSON($data);
    }

    public function ultimoRegistro()
    {
        $model = new Dht11Model();
        $data = $model->orderBy('id', 'DESC')->first();
        return $this->response->setJSON($data);
    }
}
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
    // VALIDAR MÉTODO
    if ($this->request->getMethod() !== 'POST') {

        return $this->response
            ->setStatusCode(405)
            ->setJSON([
                'status' => 'error',
                'message' => 'Método no permitido'
            ]);
    }

    try {

        // =========================
        // RECIBIR JSON DEL ESP32
        // =========================
        $json = $this->request->getJSON(true);

        // VALIDAR QUE LLEGUEN DATOS
        if (!$json) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'No se recibieron datos JSON'
                ]);
        }

        // =========================
        // OBTENER DATOS
        // =========================
        $temperatura = $json['temperatura'] ?? null;
        $humedad     = $json['humedad'] ?? null;
        $indice      = $json['indice'] ?? null;

        // VALIDAR NULOS
        if ($temperatura === null || $humedad === null || $indice === null) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Faltan datos obligatorios'
                ]);
        }

        // =========================
        // ESTADO TEMPERATURA
        // =========================
        if ($temperatura < 18) {

            $estadoTemp = 'Baja';

        } elseif ($temperatura <= 30) {

            $estadoTemp = 'Normal';

        } else {

            $estadoTemp = 'Alta';
        }

        // =========================
        // ESTADO HUMEDAD
        // =========================
        if ($humedad < 30) {

            $estadoHum = 'Baja';

        } elseif ($humedad <= 70) {

            $estadoHum = 'Normal';

        } else {

            $estadoHum = 'Alta';
        }

        // =========================
        // ESTADO ÍNDICE
        // =========================
        if ($indice < 27) {

            $estadoIndice = 'Baja';

        } elseif ($indice > 35) {

            $estadoIndice = 'Alta';

        } else {

            $estadoIndice = 'Normal';
        }

        // =========================
        // GUARDAR EN BASE DE DATOS
        // =========================
        $model = new Dht11Model();

        $data = [

            'temperatura'        => $temperatura,
            'humedad'            => $humedad,
            'indice'             => $indice,

            'fecha'              => date('Y-m-d H:i:s'),

            'estado_temperatura' => $estadoTemp,
            'estado_humedad'     => $estadoHum,
            'estado_indice'      => $estadoIndice
        ];

        $model->insert($data);

        // =========================
        // RESPUESTA EXITOSA
        // =========================
        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status' => 'ok',
                'data'   => $data
            ]);

    } catch (\Exception $e) {

        return $this->response
            ->setStatusCode(500)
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
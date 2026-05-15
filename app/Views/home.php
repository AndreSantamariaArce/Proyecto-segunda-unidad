<main class="flex-shrink-0">
    <div class="container my-4">

        <!-- Título de página -->
        <h1 class="text-center mb-4 display-5 fw-bold" id="page-title">Monitoreo DHT11 en Tiempo Real</h1>

        <!-- Tarjetas Mejoradas -->
        <div class="row g-4 text-center mb-5">
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-lg border-0" id="cardTemp">
                    <div class="card-body p-4">
                        <i class="fas fa-thermometer-half fa-3x mb-3 text-danger" id="icon-temp"></i>
                        <h6 class="text-uppercase text-muted">Temperatura</h6>
                        <h2 class="display-4 fw-bold mb-1" id="temperatura">0</h2>
                        <h5 class="text-muted">°C</h5>
                        <p id="estadoTemp" class="badge fs-5 mt-3 px-4 py-2">Normal</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-lg border-0" id="cardHum">
                    <div class="card-body p-4">
                        <i class="fas fa-droplet fa-3x mb-3 text-info" id="icon-hum"></i>
                        <h6 class="text-uppercase text-muted">Humedad</h6>
                        <h2 class="display-4 fw-bold mb-1" id="humedad">0</h2>
                        <h5 class="text-muted">%</h5>
                        <p id="estadoHum" class="badge fs-5 mt-3 px-4 py-2">Normal</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-lg border-0" id="cardIndice">
                    <div class="card-body p-4">
                        <i class="fas fa-sun fa-3x mb-3" id="icon-hi"></i>
                        <h6 class="text-uppercase text-muted">Índice de Bochorno</h6>
                        <h2 class="display-4 fw-bold mb-1" id="indice">0</h2>
                        <h5 class="text-muted">°C</h5>
                        <p id="estadoIndice" class="badge fs-5 mt-3 px-4 py-2">Normal</p>
                    </div>
                </div>
            </div>
        </div>


<!-- Gráficas -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-transparent">
                            <h5 class="mb-0">Evolución en Tiempo Real</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="miGrafica" height="110"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-lg border-0 h-100">
                        <div class="card-header bg-transparent">
                            <h5 class="mb-0">Último Registro</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="graficaBarras"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla -->
            <h2 class="my-5 text-center fw-bold">Registros Recientes</h2>
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div id="tabla" class="table-responsive"></div>
                </div>
            </div>

        </div>
    </main>

    <!-- ====================== SCRIPT ====================== -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        // ==================== GRÁFICA LINEAL ====================
        const ctxLine = document.getElementById('miGrafica');
        let myChart = null;

        if (ctxLine) {
            myChart = new Chart(ctxLine, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [
                        { label: 'Temperatura', borderColor: '#ff6384', data: [], borderWidth: 3, tension: 0.3 },
                        { label: 'Humedad',     borderColor: '#36a2eb', data: [], borderWidth: 3, tension: 0.3 },
                        { label: 'Índice',      borderColor: '#ffce56', data: [], borderWidth: 3, tension: 0.3 }
                    ]
                },
                options: {
                    responsive: true,
                    animation: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        // ==================== FUNCIÓN PRINCIPAL ====================
        async function fetchData() {
            try {
                const response = await fetch('/registros-recientes');
                if (!response.ok) throw new Error('Error en servidor');

                const data = await response.json();
                if (!Array.isArray(data) || data.length === 0) return;

                const ultimo = data[data.length - 1];
                

                // === ACTUALIZAR VALORES EN LAS TARJETAS ===
                document.getElementById('temperatura').textContent = parseFloat(ultimo.temperatura).toFixed(1);
                document.getElementById('humedad').textContent     = parseFloat(ultimo.humedad).toFixed(1);
                document.getElementById('indice').textContent      = parseFloat(ultimo.indice).toFixed(1);

                // === ACTUALIZAR ESTADOS (esto era lo que no se veía) ===
                document.getElementById('estadoTemp').textContent   = ultimo.estado_temperatura || 'Normal';
                document.getElementById('estadoHum').textContent    = ultimo.estado_humedad || 'Normal';
                document.getElementById('estadoIndice').textContent = ultimo.estado_indice || 'Normal';

                // === CAMBIAR COLORES DE LAS TARJETAS ===
                updateCardColors(ultimo);

                // Actualizar gráfica lineal
                if (myChart) {
                    myChart.data.labels = data.map(item => item.fecha.split(' ')[1]);
                    myChart.data.datasets[0].data = data.map(item => parseFloat(item.temperatura) || 0);
                    myChart.data.datasets[1].data = data.map(item => parseFloat(item.humedad) || 0);
                    myChart.data.datasets[2].data = data.map(item => parseFloat(item.indice) || 0);
                    myChart.update();
                }

            } catch (error) {
                console.error('Error:', error);
            } finally {
                setTimeout(fetchData, 5000); // cada 5 segundos
            }
        }

        // ==================== CAMBIO DE COLORES ====================
        function updateCardColors(ultimo) {
            // Temperatura
            const cardTemp = document.getElementById('cardTemp');
            cardTemp.className = 'card h-100 shadow-lg border-0';
            if (ultimo.estado_temperatura === 'Alta') {
                cardTemp.style.backgroundColor = '#dc3545';
                cardTemp.style.color = 'white';
            } else if (ultimo.estado_temperatura === 'Baja') {
                cardTemp.style.backgroundColor = '#0dcaf0';
                cardTemp.style.color = 'black';
            } else {
                cardTemp.style.backgroundColor = '';
                cardTemp.style.color = '';
            }

            // Humedad
            const cardHum = document.getElementById('cardHum');
            cardHum.className = 'card h-100 shadow-lg border-0';
            if (ultimo.estado_humedad === 'Alta') {
                cardHum.style.backgroundColor = '#ffc107';
                cardHum.style.color = 'black';
            } else if (ultimo.estado_humedad === 'Normal') {
                cardHum.style.backgroundColor = '#198754';
                cardHum.style.color = 'white';
            } else {
                cardHum.style.backgroundColor = '';
                cardHum.style.color = '';
            }
        }

        

        

        // Iniciar la carga de datos
        fetchData();
    });
    
    </script>


<!-- ====================== GRÁFICA DE BARRAS ====================== -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        const ctxBar = document.getElementById('graficaBarras');
        if (!ctxBar) return;

        const barChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Temperatura', 'Humedad', 'Índice de Bochorno'],
                datasets: [{
                    label: 'Último Registro',
                    data: [],
                    backgroundColor: [],
                    borderColor: '#fff',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                animation: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { color: '#333', font: { size: 13 } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.1)' }
                    },
                    x: {
                        grid: { color: 'rgba(0,0,0,0.1)' }
                    }
                }
            }
        });

        async function updateBarChart() {
            try {
                const response = await fetch('/ultimo-registro');
                if (!response.ok) throw new Error('Error en servidor');

                const data = await response.json();

                // Actualizar valores
                barChart.data.datasets[0].data = [
                    parseFloat(data.temperatura) || 0,
                    parseFloat(data.humedad) || 0,
                    parseFloat(data.indice) || 0
                ];

                // Colores dinámicos según estados
                barChart.data.datasets[0].backgroundColor = [
                    // Temperatura
                    data.estado_temperatura === 'Alta' ? '#dc3545' :
                    data.estado_temperatura === 'Baja' ? '#0dcaf0' : '#198754',

                    // Humedad
                    data.estado_humedad === 'Alta' ? '#ffc107' :
                    data.estado_humedad === 'Baja' ? '#0dcaf0' : '#198754',

                    // Índice de Bochorno
                    '#6f42c1'
                ];

                barChart.update();

            } catch (error) {
                console.error('Error al actualizar gráfica de barras:', error);
            }
        }

        // Cargar y actualizar cada 5 segundos
        updateBarChart();
        setInterval(updateBarChart, 5000);
    });
    </script>

    <!-- ====================== TABLA PREMIUM ====================== -->
<style>

    /* CONTENEDOR */
    .tabla-container{
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        border-radius: 22px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.15);
        overflow: hidden;
    }

    /* TABLA */
    .gridjs-table{
        width: 100%;
        border-collapse: collapse !important;
        overflow: hidden;
        border-radius: 18px;
    }

    /* HEADER */
    .gridjs-th{
        background: linear-gradient(135deg,#212529,#343a40) !important;
        color: white !important;
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 18px !important;
        border: none !important;
    }

    /* FILAS */
    .gridjs-tr{
        transition: all .25s ease;
    }

    .gridjs-tr:hover{
        background: rgba(13,110,253,0.08) !important;
        transform: scale(1.002);
    }

    /* CELDAS */
    .gridjs-td{
        padding: 16px !important;
        vertical-align: middle;
        border-bottom: 1px solid rgba(0,0,0,0.06) !important;
        font-size: 0.95rem;
    }

    /* INPUT BUSCADOR */
    .gridjs-search-input{
        border-radius: 14px !important;
        border: none !important;
        padding: 12px 18px !important;
        background: rgba(255,255,255,0.9) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: .3s;
    }

    .gridjs-search-input:focus{
        outline: none !important;
        box-shadow: 0 0 0 4px rgba(13,110,253,0.25);
    }

    /* PAGINACIÓN */
    .gridjs-pagination button{
        border-radius: 12px !important;
        border: none !important;
        padding: 8px 14px !important;
        margin: 0 4px;
        background: #f1f3f5 !important;
        transition: .2s;
    }

    .gridjs-pagination button:hover{
        background: #0d6efd !important;
        color: white !important;
    }

    /* BADGES */
    .badge-estado{
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: .5px;
    }

    .estado-alta{
        background: #dc3545;
        color: white;
    }

    .estado-baja{
        background: #0dcaf0;
        color: black;
    }

    .estado-normal{
        background: #198754;
        color: white;
    }

</style>


<div class="tabla-container mt-5">
    <div id="tabla"></div>
</div>


<script>

document.addEventListener('DOMContentLoaded', () => {

    // ===== FUNCION BADGES =====
    function badgeEstado(valor, alta='Alta', baja='Baja', normal='Normal') {

        if(valor === 'Alta'){
            return gridjs.html(`
                <span class="badge-estado estado-alta">
                    ${alta}
                </span>
            `);
        }

        if(valor === 'Baja'){
            return gridjs.html(`
                <span class="badge-estado estado-baja">
                    ${baja}
                </span>
            `);
        }

        return gridjs.html(`
            <span class="badge-estado estado-normal">
                ${normal}
            </span>
        `);
    }


    // ===== GRID =====
    const tabla = new gridjs.Grid({

        columns: [

            {
                name: 'ID',
                width: '70px',
                sort: true
            },

            {
                name: '🌡 Temperatura',
                formatter: cell => gridjs.html(`
                    <strong>${parseFloat(cell).toFixed(1)} °C</strong>
                `)
            },

            {
                name: 'Humedad',
                formatter: cell => gridjs.html(`
                    <strong>${parseFloat(cell).toFixed(1)} %</strong>
                `)
            },

            {
                name: 'Índice',
                formatter: cell => gridjs.html(`
                    <strong>${parseFloat(cell).toFixed(1)} °C</strong>
                `)
            },

            {
                name: 'Estado Temp',
                formatter: cell => badgeEstado(cell)
            },

            {
                name: 'Estado Humedad',
                formatter: cell => badgeEstado(cell)
            },

            {
                name: 'Estado Índice',
                formatter: cell => badgeEstado(
                    cell,
                    'Peligroso',
                    'Frío',
                    'Normal'
                )
            },

            {
                name: 'Fecha',
                formatter: cell => gridjs.html(`
                    <small class="text-muted fw-semibold">
                        ${cell}
                    </small>
                `)
            }
        ],

        server: {

            url: '/listar',

            then: data => data.map(item => [

                item.id,
                item.temperatura,
                item.humedad,
                item.indice,
                item.estado_temperatura,
                item.estado_humedad,
                item.estado_indice,
                item.fecha

            ])
        },

        // ===== OPCIONES =====
        search: {
            enabled: true,
            placeholder: '🔍 Buscar registro...'
        },

        sort: true,

        pagination: {
            limit: 10,
            summary: true
        },

        className: {

            table: 'table align-middle text-center',

            thead: 'text-center',

            tbody: 'text-center',

            pagination: 'mt-4',

            search: 'mb-4'
        },

        language: {

            search: {
                placeholder: 'Buscar temperatura, humedad o fecha...'
            },

            pagination: {
                previous: '⬅',
                next: '➡',
                showing: 'Mostrando',
                results: () => 'registros'
            },

            loading: 'Cargando...',

            noRecordsFound: 'Sin registros',

            error: 'Error al cargar datos'
        }

    });

    tabla.render(document.getElementById('tabla'));



    // ===== RECARGA AUTOMÁTICA =====
    setInterval(() => {

        document.getElementById('tabla').innerHTML = '';

        tabla.render(document.getElementById('tabla'));

    }, 5000);

});

</script>

</body>

</html>
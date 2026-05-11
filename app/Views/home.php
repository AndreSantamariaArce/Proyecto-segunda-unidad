<div class="row text-center mb-4">
    <div class="col">
        <div class="card p-3">
            <h6>Temperatura</h6>
            <span class="badge bg-primary fs-5">
                <span id="temperatura">0</span> °C
            </span>
        </div>
    </div>

    <div class="col">
        <div class="card p-3">
            <h6>Humedad</h6>
            <span class="badge bg-secondary fs-5">
                <span id="humedad">0</span> %
            </span>
        </div>
    </div>

    <div class="col">
        <div class="card p-3">
            <h6>Índice de Bochorno</h6>
            <span class="badge bg-info fs-5">
                <span id="indice">0</span> °C
            </span>
        </div>
    </div>
</div>
<div class="card p-3">
    <canvas id="miGrafica"></canvas>
</div>

</div>

<div class="card p-3 mt-4">
    <canvas id="graficaBarras"></canvas>
</div>

<h2 class="my-4 text-center">Registros</h2>
<div class="table-responsive bg-white rounded border shadow-sm p-2">
    <div id="tabla"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const ctx = document.getElementById('miGrafica');
        if (!ctx) return;

        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                        label: 'Temperatura',
                        data: [],
                        borderWidth: 2
                    },
                    {
                        label: 'Humedad',
                        data: [],
                        borderWidth: 2
                    },
                    {
                        label: 'Índice',
                        data: [],
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                animation: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        async function fetchData() {
            try {
                const response = await fetch('/registros-recientes');

                if (!response.ok) throw new Error('Error en servidor');

                const data = await response.json();

                if (!Array.isArray(data) || data.length === 0) return;

                console.log('Datos recibidos:', data);

                // Transformar datos JSON usando map()
                myChart.data.labels = data.map(item => item.fecha.split(' ')[1]);
                myChart.data.datasets[0].data = data.map(item => parseFloat(item.temperatura) || 0);
                myChart.data.datasets[1].data = data.map(item => parseFloat(item.humedad) || 0);
                myChart.data.datasets[2].data = data.map(item => parseFloat(item.indice) || 0);
                // Actualizar gráfica
                myChart.update();

                // Obtener último registro (más reciente)
                const ultimo = data[data.length - 1];

                document.getElementById('temperatura').textContent = parseFloat(ultimo.temperatura).toFixed(2);

                document.getElementById('humedad').textContent = parseFloat(ultimo.humedad).toFixed(2);

                document.getElementById('indice').textContent = parseFloat(ultimo.indice).toFixed(2);

            } catch (error) {
                console.error('Error:', error);
            } finally {
                // polling: consulta al servidor cada 15 segundos
                setTimeout(fetchData, 15000);
            }
        }

        fetchData();
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', () => {

        const ctx = document.getElementById('graficaBarras');

        const graficaBarras = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Temperatura', 'Humedad', 'Índice'],
                datasets: [{
                    label: 'Último registro DHT11',
                    data: [],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(75, 192, 192, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                animation: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        async function fetchData() {
            try {
                const response = await fetch('/ultimo-registro');

                if (!response.ok) {
                    throw new Error('Error en el servidor');
                }

                const data = await response.json();

                graficaBarras.data.datasets[0].data = [
                    data.temperatura,
                    data.humedad,
                    data.indice
                ];

                graficaBarras.update();

            } catch (error) {
                console.error('Error al obtener datos:', error);
            }
        }

        fetchData();

        setInterval(fetchData, 15000);

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        new gridjs.Grid({
            columns: [
                'Id',
                'Temperatura',
                'Humedad',
                'Índice',
                'Fecha'
            ],
            server: {
                url: '/listar',
                then: data => data.map(item => [
                    Number(item.id),
                    Number(item.temperatura),
                    Number(item.humedad),
                    Number(item.indice),
                    item.fecha
                ])
            },
            search: true,
            sort: true,
            pagination: {
                limit: 15,
                summary: true
            },
            className: {
                table: 'table table-striped table-hover table-sm',
                thead: 'text-center',
                tbody: 'text-center'
            },
            language: {
                search: {
                    placeholder: 'Buscar...'
                },
                pagination: {
                    previous: 'Anterior',
                    next: 'Siguiente',
                    showing: 'Mostrando',
                    results: () => 'registros',
                    of: 'de',
                    to: 'a'
                },
                loading: 'Cargando...',
                noRecordsFound: 'No se encontraron registros',
                error: 'Ocurrió un error al cargar los datos'
            }
        }).render(document.getElementById('tabla'));

    });
</script>

</body>

</html>
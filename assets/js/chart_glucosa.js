const registrosBody = document.getElementById('registrosBody');
const glucosaCanvas = document.getElementById('glucosaChart');

const renderTabla = (registros) => {
    if (!registros.length) {
        registrosBody.innerHTML = '<tr><td colspan="3" class="empty-state">No hay registros disponibles.</td></tr>';
        return;
    }

    registrosBody.innerHTML = registros.map(registro => {
        const fechaHora = new Date(registro.fecha_hora).toLocaleString('es-ES', {
            year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit'
        });
        return `
            <tr>
                <td>${fechaHora}</td>
                <td>${parseFloat(registro.nivel_glucosa).toFixed(2)}</td>
                <td>${registro.notas || '—'}</td>
            </tr>
        `;
    }).join('');
};

const renderGrafico = (registros) => {
    const datosOrdenados = registros.slice().sort((a, b) => new Date(a.fecha_hora) - new Date(b.fecha_hora));
    const etiquetas = datosOrdenados.map(item => new Date(item.fecha_hora).toLocaleString('es-ES', {
        day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'
    }));
    const valores = datosOrdenados.map(item => parseFloat(item.nivel_glucosa).toFixed(2));

    if (!glucosaCanvas) return;

    new Chart(glucosaCanvas, {
        type: 'line',
        data: {
            labels: etiquetas,
            datasets: [{
                label: 'Nivel de glucosa (mg/dL)',
                data: valores,
                borderColor: '#0b3d91',
                backgroundColor: 'rgba(11, 61, 145, 0.16)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#1f8a5f'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        color: '#334155'
                    }
                },
                x: {
                    ticks: {
                        color: '#334155'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#0b3d91'
                    }
                }
            }
        }
    });
};

const cargarRegistros = async () => {
    try {
        const response = await fetch('../controllers/glucosa_controller.php');
        if (!response.ok) {
            throw new Error('Error al cargar los registros.');
        }

        const registros = await response.json();
        renderTabla(registros);
        renderGrafico(registros);
    } catch (error) {
        registrosBody.innerHTML = '<tr><td colspan="3" class="empty-state">No fue posible cargar los registros.</td></tr>';
        console.error(error);
    }
};

cargarRegistros();

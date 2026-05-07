const doctoresBody = document.getElementById('doctoresBody');
const pacientesBody = document.getElementById('pacientesBody');

const renderDoctores = (doctores) => {
    if (!doctores.length) {
        doctoresBody.innerHTML = '<tr><td colspan="4" class="empty-state">No hay doctores registrados.</td></tr>';
        return;
    }

    doctoresBody.innerHTML = doctores.map(doc => `
        <tr>
            <td>${doc.nombre}</td>
            <td>${doc.especialidad}</td>
            <td>${doc.correo}</td>
            <td>${doc.telefono || '—'}</td>
        </tr>
    `).join('');
};

const renderPacientes = (pacientes) => {
    if (!pacientes.length) {
        pacientesBody.innerHTML = '<tr><td colspan="5" class="empty-state">No hay pacientes registrados.</td></tr>';
        return;
    }

    pacientesBody.innerHTML = pacientes.map(pac => {
        const fecha = pac.ultima_medicion ? new Date(pac.ultima_medicion).toLocaleString('es-ES', {
            year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit'
        }) : '—';
        return `
            <tr>
                <td>${pac.nombre}</td>
                <td>${pac.correo}</td>
                <td>${pac.medico || 'Sin médico asignado'}</td>
                <td>${pac.ultimo_nivel !== null ? parseFloat(pac.ultimo_nivel).toFixed(2) : '—'}</td>
                <td>${fecha}</td>
            </tr>
        `;
    }).join('');
};

const cargarDatosMedicos = async () => {
    try {
        const response = await fetch('../controllers/medico_controller.php');
        if (!response.ok) {
            throw new Error('Error al cargar la información médica.');
        }

        const data = await response.json();
        renderDoctores(data.doctores || []);
        renderPacientes(data.pacientes || []);
    } catch (error) {
        doctoresBody.innerHTML = '<tr><td colspan="4" class="empty-state">No se pudo cargar la información de doctores.</td></tr>';
        pacientesBody.innerHTML = '<tr><td colspan="5" class="empty-state">No se pudo cargar la información de pacientes.</td></tr>';
        console.error(error);
    }
};

cargarDatosMedicos();

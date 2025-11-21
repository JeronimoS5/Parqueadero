<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Interactivo - RX-7</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados para mantener la identidad visual del RX-7 */
        :root {
            --color-primary: #FF6A00; /* Naranja Brillante */
            --color-success: #2ecc71; /* Verde Disponible */
            --color-danger: #e74c3c; /* Rojo Ocupado */
            --color-warning: #f1c40f; /* Amarillo Reservado */
        }
        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .hover\:bg-primary-dark:hover { background-color: #e65c00; }
        .espacio-disponible { background-color: var(--color-success); color: #000; }
        .espacio-ocupado { background-color: var(--color-danger); color: #fff; }
        .espacio-reservado { background-color: var(--color-warning); color: #000; }

        .modal-background {
            background-color: rgba(0, 0, 0, 0.7);
        }
    </style>
</head>

<body class="bg-black text-white p-4 md:p-8 font-sans">
    <div id="app">
        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-center mb-8 p-4 bg-primary rounded-xl shadow-lg">
            <h1 class="text-2xl md:text-3xl font-bold text-black mb-4 sm:mb-0">Mapa Interactivo de Espacios</h1>
            <div class="flex items-center space-x-4 text-black font-semibold">
                <!-- Arreglo para la sesión: Se simula el nombre del usuario -->
                <span>Usuario: <span id="userName">Empleado RX-7</span></span>
                <button onclick="showMessage('Volver', 'Has sido redirigido al menú principal de empleados.')"
                        class="bg-black text-white hover:bg-gray-800 transition px-3 py-1 rounded-md">
                    Volver
                </button>
            </div>
        </header>

        <!-- Mapa Container -->
        <div id="mapaContainer" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4 p-4 bg-gray-900 rounded-xl shadow-2xl">
            <!-- Los botones de espacios se generarán aquí con JavaScript -->
        </div>
    </div>

    <!-- Modal para Registro de Entrada/Confirmación (Reemplaza alert/confirm) -->
    <div id="actionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-background">
        <div class="bg-gray-800 p-6 md:p-8 rounded-xl w-11/12 max-w-md shadow-2xl border-2 border-primary">
            <h2 id="modalTitle" class="text-xl md:text-2xl font-bold mb-4 text-primary"></h2>

            <!-- Contenido Dinámico (Formulario o Mensaje) -->
            <div id="modalContent">
                <!-- El contenido se inyectará aquí -->
            </div>
            
            <div id="modalButtons" class="flex justify-end mt-6 space-x-3">
                <!-- Botones se inyectarán aquí -->
            </div>
        </div>
    </div>

    <script>
        // Simulamos los datos de la base de datos (espacios y tarifas)
        const FAKE_ESPACIOS = [
            { id_esp: "A01", tip_esp: "CARRO", est_esp: "ocupado" },
            { id_esp: "A02", tip_esp: "CARRO", est_esp: "disponible" },
            { id_esp: "A03", tip_esp: "MOTO", est_esp: "disponible" },
            { id_esp: "A04", tip_esp: "CARRO", est_esp: "reservado" },
            { id_esp: "B01", tip_esp: "CARRO", est_esp: "disponible" },
            { id_esp: "B02", tip_esp: "MOTO", est_esp: "ocupado" },
            { id_esp: "B03", tip_esp: "CARRO", est_esp: "disponible" },
            { id_esp: "B04", tip_esp: "MOTO", est_esp: "disponible" },
            { id_esp: "C01", tip_esp: "CARRO", est_esp: "disponible" },
            { id_esp: "C02", tip_esp: "MOTO", est_esp: "reservado" },
            { id_esp: "C03", tip_esp: "CARRO", est_esp: "ocupado" },
            { id_esp: "C04", tip_esp: "CARRO", est_esp: "disponible" },
        ];

        const FAKE_TARIFAS = {
            CARRO: [
                { id_tar: 1, tipo_vehiculo: "CARRO", tip_tar: "Hora", prec_tar: 2500 },
                { id_tar: 2, tipo_vehiculo: "CARRO", tip_tar: "Día", prec_tar: 25000 },
            ],
            MOTO: [
                { id_tar: 3, tipo_vehiculo: "MOTO", tip_tar: "Hora", prec_tar: 1500 },
                { id_tar: 4, tipo_vehiculo: "MOTO", tip_tar: "Día", prec_tar: 15000 },
            ]
        };

        const USER_ID = "1001"; // Simulamos la cédula del empleado

        // --- Funciones del Modal Personalizado (Reemplazo de alert/confirm) ---

        /** Muestra un mensaje simple (reemplazo de alert) */
        function showMessage(title, message) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalContent').innerHTML = `<p class="text-white">${message}</p>`;
            document.getElementById('modalButtons').innerHTML = 
                `<button onclick="closeModal()" class="bg-primary hover:bg-primary-dark transition text-black font-bold px-4 py-2 rounded-lg">Cerrar</button>`;
            document.getElementById('actionModal').classList.remove('hidden');
        }

        /** Muestra una confirmación (reemplazo de confirm) */
        function showConfirm(title, message, onConfirm) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalContent').innerHTML = `<p class="text-white">${message}</p>`;
            document.getElementById('modalButtons').innerHTML = `
                <button onclick="closeModal()" class="bg-gray-600 hover:bg-gray-700 transition text-white font-bold px-4 py-2 rounded-lg">Cancelar</button>
                <button id="confirmBtn" class="bg-red-600 hover:bg-red-700 transition text-white font-bold px-4 py-2 rounded-lg">Confirmar</button>
            `;
            document.getElementById('confirmBtn').onclick = () => {
                onConfirm();
                closeModal();
            };
            document.getElementById('actionModal').classList.remove('hidden');
        }

        /** Cierra el Modal */
        function closeModal() {
            document.getElementById('actionModal').classList.add('hidden');
            document.getElementById('modalContent').innerHTML = '';
        }

        // --- Lógica del Mapa ---

        /** Genera los botones de los espacios en el HTML */
        function renderMapa() {
            const container = document.getElementById('mapaContainer');
            container.innerHTML = FAKE_ESPACIOS.map(espacio => `
                <button class="espacio 
                                espacio-${espacio.est_esp} 
                                p-4 rounded-lg cursor-pointer text-center font-bold 
                                transition duration-300 ease-in-out transform hover:scale-105 hover:shadow-xl
                                border-4 border-gray-700 
                                shadow-md"
                        data-id="${espacio.id_esp}"
                        data-tipo="${espacio.tip_esp}"
                        data-estado="${espacio.est_esp}"
                        onclick="manejarEspacio('${espacio.id_esp}', '${espacio.tip_esp}', '${espacio.est_esp}')">
                    ${espacio.id_esp}<br>
                    <span class="text-sm">(${espacio.tip_esp.toUpperCase()})</span>
                </button>
            `).join('');
        }

        /** Muestra el formulario de registro de entrada */
        function showRegistroModal(idEspacio, tipoVehiculo) {
            const tarifas = FAKE_TARIFAS[tipoVehiculo.toUpperCase()] || [];
            
            const optionsHtml = tarifas.map(t =>
                `<option value="${t.id_tar}">${t.tip_tar} - $${t.prec_tar.toLocaleString()}</option>`
            ).join('');

            document.getElementById('modalTitle').textContent = `Registrar Entrada - Espacio ${idEspacio}`;
            document.getElementById('modalContent').innerHTML = `
                <form id="formRegistro" class="space-y-4 text-left">
                    <input type="hidden" name="id_esp" value="${idEspacio}">
                    <input type="hidden" name="ced_usu" value="${USER_ID}">
                    
                    <div class="form-group">
                        <label for="placa" class="block text-sm font-medium text-gray-300">Placa (6 Caracteres):</label>
                        <input type="text" id="placa" name="placa" 
                                class="w-full p-2 rounded-md border border-primary bg-gray-700 text-white focus:ring-primary focus:border-primary"
                                required pattern="[A-Za-z0-9]{6}" maxlength="6">
                    </div>

                    <div class="form-group">
                        <label for="suscripcion" class="block text-sm font-medium text-gray-300">Suscripción activa:</label>
                        <select id="suscripcion" name="suscripcion_Activa" 
                                class="w-full p-2 rounded-md border border-primary bg-gray-700 text-white" required>
                            <option value="sí">Sí</option>
                            <option value="no">No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tarifasSelect" class="block text-sm font-medium text-gray-300">Tarifa (${tipoVehiculo}):</label>
                        <select id="tarifasSelect" name="id_tar" 
                                class="w-full p-2 rounded-md border border-primary bg-gray-700 text-white" required>
                            ${optionsHtml}
                        </select>
                    </div>
                </form>
            `;

            document.getElementById('modalButtons').innerHTML = `
                <button type="button" onclick="closeModal()" class="bg-gray-600 hover:bg-gray-700 transition text-white font-bold px-4 py-2 rounded-lg">Cancelar</button>
                <button type="submit" id="submitRegistro" 
                        class="bg-primary hover:bg-primary-dark transition text-black font-bold px-4 py-2 rounded-lg">Registrar Entrada</button>
            `;

            document.getElementById('submitRegistro').onclick = () => {
                const form = document.getElementById('formRegistro');
                if (form.checkValidity()) {
                    // Simulación de envío de datos
                    const placa = form.placa.value;
                    showMessage("Entrada Registrada", `El vehículo con placa **${placa}** ha entrado y ocupado el espacio **${idEspacio}**.`);
                    
                    // Actualizar estado simulado
                    const espacioIndex = FAKE_ESPACIOS.findIndex(e => e.id_esp === idEspacio);
                    if (espacioIndex !== -1) {
                        FAKE_ESPACIOS[espacioIndex].est_esp = 'ocupado';
                        renderMapa();
                    }
                } else {
                    form.reportValidity();
                }
            };
            document.getElementById('actionModal').classList.remove('hidden');
        }

        /** Maneja la acción al hacer clic en un espacio */
        function manejarEspacio(idEspacio, tipoVehiculo, estado) {
            if (estado === 'disponible') {
                showRegistroModal(idEspacio, tipoVehiculo);
            } else if (estado === 'ocupado') {
                showConfirm(
                    "Registrar Salida",
                    `¿Registrar salida y liberar el espacio **${idEspacio}**?`,
                    () => {
                        // Lógica simulada para registrar salida
                        showMessage("Salida Registrada", `El espacio **${idEspacio}** ha sido liberado. Se ha registrado la salida con éxito.`);
                        
                        // Actualizar estado simulado
                        const espacioIndex = FAKE_ESPACIOS.findIndex(e => e.id_esp === idEspacio);
                        if (espacioIndex !== -1) {
                            FAKE_ESPACIOS[espacioIndex].est_esp = 'disponible';
                            renderMapa();
                        }
                    }
                );
            } else if (estado === 'reservado') {
                showMessage("Espacio Reservado", `El espacio **${idEspacio}** está reservado y no puede ser modificado manualmente.`);
            }
        }

        // Inicializar el mapa al cargar la página
        window.onload = renderMapa;
    </script>
</body>
</html>
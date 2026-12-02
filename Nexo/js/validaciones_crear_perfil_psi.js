document.addEventListener("DOMContentLoaded", () => {

    const formulario = document.querySelector(".formulario-perfil");

    formulario.addEventListener("submit", (evento) => {

        const errores = [];
        let primerCampoError = null;

        // FUNCIÓN PARA REGISTRAR ERRORES

        function agregarError(mensaje, campo) {

            errores.push(mensaje);

            if (!primerCampoError && campo) {
                primerCampoError = campo;
            }
        }

        // 1. VALIDAR NOMBRE PÚBLICO

        const nombre = document
            .getElementById("nombre_publico");

        if (nombre.value.trim() === "") {

            agregarError(
                "Debes introducir el nombre completo y título profesional.",
                nombre
            );
        }

        // 2. VALIDAR ESPECIALIDADES

        const especialidades = formulario.querySelectorAll(
            'input[name="especialidades[]"]:checked'
        );

        if (especialidades.length === 0) {

            agregarError(
                "Debes seleccionar al menos una especialidad.",
                formulario.querySelector('input[name="especialidades[]"]')
            );
        }

        // 3. VALIDAR MODALIDADES

        const modalidades = formulario.querySelectorAll(
            'input[name="modalidades[]"]:checked'
        );

        if (modalidades.length === 0) {

            agregarError(
                "Debes seleccionar al menos una modalidad de atención.",
                formulario.querySelector('input[name="modalidades[]"]')
            );
        }

        // 4. VALIDAR UBICACIÓN

        const ubicacion = document.getElementById("ubicacion");

        if (ubicacion.value.trim() === "") {

            agregarError(
                "Debes introducir la ubicación o consultorio.",
                ubicacion
            );
        }

        // 5. VALIDAR PRECIO

        const precio = document.getElementById("precio");

        const valorPrecio = precio.value.trim();

        if (valorPrecio === "") {

            agregarError(
                "Debes introducir el precio por sesión.",
                precio
            );

        } else if (
            !Number.isFinite(Number(valorPrecio)) ||
            Number(valorPrecio) < 0 ||
            Number(valorPrecio) > 99999999.99
        ) {

            agregarError(
                "El precio debe ser un número válido y no negativo.",
                precio
            );
        }

        // 6. VALIDAR DESCRIPCIÓN

        const descripcion = document.getElementById("descripcion");

        if (descripcion.value.trim() === "") {

            agregarError(
                "Debes introducir una descripción profesional.",
                descripcion
            );
        }

        // 7. VALIDAR HORARIOS

        const filasHorarios = formulario.querySelectorAll(
            ".fila-horario:not(.encabezado-horario)"
        );

        filasHorarios.forEach((fila) => {

            const campos = fila.querySelectorAll('input[type="time"]');

            const mananaInicio = campos[0];
            const mananaFin = campos[1];

            const tardeInicio = campos[2];
            const tardeFin = campos[3];

            // Validar mañana

            const tieneInicioManana = mananaInicio.value !== "";
            const tieneFinManana = mananaFin.value !== "";

            if (tieneInicioManana !== tieneFinManana) {

                agregarError(
                    `Debes completar el horario de mañana de ${mananaInicio.getAttribute("aria-label").replace(" inicio mañana", "")}.`,
                    tieneInicioManana ? mananaFin : mananaInicio
                );

            } else if (
                tieneInicioManana &&
                tieneFinManana &&
                mananaInicio.value >= mananaFin.value
            ) {

                agregarError(
                    "La hora de inicio de mañana debe ser anterior a la hora de finalización.",
                    mananaInicio
                );
            }

            // Validar tarde

            const tieneInicioTarde = tardeInicio.value !== "";
            const tieneFinTarde = tardeFin.value !== "";

            if (tieneInicioTarde !== tieneFinTarde) {

                agregarError(
                    `Debes completar el horario de tarde de ${tardeInicio.getAttribute("aria-label").replace(" inicio tarde", "")}.`,
                    tieneInicioTarde ? tardeFin : tardeInicio
                );

            } else if (
                tieneInicioTarde &&
                tieneFinTarde &&
                tardeInicio.value >= tardeFin.value
            ) {

                agregarError(
                    "La hora de inicio de tarde debe ser anterior a la hora de finalización.",
                    tardeInicio
                );
            }

            // Evitar superposición

            if (
                tieneInicioManana &&
                tieneFinManana &&
                tieneInicioTarde &&
                tieneFinTarde &&
                mananaFin.value > tardeInicio.value
            ) {

                agregarError(
                    "Los horarios de mañana y tarde no pueden superponerse.",
                    tardeInicio
                );
            }

        });

        // 8. MOSTRAR ERRORES

        if (errores.length > 0) {

            evento.preventDefault();

            alert(
                "Por favor, corrige los siguientes errores:\n\n" +
                errores.map((error, indice) =>
                    `${indice + 1}. ${error}`
                ).join("\n")
            );

            if (primerCampoError) {
                primerCampoError.focus();
            }

        }

    });

});
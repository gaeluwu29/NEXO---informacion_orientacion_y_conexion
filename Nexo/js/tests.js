const cuestionarios = [
    {
        id: "who5",
        siglas: "WHO-5",
        titulo: "Índice de Bienestar General",
        resumen: "Explora cómo te has sentido en términos de ánimo, vitalidad y tranquilidad durante las últimas dos semanas.",
        periodo: "Durante las últimas 2 semanas, ¿con qué frecuencia te has sentido así?",
        duracion: "5 preguntas · 1 minuto",
        opciones: [
            { texto: "Todo el tiempo", valor: 5 },
            { texto: "La mayor parte del tiempo", valor: 4 },
            { texto: "Más de la mitad del tiempo", valor: 3 },
            { texto: "Menos de la mitad del tiempo", valor: 2 },
            { texto: "De vez en cuando", valor: 1 },
            { texto: "En ningún momento", valor: 0 }
        ],
        preguntas: [
            "Me he sentido alegre y de buen humor.",
            "Me he sentido tranquilo(a) y relajado(a).",
            "Me he sentido activo(a) y con energía.",
            "Me he despertado sintiéndome fresco(a) y descansado(a).",
            "Mi vida cotidiana ha tenido cosas que me interesan."
        ],
        evaluar: (respuestas) => {
            const suma = respuestas.reduce((acc, val) => acc + val, 0);
            const porcentaje = suma * 4;
            if (porcentaje >= 52) {
                return {
                    puntajeTexto: `${porcentaje} / 100 puntos`,
                    nivel: "Bienestar emocional favorable",
                    interpretacion: "Tus respuestas reflejan un nivel adecuado de bienestar general y vitalidad en las últimas semanas.",
                    sugerencia: "Puedes seguir fortaleciendo tus hábitos diarios explorando nuestra biblioteca de autocuidado."
                };
            } else {
                return {
                    puntajeTexto: `${porcentaje} / 100 puntos`,
                    nivel: "Bienestar emocional disminuido",
                    interpretacion: "Tu puntuación sugiere una disminución en tu bienestar general o energía cotidiana.",
                    sugerencia: "Conversar con un profesional de la psicología puede ayudarte a identificar factores de desgaste y recuperar tu equilibrio."
                };
            }
        }
    },
    {
        id: "gad7",
        siglas: "GAD-7",
        titulo: "Escala de Ansiedad Generalizada",
        resumen: "Ayuda a identificar la frecuencia de síntomas asociados a preocupación excesiva, tensión o inquietud.",
        periodo: "Durante las últimas 2 semanas, ¿qué tan seguido te han molestado los siguientes problemas?",
        duracion: "7 preguntas · 2 minutos",
        opciones: [
            { texto: "Nunca", valor: 0 },
            { texto: "Varios días", valor: 1 },
            { texto: "Más de la mitad de los días", valor: 2 },
            { texto: "Casi todos los días", valor: 3 }
        ],
        preguntas: [
            "Sentirse nervioso(a), intranquilo(a) o con los nervios de punta.",
            "No poder dejar de preocuparse o no poder controlar la preocupación.",
            "Preocuparse demasiado por diferentes cosas.",
            "Dificultad para relajarse.",
            "Estar tan inquieto(a) que es difícil permanecer sentado(a) tranquilamente.",
            "Molestarse o ponerse irritable fácilmente.",
            "Sentir miedo como si algo terrible pudiera pasar."
        ],
        evaluar: (respuestas) => {
            const total = respuestas.reduce((acc, val) => acc + val, 0);
            if (total <= 4) {
                return {
                    puntajeTexto: `${total} / 21 puntos`,
                    nivel: "Síntomas mínimos de ansiedad",
                    interpretacion: "Tus respuestas indican niveles bajos o habituales de inquietud en tu día a día.",
                    sugerencia: "Continúa cuidando tus espacios de descanso y consulta nuestros artículos sobre manejo del estrés."
                };
            } else if (total <= 9) {
                return {
                    puntajeTexto: `${total} / 21 puntos`,
                    nivel: "Síntomas leves de ansiedad",
                    interpretacion: "Se observan algunas señales leves de tensión o preocupación frecuente.",
                    sugerencia: "Practicar ejercicios de respiración y revisar recursos educativos puede ser un buen primer paso."
                };
            } else if (total <= 14) {
                return {
                    puntajeTexto: `${total} / 21 puntos`,
                    nivel: "Síntomas moderados de ansiedad",
                    interpretacion: "Tus respuestas sugieren un nivel moderado de ansiedad que podría estar afectando tu tranquilidad diaria.",
                    sugerencia: "Te recomendamos consultar con un profesional del directorio para recibir orientación personalizada."
                };
            } else {
                return {
                    puntajeTexto: `${total} / 21 puntos`,
                    nivel: "Síntomas significativos de ansiedad",
                    interpretacion: "Reflejas una presencia frecuente e intensa de malestar ansioso durante las últimas semanas.",
                    sugerencia: "Es muy recomendable acudir con un especialista en salud mental para una valoración adecuada."
                };
            }
        }
    },
    {
        id: "phq9",
        siglas: "PHQ-9",
        titulo: "Cuestionario sobre el Estado de Ánimo",
        resumen: "Explora señales relacionadas con el desánimo, el cansancio, el sueño y el interés en actividades diarias.",
        periodo: "Durante las últimas 2 semanas, ¿qué tan seguido has tenido molestias debido a los siguientes problemas?",
        duracion: "9 preguntas · 2 minutos",
        opciones: [
            { texto: "Ningún día", valor: 0 },
            { texto: "Varios días", valor: 1 },
            { texto: "Más de la mitad de los días", valor: 2 },
            { texto: "Casi todos los días", valor: 3 }
        ],
        preguntas: [
            "Poco interés o placer en hacer cosas.",
            "Se ha sentido decaído(a), deprimido(a) o sin esperanzas.",
            "Ha tenido dificultad para quedarse o permanecer dormido(a), o ha dormido demasiado.",
            "Se ha sentido cansado(a) o con poca energía.",
            "Sin apetito o ha comido en exceso.",
            "Se ha sentido mal con usted mismo(a) — o que es un fracaso o que ha quedado mal con usted mismo(a) o con su familia.",
            "Ha tenido dificultad para concentrarse en ciertas actividades, tales como leer el periódico o ver la televisión.",
            "¿Se ha movido o hablado tan lento que otras personas podrían haberlo notado? O lo contrario — muy inquieto(a) o agitado(a) que ha estado moviéndose mucho más de lo normal.",
            "Pensamientos de que estaría mejor muerto(a) o de lastimarse de alguna manera."
        ],
        evaluar: (respuestas) => {
            // Protocolo de seguridad: si el reactivo 9 (índice 8) es mayor a 0, redirigir a Ayuda Inmediata
            if (respuestas[8] > 0) {
                window.location.href = "ayuda_inmediata.php?alerta=crisis";
                return null;
            }

            const total = respuestas.reduce((acc, val) => acc + val, 0);
            if (total <= 4) {
                return {
                    puntajeTexto: `${total} / 27 puntos`,
                    nivel: "Síntomas mínimos",
                    interpretacion: "Tus respuestas no muestran señales significativas de afectación en tu estado de ánimo.",
                    sugerencia: "Mantén tus rutinas de bienestar y consulta nuestra biblioteca si deseas fortalecer tu salud emocional."
                };
            } else if (total <= 9) {
                return {
                    puntajeTexto: `${total} / 27 puntos`,
                    nivel: "Malestar emocional leve",
                    interpretacion: "Presentas algunas molestias leves relacionadas con el ánimo o la energía.",
                    sugerencia: "Prestar atención a tu descanso y hablar sobre cómo te sientes puede ayudarte a prevenir mayor desgaste."
                };
            } else if (total <= 14) {
                return {
                    puntajeTexto: `${total} / 27 puntos`,
                    nivel: "Malestar emocional moderado",
                    interpretacion: "Tus respuestas sugieren síntomas moderados que merecen acompañamiento y atención.",
                    sugerencia: "Te sugerimos contactar a un psicólogo o institución de apoyo en nuestro directorio."
                };
            } else {
                return {
                    puntajeTexto: `${total} / 27 puntos`,
                    nivel: "Malestar emocional importante",
                    interpretacion: "Reflejas un nivel elevado de síntomas que pueden estar dificultando tus actividades cotidianas.",
                    sugerencia: "Buscar valoración profesional oportuna es el paso más recomendable para recibir el apoyo adecuado."
                };
            }
        }
    }
];

let testActual = null;

document.addEventListener("DOMContentLoaded", () => {
    dibujarCuadros();
    iniciarControles();
});

function dibujarCuadros() {
    const contenedor = document.getElementById("cuadros-tests");
    contenedor.innerHTML = "";

    cuestionarios.forEach(test => {
        const cuadro = document.createElement("article");
        cuadro.className = "cuadro-test";

        cuadro.innerHTML = `
            <div>
                <span class="etiqueta-siglas">${test.siglas}</span>
                <h3>${test.titulo}</h3>
                <p>${test.resumen}</p>
            </div>
            <div class="pie-cuadro">
                <span class="meta-reactivos">${test.duracion}</span>
                <button type="button" class="boton-ingresar">Ingresar al test</button>
            </div>
        `;

        cuadro.addEventListener("click", () => abrirCuestionario(test.id));
        contenedor.appendChild(cuadro);
    });
}

function abrirCuestionario(idTest) {
    testActual = cuestionarios.find(item => item.id === idTest);
    if (!testActual) return;

    document.getElementById("vista-seleccion").classList.add("oculto");
    document.getElementById("vista-resultado").classList.add("oculto");
    document.getElementById("mensaje-incompleto").classList.add("oculto");

    document.getElementById("titulo-test").textContent = `${testActual.siglas} — ${testActual.titulo}`;
    document.getElementById("descripcion-test").textContent = testActual.resumen;
    document.getElementById("periodo-test").textContent = testActual.periodo;
    document.getElementById("etiqueta-tiempo").textContent = testActual.duracion;

    const listaPreguntas = document.getElementById("lista-preguntas");
    listaPreguntas.innerHTML = "";

    testActual.preguntas.forEach((pregunta, indice) => {
        const bloque = document.createElement("div");
        bloque.className = "bloque-pregunta";

        const opcionesHTML = testActual.opciones.map(opcion => `
            <label class="opcion-radio">
                <input type="radio" name="pregunta_${indice}" value="${opcion.valor}">
                <span>${opcion.texto}</span>
            </label>
        `).join("");

        bloque.innerHTML = `
            <p class="texto-pregunta">${indice + 1}. ${pregunta}</p>
            <div class="grupo-opciones">${opcionesHTML}</div>
        `;

        listaPreguntas.appendChild(bloque);
    });

    document.getElementById("vista-cuestionario").classList.remove("oculto");
    window.scrollTo({ top: 0, behavior: "smooth" });
}

function iniciarControles() {
    document.getElementById("boton-volver").addEventListener("click", regresarASeleccion);
    document.getElementById("boton-otro-test").addEventListener("click", regresarASeleccion);

    document.getElementById("formulario-test").addEventListener("submit", evento => {
        evento.preventDefault();
        if (!testActual) return;

        const respuestas = [];
        for (let i = 0; i < testActual.preguntas.length; i++) {
            const marcada = document.querySelector(`input[name="pregunta_${i}"]:checked`);
            if (!marcada) {
                document.getElementById("mensaje-incompleto").classList.remove("oculto");
                return;
            }
            respuestas.push(parseInt(marcada.value, 10));
        }

        document.getElementById("mensaje-incompleto").classList.add("oculto");
        const resultado = testActual.evaluar(respuestas);

        // Si hubo redirección por protocolo de crisis (PHQ-9 reactivo 9), detener ejecución
        if (!resultado) return;

        document.getElementById("titulo-resultado").textContent = `${testActual.siglas} — ${testActual.titulo}`;
        document.getElementById("valor-puntaje").textContent = resultado.puntajeTexto;
        document.getElementById("nivel-orientativo").textContent = resultado.nivel;
        document.getElementById("texto-interpretacion").textContent = resultado.interpretacion;
        document.getElementById("sugerencia-apoyo").textContent = resultado.sugerencia;

        document.getElementById("vista-cuestionario").classList.add("oculto");
        document.getElementById("vista-resultado").classList.remove("oculto");
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
}

function regresarASeleccion() {
    testActual = null;
    document.getElementById("vista-cuestionario").classList.add("oculto");
    document.getElementById("vista-resultado").classList.add("oculto");
    document.getElementById("vista-seleccion").classList.remove("oculto");
    window.scrollTo({ top: 0, behavior: "smooth" });
}
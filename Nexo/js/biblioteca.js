const articulosBase = [
    {
        id_articulo: "base-1",
        id_usuario: 0,
        nombre_usuario: "Equipo Editorial Nexo",
        tipo_usuario: "admin",
        tema: "Ansiedad y estrés",
        titulo: "¿Qué es la ansiedad y cómo diferenciarla del estrés cotidiano?",
        resumen: "Conoce cómo responde el cuerpo ante situaciones de exigencia y qué señales indican que la preocupación está rebasando tus recursos.",
        tiempo_lectura: "4 min de lectura",
        imagen: "",
        contenido: "El estrés suele aparecer como una respuesta natural ante una demanda concreta, como un examen o una entrega laboral.\nLa ansiedad, en cambio, puede mantenerse incluso cuando no existe un peligro inmediato, manifestándose mediante preocupación constante y tensión.",
        recomendaciones: "Practica respiraciones pausadas (inhalar en 4 segundos, sostener 4 y exhalar en 6).\nDivide las tareas pendientes en pasos pequeños.\nReduce el consumo excesivo de cafeína antes de dormir.",
        senales_alerta: "Si la preocupación interfiere con tu sueño, estudios o relaciones durante varias semanas, es recomendable acudir con un profesional.",
        fuente: "Organización Mundial de la Salud (OMS) — Trastornos de ansiedad."
    },
    {
        id_articulo: "base-2",
        id_usuario: 0,
        nombre_usuario: "Equipo Editorial Nexo",
        tipo_usuario: "admin",
        tema: "Sueño y descanso",
        titulo: "Hábitos saludables para mejorar la calidad del descanso",
        resumen: "El descanso reparador es fundamental para la regulación emocional y la energía diaria. Revisa ajustes prácticos para tu rutina nocturna.",
        tiempo_lectura: "3 min de lectura",
        imagen: "",
        contenido: "Dormir bien no depende únicamente de las horas en cama, sino de la regularidad y calidad del descanso.\nLa higiene del sueño consiste en crear condiciones previas que le indiquen al cuerpo que es momento de descansar.",
        recomendaciones: "Acuéstate y despiértate a la misma hora todos los días.\nEvita pantallas brillantes al menos 30 minutos antes de dormir.\nMantén tu habitación ventilada y oscura.",
        senales_alerta: "Cuando el insomnio persiste más de tres semanas o provoca agotamiento extremo durante el día, conviene consultar a un especialista.",
        fuente: "Organización Panamericana de la Salud (OPS) — Recomendaciones sobre descanso."
    }
];

const todosLosArticulos = [...articulosBD, ...articulosBase];
let temaActivo = "todos";

document.addEventListener("DOMContentLoaded", () => {
    mostrarArticulos();
    iniciarEventos();
});

function mostrarArticulos() {
    const contenedor = document.getElementById("cuadros-articulos");
    contenedor.innerHTML = "";

    const filtrados = temaActivo === "todos"
        ? todosLosArticulos
        : todosLosArticulos.filter(item => item.tema === temaActivo);

    filtrados.forEach(articulo => {
        const cuadro = document.createElement("article");
        cuadro.className = "cuadro-articulo";
        const rolEtiqueta = articulo.tipo_usuario === "profesional" ? " · Profesional" : "";

        const tieneImagen = articulo.imagen && articulo.imagen !== "" && articulo.imagen !== "default_articulo.jpg";
        const bloqueImagen = tieneImagen
            ? `<div class="cuadro-imagen-art">
                    <img src="img_articulos/${articulo.imagen}" alt="${articulo.titulo}" onerror="this.parentElement.style.display='none'">
                </div>`
            : "";

        cuadro.innerHTML = `
            <div>
                ${bloqueImagen}
                <span class="etiqueta-tema">${articulo.tema}</span>
                <h3>${articulo.titulo}</h3>
                <p>${articulo.resumen}</p>
            </div>
            <div class="pie-articulo">
                <span class="tiempo-lectura">${articulo.tiempo_lectura}${rolEtiqueta}</span>
                <button type="button" class="boton-leer">Leer artículo</button>
            </div>
        `;

        cuadro.addEventListener("click", () => abrirArticulo(articulo));
        contenedor.appendChild(cuadro);
    });
}

function abrirArticulo(articulo) {
    document.getElementById("lectura-tema").textContent = articulo.tema;
    document.getElementById("lectura-titulo").textContent = articulo.titulo;
    
    const rolTexto = articulo.tipo_usuario === "profesional" ? "Profesional de la salud mental" : "Administración Nexo";
    document.getElementById("lectura-autor").textContent = `Publicado por: ${articulo.nombre_usuario} (${rolTexto})`;
    document.getElementById("lectura-bajada").textContent = articulo.resumen;

    const imgLectura = document.getElementById("lectura-imagen");
    if (imgLectura) {
        if (articulo.imagen && articulo.imagen !== "" && articulo.imagen !== "default_articulo.jpg") {
            imgLectura.src = `img_articulos/${articulo.imagen}`;
            imgLectura.parentElement.style.display = "block";
        } else {
            imgLectura.parentElement.style.display = "none";
        }
    }

    const parrafos = articulo.contenido.split("\n").filter(p => p.trim() !== "");
    document.getElementById("lectura-cuerpo").innerHTML = parrafos.map(p => `<p>${p}</p>`).join("");

    const listaRec = articulo.recomendaciones.split("\n").filter(r => r.trim() !== "");
    document.getElementById("lectura-recomendaciones").innerHTML = listaRec.map(r => `<li>${r}</li>`).join("");

    document.getElementById("lectura-senales").textContent = articulo.senales_alerta;
    document.getElementById("lectura-fuente").textContent = articulo.fuente;

    // Mostrar botón eliminar solo si es un artículo de la BD y pertenece al usuario o es admin
    const formEliminar = document.getElementById("form-eliminar-articulo");
    const esDeBD = typeof articulo.id_articulo === "number" || !String(articulo.id_articulo).startsWith("base-");
    const tienePermiso = sesionActual.rol === "admin" || (sesionActual.rol === "profesional" && Number(articulo.id_usuario) === sesionActual.idUsuario);

    if (esDeBD && tienePermiso) {
        document.getElementById("input-eliminar-id").value = articulo.id_articulo;
        formEliminar.classList.remove("oculto");
    } else {
        formEliminar.classList.add("oculto");
    }

    document.getElementById("vista-lista").classList.add("oculto");
    document.getElementById("vista-lectura").classList.remove("oculto");
    window.scrollTo({ top: 0, behavior: "smooth" });
}

function iniciarEventos() {
    document.querySelectorAll(".filtro-tema").forEach(boton => {
        boton.addEventListener("click", () => {
            document.querySelectorAll(".filtro-tema").forEach(b => b.classList.remove("activo"));
            boton.classList.add("activo");
            temaActivo = boton.dataset.tema;
            mostrarArticulos();
        });
    });

    document.getElementById("boton-regresar").addEventListener("click", () => {
        document.getElementById("vista-lectura").classList.add("oculto");
        document.getElementById("vista-lista").classList.remove("oculto");
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    const btnAbrir = document.getElementById("boton-abrir-editor");
    const btnCerrar = document.getElementById("boton-cerrar-editor");
    const cajaEditor = document.getElementById("caja-editor");

    if (btnAbrir && cajaEditor) {
        btnAbrir.addEventListener("click", () => {
            cajaEditor.classList.remove("oculto");
            cajaEditor.scrollIntoView({ behavior: "smooth" });
        });
    }

    if (btnCerrar && cajaEditor) {
        btnCerrar.addEventListener("click", () => {
            cajaEditor.classList.add("oculto");
        });
    }
}
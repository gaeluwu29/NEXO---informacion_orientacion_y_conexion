const lineasAtencion = [
    {
        id: "linea-vida",
        nombre: "Línea de la Vida",
        categorias: ["crisis"],
        descripcion: "Servicio de orientación y apoyo en salud mental, atención ante crisis emocionales y problemas relacionados con el consumo de sustancias.",
        telefonoTexto: "800 911 2000",
        telefonoMarcar: "8009112000",
        tipoAtencion: "Orientación psicológica e intervención en crisis",
        horario: "24 horas, todos los días",
        cobertura: "Nacional",
        costo: "Gratuito",
        sitioOficial: "https://www.gob.mx/lineadelavida"
    },
    {
        id: "saptel",
        nombre: "SAPTEL",
        categorias: ["crisis"],
        descripcion: "Servicio de apoyo psicológico por teléfono, orientación emocional e intervención en crisis.",
        telefonoTexto: "55 5259 8121",
        telefonoMarcar: "5552598121",
        tipoAtencion: "Apoyo psicológico telefónico",
        horario: "Pendiente de validación en fuente oficial",
        cobertura: "Consultar cobertura vigente",
        costo: "Pendiente de validación en fuente oficial",
        sitioOficial: "https://www.saptel.org.mx/"
    },
    {
        id: "linea-mujeres",
        nombre: "Línea de las Mujeres",
        categorias: ["violencia", "crisis"],
        descripcion: "Orientación y atención para mujeres que enfrentan situaciones de violencia. Ofrece apoyo psicológico, jurídico y canalización a servicios especializados.",
        telefonoTexto: "079, opción 1",
        telefonoMarcar: "079",
        tipoAtencion: "Apoyo psicológico, jurídico y canalización",
        horario: "24 horas",
        cobertura: "Nacional",
        costo: "Gratuito",
        sitioOficial: ""
    },
    {
        id: "locatel",
        nombre: "LOCATEL",
        categorias: ["crisis"],
        descripcion: "Servicio de orientación psicológica, médica y jurídica, además de atención ante crisis emocionales.",
        telefonoTexto: "*0311 / 55 5658 1111",
        telefonoMarcar: "5556581111",
        tipoAtencion: "Orientación psicológica, médica y jurídica",
        horario: "Pendiente de validación en fuente oficial",
        cobertura: "Ciudad de México",
        costo: "Pendiente de validación en fuente oficial",
        sitioOficial: "https://311locatel.cdmx.gob.mx/"
    },
    {
        id: "linea-mujeres-locatel",
        nombre: "Línea Mujeres LOCATEL",
        categorias: ["violencia"],
        descripcion: "Atención especializada para mujeres que enfrentan situaciones de violencia.",
        telefonoTexto: "*765",
        telefonoMarcar: "*765",
        tipoAtencion: "Atención especializada ante violencia",
        horario: "Pendiente de validación en fuente oficial",
        cobertura: "Ciudad de México",
        costo: "Pendiente de validación en fuente oficial",
        sitioOficial: ""
    },
    {
        id: "trevor-project",
        nombre: "The Trevor Project México",
        categorias: ["especializado", "crisis"],
        descripcion: "Servicio de acompañamiento y atención de crisis dirigido a juventudes LGBTQ+. Ofrece apoyo emocional mediante sus canales de atención.",
        telefonoTexto: "55 9225 3337",
        telefonoMarcar: "5592253337",
        tipoAtencion: "Acompañamiento e intervención en crisis (Juventudes LGBTQ+)",
        horario: "Pendiente de validación en fuente oficial",
        cobertura: "Nacional (canales digitales y telefónicos)",
        costo: "Pendiente de validación en fuente oficial",
        sitioOficial: "https://www.thetrevorproject.mx/ayuda/"
    },
    {
        id: "centros-libre-yucatan",
        nombre: "Centros LIBRE — Yucatán",
        categorias: ["violencia", "presencial"],
        descripcion: "Centros de atención para mujeres que ofrecen orientación psicológica, asesoría jurídica y trabajo social ante situaciones de violencia.",
        telefonoTexto: "Pendiente de validación oficial",
        telefonoMarcar: "",
        tipoAtencion: "Orientación psicológica, asesoría jurídica y trabajo social",
        horario: "Pendiente de validación en directorio oficial del estado",
        cobertura: "Yucatán",
        costo: "Pendiente de validación en fuente oficial",
        sitioOficial: ""
    }
];

const recursosEstatales = [
    {
        estado: "Yucatán",
        municipio: "Varios municipios (consultar sedes)",
        institucion: "Centros LIBRE — Yucatán",
        tipoServicio: "Violencia",
        modalidad: "Presencial",
        descripcion: "Orientación psicológica, asesoría jurídica y trabajo social para mujeres en situación de violencia.",
        direccion: "Pendiente de validación en directorio oficial estatal",
        telefonoTexto: "Pendiente de validación oficial",
        telefonoMarcar: "",
        horario: "Pendiente de validación oficial",
        sitioOficial: ""
    },
    {
        estado: "Yucatán",
        municipio: "Mérida / Regional",
        institucion: "Servicios de Salud Mental y Atención Psiquiátrica (SSY)",
        tipoServicio: "Psiquiátrico",
        modalidad: "Presencial",
        descripcion: "Unidades y centros estatales especializados en atención psicológica y psiquiátrica pública. Datos específicos de contacto en proceso de verificación oficial.",
        direccion: "Pendiente de validación oficial",
        telefonoTexto: "Pendiente de validación oficial",
        telefonoMarcar: "",
        horario: "Pendiente de validación oficial",
        sitioOficial: ""
    },
    {
        estado: "Yucatán",
        municipio: "Todo el estado",
        institucion: "Línea de la Vida (Cobertura en Yucatán)",
        tipoServicio: "Psicológico",
        modalidad: "Telefónica",
        descripcion: "Atención psicológica gratuita, apoyo en crisis emocionales y orientación sobre consumo de sustancias disponible desde cualquier municipio de Yucatán.",
        direccion: "Atención vía telefónica",
        telefonoTexto: "800 911 2000",
        telefonoMarcar: "8009112000",
        horario: "24 horas, todos los días",
        sitioOficial: "https://www.gob.mx/lineadelavida"
    }
];

let categoriaActual = "todas";

document.addEventListener("DOMContentLoaded", () => {
    mostrarLineas();
    cargarMunicipios();
    mostrarEstatales();
    iniciarEventos();
});

function mostrarLineas() {
    const contenedor = document.getElementById("lista-lineas");
    const resumen = document.getElementById("resumen-lineas");

    const filtradas = categoriaActual === "todas"
        ? lineasAtencion
        : lineasAtencion.filter(linea => linea.categorias.includes(categoriaActual));

    resumen.textContent = `Mostrando ${filtradas.length} recurso(s) disponible(s)`;
    contenedor.innerHTML = "";

    filtradas.forEach(linea => {
        const esGratis = linea.costo.toLowerCase().includes("gratuito");
        const tieneTelefono = linea.telefonoMarcar !== "";

        const tarjeta = document.createElement("article");
        tarjeta.className = "tarjeta-recurso";

        tarjeta.innerHTML = `
            <div>
                <div class="etiquetas-recurso">
                    <span class="etiqueta">${linea.cobertura}</span>
                    <span class="etiqueta ${esGratis ? '' : 'etiqueta-pendiente'}">${linea.costo}</span>
                </div>
                <h3>${linea.nombre}</h3>
                <p class="descripcion-recurso">${linea.descripcion}</p>
                <ul class="datos-recurso">
                    <li><strong>Tipo de atención:</strong> ${linea.tipoAtencion}</li>
                    <li><strong>Horario:</strong> ${linea.horario}</li>
                </ul>
            </div>

            <div>
                <div class="telefono-recurso">${linea.telefonoTexto}</div>
                <div class="acciones-tarjeta">
                    ${tieneTelefono ? `<a href="tel:${linea.telefonoMarcar}" class="boton-llamar">Llamar ahora</a>` : ""}
                    ${tieneTelefono ? `<button type="button" class="boton-copiar" data-telefono="${linea.telefonoMarcar}">Copiar número</button>` : ""}
                    ${linea.sitioOficial ? `<a href="${linea.sitioOficial}" target="_blank" rel="noopener noreferrer" class="enlace-oficial">Sitio oficial ↗</a>` : ""}
                </div>
            </div>
        `;

        contenedor.appendChild(tarjeta);
    });
}

function cargarMunicipios() {
    const selectMunicipio = document.getElementById("select-municipio");
    const municipios = [...new Set(recursosEstatales.map(item => item.municipio))];

    municipios.forEach(municipio => {
        const opcion = document.createElement("option");
        opcion.value = municipio;
        opcion.textContent = municipio;
        selectMunicipio.appendChild(opcion);
    });
}

function mostrarEstatales() {
    const contenedor = document.getElementById("lista-estatales");
    const estado = document.getElementById("select-estado").value;
    const municipio = document.getElementById("select-municipio").value;
    const servicio = document.getElementById("select-servicio").value;
    const modalidad = document.getElementById("select-modalidad").value;

    const filtrados = recursosEstatales.filter(recurso => {
        const coincideEstado = estado === "todos" || recurso.estado === estado;
        const coincideMunicipio = !municipio || recurso.municipio === municipio;
        const coincideServicio = !servicio || recurso.tipoServicio === servicio;
        const coincideModalidad = !modalidad || recurso.modalidad === modalidad;
        return coincideEstado && coincideMunicipio && coincideServicio && coincideModalidad;
    });

    contenedor.innerHTML = "";

    if (filtrados.length === 0) {
        contenedor.innerHTML = `<p>No se encontraron recursos con los filtros seleccionados. Intenta ampliar tu búsqueda o comunícate al <strong>800 911 2000</strong>.</p>`;
        return;
    }

    filtrados.forEach(recurso => {
        const tieneTelefono = recurso.telefonoMarcar !== "";
        const tarjeta = document.createElement("article");
        tarjeta.className = "tarjeta-recurso";

        tarjeta.innerHTML = `
            <div>
                <div class="etiquetas-recurso">
                    <span class="etiqueta">${recurso.estado} · ${recurso.municipio}</span>
                    <span class="etiqueta">${recurso.modalidad}</span>
                    <span class="etiqueta">${recurso.tipoServicio}</span>
                </div>
                <h3>${recurso.institucion}</h3>
                <p class="descripcion-recurso">${recurso.descripcion}</p>
                <ul class="datos-recurso">
                    <li><strong>Dirección:</strong> ${recurso.direccion}</li>
                    <li><strong>Horario:</strong> ${recurso.horario}</li>
                </ul>
            </div>

            <div>
                <div class="telefono-recurso">${recurso.telefonoTexto}</div>
                <div class="acciones-tarjeta">
                    ${tieneTelefono ? `<a href="tel:${recurso.telefonoMarcar}" class="boton-llamar">Llamar</a>` : ""}
                    ${tieneTelefono ? `<button type="button" class="boton-copiar" data-telefono="${recurso.telefonoMarcar}">Copiar número</button>` : ""}
                    ${recurso.sitioOficial ? `<a href="${recurso.sitioOficial}" target="_blank" rel="noopener noreferrer" class="enlace-oficial">Sitio oficial ↗</a>` : ""}
                </div>
            </div>
        `;

        contenedor.appendChild(tarjeta);
    });
}

function iniciarEventos() {
    document.querySelectorAll(".tarjeta-categoria").forEach(boton => {
        boton.addEventListener("click", () => {
            document.querySelectorAll(".tarjeta-categoria").forEach(b => b.classList.remove("seleccionada"));
            boton.classList.add("seleccionada");
            categoriaActual = boton.dataset.categoria;
            mostrarLineas();
        });
    });

    ["select-estado", "select-municipio", "select-servicio", "select-modalidad"].forEach(id => {
        document.getElementById(id).addEventListener("change", mostrarEstatales);
    });

    document.body.addEventListener("click", evento => {
        const botonCopiar = evento.target.closest(".boton-copiar");
        if (!botonCopiar) return;

        const telefono = botonCopiar.dataset.telefono;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(telefono).then(() => avisarCopiado(`Número ${telefono} copiado`));
        } else {
            const auxiliar = document.createElement("textarea");
            auxiliar.value = telefono;
            document.body.appendChild(auxiliar);
            auxiliar.select();
            document.execCommand("copy");
            document.body.removeChild(auxiliar);
            avisarCopiado(`Número ${telefono} copiado`);
        }
    });
}

function avisarCopiado(texto) {
    const aviso = document.getElementById("notificacion-copiado");
    aviso.textContent = texto;
    aviso.classList.add("visible");
    setTimeout(() => {
        aviso.classList.remove("visible");
    }, 2800);
}
const formulario = document.getElementById("form-busqueda");

formulario.addEventListener("submit", function () {

    const ubicacion = formulario.ubicacion.value;
    const especialidad = formulario.especialidad.value;
    const modalidad = formulario.modalidad.value;

    if (ubicacion === "" && especialidad === "" && modalidad === "") {
        console.log("Se mostrarán todos los profesionales.");
    }

});
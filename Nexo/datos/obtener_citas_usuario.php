
<?php


// CONSULTAR CITAS DEL USUARIO


$citas = [];

$consulta = $conexion->prepare(
    "SELECT
        c.id_cita,
        c.estado,

        pp.nombre_publico,

        h.dia_semana,
        h.hora_inicio,
        h.hora_fin,

        pc.id_propuesta,
        hp.dia_semana AS dia_semana_propuesta,
        hp.hora_inicio AS hora_inicio_propuesta,
        hp.hora_fin AS hora_fin_propuesta

    FROM citas c

    INNER JOIN profesionales p
        ON c.id_profesional = p.id_profesional

    INNER JOIN perfiles_profesionales pp
        ON p.id_profesional = pp.id_profesional

    INNER JOIN horarios h
        ON c.id_horario = h.id_horario

    LEFT JOIN propuestas_cita pc
        ON c.id_cita = pc.id_cita
        AND pc.estado = 'pendiente'

    LEFT JOIN horarios hp
        ON pc.id_horario = hp.id_horario

    WHERE c.id_usuario = ?

    ORDER BY
        FIELD(
            h.dia_semana,
            'lunes',
            'martes',
            'miercoles',
            'jueves',
            'viernes',
            'sabado',
            'domingo'
        ),
        h.hora_inicio ASC"
);

$consulta->bind_param("i", $id_usuario);

$consulta->execute();

$resultado = $consulta->get_result();

while ($fila = $resultado->fetch_assoc()) {

    $citas[] = $fila;

}

$consulta->close();

?>

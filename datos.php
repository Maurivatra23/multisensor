<?php
// datos.php

// 1️⃣ Configuración de la base de datos
$host = "localhost";        // Normalmente localhost en XAMPP
$user = "root";             // Usuario por defecto en XAMPP
$password = "";             // Contraseña (vacía por defecto en XAMPP)
$dbname = "B_dispositivos"; // Nombre de tu base de datos

// 2️⃣ Crear conexión
$conn = new mysqli($host, $user, $password, $dbname);

// 3️⃣ Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// 4️⃣ Recibir datos del formulario
$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';
$telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
$comentarios = isset($_POST['comentarios']) ? $_POST['comentarios'] : '';

// 5️⃣ Preparar la consulta SQL para evitar inyecciones
$stmt = $conn->prepare("INSERT INTO k_dispositivos (nombre, email, direccion, telefono, comentarios) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nombre, $email, $direccion, $telefono, $comentarios);

// 6️⃣ Ejecutar la consulta
if ($stmt->execute()) {
    echo "<script>alert('¡Datos guardados correctamente!'); window.location.href='index.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

// 7️⃣ Cerrar conexión
$stmt->close();
$conn->close();
?>

    form {
        max-width: 600px;
        margin: 50px auto;
        background: white;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    input, textarea, select {
        padding: 12px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 1em;
        width: 100%;
        transition: 0.3s;
    }

    input:focus, textarea:focus, select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 8px rgba(99,102,241,0.3);
        outline: none;
    }

    textarea { resize: vertical; min-height: 100px; }

    .btn-submit {
        background: #6366f1;
        color: white;
        font-weight: bold;
        padding: 15px;
        border-radius: 12px;
        font-size: 1.1em;
        cursor: pointer;
        transition: 0.3s;
        border: none;
    }

    .btn-submit:hover {
        background: #06b6d4;
        transform: scale(1.05);
    }

    footer {
        text-align: center;
        padding: 20px;
        background: #1f2937;
        color: white;
        font-size: 14px;
        margin-top: 50px;
    }

</style>
</head>
<body>

<h1>Ingrese sus datos</h1>

<form action="procesar_datos.php" method="POST">
    <label for="nombre">Nombre completo</label>
    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>

    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" placeholder="tuemail@ejemplo.com" required>

    <label for="direccion">Dirección</label>
    <input type="text" id="direccion" name="direccion" placeholder="Dirección de entrega">

    <label for="telefono">Teléfono</label>
    <input type="tel" id="telefono" name="telefono" placeholder="Ej: +5491234567890">

    <label for="comentarios">Comentarios</label>
    <textarea id="comentarios" name="comentarios" placeholder="Escribe aquí tus comentarios o solicitudes"></textarea>

    <button type="submit" class="btn-submit">Enviar</button>
</form>

<footer>
    © 2026 SmartHome Sensor X - Todos los derechos reservados
</footer>

</body>
</html>
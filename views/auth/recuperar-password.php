<h1 class="nombre-pagina">Recuperar contraseña</h1>

<?php
include_once __DIR__ . "/../templates/alertas.php";
?>
<!-- Si cambia el token del enlace por uno inexistente no muestra el formulario -->
<?php if ($error) return; ?>

<p class="descripcion-pagina">Escribe tu nueva contraseña</p>
<form class="formulario" method="POST">
    <div class="campo">
        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Nueva contraseña" />
    </div>
    <input type="submit" class="boton" value="Cambiar contraseña">
</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Iniciar sesión</a>
    <a href="/crear-cuenta">¿Aún no tienes una cuenta? Crea tu cuenta</a>
</div>
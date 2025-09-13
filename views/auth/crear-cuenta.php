<h1 class="nombre-pagina">Crear cuenta</h1>
<p class="descripcion-pagina">Rellena el siguiente formulario</p>

<?php 
    include_once __DIR__ . "/../templates/alertas.php";
?>

<form class="formulario" method="POST" action="/crear-cuenta">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input 
            type="text"
            id="nombre"
            placeholder="Nombre"
            name="nombre"
            value="<?php echo s($usuario->nombre);?>"
            />
        </div>
        <div class="campo">
            <label for="apellido">Apellidos</label>
            <input 
            type="text"
            id="apellido"
            placeholder="Apellidos"
            name="apellido"
            value="<?php echo s($usuario->apellido);?>"
            />
        </div>
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input 
            type="tel"
            id="telefono"
            placeholder="Teléfono"
            name="telefono"
            value="<?php echo s($usuario->telefono);?>"
            />
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input 
            type="email"
            id="email"
            placeholder="Correo electrónico"
            name="email"
            value="<?php echo s($usuario->email);?>"
        />
    </div>
    <div class="campo">
        <label for="password">Password</label>
        <input 
            type="password"
            id="password"
            placeholder="Contraseña"
            name="password"
        />
    </div>
    <input type="submit" class="boton" value="Crear cuenta">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia sesión</a>
    <a href="/olvide">Olvidé mi contraseña</a>
</div>
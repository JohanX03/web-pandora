<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contacto</title>
    <link rel="stylesheet" href="contacto.css" />
  </head>
  <body>
    <h1>Contacto</h1>

    <form action="guardar_contactos.php" method="POST" class="form-contacto">
      <label>Nombre completo:</label>
      <input type="text" name="cliente_nombre" required />

      <label>Apellido:</label>
      <input type="text" name="cliente_apellido" required />

      <label>Email:</label>
      <input type="email" name="cliente_email" required />

      <label>Teléfono:</label>
      <input type="text" name="cliente_telefono" required />

      <label>Descripcion:</label>
      <textarea name="descripcion" rows="5" required></textarea>

      <button type="submit">Enviar</button>
    </form>

    

  </body>
</html>

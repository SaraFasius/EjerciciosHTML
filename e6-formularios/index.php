<?php
//Mostramos los datos enviamos por el formulario
$datos= var_dump($_POST);
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ejercicio formularios</title>
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <pre>
      <?php echo $datos?>
    </pre>
    <h1>Formularios</h1>
    <!--FOMULARIO-->
    <form action="index.php" method="post">
        <div class="form-group">
            <label for="name" class="form-label">Nombre</label>
            <input class="form-control" type="text" name="name" id="name" placeholder="Su nombre" value="Sara" />
        </div>

        <div class="form-group">
            <label for="surname" class="form-label">Apellido</label>
            <input class="form-control" type="text" name="surname" id="surname" placeholder="Su apellido"
                value="Fasius" />
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Dirección</label>
            <input type="text" class="form-control" name="address" id="addres" placeholder="Su dirección" />
        </div>
        <!--CHECKBOX TIPO CHECKBOX-->
        <fieldset>
            <legend>Seleccione idiomas</legend>
            <div class="form-group">
                <div class="form-checkbox">
                    <input type="checkbox" name="lang-es" id="lang-es" checked="checked" />
                    <label for="lang-es">Español</label>
                </div>
                <div class="form-checkbox">
                    <input type="checkbox" name="lang-en" id="lang-en" checked />
                    <label for="lang-en">Inglés</label>
                </div>
                <div class="form-checkbox">
                    <input type="checkbox" name="lang-de" id="lang-de" />
                    <label for="lang-de">Alemán</label>
                </div>
                <div class="form-checkbox">
                    <input type="checkbox" name="lang-fr" id="lang-fr" />
                    <label for="lang-fr">Francés</label>
                </div>
            </div>
        </fieldset>
        <!--CHECHBOK TIPO RADIO-->
        <fieldset>
            <legend>Lugar preferido de vacaciones</legend>
            <div class="form-group">
                <div class="form-checkbox">
                    <input type="radio" name="vacation" id="vacation-salou" value="salou" />
                    <label for="vacation-salou">Salou</label>
                </div>
                <div class="form-checkbox">
                    <input type="radio" name="vacation" id="vacation-malaga" value="malaga" checked />
                    <label for="vacation-malaga">Málaga</label>
                </div>
                <div class="form-checkbox">
                    <input type="radio" name="vacation" id="vacation-brasil" value="brasil" />
                    <label for="vacation-brasil">Brasil</label>
                </div>
                <div class="form-checkbox">
                    <input type="radio" name="vacation" id="vacation-roma" value="roma" />
                    <label for="vacation-roma">Roma</label>
                </div>
            </div>
        </fieldset>
        <!--SELECT PARA SELECCIONAR EL GÉNERO-->
        <div class="form-group">
            <label class="form-label" for="gender">Elija su género</label>
            <select class="form-control" name="gender" id="gender">
                <option value="">--Seleccione género--</option>
                <option value="woman" selected>Mujer</option>
                <option value="man">Hombre</option>
                <option value="other">Otro</option>
            </select>
        </div>
        <!--TEXTAREA-->
        <div class="form-group">
            <label class="form-label" for="observations">Observaciones</label>
            <textarea class="form-control" name="observations" id="observations" rows="5"></textarea>
        </div>

        <!--BOTONES FORMULARIO-->
        <div class="form-group">
            <button class="btn btn-warning" type="reset">Limpiar</button>
            <button class="btn btn-success" type="submit">Enviar</button>
        </div>
    </form>
</body>

</html>

      
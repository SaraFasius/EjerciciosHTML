<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Autoevaluación 3 maquetación y CSS</title>
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <!--HEADER-->
    <?php include 'partials/header.php'; ?>
    <!--SECCIONES-->
    <main>
        <h1>El Real Zaragoza</h1>
        <section id="historia" class="main-section">
            <h2 class="titulo-historia">Historia</h2>
            <p>
                El Real Zaragoza fue fundado el <b>18 de marzo de 1932</b> mediante la
                fusión de Iberia SC y Zaragoza CD. Se trata de uno de los clubes más
                históricos del fútbol español, conocido popularmente como “Los Maños”
                o “Blanquillos”.
            </p>
            <p>
                Entre sus épocas más brillantes destacan la de Los Magníficos en la
                década de 1960 y la conquista de la Recopa de Europa en 1995 gracias
                al gol legendario de Nayim en París.
            </p>
            <ul>
                <li>Fundación: 18 de marzo de 1932</li>
                <li>Colores: Blanco y azul</li>
                <li>Apodos: Blanquillos, Maños, Zaragocistas</li>
                <li>Títulos principales: 6 Copas del Rey y 2 títulos europeos</li>
            </ul>
            <p><img class="img-fluid" src="images/historia.avif" alt="Jugador levantando la copa" />
            </p>
        </section>
        <section id="romareda" class="main-section">
            <h2>La Romareda</h2>
            <p><img class="img-fluid" src="images/romareda.webp" alt="La Romareda" /></p>

            <p>
                El Estadio de La Romareda se inauguró el 8 de septiembre de 1957 con
                un partido amistoso frente al Osasuna. Es el feudo del Real Zaragoza y
                tiene una capacidad aproximada de 33.600 espectadores.
            </p>
            <p>
                Ha sido escenario de grandes gestas del club, finales de la Copa del
                Rey y del característico ambiente de la afición zaragocista.
            </p>
            <ul>
                <li>Inauguración: 8 de septiembre de 1957</li>
                <li>Capacidad: aproximadamente 33.600 espectadores</li>
                <li>Ubicación: Zaragoza, Aragón</li>
            </ul>
        </section>
        <section id="palmares" class="main-section">
            <h2>Palmarés</h2>
            <p>
                El Real Zaragoza posee un destacado palmarés tanto a nivel nacional
                como internacional:
            </p>
            <table class="table">
                <tr>
                    <th>Competición</th>
                    <th>Títulos</th>
                    <th>Años</th>
                </tr>
                <tr>
                    <td>Copa del Rey</td>
                    <td>6</td>
                    <td>1964, 1966, 1986, 1994, 2001, 2004</td>
                </tr>
                <tr>
                    <td>Supercopa de España</td>
                    <td>1</td>
                    <td>2004</td>
                </tr>
                <tr>
                    <td>Copa de Ferias</td>
                    <td>1</td>
                    <td>1964</td>
                </tr>
                <tr>
                    <td>Recopa de Europa</td>
                    <td>1</td>
                    <td>1995</td>
                </tr>
            </table>
        </section>
        <section id="himno" class="main-section">
            <h2>Himno</h2>
            <p>
                El himno oficial del Real Zaragoza se popularizó en 1986 y es cantado
                con orgullo por la afición en La Romareda.
            </p>
            <h3>Letra del himno</h3>
            <blockquote class="text-center">
                <p>
                    <b>El Zaragoza va a jugar</b> <br />
                    el Zaragoza va a vencer <br />
                    el Zaragoza va a luchar <br />
                    por su afición.<br />
                </p>
                <p>
                    <b>Y los mañicos auparán a los blanquillos del león</b><br />
                    azul y blanco es el color del campeón. <br />
                </p>
                <p class="italic">

                    Aúpa Zaragoza arriba y a vencer <br />
                    palmadas al viento que gritan ganaréis. <br />
                    La raza en el juego nobleza y valor bandera y orgullo de nuestro
                    <br />
                    Aragón. <br />

                </p>
                <p>
                    La Romareda vibrará y el cachirulo se alzará <br />
                    como un gigante es el equipo aragonés. <br />
                    El Zaragoza es la afición con once grandes del balón <br />
                    y una leyenda con trofeos al mejor. <br />
                </p>
                <p>
                    <b>A ganar, a ganar, el Zaragoza va a ganar</b><br />
                    A ganar, a ganar, el Zaragoza ganará. <br />
                </p>
            </blockquote>

            <ul>
                <li>Año de popularización: 1986</li>
                <li>Color del campeón: azul y blanco</li>
                <li>Símbolo aragonés: el cachirulo</li>
            </ul>
        </section>
        <section id="futuro" class="main-section">
            <h2>Futuro</h2>
            <p><img class="img-fluid" src="images/jugadores.webp" alt="jugadores" /></p>

            <p>
                El Real Zaragoza trabaja para recuperar la categoría de Primera
                División. Actualmente compite en la Primera Federación, donde aspira a
                liderar su grupo y conseguir el ascenso.
            </p>
            <p>
                Entre los proyectos de futuro se encuentra la modernización del
                estadio de La Romareda y la apuesta por la cantera a través del filial
                Deportivo Aragón.
            </p>
            <ul>
                <li>
                    Objetivo a corto y medio plazo: ascenso a Segunda y Primera División
                </li>
                <li>Infraestructuras: renovación y modernización de La Romareda</li>
                <li>Formación: potenciar el talento de la cantera aragonesa</li>
            </ul>
        </section>
    </main>
    <!--FOOTER-->
    <?php include 'partials/footer.php'; ?>
</body>

</html>
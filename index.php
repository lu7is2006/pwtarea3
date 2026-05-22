<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación Web Avanzada - Tarea 3</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding-bottom: 50px; }
        header { background-color: #2c3e50; color: white; padding: 30px; text-align: center; }
        header h1 { font-size: 2rem; }
        header p { color: #3498db; margin-top: 5px; font-weight: bold; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .welcome-box { background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; border-left: 5px solid #2ecc71; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .grid-ejercicios { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #e1e8ed; }
        .card-numero { font-size: 0.8rem; font-weight: bold; color: #95a5a6; text-transform: uppercase; }
        .card-titulo { font-size: 1.2rem; color: #2c3e50; margin: 5px 0 10px 0; }
        .card-desc { font-size: 0.9rem; color: #7f8c8d; line-height: 1.4; margin-bottom: 20px; }
        .btn-enlace { display: block; text-align: center; background-color: #3498db; color: white; text-decoration: none; padding: 10px; border-radius: 4px; font-weight: bold; }
        .btn-enlace:hover { background-color: #2980b9; }
    </style>
</head>
<body>

    <header>
        <h1>Panel de Control - Tarea Práctica 3</h1>
        <p>Programación Web Avanzada</p>
    </header>

    <div class="container">
        <div class="welcome-box">
            <h2>👋 Panel Principal de Ejercicios</h2>
            <p>Selecciona cualquiera de los módulos programados para validar su comportamiento en el servidor local.</p>
        </div>

        <div class="grid-ejercicios">
            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 01</div>
                    <h3 class="card-titulo">Menú Desplegable</h3>
                    <p class="card-desc">Interactividad nativa para desplegar y ocultar submenús de navegación al hacer clic.</p>
                </div>
                <a href="ejercicio01/" class="btn-enlace">Ver Ejercicio</a>
            </div>

            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 02</div>
                    <h3 class="card-titulo">Formulario de Contacto</h3>
                    <p class="card-desc">Formulario con validación en tiempo real por medio de JavaScript para evitar campos vacíos.</p>
                </div>
                <a href="ejercicio02/" class="btn-enlace">Ver Ejercicio</a>
            </div>

            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 03</div>
                    <h3 class="card-titulo">Contador de Visitas</h3>
                    <p class="card-desc">Implementación lógica de variables de sesión en PHP para llevar el registro de accesos.</p>
                </div>
                <a href="ejercicio03/" class="btn-enlace">Ver Ejercicio</a>
            </div>

            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 04</div>
                    <h3 class="card-titulo">Juego de Adivinanzas</h3>
                    <p class="card-desc">Juego dinámico en el que el servidor genera un número aleatorio y valida tus intentos acumulados.</p>
                </div>
                <a href="ejercicio04/" class="btn-enlace">Ver Ejercicio</a>
            </div>

            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 05</div>
                    <h3 class="card-titulo">Galería de Imágenes</h3>
                    <p class="card-desc">Renderizado automático y estructurado de imágenes consumiendo arreglos de datos en PHP.</p>
                </div>
                <a href="ejercicio05/" class="btn-enlace">Ver Ejercicio</a>
            </div>

            <div class="card">
                <div>
                    <div class="card-numero">Ejercicio 06</div>
                    <h3 class="card-titulo">Sistema de Login</h3>
                    <p class="card-desc">Simulación controlada de inicio y cierre de sesión validando credenciales mediante lógica de servidor.</p>
                </div>
                <a href="ejercicio06/" class="btn-enlace">Ver Ejercicio</a>
            </div>
        </div>
    </div>

</body>
</html>
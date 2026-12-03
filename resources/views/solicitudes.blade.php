<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de solicitudes internas</title>
    <link rel="stylesheet" href="{{ asset('css/solicitudes.css') }}">
    <script src="{{ asset('js/solicitudes.js') }}" defer></script>
</head>
<body>
    <main class="contenedor">
        <h1>Gestión de solicitudes internas</h1>

        <div id="mensaje" class="mensaje" role="status" hidden></div>

        <section class="tarjeta">
            <h2>Nueva solicitud</h2>
            <form id="formulario-solicitud">
                <label for="asunto">Asunto</label>
                <input type="text" id="asunto" name="asunto" minlength="5" maxlength="100" required>
                <small class="error" data-error="asunto"></small>

                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" minlength="10" maxlength="1000" rows="4" required></textarea>
                <small class="error" data-error="descripcion"></small>

                <div class="fila">
                    <div>
                        <label for="categoria">Categoría</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Seleccione...</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->value }}">{{ $categoria->value }}</option>
                            @endforeach
                        </select>
                        <small class="error" data-error="categoria"></small>
                    </div>
                    <div>
                        <label for="prioridad">Prioridad</label>
                        <select id="prioridad" name="prioridad" required>
                            <option value="">Seleccione...</option>
                            @foreach ($prioridades as $prioridad)
                                <option value="{{ $prioridad->value }}">{{ $prioridad->value }}</option>
                            @endforeach
                        </select>
                        <small class="error" data-error="prioridad"></small>
                    </div>
                </div>

                <button type="submit" id="boton-registrar">Registrar solicitud</button>
            </form>
        </section>

        <section class="tarjeta">
            <div class="encabezado-listado">
                <h2>Solicitudes</h2>
                <label for="filtro-estado">Filtrar por estado</label>
                <select id="filtro-estado">
                    <option value="">Todos</option>
                    @foreach ($estados as $estado)
                        <option value="{{ $estado->value }}">{{ $estado->value }}</option>
                    @endforeach
                </select>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asunto</th>
                        <th>Categoría</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Creada</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="cuerpo-tabla"></tbody>
            </table>
        </section>
    </main>
</body>
</html>
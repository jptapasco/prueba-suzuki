# Gestión de solicitudes internas

Módulo web para registrar, listar, filtrar y cambiar el estado de solicitudes internas.

## Tecnologías

- PHP 8.3+ con Laravel 13
- MySQL
- Blade y JavaScript
- PHPUnit

## Requisitos

- PHP 8.3 o superior
- Composer
- MySQL o MariaDB (por ejemplo, XAMPP)

## Instalación

```bash
git clone https://github.com/jptapasco/prueba-suzuki.git
cd prueba-suzuki
composer install
cp .env.example .env
php artisan key:generate
```

Crear la base de datos:

```sql
CREATE DATABASE solicitudes_suzuki CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Revisar los datos de conexión en `.env` y luego crear la tabla con los datos de ejemplo:

```bash
php artisan migrate --seed
```

## Ejecución

```bash
php artisan serve
```

Abrir http://127.0.0.1:8000

## Endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/solicitudes` | Lista las solicitudes. Filtro opcional: `?estado=Abierta` |
| POST | `/api/solicitudes` | Crea una solicitud (siempre inicia Abierta) |
| PATCH | `/api/solicitudes/{id}/estado` | Cambia el estado |

Ejemplo para crear:

```json
{
    "asunto": "Equipo no enciende",
    "descripcion": "El computador del puesto 12 no enciende.",
    "categoria": "Soporte",
    "prioridad": "Alta"
}
```

Respuestas de error: 422 si los datos no son válidos, 404 si la solicitud no existe y 409 si el cambio de estado no está permitido.

## Pruebas

```bash
php artisan test
```

Hay una prueba que verifica que no se pueda retroceder el estado de una solicitud y que el dato no cambie en la base de datos.

## Decisiones principales

- Los estados, categorías y prioridades se manejan con enums de PHP, y la regla de transiciones está en un solo lugar (`app/Enums/EstadoSolicitud.php`).
- Las validaciones se hacen en el servidor con Form Requests.
- El estado no se puede enviar al crear una solicitud; solo cambia por el endpoint PATCH.
- Al cambiar el estado se verifica que no haya sido modificado por otro usuario al mismo tiempo.
- En la interfaz los datos se muestran con `textContent` para evitar XSS.

## Limitaciones

- No tiene autenticación.
- El listado no tiene paginación.
- No se guarda historial de cambios de estado.
- Solo hay una prueba automatizada; los demás casos se probaron con Postman.

## Uso de IA

Usé Claude como apoyo para configurar el entorno y construir el código. Revisé cada parte y probé el funcionamiento con Postman y desde la interfaz. Todos los datos son ficticios.

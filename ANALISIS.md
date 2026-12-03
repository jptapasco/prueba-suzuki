# Análisis inicial
 
## Preguntas al usuario
 
1. ¿Quién registra las solicitudes y quién puede cambiar su estado? ¿Se necesita inicio de sesión?
2. ¿Se debe guardar un historial de los cambios de estado?
3. ¿Se puede editar o eliminar una solicitud después de creada?
 
## Supuestos
 
- No hay inicio de sesión; todos los usuarios tienen los mismos permisos.
- Después de creada, solo se cambia el estado. No se editan ni se eliminan solicitudes.
- La fecha de creación la asigna el sistema.
- No se necesita paginación porque el volumen de solicitudes es bajo.
 
## Riesgos
 
1. Sin inicio de sesión, cualquier persona con acceso puede crear solicitudes o cambiar estados.
2. Dos usuarios podrían cambiar la misma solicitud al mismo tiempo. Para evitarlo, el sistema verifica el estado actual antes de guardar el cambio.
 
## Prioridades
 
1. Base de datos y reglas de negocio (estados y transiciones).
2. API con validaciones.
3. Interfaz para registrar, listar, filtrar y cambiar estados.
4. Prueba automatizada.
5. Documentación.
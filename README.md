# Centro Cultural Casa Sur — Sistema de Inscripciones a Talleres en Laravel
### Trabajo Final — PP: Producción Web (S0D34)
**Escuela Da Vinci — Segundo Cuatrimestre 2026**  
**Estudiante:** Ricardo Gabriel Díaz  
**Docente Titular:** Prof. Nicolás Ariel Calderón  
**Stack:** PHP 8.2 / Laravel 10 / Blade / API RESTful JSON / SQLite & MySQL / PHPUnit

---

## 1. Descripción del Sistema
Aplicación web integral para el **Centro Cultural Casa Sur** que permite explorar la oferta de talleres culturales, filtrar por disciplina e inscribirse en línea verificando cupos disponibles en tiempo real. Incluye un módulo de gestión (ABM completo de talleres e inscriptos), una **API RESTful pública** en `/api/*`, documentación formal (**SRS IEEE 830** y **Diagrama ER**) y una suite automatizada de pruebas.

---

## 2. Instalación y Ejecución
```bash
# 1. Clonar el repositorio
git clone https://github.com/rgabrieldiaz/TalleresCC.git
cd TalleresCC

# 2. Instalar dependencias
composer install

# 3. Configurar entorno (SQLite por defecto, zero-config)
cp .env.example .env

# 4. Generar clave de aplicación
php artisan key:generate

# 5. Crear tablas y poblar con datos de prueba (6 docentes, 16 talleres, 66 inscripciones)
php artisan migrate:fresh --seed

# 6. Iniciar servidor local
php artisan serve
```
Acceder en el navegador a **`http://127.0.0.1:8000`**.

### Cómo ejecutar los tests
```bash
php artisan test
```
*(Utiliza base de datos SQLite en memoria `:memory:` configurada en `phpunit.xml` para no alterar los datos de desarrollo).*

---

## 3. Rutas Web
| Método | URL | Controlador y Método | Nombre | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `PaginaController@inicio` | `paginas.inicio` | Presentación del centro y 3 talleres próximos |
| `GET` | `/talleres` | `PaginaController@talleres` | `paginas.talleres` | Catálogo público con filtro por categoría |
| `GET` | `/talleres/{taller}` | `PaginaController@detalle` | `paginas.detalle` | Ficha del taller y formulario de inscripción |
| `GET` | `/contacto` | `PaginaController@contacto` | `paginas.contacto` | Dirección, horarios y teléfonos |
| `GET` | `/gestion/talleres` | `TallerController@index` | `talleres.index` | Listado administrativo con inscriptos/cupo |
| `GET` | `/gestion/talleres/create` | `TallerController@create` | `talleres.create` | Formulario de alta de taller |
| `POST` | `/gestion/talleres` | `TallerController@store` | `talleres.store` | Guarda nuevo taller |
| `GET` | `/gestion/talleres/{taller}/edit` | `TallerController@edit` | `talleres.edit` | Formulario de edición |
| `PUT` | `/gestion/talleres/{taller}` | `TallerController@update` | `talleres.update` | Actualiza taller (valida RN-03) |
| `DELETE` | `/gestion/talleres/{taller}` | `TallerController@destroy` | `talleres.destroy` | Elimina taller (valida RN-04) |
| `GET` | `/gestion/talleres/{taller}/inscripciones` | `InscripcionController@index` | `inscripciones.index` | Listado de inscriptos del taller |
| `POST` | `/talleres/{taller}/inscripciones` | `InscripcionController@store` | `inscripciones.store` | Registra inscripción (valida RN-01 y RN-02) |
| `DELETE` | `/inscripciones/{inscripcion}` | `InscripcionController@destroy` | `inscripciones.destroy` | Cancela una inscripción |

---

## 4. API RESTful
Colección exportada para Thunder Client en [`docs/api/thunder-collection_talleres.json`](docs/api/thunder-collection_talleres.json). Todas las peticiones deben incluir el header `Accept: application/json`.

| Método | Endpoint | Descripción | Códigos HTTP |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/talleres` | Listado de talleres con docente y `cupos_disponibles` | `200` |
| `GET` | `/api/talleres/{taller}` | Detalle de un taller | `200`, `404` |
| `POST` | `/api/talleres` | Crear un taller | `201`, `422` |
| `PUT` | `/api/talleres/{taller}` | Modificar un taller | `200`, `404`, `422` |
| `DELETE` | `/api/talleres/{taller}` | Eliminar un taller | `204`, `404`, `409` |
| `POST` | `/api/talleres/{taller}/inscripciones` | Inscribir a un alumno | `201`, `404`, `422` |

### Ejemplos de Request y Response JSON
1. **Crear taller (`POST /api/talleres` -> `201 Created`):**
```json
// Request
{
  "docente_id": 1,
  "nombre": "Encuadernación Artesanal",
  "categoria": "Artes Plásticas",
  "dia_semana": "Viernes",
  "hora_inicio": "17:30",
  "duracion_minutos": 120,
  "cupo": 10,
  "precio": 26500,
  "fecha_inicio": "2027-01-15"
}
```
2. **Error de validación (`POST /api/talleres` -> `422 Unprocessable Content`):**
```json
{
  "message": "El nombre del taller es obligatorio. (and 6 more errors)",
  "errors": {
    "docente_id": ["Debe seleccionar un docente."],
    "nombre": ["El nombre del taller es obligatorio."],
    "cupo": ["El cupo debe estar entre 1 y 30 alumnos."]
  }
}
```
3. **Eliminar taller con inscriptos (`DELETE /api/talleres/1` -> `409 Conflict`):**
```json
{
  "message": "No se puede eliminar un taller que tiene inscripciones."
}
```

---

## 5. Documentación y Diagrama Entidad-Relación
- **Especificación de Requisitos (SRS):** [`docs/SRS.md`](docs/SRS.md)
- **Diagrama ER (fuente editable):** [`docs/der.mmd`](docs/der.mmd)

![Diagrama Entidad-Relación](docs/der.png)

---

## 6. Capturas de Pantalla
1. **Página de inicio:** ![Inicio](docs/capturas/01-inicio.png)
2. **Listado público de talleres con filtro por categoría:** ![Filtro](docs/capturas/02-talleres-filtro.png)
3. **Detalle de un taller con formulario de inscripción:** ![Detalle](docs/capturas/03-detalle-taller.png)
4. **Formulario de inscripción con errores de validación:** ![Validación](docs/capturas/04-inscripcion-validacion.png)
5. **Intento de inscripción en un taller completo:** ![Taller completo](docs/capturas/05-inscripcion-taller-completo.png)
6. **Listado de gestión de talleres con inscriptos sobre cupo:** ![Gestión](docs/capturas/06-gestion-talleres.png)
7. **Formulario de edición de un taller:** ![Edición](docs/capturas/07-editar-taller.png)
8. **Intento de eliminar un taller con inscriptos:** ![Error RN-04](docs/capturas/08-eliminar-taller-con-inscriptos.png)
9. **Listado de inscriptos de un taller:** ![Inscriptos](docs/capturas/09-listado-inscriptos.png)
10. **Cliente HTTP con respuesta 201 de la API:** ![API 201](docs/capturas/10-api-201.png)
11. **Cliente HTTP con respuesta 422 de la API:** ![API 422](docs/capturas/11-api-422.png)
12. **Salida de `php artisan test` con todos los tests en verde:** ![Tests](docs/capturas/12-artisan-test.png)

---

## 7. Video Demostrativo
- **Enlace al Video (4 a 6 min):** *(Pendiente de carga en YouTube)*

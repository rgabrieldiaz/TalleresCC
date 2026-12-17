# Especificación de Requisitos de Software (SRS)
## Sistema de Inscripciones a Talleres — Centro Cultural Casa Sur
**Estándar de referencia:** IEEE 830 / ISO/IEC/IEEE 29148 (versión simplificada)  
**Estudiante:** Ricardo Gabriel Díaz  
**Materia:** PP: Producción Web (S0D34) — Escuela Da Vinci

---

## 1. Introducción
### 1.1 Propósito
Definir los requisitos funcionales, reglas de negocio, requisitos no funcionales e interfaz de programación (API) del sistema web de gestión de talleres e inscripciones para el **Centro Cultural Casa Sur**.

### 1.2 Alcance del Sistema
El sistema permite a los visitantes consultar la oferta de talleres culturales, filtrar por disciplina e inscribirse en línea verificando cupos en tiempo real. Asimismo, brinda al personal del centro un módulo ABM de talleres, gestión de inscriptos y una API RESTful pública para integración externa.

### 1.3 Definiciones y Siglas
- **ABM:** Alta, Baja y Modificación (CRUD).
- **API:** Interfaz de Programación de Aplicaciones (RESTful JSON).
- **MVC:** Patrón Modelo-Vista-Controlador.
- **RN / RF / RNF:** Regla de Negocio / Requisito Funcional / Requisito No Funcional.

---

## 2. Descripción General
### 2.1 Perspectiva del Producto
Aplicación web monolítica desarrollada en **Laravel 10** con vistas Blade renderizadas en servidor y endpoints JSON desacoplados bajo `/api/*`.

### 2.2 Tipos de Usuario
1. **Visitante / Alumno:** Explora el catálogo, filtra por categoría, consulta cupos y se inscribe en talleres.
2. **Administración del Centro:** Crea, edita y elimina talleres; consulta el listado de inscriptos y cancela inscripciones.
3. **Cliente de la API:** Consume y opera recursos de talleres e inscripciones vía HTTP/JSON.

### 2.3 Restricciones y Supuestos
- Stack obligatorio: PHP 8.2, Laravel 10, base de datos relacional (SQLite / MySQL).
- Sin autenticación de usuarios ni roles (alcance definido por cátedra).
- Los docentes se precargan mediante seeders.

---

## 3. Requisitos Funcionales

| ID | Nombre | Descripción y Entradas | Resultado Esperado y Criterio de Aceptación |
| :--- | :--- | :--- | :--- |
| **RF-01** | **Inicio Público** | Presentación institucional y 3 talleres próximos. | HTTP 200. Muestra tarjetas con docente, horario, precio y cupos. |
| **RF-02** | **Catálogo con Filtro** | Listado de talleres con filtro opcional `?categoria=`. | HTTP 200. Filtra dinámicamente sin recargar lógica en vistas. |
| **RF-03** | **Detalle e Inscripción** | Ficha del taller + formulario (`nombre_alumno`, `email`, `telefono`). | Valida datos y RN-01/RN-02; guarda en BD y redirige con flash. |
| **RF-04** | **Listado de Gestión** | Tabla administrativa de talleres. | Muestra ocupación exacta (`inscriptos / cupo`) usando `withCount`. |
| **RF-05** | **Alta de Taller** | Formulario con `docente_id`, `nombre`, `categoria`, `dia_semana`, `hora_inicio`, `duracion_minutos`, `cupo`, `precio`, `fecha_inicio`. | Valida rangos y persiste en `talleres`; redirige con flash. |
| **RF-06** | **Edición de Taller** | Formulario precargado con `@method('PUT')`. | Valida RN-03; actualiza registro y redirige con flash. |
| **RF-07** | **Baja de Taller** | Botón eliminar con `@method('DELETE')`. | Valida RN-04; bloquea si tiene inscriptos o elimina si está vacío. |
| **RF-08** | **Gestión de Inscriptos** | Listado por taller ordenado por `created_at` + botón cancelar. | Muestra alumnos y permite baja vía `DELETE /inscripciones/{id}`. |
| **RF-09** | **API Talleres** | Endpoints `GET`, `POST`, `PUT`, `DELETE` en `/api/talleres`. | Devuelve JSON con códigos `200`, `201`, `204`, `404`, `409`, `422`. |
| **RF-10** | **API Inscripción** | Endpoint `POST /api/talleres/{taller}/inscripciones`. | Devuelve `201` si es válida o `422` ante error/RN-01/RN-02. |

---

## 4. Reglas de Negocio

- **RN-01 (Control de Cupo):** No se puede inscribir a nadie en un taller sin cupo disponible (`cupos_disponibles <= 0`). Interviene en **RF-03** y **RF-10**.
- **RN-02 (Unicidad por Email):** Un mismo email no puede inscribirse dos veces en el mismo taller (sí en talleres distintos). Respaldado por `unique(['taller_id', 'email'])`. Interviene en **RF-03** y **RF-10**.
- **RN-03 (Integridad de Cupo al Editar):** Al editar un taller, el cupo no puede quedar por debajo de la cantidad de inscriptos actuales. Interviene en **RF-06** y **RF-09**.
- **RN-04 (Protección de Borrado):** No se puede eliminar un taller que tenga inscripciones asociadas (Web: flash error; API: HTTP `409`). Interviene en **RF-07** y **RF-09**.

---

## 5. Requisitos No Funcionales

- **RNF-01 (Arquitectura MVC):** Separación estricta en modelos, controladores, Form Requests y vistas Blade.
- **RNF-02 (Rendimiento SQL):** Uso obligatorio de Eager Loading (`with('docente')`, `withCount('inscripciones')`) evitando consultas $N+1$.
- **RNF-03 (Seguridad de Formularios):** Protección `@csrf`, asignación masiva segura con `$request->validated()` y Route Model Binding.
- **RNF-04 (Contrato JSON):** La API responde `application/json` con códigos de estado HTTP semánticos.
- **RNF-05 (Portabilidad):** Levantable desde cero con `php artisan migrate:fresh --seed`.
- **RNF-06 (Calidad Verificada):** Suite automatizada en `php artisan test` con base aislada `:memory:` pasando al 100%.

---

## 6. Interfaz de la API
La especificación completa de endpoints, métodos, códigos de respuesta y ejemplos JSON se encuentra documentada en el [`README.md`](../README.md) y en la colección exportada [`docs/api/thunder-collection_talleres.json`](api/thunder-collection_talleres.json).

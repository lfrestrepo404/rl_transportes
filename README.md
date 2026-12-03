# RL Transporte de Carga — Backend

Notas generales del backend. La idea es leerlas para entender cómo está armado el proyecto, sin entrar en el código.

---

## ¿Qué es este proyecto?

Es el **"cerebro"** del sistema ERP de RL Transporte de Carga. Aquí viven las reglas del negocio (viajes, gastos, liquidaciones, etc.) y es el único que habla con la base de datos.

```
 [ Navegador ]  ←→   [ Laravel ]   ←→  [ MariaDB ]
   React            este proyecto     base de datos
 (lo que se ve)   (reglas, datos)    (donde se guarda)
```

El frontend (React) está en **otro repositorio**.

---

## Es una API

Este backend **no muestra pantallas**. Solo recibe pedidos y responde datos.

- Una **API** es un conjunto de direcciones (URLs) a las que el frontend le hace pedidos.
- Las respuestas van en **JSON** (texto con datos ordenados).
- Todas las direcciones empiezan por `/api/v1/...` (la `v1` es la versión de la API).

Ejemplo: el frontend pide `GET /api/v1/auth/me` → Laravel responde con los datos del usuario conectado.

---

## Sanctum — el portero

**¿Para qué?** Para que nadie pueda pedir información sin haber iniciado sesión.

1. El usuario envía su correo/usuario y contraseña (login).
2. Si son correctos, Sanctum le da al navegador una **cookie** (como una manilla de evento).
3. En cada pedido siguiente, Sanctum revisa la manilla. Sin ella → "no autorizado".

Es un paquete **oficial de Laravel**.

---

## Spatie Permission — los roles

**¿Para qué?** Para saber **qué tipo de usuario** es cada persona y **qué puede hacer**.

Roles del sistema:

| Rol | Qué hace (resumen) |
|---|---|
| Administrador | Gestiona todo |
| Conductor | Registra gastos, novedades y soportes de sus viajes |
| Propietario | Consulta sus cuentas y liquidaciones |

Laravel no trae dónde guardar roles; Spatie los guarda en tablas propias (`roles`, `permissions`, etc.) y da funciones listas como `assignRole()` o `hasRole()`.

Se eligió porque el requerimiento RF-SEG-002 pide que un usuario pueda tener *"un rol o conjunto de permisos según la configuración"*. Es el paquete de roles más usado en Laravel.

---

## Tecnologías

| Pieza | Versión / detalle |
|---|---|
| PHP | 8.2 |
| Laravel | 12 |
| Base de datos | MariaDB 10.4 (XAMPP) en local, base `rl_transporte` |
| Autenticación | Laravel Sanctum (modo cookie) |
| Roles | spatie/laravel-permission |

---

## Configuración importante (`.env`)

- Idioma: español. Zona horaria: **Bogotá**.
- `FRONTEND_URL`: dirección del frontend, la única autorizada para hacer pedidos.
- `ADMIN_*`: datos para crear el primer administrador.
- El `.env` **no se sube a git** (tiene contraseñas). Se sube `.env.example` como plantilla.

---

## Cómo levantarlo en local

```bash
php artisan serve --host=localhost
```

Abrir el frontend siempre con `localhost` (no `127.0.0.1`), si no la cookie de sesión no funciona.

---

## Documentación funcional

Los requerimientos, la arquitectura y la guía de diseño están en la carpeta `base de conocimiento/` (local, fuera de git).

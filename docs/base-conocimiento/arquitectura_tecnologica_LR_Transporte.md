# ARQUITECTURA TECNOLÓGICA Y DISEÑO GENERAL

## Plataforma web de gestión integral -- LR Transporte de Carga

**Versión:** 1.0\
**Estado:** Propuesta tecnológica\
**Proyecto:** LR Transporte de Carga\
**Responsable de la propuesta:** Switch Studio

------------------------------------------------------------------------

## 1. Introducción

Para el desarrollo de la plataforma de gestión integral de LR Transporte
de Carga se propone una arquitectura web basada en tecnologías modernas,
ampliamente utilizadas y adecuadas para construir aplicaciones
mantenibles, seguras y preparadas para evolucionar de acuerdo con las
necesidades de la operación.

La solución se organizará en tres componentes principales:

1.  **Frontend:** interfaz web mediante la cual los usuarios interactúan
    con la plataforma.
2.  **Backend:** componente encargado de procesar las solicitudes,
    aplicar las reglas de negocio y administrar la información.
3.  **Base de datos:** repositorio centralizado donde se almacena la
    información operativa, administrativa y financiera.

La comunicación entre el frontend y el backend se realizará mediante una
API REST. Esta separación permite mantener organizada la solución y
facilita futuras ampliaciones, como una aplicación móvil o integraciones
con otros servicios.

## 2. Stack tecnológico propuesto

  -----------------------------------------------------------------------
  Componente              Tecnología              Responsabilidad
  ----------------------- ----------------------- -----------------------
  Frontend                React                   Construcción de las
                                                  interfaces y
                                                  componentes visuales de
                                                  la plataforma.

  Lenguaje frontend       TypeScript              Incorporar tipado
                                                  estático y facilitar el
                                                  mantenimiento del
                                                  código.

  Herramienta de          Vite                    Configurar el entorno
  construcción                                    de desarrollo y generar
                                                  los archivos
                                                  optimizados para
                                                  producción.

  Backend                 PHP con Laravel         Implementar la lógica
                                                  de negocio,
                                                  validaciones, procesos
                                                  y servicios de la
                                                  aplicación.

  API                     REST API                Permitir la
                                                  comunicación entre el
                                                  frontend y el backend.

  Base de datos           MySQL                   Almacenar de forma
                                                  estructurada la
                                                  información de la
                                                  plataforma.

  Autenticación API       Laravel Sanctum         Gestionar la
                                                  autenticación y el
                                                  acceso de los usuarios
                                                  a los servicios
                                                  protegidos.

  Servidor / alojamiento  Hostinger               Alojar la aplicación y
                                                  su base de datos, de
                                                  acuerdo con las
                                                  capacidades del plan
                                                  contratado.
  -----------------------------------------------------------------------

### 2.1. Frontend -- React + TypeScript + Vite

El frontend será desarrollado con React, una biblioteca de JavaScript
orientada a la construcción de interfaces de usuario mediante
componentes reutilizables.

La aplicación se organizará por módulos y componentes, permitiendo
mantener una estructura consistente entre las diferentes pantallas,
formularios, tablas, filtros, indicadores y paneles de consulta.

TypeScript permitirá definir tipos para los datos y estructuras
utilizadas por la aplicación, facilitando la detección temprana de
errores y el mantenimiento del proyecto.

Vite se utilizará como herramienta de desarrollo y construcción. En
producción, el frontend se compilará para generar archivos estáticos que
podrán ser publicados en el alojamiento web.

**Responsabilidades principales:** - Presentar el dashboard y los
módulos del sistema. - Mostrar formularios para registrar y actualizar
información. - Consultar y visualizar tablas, indicadores y reportes. -
Validar datos básicos antes de enviarlos al servidor. - Consumir los
servicios expuestos por el backend. - Adaptar la interfaz a los
diferentes tamaños de pantalla contemplados en el diseño.

### 2.2. Backend -- PHP + Laravel

El backend será desarrollado con Laravel, un framework de PHP que
permitirá centralizar la lógica de negocio y administrar las operaciones
de la plataforma.

Se propone organizar el backend de manera modular, agrupando las
funcionalidades por dominios del negocio, por ejemplo: propietarios,
vehículos, conductores, viajes, gastos, mantenimiento, liquidaciones y
reportes.

Laravel será responsable de validar las solicitudes, aplicar las reglas
de negocio, controlar los permisos, procesar los cálculos y consultar o
actualizar la información almacenada.

**Responsabilidades principales:** - Exponer los endpoints de la API
REST. - Administrar usuarios, roles y permisos. - Validar la información
recibida desde el frontend. - Aplicar las reglas operativas y
financieras. - Gestionar documentos y archivos adjuntos. - Procesar
liquidaciones, anticipos, gastos y pagos. - Consultar y consolidar
información para reportes. - Registrar operaciones relevantes para
trazabilidad y auditoría.

### 2.3. Base de datos -- MySQL

MySQL será el motor de base de datos relacional encargado de almacenar
la información de la plataforma.

La información se organizará en estructuras relacionadas que permitan
mantener la integridad y consistencia de los datos. Por ejemplo, los
viajes se relacionarán con vehículos, conductores, propietarios,
manifiestos, remesas, gastos, anticipos y liquidaciones.

**Información principal que almacenará:** - Usuarios, roles y
permisos. - Propietarios y conductores. - Vehículos, cabezotes y
tráileres. - Documentos y fechas de vencimiento. - Asignaciones de
recursos. - Viajes, manifiestos y remesas. - Novedades y cumplidos. -
Gastos operativos y generales. - Mantenimientos y control de llantas. -
Anticipos, liquidaciones, pagos y obligaciones. - Registros de auditoría
y configuración.

La estructura definitiva de tablas y relaciones se establecerá durante
la implementación, tomando como base los requerimientos funcionales
aprobados.

## 3. Comunicación entre componentes

La comunicación principal seguirá el modelo cliente-servidor:

1.  El usuario realiza una acción desde la interfaz React.
2.  React envía una solicitud HTTP a un endpoint de la API REST.
3.  Laravel recibe la solicitud, valida la autenticación, los permisos y
    los datos.
4.  Laravel ejecuta la lógica de negocio necesaria y consulta o modifica
    MySQL.
5.  El backend devuelve una respuesta estructurada.
6.  React procesa la respuesta y actualiza la interfaz.

La base de datos no será consultada directamente desde el navegador. Las
operaciones de lectura y escritura se realizarán a través del backend.

### 3.1. Seguridad y control de acceso

La plataforma contará con autenticación y autorización centralizadas en
el backend.

Laravel Sanctum se propone para proteger los endpoints de la API y
administrar la autenticación de la aplicación. Los permisos determinarán
qué módulos y operaciones puede utilizar cada tipo de usuario.

Las contraseñas se almacenarán mediante mecanismos seguros de hash. La
comunicación en producción deberá realizarse mediante HTTPS.

------------------------------------------------------------------------

## 4. Diagramas de arquitectura y funcionamiento

Los diagramas elaborados para la propuesta representan diferentes
perspectivas del sistema. No son diagramas repetidos: cada uno responde
a una pregunta distinta y ayuda a comprender el alcance desde el negocio
hasta la implementación técnica.

### 4.1. Diagrama de contexto del sistema

**¿Qué representa?**

Muestra la plataforma como un sistema central y su relación con los
actores que interactúan directamente con ella.

**Actores contemplados:** - **Administrador:** gestiona la información,
configura los recursos, programa viajes, revisa gastos, realiza
liquidaciones y consulta reportes. - **Conductor:** registra la
información operativa que se genera durante los viajes, como novedades,
gastos, soportes y datos de la operación. - **Propietario:** puede
consultar la información financiera que le corresponda, como estados de
cuenta, liquidaciones y rentabilidad, de acuerdo con los permisos
habilitados.

**Consideración importante:** clientes, empresas despachadoras,
proveedores y talleres son fuentes de información para la operación,
pero no se consideran usuarios directos de la plataforma en el alcance
inicial. La información que se obtiene de ellos será registrada por los
usuarios autorizados, principalmente el conductor o el administrador.

**Objetivo del diagrama:** delimitar el alcance del sistema y aclarar
quién utiliza directamente la plataforma y qué tipo de información
aporta o consulta.

### 4.2. Diagrama de arquitectura funcional modular

**¿Qué representa?**

Presenta los principales módulos funcionales de la plataforma y la forma
en que se relacionan entre sí.

La gestión de viajes ocupa una posición central porque conecta los
recursos de la empresa con la operación y con los procesos financieros
posteriores.

**Módulos representados:** - Propietarios. - Vehículos y cabezotes. -
Tráileres. - Conductores. - Asignaciones de recursos. - Gestión de
viajes. - Manifiestos, remesas y cumplidos. - Gastos operativos. -
Mantenimiento y control técnico. - Anticipos y liquidaciones. - Pagos y
obligaciones. - Reportes e indicadores. - Usuarios, permisos y
configuración.

**Relaciones funcionales principales:**

-   Los propietarios se relacionan con los vehículos.
-   Los vehículos pueden asociarse a tráileres y conductores.
-   Los viajes utilizan los recursos disponibles.
-   Los manifiestos, remesas, novedades y cumplidos documentan la
    ejecución del viaje.
-   Los gastos y anticipos alimentan el control económico.
-   Las liquidaciones consolidan los valores correspondientes a cada
    operación.
-   Los pagos actualizan los saldos y estados de cuenta.
-   Los reportes consultan la información generada por los diferentes
    módulos.

**Objetivo del diagrama:** ofrecer una visión global de las capacidades
del software y mostrar que los módulos forman parte de una misma
solución integrada.

### 4.3. Diagrama de flujo de usuario -- User Flow

**¿Qué representa?**

Describe de forma simplificada la secuencia habitual de trabajo dentro
de la plataforma, desde el registro de los recursos hasta el cierre
financiero de una operación.

**Secuencia general representada:**

1.  Registrar propietario.
2.  Registrar vehículo o cabezote.
3.  Registrar tráiler.
4.  Registrar conductor.
5.  Asignar vehículo y conductor.
6.  Programar viaje.
7.  Asociar los recursos y datos del despacho.
8.  Ejecutar el viaje.
9.  Registrar gastos, anticipos y novedades.
10. Registrar el cumplido.
11. Revisar la información económica.
12. Generar la liquidación.
13. Registrar los pagos.
14. Consultar resultados y rentabilidad.

**Objetivo del diagrama:** facilitar la comprensión del proceso
operativo de principio a fin, sin entrar en detalles técnicos ni mostrar
todos los campos de cada formulario.

### 4.4. Diagrama de arquitectura tecnológica

**¿Qué representa?**

Muestra cómo se distribuyen las tecnologías propuestas y cómo se
comunican los componentes de la solución.

**Componentes representados:**

-   **React + TypeScript + Vite:** interfaz web ejecutada en el
    navegador del usuario.
-   **API REST:** canal de comunicación entre el frontend y el backend.
-   **Laravel + PHP:** servidor de aplicación encargado de la lógica de
    negocio, validaciones, autenticación y procesamiento.
-   **MySQL:** almacenamiento centralizado de la información.
-   **Hostinger:** entorno de alojamiento propuesto para publicar la
    aplicación y administrar sus servicios.

**Flujo técnico:**

`Usuario → Navegador / React → API REST / Laravel → MySQL`

Las respuestas regresan desde Laravel hacia React para actualizar la
información presentada al usuario.

**Objetivo del diagrama:** explicar la estructura técnica de la solución
y justificar la separación entre interfaz, lógica de negocio y
almacenamiento.

------------------------------------------------------------------------

## 5. Estrategia de despliegue en Hostinger

Se propone utilizar un servicio de alojamiento Hostinger compatible con
PHP, Laravel y MySQL, sujeto a la validación de los recursos y
restricciones del plan contratado.

La publicación se realizará de la siguiente manera:

### 5.1. Publicación del frontend

1.  El proyecto React se desarrolla y prueba en el entorno local.
2.  Se ejecuta el proceso de compilación de Vite.
3.  Se generan los archivos estáticos optimizados.
4.  Los archivos compilados se publican en el directorio web
    correspondiente.

Por tratarse de archivos estáticos, el servidor de producción no
necesita ejecutar React ni mantener un proceso Node.js para atender las
solicitudes del navegador.

### 5.2. Publicación del backend

1.  Se prepara el proyecto Laravel para producción.
2.  Se instalan las dependencias requeridas.
3.  Se configura el archivo de entorno con las credenciales y parámetros
    de producción.
4.  Se configura el servidor para que el directorio público expuesto sea
    `public/`.
5.  Se configura la conexión con MySQL.
6.  Se publican y prueban los endpoints de la API.

El código interno de Laravel y sus archivos de configuración no deben
quedar expuestos directamente desde el directorio público.

### 5.3. Base de datos y configuración

-   Crear la base de datos MySQL y su usuario.
-   Configurar las credenciales en el entorno de Laravel.
-   Ejecutar las migraciones del proyecto.
-   Configurar el almacenamiento de archivos y documentos.
-   Habilitar HTTPS.
-   Configurar tareas programadas necesarias, si el plan de alojamiento
    lo permite.

**Nota técnica:** la configuración exacta de rutas, dominios,
subdominios y reglas del servidor dependerá del plan y de la
configuración disponible en Hostinger. Antes de contratar o publicar se
debe verificar que el servicio elegido soporte los requisitos de la
versión de Laravel utilizada, extensiones PHP, acceso SSH o Composer y
tareas programadas requeridas.

### 5.4. Consideraciones para crecimiento

La arquitectura permite ampliar la plataforma progresivamente. Si el
volumen de operaciones o los procesos automáticos superan los recursos
del alojamiento compartido, se podrá evaluar una migración a un VPS u
otra infraestructura con mayor capacidad.

Esta evolución no implica que la primera versión deba implementarse como
microservicios. La propuesta inicial es una aplicación modular con un
backend Laravel centralizado y una interfaz React separada.

------------------------------------------------------------------------

## 6. Organización del código

Se recomienda organizar el desarrollo por módulos funcionales para
mantener una estructura clara.

### Frontend -- organización orientativa

-   `auth`: inicio de sesión y control de acceso visual.
-   `dashboard`: indicadores y resumen de operación.
-   `propietarios`: formularios, listados y estados de cuenta.
-   `vehiculos`: cabezotes, tráileres y documentación.
-   `conductores`: información y asignaciones.
-   `viajes`: programación, seguimiento, manifiestos y cumplidos.
-   `gastos`: gastos operativos y generales.
-   `mantenimiento`: mantenimientos y llantas.
-   `finanzas`: anticipos, liquidaciones, pagos y obligaciones.
-   `reportes`: consultas, indicadores y exportaciones.
-   `shared`: componentes reutilizables, servicios y utilidades.

### Backend -- organización orientativa

-   Autenticación y usuarios.
-   Propietarios.
-   Vehículos y tráileres.
-   Conductores.
-   Asignaciones.
-   Viajes y manifiestos.
-   Gastos y anticipos.
-   Mantenimiento.
-   Liquidaciones y pagos.
-   Reportes.
-   Auditoría y configuración.

La organización definitiva se ajustará a las convenciones de Laravel y a
las necesidades identificadas durante el desarrollo.

------------------------------------------------------------------------

## 7. Beneficios de la arquitectura propuesta

-   **Separación de responsabilidades:** la interfaz, la lógica de
    negocio y los datos tienen funciones diferenciadas.
-   **Mantenibilidad:** el código se organiza por componentes y módulos
    funcionales.
-   **Reutilización:** los componentes de interfaz y los servicios del
    backend pueden aprovecharse en distintas funcionalidades.
-   **Control centralizado:** las reglas de negocio y los permisos se
    administran desde Laravel.
-   **Integridad de la información:** MySQL permite estructurar las
    relaciones entre viajes, recursos y movimientos financieros.
-   **Evolución:** la API REST facilita incorporar nuevos clientes de
    software o integraciones en el futuro.
-   **Despliegue práctico:** React se publica como archivos compilados y
    Laravel funciona sobre el entorno PHP del alojamiento compatible.

## 8. Alcance y consideraciones

La arquitectura descrita corresponde a la propuesta técnica inicial. No
implica que todas las integraciones o capacidades futuras estén
incluidas en la primera entrega.

No se consideran confirmadas, salvo aprobación posterior: - Integración
automática con sistemas externos de manifiestos. - Lectura automática de
documentos mediante OCR. - Integración con GPS o seguimiento
satelital. - Integraciones bancarias o conciliación automática. -
Aplicación móvil nativa. - Arquitectura de microservicios.

Estas capacidades podrán evaluarse como ampliaciones si la operación y
el presupuesto lo requieren.

## 9. Resumen de arquitectura

La plataforma LR Transporte de Carga se desarrollará como una aplicación
web con frontend React + TypeScript + Vite, backend PHP + Laravel, API
REST y base de datos MySQL.

La solución se alojará inicialmente en un entorno Hostinger compatible
con los requerimientos técnicos de Laravel. La arquitectura modular
permitirá centralizar la gestión operativa, administrativa y financiera,
manteniendo una separación clara entre la experiencia de usuario, los
procesos de negocio y el almacenamiento de información.

------------------------------------------------------------------------

**Fin del documento.**

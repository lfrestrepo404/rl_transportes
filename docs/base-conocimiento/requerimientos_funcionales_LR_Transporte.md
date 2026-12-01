# ESPECIFICACIÓN DE REQUERIMIENTOS FUNCIONALES

## Plataforma de Gestión Integral -- LR Transporte de Carga

**Versión:** 1.0\
**Estado:** Borrador para validación\
**Tipo de solución:** Aplicación web\
**Arquitectura propuesta:** React + TypeScript, Laravel, MySQL y API
REST.

------------------------------------------------------------------------

## 1. Propósito y alcance

Este documento especifica los requerimientos funcionales identificados
para la plataforma de gestión integral de LR Transporte de Carga. La
especificación se construye a partir del alcance funcional previamente
consolidado, las notas manuscritas de la cliente, la hoja de control de
viajes en Excel y el manifiesto electrónico de carga aportado como
referencia.

La plataforma contempla la administración de recursos, la operación de
viajes, el registro documental, el control de gastos, el mantenimiento
de vehículos, las liquidaciones, los pagos y la generación de reportes.

> **Nota de alcance:** el documento original que contenía
> aproximadamente 422 requerimientos no se encontraba disponible para
> una nueva lectura durante la elaboración de esta versión. Por tanto,
> esta especificación se basa en la información efectivamente disponible
> y no constituye una trazabilidad verificada requisito por requisito
> con aquel archivo.

## 2. Convenciones

Cada requerimiento incluye, según corresponda:

-   **Identificador:** código único.
-   **Descripción:** comportamiento esperado del sistema.
-   **Actor:** usuario o rol que ejecuta la operación.
-   **Precondiciones:** condiciones necesarias antes de ejecutar la
    funcionalidad.
-   **Datos de entrada:** información que debe capturarse o consultarse.
-   **Reglas de negocio:** validaciones y restricciones.
-   **Dependencias:** módulos o registros relacionados.
-   **Postcondiciones:** resultado esperado después de la operación.
-   **Prioridad:** importancia relativa para la primera versión.

Las prioridades se proponen como orientación inicial y deberán
confirmarse con la cliente. Las fórmulas financieras que no están
completamente definidas se marcan como pendientes de validación.

------------------------------------------------------------------------

# 3. Requerimientos funcionales

## 3.1. Gestión de usuarios y acceso

### RF-SEG-001. Autenticación de usuarios

**Descripción:** El sistema debe permitir que los usuarios autorizados
ingresen a la plataforma mediante credenciales individuales.

**Actor:** Administrador, conductor y demás usuarios autorizados.

**Precondiciones:** - El usuario debe estar registrado. - La cuenta debe
encontrarse activa.

**Datos de entrada:** - Correo electrónico o nombre de usuario. -
Contraseña.

**Reglas de negocio:** - Las credenciales deben validarse contra la
información almacenada. - Las contraseñas deben almacenarse de forma
segura. - Las cuentas inactivas no podrán iniciar sesión.

**Dependencias:** RF-SEG-002.

**Postcondiciones:** - El usuario accede a la plataforma. - Se habilitan
únicamente las funcionalidades permitidas para su rol. - Se registra el
evento de inicio de sesión.

**Prioridad:** Alta.

### RF-SEG-002. Administración de usuarios y permisos

**Descripción:** El sistema debe permitir crear, consultar, modificar,
activar y desactivar usuarios, asignándoles roles y permisos de acceso.

**Actor:** Administrador.

**Precondiciones:** - El administrador debe tener permisos de gestión de
usuarios.

**Datos de entrada:** - Nombre completo. - Tipo y número de
identificación. - Correo electrónico. - Teléfono. - Usuario y contraseña
inicial. - Rol asignado. - Estado de la cuenta.

**Reglas de negocio:** - Cada usuario debe tener una identificación de
acceso única. - Un usuario puede tener un rol o conjunto de permisos
según la configuración. - La desactivación de una cuenta no debe
eliminar sus registros históricos.

**Dependencias:** RF-SEG-001.

**Postcondiciones:** - El usuario queda registrado o actualizado. - Sus
permisos determinan las operaciones que puede realizar.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.2. Gestión de propietarios

### RF-PRO-001. Registro y administración de propietarios

**Descripción:** El sistema debe permitir administrar la información
personal, de contacto, identificación y documentación de los
propietarios vinculados a la empresa.

**Actor:** Administrador.

**Precondiciones:** - El usuario debe tener permisos administrativos.

**Datos de entrada:** - Tipo de identificación. - Número de
identificación o NIT. - Nombres. - Apellidos. - Fecha de nacimiento. -
Fecha de expedición del documento. - Dirección. - Ciudad. - Teléfono
celular. - Correo electrónico. - RUT. - Información de seguridad social,
cuando aplique. - Certificación bancaria. - Documentos adjuntos. -
Estado del propietario.

**Reglas de negocio:** - La identificación debe ser única. - El sistema
debe permitir editar los datos personales. - Los documentos deben poder
adjuntarse y consultarse. - Debe ser posible identificar documentos
pendientes o próximos a vencer cuando tengan fecha de vencimiento. - La
información histórica relacionada con viajes y pagos debe conservarse
aunque el propietario sea desactivado.

**Dependencias:** Ninguna para el registro inicial.

**Postcondiciones:** - El propietario queda disponible para asociarse a
vehículos y consultar sus movimientos económicos.

**Prioridad:** Alta.

### RF-PRO-002. Consulta de información financiera del propietario

**Descripción:** El sistema debe permitir consultar el historial de
viajes, ingresos, gastos, liquidaciones, pagos y saldos asociados a cada
propietario.

**Actor:** Administrador y propietario autorizado.

**Precondiciones:** - El propietario debe estar registrado. - Deben
existir movimientos relacionados con él.

**Datos de consulta:** - Propietario. - Vehículo asociado. - Periodo de
consulta. - Viajes relacionados. - Ingresos. - Gastos. -
Liquidaciones. - Pagos realizados. - Saldos pendientes.

**Reglas de negocio:** - Los movimientos deben estar asociados a su
origen. - Los valores deben distinguirse entre proyectados y
efectivamente pagados. - Los reportes deben permitir consultar periodos
mensuales y anuales.

**Dependencias:** RF-PRO-001, gestión de vehículos, viajes y módulo
financiero.

**Postcondiciones:** - Se presenta el estado de cuenta del
propietario. - Se puede consultar el detalle de cada movimiento.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.3. Gestión de vehículos y tráileres

### RF-VEH-001. Registro y administración de vehículos o cabezotes

**Descripción:** El sistema debe permitir registrar y administrar los
vehículos de carga vinculados a la operación.

**Actor:** Administrador.

**Precondiciones:** - El usuario debe tener permisos de
administración. - El propietario debe encontrarse registrado para
asociarlo al vehículo, cuando corresponda.

**Datos de entrada:** - Placa. - Marca. - Modelo. - Año. - Tipo o
configuración del vehículo. - Peso vacío. - Propietario. - Fecha de
adquisición. - Fecha de inicio de vinculación. - Fecha de finalización
de vinculación, si aplica. - Estado del vehículo. - Observaciones.

**Reglas de negocio:** - La placa debe ser única. - El vehículo puede
asociarse a un propietario. - Se debe conservar el historial de
propietarios o vinculaciones cuando cambie la titularidad. - Un vehículo
inactivo no debe estar disponible para nuevas asignaciones. - El sistema
debe permitir consultar el historial de operaciones del vehículo.

**Dependencias:** RF-PRO-001.

**Postcondiciones:** - El vehículo queda registrado y disponible para la
asignación de tráileres, conductores y viajes, según su estado.

**Prioridad:** Alta.

### RF-VEH-002. Administración de documentación del vehículo

**Descripción:** El sistema debe permitir registrar, adjuntar y
consultar los documentos legales y operativos asociados a cada vehículo.

**Actor:** Administrador.

**Precondiciones:** - El vehículo debe estar registrado.

**Datos de entrada:** - Tipo de documento. - Número del documento. -
Compañía o entidad emisora. - Fecha de expedición. - Fecha de
vencimiento. - Archivo digital. - Observaciones.

**Documentos contemplados:** - Tarjeta de propiedad. - SOAT. - Revisión
técnico-mecánica. - Póliza todo riesgo. - Otros documentos
configurables.

**Reglas de negocio:** - Un documento puede reemplazarse conservando su
historial. - El sistema debe calcular los días restantes para su
vencimiento. - Debe generar alertas de vencimiento, incluyendo una
alerta configurable con un mes de anticipación. - Los documentos
vencidos deben identificarse visualmente. - Se debe permitir descargar
los archivos adjuntos.

**Dependencias:** RF-VEH-001.

**Postcondiciones:** - El documento queda asociado al vehículo. - Su
estado de vigencia puede consultarse desde la ficha del vehículo.

**Prioridad:** Alta.

### RF-VEH-003. Registro y administración de tráileres o semirremolques

**Descripción:** El sistema debe permitir registrar y administrar los
tráileres utilizados en las operaciones de transporte.

**Actor:** Administrador.

**Precondiciones:** - El usuario debe contar con permisos
administrativos. - El propietario debe estar registrado cuando se
requiera su asociación.

**Datos de entrada:** - Placa del tráiler. - Propietario. - Marca. -
Modelo. - Tipo o configuración. - Fecha de adquisición. - Estado. -
Documentación. - Observaciones.

**Reglas de negocio:** - La placa debe ser única. - El tráiler debe
poder asociarse a un cabezote. - Se debe permitir cambiar la asociación
entre tráileres y vehículos. - Los cambios deben conservar un historial
de asignaciones. - Un tráiler inactivo no debe estar disponible para
nuevas asignaciones.

**Dependencias:** RF-PRO-001 y RF-VEH-001.

**Postcondiciones:** - El tráiler queda registrado y disponible para su
asignación.

**Prioridad:** Alta.

### RF-VEH-004. Control de asignaciones de vehículos y tráileres

**Descripción:** El sistema debe permitir asociar y cambiar los
tráileres asignados a los vehículos, registrando la vigencia de cada
relación.

**Actor:** Administrador.

**Precondiciones:** - El vehículo y el tráiler deben estar registrados y
activos.

**Datos de entrada:** - Vehículo. - Tráiler. - Fecha de inicio de
asignación. - Fecha de finalización. - Observaciones.

**Reglas de negocio:** - El sistema debe conservar el historial de
asignaciones. - No se deben generar asignaciones simultáneas
incompatibles. - La asignación vigente debe poder consultarse desde
ambos registros.

**Dependencias:** RF-VEH-001 y RF-VEH-003.

**Postcondiciones:** - Se registra la relación entre vehículo y
tráiler. - El historial queda disponible para consultas.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.4. Gestión de conductores

### RF-CON-001. Registro y administración de conductores

**Descripción:** El sistema debe permitir registrar, consultar,
modificar y desactivar conductores vinculados a la operación.

**Actor:** Administrador.

**Precondiciones:** - El usuario debe tener permisos administrativos.

**Datos de entrada:** - Tipo de identificación. - Número de
identificación. - Nombres y apellidos. - Fecha de nacimiento. -
Dirección. - Ciudad. - Teléfono. - Correo electrónico. - Fecha de
ingreso. - Estado del conductor. - Información adicional de contacto.

**Reglas de negocio:** - La identificación debe ser única. - Los datos
personales deben poder actualizarse. - El sistema debe conservar el
historial de viajes y pagos aunque el conductor sea desactivado. - Debe
permitirse consultar la información de seguridad social cuando aplique.

**Dependencias:** Ninguna para el registro inicial.

**Postcondiciones:** - El conductor queda registrado y disponible para
asignaciones.

**Prioridad:** Alta.

### RF-CON-002. Administración de documentación del conductor

**Descripción:** El sistema debe permitir registrar y controlar la
documentación requerida para la operación de cada conductor.

**Actor:** Administrador.

**Precondiciones:** - El conductor debe estar registrado.

**Datos de entrada:** - Tipo de documento. - Número. - Fecha de
expedición. - Fecha de vencimiento. - Archivo adjunto. - Observaciones.

**Documentos contemplados:** - Cédula. - Licencia de conducción. -
Soportes de seguridad social. - Otros documentos configurables.

**Reglas de negocio:** - La licencia debe mostrar su fecha de
vencimiento. - El sistema debe permitir alertas de vencimiento. - Se
debe permitir reemplazar documentos conservando el historial. - Los
documentos vencidos deben identificarse.

**Dependencias:** RF-CON-001.

**Postcondiciones:** - Los documentos quedan asociados al conductor y
disponibles para consulta.

**Prioridad:** Alta.

### RF-CON-003. Asignación de conductores a vehículos

**Descripción:** El sistema debe permitir asignar conductores a
vehículos, registrando las fechas de vigencia de cada asignación.

**Actor:** Administrador.

**Precondiciones:** - El conductor debe estar registrado y activo. - El
vehículo debe estar registrado y activo. - La documentación requerida
debe encontrarse vigente, según las reglas que defina la empresa.

**Datos de entrada:** - Conductor. - Vehículo. - Fecha de inicio. -
Fecha de finalización. - Observaciones.

**Reglas de negocio:** - Se debe conservar el historial de
asignaciones. - Debe poder cambiarse el conductor asignado. - El sistema
debe advertir sobre conflictos de asignación. - Se debe poder consultar
qué conductor estaba asociado a un vehículo en una fecha determinada.

**Dependencias:** RF-CON-001 y RF-VEH-001.

**Postcondiciones:** - La asignación queda registrada. - El conductor
puede ser seleccionado en la programación de viajes.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.5. Gestión de viajes y manifiestos

### RF-VIA-001. Registro y programación de viajes

**Descripción:** El sistema debe permitir crear y programar viajes de
transporte de carga, asociando la información comercial, operativa y
logística correspondiente.

**Actor:** Administrador.

**Precondiciones:** - Debe existir al menos un vehículo activo. - Debe
existir un conductor activo. - El vehículo debe tener una asignación
válida. - Deben estar disponibles los datos básicos necesarios para
programar el viaje.

**Datos de entrada:** - Número interno del viaje. - Número de
manifiesto. - Empresa transportadora o despachadora. - Fecha de inicio
del viaje. - Fecha de finalización estimada. - Lugar de origen. -
Municipio intermedio, si aplica. - Destino. - Cliente o empresa
contratante. - Vehículo y placa. - Tráiler o semirremolque. -
Conductor. - Propietario. - Valor total del viaje. - Fecha programada de
pago. - Estado del viaje. - Observaciones.

**Reglas de negocio:** - El sistema debe permitir registrar viajes de
diferentes empresas. - Se debe poder consultar y seleccionar vehículos y
conductores registrados. - Un vehículo o conductor con una asignación
incompatible debe generar una advertencia. - Los viajes deben tener un
estado operativo. - El sistema debe permitir registrar viajes con más de
un lugar de cargue o descargue cuando la operación lo requiera.

**Dependencias:** RF-VEH-001, RF-VEH-003, RF-CON-001 y RF-CON-003.

**Postcondiciones:** - El viaje queda registrado. - Se genera una ficha
de viaje con identificador único. - Los recursos quedan asociados al
viaje.

**Prioridad:** Alta.

### RF-VIA-002. Registro de información del manifiesto

**Descripción:** El sistema debe permitir registrar la información
contenida en el manifiesto electrónico de carga y asociarla al viaje
correspondiente.

**Actor:** Administrador o usuario autorizado.

**Precondiciones:** - El viaje debe estar registrado. - Debe existir
información del despacho.

**Datos de entrada:** - Número de manifiesto. - Número de planilla. -
Número de autorización. - Fecha y hora de radicación. - Fecha de
expedición. - Tipo de manifiesto. - Origen. - Municipio intermedio. -
Destino. - Titular del manifiesto. - Documento de identificación del
titular. - Datos del vehículo. - Datos del conductor. - Datos del
poseedor o tenedor. - Número de remesa. - Unidad de medida. - Cantidad
de mercancía. - Naturaleza de la mercancía. - Empaque o producto. -
Identificación y razón social del remitente. - Identificación y razón
social del destinatario. - Lugar de cargue y descargue. - Dueño de la
póliza, cuando aplique. - Archivo del manifiesto.

**Reglas de negocio:** - El manifiesto debe estar asociado a un viaje. -
Los datos del vehículo y conductor deben poder compararse con los
recursos asignados al viaje. - Debe permitirse adjuntar el manifiesto
electrónico original en PDF. - Se debe conservar el documento original
para consulta y descarga. - El sistema debe permitir registrar los datos
del manifiesto manualmente o a partir de una carga documental, si se
implementa lectura automática.

**Dependencias:** RF-VIA-001, RF-VEH-001 y RF-CON-001.

**Postcondiciones:** - El manifiesto queda vinculado al viaje. - La
información documental puede consultarse desde la ficha del viaje.

**Prioridad:** Alta.

### RF-VIA-003. Registro de valores económicos del manifiesto

**Descripción:** El sistema debe permitir registrar los valores
económicos que aparecen en el manifiesto electrónico y consultar su
composición.

**Actor:** Administrador o usuario autorizado.

**Precondiciones:** - El viaje debe tener un manifiesto asociado o
información económica suministrada.

**Datos de entrada:** - Valor total del viaje. - Retención en la
fuente. - Retención ICA. - FOPAT. - Valor neto a pagar. - Anticipo. -
Saldo a pagar. - Lugar de pago. - Fecha indicada para el pago. - Cargue
pagado por. - Descargue pagado por.

**Reglas de negocio:** - Los valores originales del manifiesto deben
conservarse. - El sistema debe diferenciar el valor total del viaje del
valor neto a pagar. - Los valores calculados deben poder contrastarse
con los registrados en el documento. - Cualquier diferencia debe poder
identificarse y revisarse. - No se debe asumir que el anticipo del
manifiesto equivale al anticipo entregado al conductor.

**Dependencias:** RF-VIA-002.

**Postcondiciones:** - La información económica queda asociada al viaje
y disponible para el control financiero.

**Prioridad:** Alta.

### RF-VIA-004. Registro de remesas y mercancía

**Descripción:** El sistema debe permitir registrar una o varias remesas
relacionadas con un viaje.

**Actor:** Administrador o usuario autorizado.

**Precondiciones:** - El viaje debe estar registrado.

**Datos de entrada:** - Número de remesa. - Unidad de medida. -
Cantidad. - Naturaleza. - Tipo de empaque. - Descripción del producto. -
Remitente. - Identificación del remitente. - Destinatario. -
Identificación del destinatario. - Lugar de cargue. - Lugar de
descargue. - Dueño de póliza, cuando aplique.

**Reglas de negocio:** - Un viaje puede tener una o varias remesas. -
Cada remesa debe quedar vinculada a su viaje. - Se debe conservar el
historial de remesas registradas. - La información debe poder
consultarse en la ficha del viaje.

**Dependencias:** RF-VIA-001 y RF-VIA-002.

**Postcondiciones:** - Las remesas quedan registradas y asociadas al
viaje.

**Prioridad:** Alta.

### RF-VIA-005. Registro de tiempos de cargue y descargue

**Descripción:** El sistema debe permitir registrar los tiempos pactados
y reales de las operaciones de cargue y descargue, de acuerdo con el
anexo del manifiesto.

**Actor:** Conductor o usuario autorizado.

**Precondiciones:** - El viaje debe estar registrado. - Debe existir
información del manifiesto o de la remesa.

**Datos de entrada:** - Número de remesa. - Horas pactadas para
cargue. - Horas pactadas para descargue. - Fecha y hora de llegada al
lugar de cargue. - Fecha y hora de salida del lugar de cargue. - Fecha y
hora de llegada al lugar de descargue. - Fecha y hora de salida del
lugar de descargue. - Soportes o fotografías, si se requieren. -
Observaciones.

**Reglas de negocio:** - Los tiempos deben conservar su secuencia
cronológica. - Se debe permitir registrar información parcial mientras
el viaje se encuentra en ejecución. - Se debe poder identificar cuánto
tiempo transcurrió en cada operación. - Los datos deben estar asociados
a la remesa correspondiente.

**Dependencias:** RF-VIA-001 y RF-VIA-004.

**Postcondiciones:** - Los tiempos quedan registrados en el historial
operativo del viaje.

**Prioridad:** Media.

### RF-VIA-006. Actualización del estado y novedades del viaje

**Descripción:** El sistema debe permitir actualizar el estado de un
viaje y registrar las novedades que se presenten durante su ejecución.

**Actor:** Conductor y administrador.

**Precondiciones:** - El viaje debe estar registrado. - El usuario debe
tener acceso al viaje.

**Datos de entrada:** - Estado del viaje. - Fecha y hora de la
novedad. - Tipo de novedad. - Descripción. - Ubicación o lugar. -
Fotografías y archivos de soporte. - Usuario que registra.

**Estados iniciales propuestos:** - Programado. - En ejecución. -
Finalizado. - Con novedad. - Cancelado.

**Reglas de negocio:** - Cada cambio de estado debe conservar fecha,
hora y usuario. - Las novedades deben quedar asociadas al viaje. - El
sistema debe conservar el historial de novedades. - Los estados
definitivos deben estar sujetos a las reglas de cierre que defina la
empresa.

**Dependencias:** RF-VIA-001.

**Postcondiciones:** - El estado del viaje se actualiza. - La novedad
queda registrada y disponible para seguimiento.

**Prioridad:** Alta.

### RF-VIA-007. Registro del cumplido del viaje

**Descripción:** El sistema debe permitir registrar el cumplimiento de
un viaje una vez finalizada la operación de transporte.

**Actor:** Conductor y administrador.

**Precondiciones:** - El viaje debe encontrarse en ejecución o pendiente
de cierre. - Debe existir evidencia de finalización de la operación.

**Datos de entrada:** - Fecha y hora de finalización. - Lugar de
descargue. - Confirmación de entrega. - Soporte del cumplido. -
Fotografías. - Observaciones. - Usuario que registra.

**Reglas de negocio:** - Se debe permitir adjuntar el soporte del
cumplido. - El cumplido debe quedar asociado al viaje y sus remesas. -
Debe poder descargarse posteriormente. - El administrador debe poder
revisar y validar la información antes de cerrar el viaje.

**Dependencias:** RF-VIA-001, RF-VIA-004 y RF-VIA-006.

**Postcondiciones:** - El cumplido queda registrado. - El viaje puede
pasar al proceso de revisión y liquidación, según las reglas de la
empresa.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.6. Gestión de gastos y anticipos

### RF-GAS-001. Registro de gastos asociados a viajes

**Descripción:** El sistema debe permitir registrar los gastos
operativos generados durante la ejecución de un viaje, asociándolos al
vehículo y al viaje correspondiente.

**Actor:** Conductor y administrador.

**Precondiciones:** - El viaje debe estar registrado. - El usuario debe
tener permisos para registrar gastos.

**Datos de entrada:** - Viaje. - Vehículo. - Fecha del gasto. -
Categoría. - Concepto. - Valor. - Lugar. - Proveedor, si aplica. -
Responsable del pago. - Soporte o comprobante. - Observaciones.

**Categorías iniciales identificadas:** - Combustible. - Peajes. -
Cargue. - Descargue. - Parqueadero. - Lavado. - Engrase. -
Montallantas. - Repuestos. - Otros gastos del viaje.

**Reglas de negocio:** - Cada gasto debe quedar asociado al viaje. - El
sistema debe permitir registrar varios gastos por viaje. - Los gastos
deben contar con soporte adjunto cuando exista. - Se debe identificar
quién registró el gasto. - El total de gastos del viaje debe
actualizarse en sus consultas financieras. - El sistema debe permitir
modificar o anular registros bajo permisos autorizados, conservando
auditoría.

**Dependencias:** RF-VIA-001 y RF-VEH-001.

**Postcondiciones:** - El gasto queda registrado. - El valor se
incorpora al total de gastos del viaje.

**Prioridad:** Alta.

### RF-GAS-002. Registro de gastos generales del vehículo

**Descripción:** El sistema debe permitir registrar gastos asociados al
funcionamiento y sostenimiento de un vehículo que no correspondan
directamente a un viaje específico.

**Actor:** Administrador.

**Precondiciones:** - El vehículo debe estar registrado.

**Datos de entrada:** - Vehículo o placa. - Fecha. - Categoría. -
Concepto. - Valor. - Lugar o proveedor. - Soporte. - Observaciones.

**Categorías identificadas:** - Revisión de frenos. - Reparación de
motor. - Filtros. - Transmisión. - Filtro de trampa. - Calibración de
motor. - Filtro de combustible. - Escáner. - Cambio de aceite. -
Llantas. - Otros gastos generales.

**Reglas de negocio:** - Los gastos deben quedar asociados al
vehículo. - Se debe permitir consultar gastos por periodo. - Los gastos
generales deben diferenciarse de los gastos de viaje. - Debe poder
consultarse el historial de gastos del vehículo. - Se debe permitir
registrar gastos recurrentes o periódicos, cuando corresponda.

**Dependencias:** RF-VEH-001.

**Postcondiciones:** - El gasto queda registrado en el historial
económico del vehículo.

**Prioridad:** Alta.

### RF-GAS-003. Registro de anticipos de empresa y conductor

**Descripción:** El sistema debe permitir registrar los anticipos
relacionados con un viaje, diferenciando los entregados por la empresa y
los entregados al conductor.

**Actor:** Administrador y conductor autorizado.

**Precondiciones:** - El viaje debe estar registrado. - El conductor
debe estar asociado al viaje.

**Datos de entrada:** - Viaje. - Tipo de anticipo. - Responsable que
entrega. - Beneficiario. - Fecha. - Valor. - Medio de entrega. -
Soporte. - Observaciones.

**Tipos identificados:** - Anticipo entregado por la empresa. - Anticipo
entregado al conductor.

**Reglas de negocio:** - Los dos tipos de anticipo deben manejarse por
separado. - Cada movimiento debe tener fecha, valor y responsable. - Se
debe conservar el historial de anticipos. - Los anticipos deben poder
consultarse desde el viaje y desde el estado de cuenta
correspondiente. - El anticipo no debe contabilizarse automáticamente
como gasto si su naturaleza es la de un valor entregado para
legalización.

**Dependencias:** RF-VIA-001 y RF-CON-001.

**Postcondiciones:** - El anticipo queda registrado y disponible para
conciliación y liquidación.

**Prioridad:** Alta.

------------------------------------------------------------------------

## 3.7. Control técnico y mantenimiento

### RF-MAN-001. Registro de mantenimientos y reparaciones

**Descripción:** El sistema debe permitir registrar mantenimientos
preventivos y correctivos realizados a los vehículos.

**Actor:** Administrador y usuario autorizado.

**Precondiciones:** - El vehículo debe estar registrado.

**Datos de entrada:** - Vehículo. - Fecha. - Tipo de mantenimiento. -
Concepto o reparación. - Taller o proveedor. - Lugar. - Valor. -
Kilometraje. - Descripción. - Soporte o factura. - Próxima fecha o
kilometraje de revisión, si aplica.

**Reglas de negocio:** - Cada mantenimiento debe quedar asociado al
vehículo. - Debe conservarse el historial de reparaciones. - Se debe
permitir registrar mantenimientos programados. - Los costos deben poder
consultarse por vehículo y periodo.

**Dependencias:** RF-VEH-001 y RF-GAS-002.

**Postcondiciones:** - El mantenimiento queda registrado en el historial
técnico y económico del vehículo.

**Prioridad:** Media.

### RF-MAN-002. Control de llantas

**Descripción:** El sistema debe permitir registrar y controlar las
llantas instaladas en cabezotes y tráileres, incluyendo su ubicación y
movimientos.

**Actor:** Administrador.

**Precondiciones:** - El vehículo o tráiler debe estar registrado.

**Datos de entrada:** - Vehículo o tráiler. - Identificación de la
llanta. - Marca. - Fecha de instalación. - Kilometraje inicial. -
Posición. - Estado. - Fecha de retiro. - Kilometraje final. - Motivo de
retiro. - Valor. - Observaciones.

**Ubicaciones identificadas:** - Delantera izquierda y derecha. -
Posiciones de pacha. - Posiciones de tráiler. - Posiciones internas y
externas, según la configuración.

**Reglas de negocio:** - El sistema debe permitir consultar la ubicación
actual de cada llanta. - Se debe conservar el historial de instalación,
retiro y reubicación. - Debe poder consultarse el kilometraje recorrido
por cada llanta. - El sistema debe permitir registrar renovaciones,
cambios o reencauchados. - Las posiciones disponibles deben depender de
la configuración del vehículo o tráiler.

**Dependencias:** RF-VEH-001 y RF-VEH-003.

**Postcondiciones:** - La ubicación y el historial de cada llanta quedan
actualizados.

**Prioridad:** Media.

------------------------------------------------------------------------

## 3.8. Liquidaciones y control financiero

### RF-FIN-001. Consolidación económica de un viaje

**Descripción:** El sistema debe consolidar la información económica de
cada viaje para determinar sus valores proyectados, costos, pagos y
resultados.

**Actor:** Administrador.

**Precondiciones:** - El viaje debe estar registrado. - Deben existir
los movimientos económicos disponibles.

**Datos de entrada y consulta:** - Valor total del viaje. - Valor neto
del manifiesto. - Anticipo de la empresa. - Anticipo del conductor. -
Gastos del viaje. - Gastos asociados al vehículo que correspondan al
periodo o viaje. - Peajes. - Sueldo u honorarios. - Viáticos. -
Deducciones. - Saldo proyectado. - Saldo real. - Ganancia.

**Reglas de negocio:** - El sistema debe diferenciar los valores del
manifiesto de los movimientos reales. - Los gastos deben clasificarse
según su naturaleza. - No se deben duplicar gastos ya registrados. - Se
debe poder consultar la composición de cada total. - Los cálculos deben
utilizar reglas configurables y aprobadas por la empresa. - El sistema
debe conservar los valores históricos de la liquidación.

**Dependencias:** RF-VIA-003, RF-GAS-001, RF-GAS-002 y RF-GAS-003.

**Postcondiciones:** - El viaje presenta un resumen financiero
consolidado. - Los valores pueden utilizarse en la liquidación.

**Prioridad:** Alta.

### RF-FIN-002. Configuración de remuneración del conductor

**Descripción:** El sistema debe permitir configurar la forma de
remuneración del conductor y los conceptos económicos asociados a cada
viaje.

**Actor:** Administrador.

**Precondiciones:** - El conductor debe estar registrado. - Debe existir
una política de remuneración definida por la empresa.

**Datos de entrada:** - Conductor. - Tipo de remuneración. - Sueldo. -
Honorarios. - Viáticos. - Porcentaje de remuneración, si aplica. - Base
de cálculo. - Fecha de vigencia. - Estado.

**Reglas de negocio:** - Se debe permitir configurar remuneraciones
diferentes por conductor. - Los porcentajes deben poder modificarse por
usuarios autorizados. - Se debe identificar la base utilizada para
calcular el porcentaje. - Los cambios deben conservar su vigencia para
no alterar liquidaciones históricas.

**Dependencias:** RF-CON-001.

**Postcondiciones:** - La configuración queda disponible para calcular
la remuneración en los viajes.

**Prioridad:** Alta.

### RF-FIN-003. Configuración de deducciones y descuentos

**Descripción:** El sistema debe permitir configurar conceptos de
deducción aplicables a los viajes o liquidaciones.

**Actor:** Administrador.

**Precondiciones:** - Deben existir conceptos de deducción definidos por
la empresa.

**Datos de entrada:** - Nombre del concepto. - Tipo de cálculo. - Valor
fijo o porcentaje. - Base de cálculo. - Condición de aplicación. -
Vigencia. - Estado.

**Reglas de negocio:** - Los descuentos deben poder activarse o
desactivarse según la operación. - Los porcentajes deben ser
modificables por usuarios autorizados. - Debe ser posible diferenciar
descuentos generales de descuentos aplicables a conceptos específicos. -
Se debe conservar el detalle de cada descuento aplicado.

**Dependencias:** RF-FIN-001 y RF-FIN-002.

**Postcondiciones:** - Los conceptos quedan disponibles para las
liquidaciones.

**Prioridad:** Alta.

### RF-FIN-004. Generación de liquidación del conductor

**Descripción:** El sistema debe permitir generar una liquidación por
conductor y viaje, consolidando los valores que le corresponden y las
deducciones aplicables.

**Actor:** Administrador.

**Precondiciones:** - El viaje debe estar registrado. - Deben estar
disponibles los gastos y anticipos que afecten la liquidación. - Debe
existir una configuración de remuneración.

**Datos de entrada:** - Conductor. - Viaje. - Valor del viaje o base de
remuneración. - Sueldo u honorarios. - Viáticos. - Anticipos entregados
al conductor. - Gastos que se descuentan al conductor, cuando aplique. -
Otros descuentos. - Saldo a favor o pendiente.

**Reglas de negocio:** - Se debe permitir calcular la liquidación
utilizando los parámetros configurados. - El administrador debe poder
revisar los conceptos antes de aprobarla. - Los anticipos y descuentos
deben aparecer detallados. - Se debe permitir generar un documento de
liquidación descargable. - Una liquidación aprobada debe conservar sus
valores históricos.

**Dependencias:** RF-FIN-001, RF-FIN-002 y RF-FIN-003.

**Postcondiciones:** - La liquidación queda generada. - El valor
pendiente de pago queda disponible para el control de pagos.

**Prioridad:** Alta.

### RF-FIN-005. Registro y seguimiento de pagos reales

**Descripción:** El sistema debe permitir registrar los pagos
efectivamente realizados a conductores, propietarios y demás
beneficiarios relacionados con la operación.

**Actor:** Administrador.

**Precondiciones:** - Debe existir un saldo, obligación o liquidación
que pueda ser pagada. - El beneficiario debe estar registrado o
identificado.

**Datos de entrada:** - Beneficiario. - Tipo de obligación. - Viaje o
periodo relacionado. - Fecha programada. - Fecha real de pago. - Valor
pagado. - Medio de pago. - Soporte. - Estado del pago. - Observaciones.

**Reglas de negocio:** - El sistema debe diferenciar la fecha programada
de la fecha real. - Se debe permitir registrar pagos parciales cuando la
empresa lo requiera. - El saldo pendiente debe actualizarse después de
cada pago. - Se debe conservar el historial de pagos. - Un pago no debe
marcarse como realizado sin registrar su fecha y valor efectivo.

**Dependencias:** RF-FIN-004 y RF-PRO-002.

**Postcondiciones:** - El pago queda registrado. - Se actualiza el saldo
de la obligación. - El estado de cuenta refleja el movimiento.

**Prioridad:** Alta.

### RF-FIN-006. Gestión de deudas y obligaciones generales

**Descripción:** El sistema debe permitir registrar y controlar deudas u
obligaciones financieras de la empresa.

**Actor:** Administrador.

**Precondiciones:** - El usuario debe contar con permisos financieros.

**Datos de entrada:** - Concepto. - Acreedor o beneficiario. - Valor
total. - Fecha de inicio. - Fecha de vencimiento. - Periodicidad, si
aplica. - Fecha de pago. - Estado. - Soportes. - Observaciones.

**Reglas de negocio:** - Se debe permitir registrar pagos y abonos. - El
sistema debe calcular el saldo pendiente. - Debe generar alertas de
vencimiento. - Se debe conservar el historial de movimientos. - Las
obligaciones deben poder consultarse por periodo y estado.

**Dependencias:** RF-FIN-005.

**Postcondiciones:** - La obligación queda registrada y disponible para
seguimiento financiero.

**Prioridad:** Media.

------------------------------------------------------------------------

## 3.9. Reportes y consultas

### RF-REP-001. Reporte de viajes por filtros

**Descripción:** El sistema debe permitir consultar y generar reportes
de viajes utilizando diferentes criterios de búsqueda.

**Actor:** Administrador.

**Precondiciones:** - Deben existir viajes registrados.

**Filtros de consulta:** - Placa. - Vehículo. - Conductor. - Empresa. -
Número de manifiesto. - Mes. - Año. - Rango de fechas. - Origen. -
Destino. - Estado del viaje.

**Reglas de negocio:** - Se debe permitir seleccionar un vehículo o
consultar todos. - Se debe permitir seleccionar un mes, varios meses o
un año. - Los resultados deben mostrar la información operativa y
económica disponible. - Se debe permitir exportar los resultados.

**Dependencias:** RF-VIA-001 y RF-FIN-001.

**Postcondiciones:** - Se presenta el reporte filtrado. - El usuario
puede descargarlo en un formato definido.

**Prioridad:** Alta.

### RF-REP-002. Reporte de gastos y rentabilidad

**Descripción:** El sistema debe permitir consultar los gastos y
resultados económicos de viajes y vehículos.

**Actor:** Administrador y propietario autorizado, según permisos.

**Precondiciones:** - Deben existir viajes y movimientos financieros.

**Filtros:** - Vehículo. - Conductor. - Propietario. - Periodo. - Tipo
de gasto. - Viaje.

**Datos de salida:** - Ingresos. - Gastos. - Anticipos. - Pagos. -
Deducciones. - Saldos. - Ganancia o resultado económico.

**Reglas de negocio:** - Los resultados deben permitir diferenciar
viajes y gastos generales del vehículo. - Los valores deben poder
rastrearse hasta sus movimientos de origen. - Se debe permitir comparar
vehículos y periodos.

**Dependencias:** RF-FIN-001, RF-GAS-001 y RF-GAS-002.

**Postcondiciones:** - Se genera un reporte financiero filtrado y
consultable.

**Prioridad:** Alta.

### RF-REP-003. Dashboard administrativo

**Descripción:** El sistema debe presentar un tablero de indicadores que
permita supervisar la operación y la situación financiera de la empresa.

**Actor:** Administrador.

**Precondiciones:** - Deben existir datos registrados en los módulos
operativos y financieros.

**Datos de salida:** - Total de viajes. - Viajes programados. - Viajes
en ejecución. - Viajes finalizados. - Viajes con novedades. - Vehículos
activos y disponibles. - Conductores activos. - Ingresos del periodo. -
Gastos del periodo. - Saldos pendientes. - Alertas documentales. -
Mantenimientos pendientes.

**Reglas de negocio:** - Los indicadores deben responder al periodo
seleccionado. - Los datos deben provenir de los registros reales del
sistema. - El dashboard debe permitir navegar al detalle de los
indicadores cuando corresponda.

**Dependencias:** Módulos de vehículos, conductores, viajes, gastos y
finanzas.

**Postcondiciones:** - El administrador obtiene una vista consolidada
del estado de la empresa.

**Prioridad:** Alta.

### RF-REP-004. Exportación y descarga de documentos y reportes

**Descripción:** El sistema debe permitir descargar los reportes y
soportes disponibles en formatos definidos.

**Actor:** Usuario autorizado.

**Precondiciones:** - Deben existir registros o documentos
consultables. - El usuario debe tener permiso de descarga.

**Datos de entrada:** - Tipo de reporte o documento. - Filtros
aplicados. - Formato de descarga.

**Reglas de negocio:** - Los archivos deben corresponder a los datos
consultados. - Se debe permitir descargar soportes de viajes,
manifiestos y cumplidos. - Los reportes deben poder exportarse, como
mínimo, a Excel o PDF según el tipo de información.

**Dependencias:** RF-VIA-002, RF-VIA-007 y módulos de reportes.

**Postcondiciones:** - El archivo queda disponible para descarga.

**Prioridad:** Media.

------------------------------------------------------------------------

## 3.10. Auditoría y control

### RF-AUD-001. Historial de modificaciones

**Descripción:** El sistema debe registrar las operaciones relevantes
realizadas por los usuarios sobre la información de la plataforma.

**Actor:** Sistema y administrador.

**Precondiciones:** - El usuario debe estar autenticado.

**Datos de entrada generados automáticamente:** - Usuario. - Fecha y
hora. - Tipo de operación. - Módulo afectado. - Registro afectado. -
Valores anteriores y nuevos, cuando aplique. - Dirección o información
técnica de acceso, según configuración.

**Reglas de negocio:** - Se deben registrar las operaciones críticas de
creación, modificación, anulación y aprobación. - Los registros de
auditoría no deben poder modificarse desde las funciones ordinarias de
la plataforma. - El administrador autorizado debe poder consultar el
historial.

**Dependencias:** RF-SEG-001 y módulos funcionales.

**Postcondiciones:** - La operación queda registrada para consulta y
trazabilidad.

**Prioridad:** Alta.

------------------------------------------------------------------------

# 4. Reglas de negocio pendientes de validación

Las siguientes reglas se identifican como necesarias para completar la
especificación. Los documentos y notas disponibles no permiten
establecer todas sus fórmulas o condiciones definitivas.

  -----------------------------------------------------------------------
  Identificador                       Regla pendiente
  ----------------------------------- -----------------------------------
  RN-001                              Fórmula exacta para calcular la
                                      ganancia de cada viaje.

  RN-002                              Diferencia y tratamiento entre
                                      anticipo de empresa y anticipo de
                                      conductor.

  RN-003                              Base para calcular sueldo,
                                      honorarios y porcentajes del
                                      conductor.

  RN-004                              Qué gastos se descuentan al
                                      conductor y cuáles asume la empresa
                                      o el propietario.

  RN-005                              Cómo se distribuyen ingresos y
                                      gastos entre varios propietarios,
                                      si aplica.

  RN-006                              Cómo se imputan gastos generales
                                      del vehículo a los reportes de
                                      rentabilidad.

  RN-007                              Condiciones para considerar un
                                      viaje cumplido y habilitar su
                                      liquidación.

  RN-008                              Cómo se manejan pagos parciales,
                                      saldos a favor y saldos pendientes.

  RN-009                              Cuándo un vehículo o conductor
                                      puede quedar bloqueado por
                                      documentación vencida.

  RN-010                              Qué datos del manifiesto se
                                      ingresan manualmente y cuáles se
                                      pueden importar.

  RN-011                              Qué categorías y posiciones de
                                      llantas corresponden a cada
                                      configuración de vehículo y
                                      tráiler.

  RN-012                              Qué alertas se requieren y con
                                      cuánta anticipación deben
                                      generarse.
  -----------------------------------------------------------------------

------------------------------------------------------------------------

# 5. Dependencias funcionales principales

Las relaciones principales entre módulos son:

1.  Los propietarios pueden asociarse a vehículos.
2.  Los vehículos y tráileres se relacionan mediante asignaciones con
    vigencia.
3.  Los conductores pueden asignarse a vehículos.
4.  Los viajes utilizan vehículos, tráileres y conductores.
5.  Los manifiestos y remesas se relacionan con los viajes.
6.  Los tiempos de cargue, descargue, novedades y cumplidos forman parte
    del seguimiento del viaje.
7.  Los gastos y anticipos se relacionan con los viajes o con los
    vehículos, según su naturaleza.
8.  Los mantenimientos y controles de llantas se relacionan con
    vehículos o tráileres.
9.  Las liquidaciones consolidan información de viajes, remuneraciones,
    gastos, anticipos y deducciones.
10. Los pagos actualizan saldos y estados de cuenta.
11. Los reportes y el dashboard consultan información de los módulos
    operativos y financieros.

------------------------------------------------------------------------

# 6. Orden recomendado de implementación

El siguiente orden considera las dependencias funcionales y permite
entregar avances progresivos:

    Orden Módulo                          Requerimientos principales
  ------- ------------------------------- ----------------------------
        1 Usuarios y permisos             RF-SEG-001 a RF-SEG-002
        2 Propietarios                    RF-PRO-001 a RF-PRO-002
        3 Vehículos y tráileres           RF-VEH-001 a RF-VEH-004
        4 Conductores                     RF-CON-001 a RF-CON-003
        5 Viajes y manifiestos            RF-VIA-001 a RF-VIA-007
        6 Gastos y anticipos              RF-GAS-001 a RF-GAS-003
        7 Mantenimiento y llantas         RF-MAN-001 a RF-MAN-002
        8 Consolidación y liquidaciones   RF-FIN-001 a RF-FIN-004
        9 Pagos y obligaciones            RF-FIN-005 a RF-FIN-006
       10 Reportes y dashboard            RF-REP-001 a RF-REP-004
       11 Auditoría                       RF-AUD-001

------------------------------------------------------------------------

# 7. Criterios generales de aceptación

Los módulos deberán cumplir, como mínimo, los siguientes criterios:

-   Los formularios deben validar los campos obligatorios y los formatos
    de datos.
-   Los registros deben poder consultarse y actualizarse según los
    permisos.
-   Las operaciones deben conservar relaciones con sus registros de
    origen.
-   Los documentos adjuntos deben poder consultarse y descargarse por
    usuarios autorizados.
-   Los registros históricos no deben desaparecer al desactivar una
    persona o recurso.
-   Los cálculos financieros deben mostrar su composición y utilizar
    reglas aprobadas.
-   Los cambios relevantes deben quedar registrados en auditoría.
-   Los listados deben ofrecer filtros adecuados al volumen de
    información.
-   Los reportes deben coincidir con los registros y filtros
    seleccionados.

------------------------------------------------------------------------

# 8. Observaciones y control de cambios

Este documento constituye una línea base funcional inicial para el
desarrollo de la plataforma LR Transporte de Carga.

Antes de implementar los procesos financieros, deberán validarse las
reglas de cálculo, distribución de ingresos, deducciones y tratamiento
de anticipos con la cliente.

Cualquier modificación del alcance deberá documentarse, identificando
los requerimientos afectados y su impacto sobre el desarrollo.

**Fin del documento.**

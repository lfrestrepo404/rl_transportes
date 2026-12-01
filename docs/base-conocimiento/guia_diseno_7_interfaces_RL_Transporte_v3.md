# Guía actualizada para diseñar las 7 interfaces principales
## Plataforma web de gestión integral – RL Transporte de Carga

**Versión:** 2.0  
**Estado:** Guía de diseño alineada con los requerimientos funcionales revisados  
**Responsable de la propuesta:** Switch Studio

---

## 1. Propósito y fuentes de referencia

Esta guía define el contenido funcional y los criterios de diseño para las siete interfaces principales de la plataforma RL Transporte de Carga.

La versión actualiza la guía inicial teniendo en cuenta las aclaraciones de la cliente, las notas de levantamiento, el archivo de control de viajes y la estructura funcional revisada.

**Fuentes funcionales que deben prevalecer durante el diseño:**
1. Documento actualizado de requerimientos funcionales de RL Transporte de Carga.
2. Notas y aclaraciones entregadas por la cliente.
3. Hoja de cálculo de control de viajes y manifiestos compartida por la cliente.
4. Manifiesto oficial y documentos operativos que la cliente suministre.

Si existe una diferencia entre un ejemplo visual y una regla funcional aprobada, prevalece el requerimiento funcional validado. Los datos de ejemplo utilizados en los mockups deben ser ficticios.

**Importante:** esta guía orienta el diseño de interfaces. No reemplaza la especificación funcional ni define por sí sola fórmulas financieras que todavía deban confirmarse con la cliente.

---

## 2. Contexto funcional actualizado

La plataforma debe permitir administrar la operación de una empresa de transporte terrestre de carga, conectando los recursos, la ejecución de los viajes y el control financiero.

### 2.1. Información maestra y recursos

- Propietarios y sus datos personales y de contacto.
- Participaciones o porcentajes de propiedad, cuando correspondan.
- Vehículos/cabezotes identificados principalmente por placa.
- Tráileres y sus datos de identificación y propiedad.
- Conductores, sus datos personales y documentación.
- Relación entre propietarios, vehículos, tráileres y conductores.
- Historial de asignaciones y cambios relevantes.
- Documentos, vencimientos y alertas.

La información de propietarios y conductores contempla datos como identificación, nombres, apellidos, fecha de nacimiento, expedición de documento, dirección, celular y datos de contacto. Para propietarios pueden registrarse, según corresponda, datos como cédula, RUT, seguridad social y certificación bancaria. Para conductores se contempla el seguimiento de documentos como cédula, licencia y seguridad social.

Los campos definitivos y su obligatoriedad deben corresponder al requerimiento aprobado. No mostrar información sensible innecesaria en listados generales.

### 2.2. Operación de viajes

El viaje es el eje de la operación. La información de referencia identificada en la hoja de cálculo incluye:

- Placa del vehículo.
- Empresa o cliente que despacha la carga.
- Número de manifiesto.
- Fecha inicial y fecha final del viaje.
- Lugar o ruta.
- Valor total del viaje.
- Neto a pagar.
- Anticipo entregado por la empresa.
- Saldo proyectado en manifiesto.
- Fecha programada de pago.
- Saldo real.
- Fecha real de pago.
- Anticipo al conductor.
- Gastos.
- Sueldo.
- Peajes.
- Ganancia.
- Estado de facturación.

La interfaz debe permitir registrar y consultar estos datos sin convertir necesariamente cada columna de la hoja de cálculo en un campo obligatorio. La captura y los cálculos deben seguir las reglas funcionales aprobadas.

La operación también contempla origen, destino, lugares intermedios de carga o descarga cuando aplique, toneladas, datos del cliente, cumplidos, novedades y soportes.

### 2.3. Gastos y soportes de viaje

Durante el viaje se deben poder registrar gastos asociados al vehículo y a la operación, por ejemplo:

- Combustible.
- Peajes.
- Cargue y descargue.
- Parqueaderos.
- Lavado.
- Engrase.
- Montallantas.
- Repuestos y reparaciones.
- Otros gastos autorizados.

El registro debe permitir asociar el gasto al viaje y/o vehículo, indicar fecha, lugar, concepto y valor, y adjuntar un soporte cuando exista. En los casos definidos por la operación, el soporte puede ser opcional.

El conductor es el principal responsable de registrar la información operativa que se genera durante el viaje y los soportes que obtiene de clientes, empresas despachadoras, proveedores o talleres. Estos terceros no se deben representar como usuarios directos del sistema en el alcance inicial.

### 2.4. Control técnico y mantenimiento

El control técnico debe permitir consultar el historial del vehículo y registrar mantenimientos y novedades como:

- Revisiones y reparaciones.
- Cambio de aceite y filtros.
- Revisión de frenos.
- Llantas por posición, incluyendo identificación de eje, lado y posición cuando aplique.
- Estado de la llanta: nueva, usada o reencauchada.
- Fecha, marca, valor y kilometraje inicial/final.
- Próximas revisiones o mantenimientos.

También se contempla la consulta de documentos y vencimientos del vehículo, como SOAT, póliza todo riesgo y revisión técnico-mecánica. La información debe mostrarse como documentos y alertas de vencimiento, sin asumir integraciones automáticas con entidades externas.

### 2.5. Gestión financiera y liquidaciones

La plataforma debe distinguir claramente:

- Anticipos entregados por la empresa.
- Anticipos entregados al conductor.
- Gastos registrados durante el viaje.
- Valores proyectados y valores reales.
- Pagos programados y pagos efectivamente realizados.
- Saldos pendientes.
- Sueldos, honorarios, viáticos u otros conceptos aplicables.
- Deducciones y descuentos configurados.
- Deudas y obligaciones de la empresa.
- Ganancia o resultado calculado del viaje.

La cliente indicó que ciertos cálculos pueden depender de porcentajes configurables y de la selección de conceptos aplicables. Por tanto, el diseño debe mostrar el desglose y permitir comprender la composición del resultado, pero no fijar porcentajes ni fórmulas que no estén aprobados.

### 2.6. Reportes

Se requieren consultas por viaje, placa, empresa, periodo, mes y otros filtros operativos. También se contempla la comparación de vehículos o viajes, reportes de gastos, cuentas, saldos, pagos y rentabilidad.

Los reportes deben permitir seleccionar periodos y criterios de consulta. La exportación a Excel o PDF solo debe mostrarse como acción disponible si está incluida en el alcance aprobado.

---

## 3. Reglas generales de diseño

- Diseñar primero para escritorio, con adaptación responsive.
- Mantener una misma estructura de navegación, sidebar y topbar en las siete interfaces.
- Utilizar el logo oficial de RL Transporte de Carga proporcionado y aprobado por la cliente. No redibujar, deformar ni sustituir el logo.
- Aplicar la paleta de marca definida: azul profundo `#102B50`, rojo marca `#D71920`, azul medio `#2563A6` y fondo `#F3F5F8`.
- Utilizar el azul oscuro como color estructural y de navegación; reservar el coral para acciones principales, acentos y estados que realmente requieran atención. Mantener fondos claros y superficies blancas para evitar una interfaz saturada.
- No usar grandes bloques de color intenso en todas las tarjetas. Priorizar una interfaz limpia, sobria y de lectura rápida.
- Mantener consistencia de botones, tablas, formularios, etiquetas, iconos, estados, espaciados y tipografía.
- Utilizar datos ficticios, pero realistas y coherentes con el transporte de carga en Colombia.
- Mostrar valores en pesos colombianos (COP) y fechas en formato local.
- Diferenciar claramente estados operativos y estados financieros.
- Priorizar tablas para consulta de información extensa y formularios agrupados por secciones para captura.
- Mostrar alertas de documentos próximos a vencer, viajes con información incompleta y pagos pendientes cuando corresponda.
- Incluir estados vacíos, carga, error, confirmación y validación cuando sean relevantes.
- No inventar automatizaciones, integraciones con GPS, bancos, aseguradoras o sistemas externos.
- No asumir que clientes, despachadoras, talleres o proveedores tienen cuentas de usuario.
- No mostrar código fuente. El entregable es el diseño visual de interfaces.
- Los datos financieros deben tener jerarquía y permisos coherentes con el perfil del usuario.

---

## 4. Identidad visual y sistema de diseño aprobado

La identidad visual de RL Transporte de Carga se implementará con la siguiente paleta, tipografías y variables CSS proporcionadas para el proyecto.

### 4.1. Paleta de colores

| Token | Color | Código | Uso recomendado |
|---|---|---|---|
| Primario | Azul profundo | `#102B50` | Sidebar, encabezados, navegación y elementos estructurales. |
| Secundario | Rojo marca | `#D71920` | Acciones principales, acentos de marca y alertas que requieran atención. |
| Acento | Azul medio | `#2563A6` | Enlaces, selección activa, acciones secundarias e información destacada. |
| Fondo | Gris azulado muy claro | `#F3F5F8` | Fondo general de las pantallas. |
| Superficie | Blanco | `#FFFFFF` | Tarjetas, formularios, tablas y paneles. |
| Texto principal | Azul grisáceo oscuro | `#253247` | Títulos, etiquetas y contenido principal. |
| Texto secundario | Gris azulado | `#687386` | Ayudas, metadatos y descripciones. |
| Bordes | Gris claro | `#DDE2E9` | Separadores, bordes de controles y tablas. |

### 4.2. Colores de estado

| Estado | Color | Código | Aplicación |
|---|---|---|---|
| Éxito | Verde | `#16A36A` | Viaje cumplido, pago realizado, operación aprobada. |
| Advertencia | Ámbar | `#E9A23B` | Pendientes, documentos próximos a vencer o revisión requerida. |
| Peligro | Rojo | `#DC3545` | Errores, vencimientos, pagos atrasados o acciones destructivas. |
| Información | Azul | `#2563A6` | Mensajes informativos y estados en proceso. |

El rojo de marca `#D71920` y el rojo de estado `#DC3545` tienen funciones distintas. El primero representa la identidad de marca; el segundo comunica situaciones de peligro o error. No deben intercambiarse indiscriminadamente.

### 4.3. Tipografía

- **Títulos y encabezados:** Manrope, pesos 700 y 800 cuando se requiera énfasis.
- **Texto general, formularios y tablas:** Inter, pesos 400, 500 y 600.
- Mantener jerarquías tipográficas consistentes entre las siete interfaces.
- Priorizar legibilidad en tablas extensas, cifras financieras y formularios.

Importación de Google Fonts:

```css
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap');
```

### 4.4. Variables CSS de referencia

```css
:root {
  /* Brand */
  --color-primary: #102B50;
  --color-secondary: #D71920;
  --color-accent: #2563A6;

  /* Backgrounds */
  --color-background: #F3F5F8;
  --color-surface: #FFFFFF;

  /* Text */
  --color-text: #253247;
  --color-text-muted: #687386;

  /* Borders */
  --color-border: #DDE2E9;

  /* Status */
  --color-success: #16A36A;
  --color-warning: #E9A23B;
  --color-danger: #DC3545;
  --color-info: #2563A6;

  /* Typography */
  --font-heading: 'Manrope', sans-serif;
  --font-body: 'Inter', sans-serif;
}

body {
  font-family: var(--font-body);
  background: var(--color-background);
  color: var(--color-text);
}

h1, h2, h3, h4, h5, h6 {
  font-family: var(--font-heading);
  font-weight: 700;
}
```

### 4.5. Aplicación visual

- **Sidebar:** azul profundo `#102B50`, con texto e iconos claros. El módulo activo puede utilizar el azul medio `#2563A6` o un indicador discreto en rojo de marca.
- **Topbar:** blanco, con borde inferior sutil `#DDE2E9`.
- **Área de trabajo:** fondo `#F3F5F8`.
- **Tarjetas y formularios:** blanco, bordes suaves y sombras muy discretas.
- **Botón principal:** rojo marca `#D71920`, con texto blanco; reservarlo para la acción primaria de cada vista.
- **Botones secundarios:** azul medio o estilo neutro.
- **Enlaces y elementos seleccionados:** azul medio `#2563A6`.
- **Tablas:** encabezados discretos, texto oscuro, divisores finos y estados presentados mediante etiquetas.
- **Indicadores financieros:** utilizar colores de estado solo cuando representen correctamente el significado del dato.

### 4.6. Estilo general

La interfaz debe sentirse como un ERP moderno, sobrio y profesional. Evitar grandes superficies rojas, exceso de tarjetas coloreadas, sombras fuertes o gráficos decorativos. El azul profundo estructura la experiencia, el rojo identifica acciones y acentos de marca, y el fondo gris azulado mantiene una lectura limpia.

El logotipo oficial de **RL Transporte de Carga** debe integrarse en el sidebar respetando exactamente su composición, proporciones y orientación. No redibujar, deformar, reordenar ni sustituir las iniciales RL. Si se requiere una versión compacta para espacios reducidos, debe utilizarse únicamente una variante oficial aprobada.

---|---|---|
| Primario | Azul oscuro | `#0D3B66` |
| Acento | Coral / naranja rojizo | `#F25F5C` |
| Fondo claro | Verde muy pálido / neutro | `#F3F7F0` |

### Recomendaciones de aplicación

- **Sidebar:** azul oscuro o una variante muy clara, según el equilibrio visual de la referencia aprobada. Mantener contraste suficiente.
- **Topbar:** superficie clara, con controles discretos.
- **Fondo de trabajo:** `#F3F7F0` o una superficie neutra muy clara.
- **Tarjetas y tablas:** blanco, bordes suaves y sombras discretas.
- **Acciones principales:** coral `#F25F5C`, sin utilizarlo en exceso.
- **Acciones secundarias:** azul oscuro o estilo neutro.
- **Estados:** utilizar etiquetas legibles y consistentes. No depender únicamente del color para comunicar un estado.

El logotipo debe integrarse en el sidebar respetando su proporción y legibilidad. En espacios reducidos puede utilizarse una versión simplificada únicamente si la marca cuenta con ella o si la cliente la aprueba.

---

# 5. Las siete interfaces principales

## Interfaz 1. Dashboard del administrador

**Objetivo:** ofrecer una vista ejecutiva y operativa del estado de la empresa, permitiendo identificar rápidamente viajes, recursos, pendientes y resultados.

### Contenido recomendado

**Indicadores superiores:**
- Viajes del periodo.
- Viajes en curso.
- Viajes cumplidos.
- Viajes pendientes de liquidación.
- Total de gastos del periodo.
- Ganancia calculada del periodo.

Los indicadores deben distinguir cifras acumuladas, proyectadas y reales. No presentar la ganancia calculada como dinero recibido.

**Secciones de consulta:**
- Tabla compacta de viajes recientes o que requieren atención.
- Viajes pendientes de cumplido o con información incompleta.
- Pagos programados y pagos pendientes.
- Documentos próximos a vencer.
- Resumen de gastos por categoría.
- Comparativo de operación por periodo, si los datos disponibles lo permiten.

### Elementos de interfaz

- Sidebar persistente con el módulo Inicio activo.
- Topbar con búsqueda, notificaciones y perfil.
- Filtro de periodo.
- Tarjetas de indicadores de diseño sobrio.
- Tabla de actividad reciente.
- Panel de alertas y pendientes.

### Consideraciones

No llenar el dashboard de gráficos. Priorizar información accionable. Diferenciar los viajes cumplidos de aquellos cuya cuenta ya fue revisada o liquidada. Los indicadores financieros deben explicar si representan valores proyectados, causados o pagados.

---

## Interfaz 2. Gestión de recursos – formulario

**Objetivo:** registrar y mantener la información de propietarios, vehículos/cabezotes, tráileres y conductores.

### Composición recomendada

Mantener sidebar y topbar. Activar en el sidebar el grupo de Recursos o el módulo correspondiente. En el área principal, mostrar un título, una breve descripción y pestañas para cambiar entre:

- Propietarios.
- Vehículos / cabezotes.
- Tráileres.
- Conductores.

El mockup puede concentrarse en un formulario de registro o edición de vehículo/cabezote, ya que es una entidad central para la operación.

### Formulario de vehículo/cabezote

Agrupar campos en secciones:

**Identificación**
- Placa.
- Marca.
- Línea o referencia, si aplica.
- Modelo.
- Tipo o configuración.
- Estado del vehículo.

**Propiedad y asignación**
- Propietario o propietarios.
- Participación de cada propietario, si corresponde.
- Conductor asignado o predeterminado, si aplica.
- Tráiler asociado, si aplica.

**Documentación**
- SOAT.
- Póliza todo riesgo.
- Revisión técnico-mecánica.
- Fechas de vencimiento.
- Adjuntar documentos o soportes.

**Información complementaria**
- Fecha de adquisición o ingreso.
- Observaciones.
- Historial o acceso a registros relacionados.

### Consideraciones

No presentar todos los formularios de las cuatro entidades a la vez. Usar pestañas o un selector de tipo de registro. La asignación de un conductor o tráiler debe poder modificarse para una operación particular sin alterar automáticamente el historial de viajes anteriores.

---

## Interfaz 3. Gestión de viajes – tabla principal

**Objetivo:** proporcionar una vista centralizada de los viajes y permitir localizar, filtrar y revisar rápidamente su información operativa y financiera.

### Tabla principal

Columnas recomendadas:

- Placa.
- Empresa / cliente.
- Número de manifiesto.
- Fecha inicial del viaje.
- Fecha final del viaje.
- Lugar o ruta.
- Valor total del viaje.
- Neto a pagar.
- Anticipo de empresa.
- Saldo proyectado.
- Fecha programada de pago.
- Saldo real.
- Fecha real de pago.
- Anticipo al conductor.
- Gastos.
- Sueldo.
- Peajes.
- Ganancia.
- Facturado.

No es obligatorio mostrar todas las columnas simultáneamente. La interfaz debe priorizar las columnas de consulta frecuente y permitir acceder al detalle del viaje para revisar el resto. Si el diseño incorpora selector de columnas, debe ser visualmente claro.

### Filtros recomendados

- Rango de fechas.
- Placa.
- Empresa / cliente.
- Número de manifiesto.
- Estado del viaje.
- Estado de facturación.
- Estado de pago.
- Periodo o mes de reporte.

### Acciones

- Crear / programar viaje.
- Ver detalle.
- Editar información permitida.
- Registrar o consultar gastos.
- Consultar manifiesto y soportes.
- Revisar estado de cuenta del viaje.

### Consideraciones

Diferenciar mediante etiquetas independientes:

**Estado operativo:** Programado, Asignado, En tránsito, Cumplido.

**Estado financiero:** Pendiente de revisión, Proyectado, Parcialmente pagado, Pagado o el catálogo finalmente aprobado.

No mezclar ambos estados en una sola etiqueta. Un viaje puede estar cumplido y mantener saldos o pagos pendientes.

---

## Interfaz 4. Detalle y seguimiento del viaje

**Objetivo:** reunir la información de la operación y permitir registrar los datos que se generan durante su ejecución.

### Encabezado

- Número de manifiesto.
- Placa.
- Empresa / cliente.
- Estado operativo.
- Fechas del viaje.
- Acciones según permisos: editar, registrar novedad, agregar gasto o consultar documentos.

### Secciones o pestañas

**1. Resumen**
- Placa y vehículo.
- Tráiler.
- Conductor.
- Propietario(s).
- Empresa / cliente.
- Origen, destino y lugares intermedios cuando correspondan.
- Toneladas o cantidad transportada.
- Valor total del viaje.
- Fechas relevantes.

**2. Manifiesto y cumplido**
- Número de manifiesto.
- Datos principales del despacho.
- Documento adjunto o imagen del manifiesto.
- Registro del cumplido.
- Fecha y observaciones del cumplimiento.
- Soportes asociados.

**3. Gastos del viaje**
- Categoría del gasto.
- Fecha.
- Lugar.
- Descripción o concepto.
- Valor.
- Vehículo relacionado.
- Soporte adjunto, cuando exista.

Permitir registrar varios gastos del mismo tipo. Por ejemplo, varios peajes o varios puntos de cargue/descargue.

**4. Anticipos y pagos**
- Anticipo entregado por la empresa.
- Anticipo entregado al conductor.
- Fecha y valor.
- Saldo proyectado.
- Pagos reales y sus fechas.
- Saldo pendiente.

**5. Novedades y documentos**
- Fecha y descripción de la novedad.
- Responsable del registro.
- Fotografías o documentos adjuntos.
- Historial de actualizaciones.

### Consideraciones

El conductor es el principal responsable de registrar los gastos, novedades y soportes que se producen durante la operación. El diseño debe facilitar el registro desde dispositivos móviles, aunque la interfaz principal se diseñe primero para escritorio.

No confundir anticipo con gasto: el anticipo es un valor entregado; el gasto corresponde a un consumo o costo registrado y soportado.

---

## Interfaz 5. Gestión financiera y gastos generales

**Objetivo:** consultar y administrar los movimientos financieros de los viajes y los gastos generales de la empresa.

### Composición recomendada

Usar pestañas o navegación secundaria para separar:

- Gastos de viaje.
- Gastos generales.
- Anticipos.
- Pagos.
- Deudas y obligaciones.

### Tabla de movimientos

- Fecha.
- Tipo de movimiento.
- Concepto.
- Valor.
- Placa o vehículo relacionado, si aplica.
- Viaje relacionado, si aplica.
- Beneficiario o responsable, si aplica.
- Estado del pago.
- Soporte.

### Registro de gastos generales

Permitir seleccionar el vehículo cuando el gasto corresponda a uno específico y registrar conceptos recurrentes como revisiones, reparaciones, filtros, aceite, frenos, llantas u otros gastos definidos por la empresa.

Para los gastos mensuales, permitir consultar su historial por vehículo y periodo. No asumir que todos los gastos son recurrentes ni que todos se descuentan automáticamente de una liquidación: esa aplicación depende de la regla de negocio aprobada.

### Deudas y obligaciones

Mostrar:
- Concepto.
- Valor total.
- Fecha de inicio.
- Fecha de vencimiento o fecha de pago.
- Estado.
- Alerta de vencimiento.
- Historial de pagos o abonos.

### Consideraciones

Diferenciar gastos asociados a un viaje de gastos generales del vehículo o de la empresa. Distinguir valores proyectados de valores reales y pagos programados de pagos ejecutados.

---

## Interfaz 6. Liquidaciones y cuenta del viaje

**Objetivo:** revisar el resultado económico de un viaje y visualizar cómo se distribuyen los valores entre empresa, propietario y conductor de acuerdo con las reglas configuradas.

### Encabezado y selección

- Selector de viaje o número de manifiesto.
- Placa.
- Empresa / cliente.
- Conductor.
- Propietario(s).
- Estado de revisión o liquidación.

### Desglose económico

**Ingresos del viaje**
- Valor total del viaje o flete.
- Valores adicionales aplicables, si están definidos.

**Costos y gastos**
- Gastos operativos registrados.
- Peajes.
- Anticipos de empresa.
- Otros conceptos que correspondan.

**Conceptos del conductor**
- Sueldo, honorarios o porcentaje, según la modalidad aplicable.
- Viáticos.
- Anticipos entregados.
- Deducciones o descuentos autorizados.
- Saldo a favor o pendiente.

**Resultado**
- Total de ingresos.
- Total de gastos y descuentos.
- Valor neto.
- Ganancia calculada.
- Saldos por beneficiario.
- Estado de pago.

### Funciones visuales

- Mostrar el cálculo desglosado, no únicamente el valor final.
- Permitir revisar los conceptos que se incluyen en la liquidación.
- Mostrar anticipos y pagos reales por separado.
- Consultar liquidaciones anteriores.
- Presentar un resumen o comprobante de liquidación.

### Consideraciones críticas

No fijar en el diseño porcentajes como si fueran definitivos. La cliente ha mencionado porcentajes configurables y diferentes conceptos aplicables según el caso. La fórmula exacta, el orden de descuentos y la forma de distribuir valores deben provenir de las reglas de negocio aprobadas.

No asumir que todos los conductores tienen la misma modalidad de pago. Los cambios posteriores a una liquidación cerrada deben quedar sujetos a permisos y trazabilidad.

---

## Interfaz 7. Reportes e indicadores

**Objetivo:** consultar, filtrar y analizar el comportamiento operativo y financiero por viaje, vehículo, propietario, conductor y periodo.

### Reportes principales

- Viajes por mes o rango de fechas.
- Viajes por placa.
- Viajes por empresa / cliente.
- Viajes por conductor.
- Gastos por viaje y vehículo.
- Comparación de vehículos en periodos equivalentes.
- Anticipos, pagos y saldos pendientes.
- Ganancia o rentabilidad por viaje y vehículo.
- Estados de cuenta de propietarios.
- Liquidaciones de conductores.
- Mantenimientos y gastos técnicos.
- Documentos próximos a vencer.

### Filtros

- Fecha inicial y final.
- Mes o año.
- Placa.
- Propietario.
- Conductor.
- Empresa / cliente.
- Tipo de gasto.
- Estado operativo.
- Estado financiero.

### Presentación

- Tabla de resultados como elemento principal.
- Totales y subtotales claramente identificados.
- Gráficos sencillos solo cuando ayuden a comparar o interpretar.
- Identificación de los criterios y periodo aplicados.
- Acciones de exportación únicamente si están contempladas en el alcance.

### Consideraciones

La comparación entre vehículos debe realizarse con periodos equivalentes y criterios visibles. Diferenciar ganancia calculada, saldo proyectado y dinero efectivamente recibido. Los reportes deben permitir rastrear el resultado hasta los viajes y movimientos que lo componen.

---

## 6. Navegación general sugerida

Mantener el sidebar y topbar consistentes en las siete interfaces.

1. Dashboard.
2. Propietarios.
3. Vehículos / cabezotes.
4. Tráileres.
5. Conductores.
6. Viajes.
7. Gastos.
8. Mantenimiento y control técnico.
9. Finanzas.
10. Liquidaciones.
11. Reportes.
12. Documentos.
13. Usuarios y configuración.

Los elementos pueden agruparse visualmente en categorías como **Operación**, **Recursos**, **Finanzas** y **Administración**, sin esconder las tareas frecuentes.

La pantalla solicitada debe mostrar el elemento correspondiente del sidebar como activo. El topbar debe conservar búsqueda, notificaciones y perfil, con controles coherentes entre pantallas.

---

## 7. Orden recomendado para diseñar las interfaces

1. Dashboard del administrador.
2. Gestión de recursos – formulario.
3. Gestión de viajes – tabla principal.
4. Detalle y seguimiento del viaje.
5. Gestión financiera y gastos generales.
6. Liquidaciones y cuenta del viaje.
7. Reportes e indicadores.

Diseñar primero el sistema visual global y aprobar la composición del Dashboard. Después, reutilizar exactamente el mismo sidebar, topbar, tipografía, estilos de botones, tablas, formularios y etiquetas en las demás pantallas.

---

## 8. Prompt maestro para futuras solicitudes de diseño

> Actúa como diseñador senior de producto digital especializado en plataformas ERP, logística y transporte terrestre de carga.
>
> Diseña únicamente la interfaz que solicite en este turno, tomando como fuente funcional esta guía actualizada y el documento de requerimientos funcionales aprobado de RL Transporte de Carga.
>
> La marca utiliza azul profundo `#102B50`, rojo `#D71920`, azul medio `#2563A6` y fondo `#F3F5F8`. Usa Manrope para títulos e Inter para texto general. Integra el logotipo oficial entregado por la cliente sin modificar su composición.
>
> Mantén la misma estructura visual de las pantallas ya aprobadas: sidebar persistente, topbar, área principal clara, tablas legibles, formularios organizados y componentes consistentes. Activa en el sidebar el módulo correspondiente a la pantalla solicitada.
>
> El estilo debe ser profesional, sobrio, limpio y poco saturado. Usa el coral como acento y para acciones principales, no como fondo dominante. Prioriza superficies claras, buen espaciado y jerarquía visual.
>
> Respeta los campos, relaciones y procesos documentados. Usa ejemplos ficticios realistas en COP y formatos colombianos. No inventes integraciones, automatizaciones, porcentajes, fórmulas financieras ni reglas de negocio. Diferencia estados operativos de estados financieros, anticipos de gastos y valores proyectados de pagos reales.
>
> No generes código. Entrega una imagen de alta fidelidad de la interfaz solicitada. No rediseñes el sistema visual completo en cada pantalla ni cambies el logo.

---

## 9. Criterios de aprobación

Antes de aprobar cada interfaz, verificar:

- [ ] Utiliza correctamente el logo oficial.
- [ ] Respeta los colores de marca y mantiene una apariencia poco saturada.
- [ ] Conserva sidebar y topbar de las pantallas anteriores.
- [ ] Activa el módulo correcto en el sidebar.
- [ ] Representa únicamente campos y acciones contemplados en los requerimientos.
- [ ] Distingue estados operativos y financieros.
- [ ] Distingue anticipos, gastos, pagos y saldos.
- [ ] Presenta los importes en COP y las fechas en formato local.
- [ ] Los formularios están agrupados y no saturados.
- [ ] Las tablas priorizan los datos más importantes y permiten consultar el detalle.
- [ ] Los cálculos muestran su desglose y no presentan reglas no aprobadas como definitivas.
- [ ] Considera alertas, estados vacíos, validaciones y confirmaciones cuando aplique.
- [ ] Es legible en escritorio y adaptable a pantallas más pequeñas.

---

**Documento relacionado:** Especificación de requerimientos funcionales de RL Transporte de Carga.  
**Documento complementario:** Arquitectura tecnológica – React, Laravel, API REST y MySQL.

**Nota:** la guía organiza el diseño de las siete interfaces principales; no implica que el sistema se limite a esas siete pantallas. Los módulos y funcionalidades restantes deberán representarse en vistas complementarias durante la implementación.

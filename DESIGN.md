---
name: "Innovation Labs / Zentrum"
description: "Tecnología operativa clara, humana y conectada"
colors:
  pulse-blue: "#0078F0"
  deep-operation: "#0B2A4F"
  ink-blue: "#0B1F3A"
  clear-sky: "#DCEBFF"
  mist-surface: "#F3F9FF"
  warm-white: "#FCFDFF"
  white-surface: "#FFFFFF"
typography:
  display:
    fontFamily: "Sora, Manrope, sans-serif"
    fontSize: "clamp(3.25rem, 7vw, 6.75rem)"
    fontWeight: 700
    lineHeight: 0.95
    letterSpacing: "-0.06em"
  headline:
    fontFamily: "Sora, Manrope, sans-serif"
    fontSize: "clamp(2.25rem, 4.5vw, 4.5rem)"
    fontWeight: 700
    lineHeight: 1.02
    letterSpacing: "-0.045em"
  title:
    fontFamily: "Sora, Manrope, sans-serif"
    fontSize: "clamp(1.35rem, 2vw, 2rem)"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "-0.03em"
  body:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.67
  label:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "0.78rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.12em"
rounded:
  pill: "999px"
  md: "14px"
  lg: "20px"
  xl: "28px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "24px"
  lg: "48px"
  section: "clamp(5rem, 10vw, 9rem)"
components:
  button-primary:
    backgroundColor: "{colors.pulse-blue}"
    textColor: "{colors.white-surface}"
    rounded: "{rounded.pill}"
    padding: "15px 28px"
  button-secondary:
    backgroundColor: "{colors.white-surface}"
    textColor: "{colors.deep-operation}"
    rounded: "{rounded.pill}"
    padding: "15px 28px"
  insight-chip:
    backgroundColor: "{colors.clear-sky}"
    textColor: "{colors.deep-operation}"
    rounded: "{rounded.pill}"
    padding: "10px 14px"
---

# Design System: Innovation Labs / Zentrum

## 1. Overview

**Creative North Star: "El pulso conectado"**

Zentrum debe sentirse como una operación viva que finalmente puede verse completa. La dirección visual combina la claridad de un centro de control durante una jornada de trabajo con la calidez de una plataforma diseñada alrededor de personas. El visitante debe percibir movimiento, conexión y dominio sin enfrentarse a una interfaz fría o intimidante.

La experiencia usa luz, aire y profundidad selectiva. El azul sostiene la identidad, pero el ritmo proviene de cambios de escala, composiciones asimétricas y secuencias visuales que convierten procesos complejos en una historia fácil de seguir. Se rechazan la estética de manual corporativo, la vigilancia punitiva y las cuadrículas repetitivas de tarjetas SaaS.

**Key Characteristics:**

- Narrativa visual basada en el ciclo conectado del colaborador.
- Azul luminoso sobre neutrales fríos ligeramente teñidos.
- Tipografía amplia, directa y con contraste de escala.
- Evidencia de producto integrada dentro de la historia.
- Movimiento ambiental breve, nunca decorativo ni obligatorio.

## 2. Colors

La paleta comunica precisión operativa con suficiente luminosidad para sentirse humana y accesible.

### Primary

- **Azul Pulso** (`#0078F0`): acciones principales, conexiones activas y puntos de atención.
- **Operación Profunda** (`#0B2A4F`): fondos de alto contraste, cierres comerciales y momentos de autoridad.

### Neutral

- **Tinta Azul** (`#0B1F3A`): texto principal y encabezados.
- **Cielo Claro** (`#DCEBFF`): indicadores suaves y superficies de relación.
- **Superficie Niebla** (`#F3F9FF`): alternancia de secciones y agrupación sin bordes excesivos.
- **Blanco Cálido** (`#FCFDFF`): fondo general, evitando blanco óptico en nuevas superficies.
- **Blanco de Superficie** (`#FFFFFF`): se conserva para componentes existentes y contenido sobre fondos complejos.

**The Pulse Rule.** Azul Pulso identifica una acción, conexión o evidencia importante. No se distribuye como decoración sin función.

## 3. Typography

**Display Font:** Sora (con Manrope como respaldo)
**Body Font:** Manrope (con system-ui como respaldo)

**Character:** La combinación es geométrica y segura en titulares, pero abierta y legible en contenido. La voz evita formalidad burocrática y mantiene un ritmo conversacional profesional.

### Hierarchy

- **Display** (700, `clamp(3.25rem, 7vw, 6.75rem)`, 0.95): una sola idea dominante en aperturas comerciales.
- **Headline** (700, `clamp(2.25rem, 4.5vw, 4.5rem)`, 1.02): cambios de capítulo y promesas de transformación.
- **Title** (600, `clamp(1.35rem, 2vw, 2rem)`, 1.2): capacidades y pruebas.
- **Body** (400, `1.125rem`, 1.67): párrafos de máximo 70 caracteres por línea.
- **Label** (700, `0.78rem`, 0.12em, mayúsculas): navegación narrativa y contexto breve.

**The One Sentence Rule.** Cada viewport dominante abre con una idea completa, no con un título y un subtítulo que repiten lo mismo.

## 4. Elevation

La profundidad es ambiental. Las superficies permanecen integradas al lienzo y solo la evidencia de producto, los controles interactivos y algunos momentos comerciales reciben elevación visible.

### Shadow Vocabulary

- **Ambiente suave** (`0 20px 44px rgba(19, 52, 86, 0.08)`): imágenes y superficies secundarias.
- **Evidencia** (`0 30px 80px rgba(19, 52, 86, 0.16)`): capturas protagonistas y piezas de producto.
- **Acción** (`0 22px 48px rgba(0, 120, 240, 0.26)`): botón principal sobre fondos claros.

**The Evidence Lifts Rule.** La sombra más intensa pertenece a pruebas reales del producto o acciones principales, nunca a bloques de texto ordinarios.

## 5. Components

### Buttons

- **Shape:** píldora completa (`999px`) con altura mínima de `56px`.
- **Primary:** Azul Pulso con texto claro y `15px 28px` de espacio interno.
- **Hover / Focus:** desplazamiento vertical máximo de `1px`, transición de salida rápida y anillo de foco visible.
- **Secondary:** superficie clara, borde azul tenue y texto Operación Profunda.

### Chips

- **Style:** contexto corto, borde sutil y fondo Cielo Claro o superficie translúcida.
- **State:** informativos por defecto; no deben parecer botones cuando no son interactivos.

### Cards / Containers

- **Corner Style:** `20px` a `28px` solo cuando el contenido necesita una superficie propia.
- **Background:** Superficie Niebla o Blanco Cálido.
- **Shadow Strategy:** plana por defecto; elevada únicamente para evidencia.
- **Border:** `1px` azul de baja opacidad cuando ayuda a definir el borde.
- **Internal Padding:** entre `24px` y `40px` según jerarquía.

### Inputs / Fields

- **Style:** fondo claro, borde azul tenue y radio `14px`.
- **Focus:** contorno Azul Pulso de `2px` con separación de `2px`.
- **Error / Disabled:** siempre deben incorporar texto o iconografía además del color.

### Navigation

La navegación usa Manrope, controles redondeados y estados activos por contraste tonal. En móvil debe convertirse en una ruta simple hacia el contenido y la demostración, no reducirse a enlaces diminutos.

### Flow Rail

Componente narrativo que conecta expediente, acciones, asistencia y Planilla. Usa una línea continua y cambios de escala para mostrar progreso sin convertirse en una infografía técnica.

## 6. Do's and Don'ts

### Do:

- **Do** abrir cada capítulo con un dolor o resultado reconocible.
- **Do** usar capturas reales y anonimizadas como evidencia, con contexto preciso.
- **Do** mantener párrafos por debajo de 70 caracteres por línea y suficiente aire entre ideas.
- **Do** respetar `prefers-reduced-motion` y conservar toda la historia sin animación.
- **Do** usar "colaborador", "personal" o "equipo" en el copy comercial.

### Don't:

- **Don't** convertir la página en un manual técnico, una ficha de funcionalidades ni una presentación institucional extensa.
- **Don't** usar lenguaje de vigilancia, castigo o control punitivo del personal.
- **Don't** publicar estadísticas inventadas, promesas absolutas o compatibilidades no comprobadas.
- **Don't** construir cuadrículas repetitivas de tarjetas con icono, título y párrafo.
- **Don't** usar la palabra "empleado" en el copy comercial.
- **Don't** copiar la estructura ni la terminología comercial de SAP.
- **Don't** usar texto con degradado, glassmorphism decorativo o franjas laterales gruesas como acento.

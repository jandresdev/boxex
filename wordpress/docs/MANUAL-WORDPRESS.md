# Boxex en WordPress — Guía de instalación y edición

## 1. Requisitos
- WordPress 6.5 o superior, PHP 8.0 o superior, HTTPS activo.
- Paquetes (versión 1.0.0), todos por j-developer.com:
  - `boxex-medios-img`, `boxex-medios-pdf`, `boxex-medios-video`: imágenes, PDF legales y video iniciales (separados para que cada subida sea liviana).
  - `boxex-core`: plugin con el contenido y el panel (49 KB).
  - `boxex-theme`: el tema (1,5 MB).

## 2. Instalación (orden obligatorio)
1. **Plugins → Añadir nuevo → Subir plugin**: subir los tres `boxex-medios-*` (no hace falta activarlos; se pueden activar sin efecto).
2. Subir y **activar** `boxex-core-<versión>.zip`.
3. **Apariencia → Temas → Añadir nuevo → Subir tema** → `boxex-theme-<versión>.zip` → Activar.
4. Al activar el plugin se importan los medios y se crean páginas, servicios, destinos, oficinas, documentos legales y menús. Es idempotente. Si instalaste los medios después, usa Boxex → Ajustes → "Restaurar contenido faltante".
5. **Ajustes → Enlaces permanentes** → "Nombre de la entrada" y guardar.
6. **Ajustes → Lectura** → "Una página estática": inicio = *Inicio*.

Si una subida da "El enlace que has seguido ha caducado", el hosting limita el tamaño: sube el archivo por el Administrador de archivos a `wp-content/plugins/` y extrae, o aumenta `upload_max_filesize` y `post_max_size`.

## 3. Dónde se edita cada cosa
Menú lateral **Boxex**:
| Qué | Dónde |
|---|---|
| Logo, teléfonos, WhatsApp, correos, redes, textos globales, pasos del recorrido | Boxex → Ajustes del sitio (pestañas) |
| Destinatarios de los formularios | Boxex → Ajustes → Formularios |
| Foto, título, descripción y botones del hero de cada página | Boxex → Imágenes y heros (o al editar la página, caja "Hero") |
| Slides del carrusel de inicio | Boxex → Ajustes → Inicio |
| Servicios, destinos, oficinas, documentos legales, preguntas frecuentes, condiciones | Menús propios dentro de Boxex |
| Solicitudes enviadas desde los formularios | Boxex → Solicitudes recibidas |

Para cambiar una imagen: clic en **Elegir imagen**, súbela o selecciónala de la Biblioteca y guarda. Medidas recomendadas: ver `docs/manual-de-imagenes-boxex.pdf`.

## 4. Formularios
- Envío vía AJAX con protección anti-spam (campo trampa, tiempo mínimo y límite de intentos por IP). Cada envío se guarda en *Solicitudes recibidas* y se notifica por correo.
- Si el correo falla, el usuario ve un botón de respaldo hacia WhatsApp.
- **Recomendado:** instalar un plugin SMTP (WP Mail SMTP, FluentSMTP) para que los correos no caigan en spam.

## 5. Mapa de oficinas
Usa MapLibre + OpenFreeMap (sin llave de API). Cada oficina requiere latitud, longitud y precisión (exacta/aproximada).

## 6. Buenas prácticas
- Hacer copia de seguridad antes de actualizar WordPress o plugins.
- Subir imágenes ya optimizadas (WebP/JPG, menos de 400 KB para heros).
- No editar archivos del tema directamente; los cambios de diseño se hacen recompilando `assets/css/src/main.css` (`npm run build:css`).

## 7. Solución de problemas
- *Páginas dan 404*: guardar de nuevo Ajustes → Enlaces permanentes.
- *Falta contenido inicial*: Boxex → Ajustes → "Restaurar contenido faltante" (no sobrescribe lo editado).
- *Mapa no carga*: revisar que el servidor permita conexiones salientes del navegador a tiles.openfreemap.org.

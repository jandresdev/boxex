# Activar el cotizador en línea (versión 1.2.0)

Sin estos pasos la página Cotizar se ve y funciona igual que antes.

## 1. Instalar
Subir `boxex-core-1.2.0.zip` (Plugins) y `boxex-theme-1.2.0.zip` (Apariencia → Temas).

## 2. Credenciales en el servidor
En el proyecto Docker `wordpress-pcjr`, servicio `wordpress`, agregar:

```yaml
    environment:
      BXC_QUOTE_EMAIL: ${BXC_QUOTE_EMAIL}
      BXC_QUOTE_PASSWORD: ${BXC_QUOTE_PASSWORD}
```

Los valores se escriben en las variables de entorno del proyecto, no en este repositorio. Volver a desplegar el proyecto.
Opcional: `BXC_QUOTE_API` si la API no está en `https://controlboxexpress.com/api`.

## 3. Probar la conexión
Boxex → Ajustes del sitio → **Cotizador** → «Probar conexión». Debe mostrar el número de ciudades.
Si la clave es incorrecta, el sitio espera 5 minutos antes de reintentar y envía un aviso al correo del administrador.

## 4. Validar antes de publicar
1. Comparar 10 cotizaciones con el sistema oficial (activar el cotizador en un momento de poco tráfico, o en una copia del sitio).
2. Confirmar la moneda y el **divisor de volumen**. Vacío = se envía `volumen: 0`, lo que puede cotizar por debajo en paquetes grandes y livianos.
3. Si todo coincide, dejar marcada la casilla «Mostrar el precio automático».

## Pruebas sin credenciales
`php -S 127.0.0.1:8090 wordpress/tools/mock-controlbox.php` simula la API (precios inventados).
En `wp-config.php` del entorno de pruebas: `BXC_QUOTE_API`, `BXC_QUOTE_EMAIL=web@example.com`, `BXC_QUOTE_PASSWORD=mock-pass`.

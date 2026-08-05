# Weather App

Esta aplicación PHP permite consultar el clima mediante una API externa y mostrar resultados desde la terminal.

## Requisitos

- PHP instalado en tu sistema
- Acceso a internet para consultar la API

## Cómo ejecutar

1. Abre una terminal en la carpeta del proyecto:

```bash
cd C:\laragon\www\weather-app
```

2. Ejecuta la aplicación con PHP:

```bash
php weather.php
```

## Qué hace

La app solicita información del clima y la muestra en la consola, usando el archivo [weather.php](weather.php) y el servicio ubicado en [src/WeatherService.php](src/WeatherService.php).

## Estructura importante

- [weather.php](weather.php): punto de entrada de la aplicación
- [src/WeatherService.php](src/WeatherService.php): lógica para obtener y procesar datos del clima
- [composer.json](composer.json): dependencias del proyecto

## Nota

Este proyecto se ejecuta desde la terminal, no desde un navegador.

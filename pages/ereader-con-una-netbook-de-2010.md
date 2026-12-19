---
title: Mi e-reader es una netbook del 2010
tags:
  - Proyectos
  - Linux
  - IA
date: 2026-12-18
template: post
description: Cómo convertí una HP Mini 110 en un e-reader de 376 MB con Alpine, OpenCode y mucha paciencia.
---

Tengo una HP Mini 110-1000 juntando polvo desde 2010. En algún momento le puse
Alpine Linux, con todo mi [setup de tmux +
NeoVim](https://github.com/4lb0/config), intentando hacer mi propia
versión de Omarchy. Pero no tardé mucho en darme cuenta de que con una
computadora vieja ya no podés navegar la web, así que abandoné el proyecto.

<img src="notbook-splash.png" alt="Pantalla de inicio de notbook, lector de libros" width="1024" height="600" />

## Por qué

La semana pasada hablaba con un compañero de laburo sobre lo raro que me parece
no haber tenido nunca un buen e-reader. Compré un par de modelos baratos, se
rompieron, y ahora no puedo pagar uno nuevo bueno.

Y ahí está la clave: cuando estoy leyendo un libro no quiero navegar la web.
Quiero exactamente lo contrario, cero distracciones. La netbook quedaba como
anillo al dedo para eso.

## Cómo

Arranqué con [OpenCode](https://opencode.ai/) y DeepSeek Flash. El primer
intento funcionó: podía navegar y abrir archivos epub. Apenas funcionaba, y era
terriblemente lento. Yo pensaba que iba a volar teniendo 2 GB de RAM dedicados
solamente al sistema operativo. Me equivocaba.

Le pedí a ChatGPT [un prompt](https://chatgpt.com/share/6b25b4ae-7ad4-83e8-b024-4f67aebea1c3)
para optimizarlo y la siguiente iteración prometía bastantes mejoras. Ahí me
motivé y seguí. Aparecieron un filtro en el menú y una
app básica de notas. Parte de la lentitud era el disco rígido (HDD).

<img src="notbook-biblioteca.jpg" alt="Biblioteca de notbook con estantes de libros" width="1200" height="900" />

Cuando ya tenía los epubs andando y los temas que me gustaban, empecé a optimizar
la batería. Es una batería de más de 15 años. No sé si sabías que podés tener el
sistema operativo entero en RAM y apagar el disco. Así que volé las notas por
completo. Seguí iterando: le pedía prompts a ChatGPT, le pegaba la salida de
OpenCode y le pedía nuevos prompts para la siguiente ronda.

<img src="notbook-leyendo.jpg" alt="Leyendo El Aleph en notbook con el menú de atajos abierto" width="1200" height="900" />

El código está en [github.com/4lb0/notbook](https://github.com/4lb0/notbook).
Está en español y personalizado para esta netbook puntual, pero sirve como base
si querés armar el tuyo.

## Lo que aprendí

Una vez que tenés la computadora conectada por SSH, podés pedirle a cualquier
agente que compile y pruebe el sistema operativo usando Docker localmente, y que
suba automáticamente las versiones nuevas por SSH.

Para llegar a un SSH funcionando, probá primero con un live USB tipo Ubuntu. Yo
intenté armar la ISO con Alpine desde cero y no lograba que se conectara al
WiFi. Le sacaba fotos a la salida de la pantalla, se las pasaba al agente,
generaba una ISO nueva y la metía de nuevo en el pendrive. Tardaba una eternidad.
Cuando por fin conseguí el flujo de trabajo con SSH, el progreso se volvió
rapidísimo.

Otra cosa que me olvidé de contar: para pasar archivos probé Samba, que parecía
lo más práctico para guardar archivos, pero no funcionó. rsync también me tiraba
errores de escritura. Al final terminé con una web a la que podés subirle
archivos, borrarlos y renombrarlos.

## Pensamientos finales

El sistema operativo final pesa unos ~376 MB. Todo el proceso fue bastante
divertido. Todavía tengo ganas de seguir mejorándolo, pero debería parar y
seguir con otra cosa.

Me encantaría leer sus experiencias también.

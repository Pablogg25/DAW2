# Actividad 3.1 — Hola Mundo en Tomcat desde cero (AWS EC2)

**Alumno:** Pablo González García  
**Módulo:** Despliegue de Aplicaciones Web (DAW2)  
**Curso:** 2026-2027  

---
## Cuestionario

1. **¿Qué papel cumple el servidor de aplicaciones en esta actividad?**  
   Tomcat actúa como contenedor de servlets y entorno de ejecución para nuestra aplicación Java. Escucha las peticiones HTTP en el puerto 8080, gestiona el ciclo de vida de `HolaMundoServlet`, ejecuta su método `doGet()` y devuelve al navegador la respuesta HTML generada.

2. **¿Qué es un servlet?**  
   Un servlet es una clase Java que extiende `HttpServlet` y está diseñada para recibir y procesar peticiones HTTP (como `GET` o `POST`) en el lado del servidor. No es un programa independiente de escritorio, sino un componente que se ejecuta dentro de un servidor de aplicaciones como Tomcat para generar contenido dinámico.

3. **¿Por qué el servlet no tiene método `main()`?**  
   Porque no es una aplicación Java autónoma que se arranque directamente desde la terminal con el comando `java`. Es el propio Tomcat quien arranca, instancia el objeto del servlet cuando llega una solicitud y llama automáticamente a `doGet()`.

4. **Describe qué ocurre desde que escribes la URL `/hola/hola` en el navegador hasta que ves el mensaje.**  
   El navegador envía una petición HTTP `GET` al puerto 8080 de la instancia EC2, donde la recibe el conector (Coyote) de Tomcat y se la entrega a Catalina. Catalina localiza el contexto `/hola` (la carpeta `webapps/hola`) y dentro de él el servlet mapeado con `@WebServlet("/hola")`, ejecuta `doGet()` y devuelve el HTML escrito en el `PrintWriter` como respuesta HTTP `200 OK`.

5. **¿Por qué Tomcat usa el puerto 8080 y no el 80?**  
   Porque en Linux los puertos por debajo del 1024 (como el 80 y el 443) son privilegiados y solo puede abrirlos `root`. Como por seguridad Tomcat se ejecuta bajo un usuario sin privilegios (`tomcat`), escucha en el puerto no privilegiado `8080`.

6. **¿Para qué sirve `servlet-api.jar`? ¿Por qué no lo copias dentro de la aplicación?**  
   `servlet-api.jar` aporta las clases e interfaces de la API de servlets (`jakarta.servlet.*`), que no vienen incluidas en el JDK estándar y son necesarias para compilar `HolaMundoServlet.java`. No se copia dentro de `WEB-INF/lib` porque el propio Tomcat ya lo proporciona en su directorio global `/opt/tomcat/lib/`; duplicarlo podría causar conflictos de versiones y errores de clase en tiempo de ejecución.
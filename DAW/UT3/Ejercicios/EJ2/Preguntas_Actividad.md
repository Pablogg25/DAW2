# Actividad 3.2 — Nginx y Tomcat (AWS Academy Learner Lab)

**Alumno:** Pablo González García  
**Módulo:** Despliegue de Aplicaciones Web (DAW2)  
**Curso:** 2026-2027  

---

1. **¿Qué función cumple el proxy inverso?**  
   Nginx actúa como único punto de entrada público en el puerto `80`. Recibe las peticiones HTTP de los clientes, sirve contenido estático si lo hubiera y reenvía las peticiones dinámicas hacia Tomcat (`[http://127.0.0.1:8080](http://127.0.0.1:8080)`), devolviendo la respuesta al navegador sin que el cliente interactúe nunca directamente con el servidor de aplicaciones.

2. **¿Qué ventajas aporta esta arquitectura?**  
   Aumenta la **seguridad** (el puerto `8080` de Tomcat no queda expuesto a Internet), mejora el **rendimiento** (Nginx gestiona eficientemente las conexiones y los archivos estáticos descargando a Tomcat), centraliza la terminación **HTTPS/TLS** en un solo punto y facilita la **escalabilidad** permitiendo balancear carga entre varias instancias de Tomcat.

3. **¿Qué diferencia existe con la práctica anterior?**  
   En la **Actividad 3.1**, el navegador se conectaba directamente a Tomcat a través del puerto no estándar `8080`, dejándolo expuesto al exterior. En la **Actividad 3.2**, el acceso se realiza por el puerto estándar `80` a través de Nginx, y Tomcat permanece oculto escuchando únicamente en `127.0.0.1:8080`.

4. **Papel de Nginx y Tomcat:**  
   **Nginx** es el *servidor web* y proxy inverso encargado de atender las peticiones HTTP entrantes del exterior, aplicar reglas de enrutado/seguridad y servir contenido estático. **Tomcat** es el *servidor de aplicaciones* (contenedor de servlets) encargado de ejecutar la lógica Java (`HolaMundoServlet`) y devolver las respuestas dinámicas a Nginx.
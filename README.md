## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[Prevencion del bullying]`
* **Institución:** `[Centro de Bachillerato Tecnologico Insdustrial y de Servicios 49]`
* **Equipo de Desarrollo / Autores:**
  * `[Juan Manuel Gonzalez Rios - Rol: Líder de Proyecto / Backend]`
  * `[Angel Fernando Vargas Zamora - Rol: Frontend / UI Designer]`
  * `[Gael Espericueta Romero - Rol: Base de Datos / QA Tester]`
* **Grupo y Turno:** `[ 5º Semestre - Grupo F]`
* **Profesor(a):** `[DUNIA LUNA MARTINEZ]`
* **Enlace al Repositorio en GitHub:** `[https://github.com/Juan-Manuel19/prevencion-bullying]`
* **Enlace al Sitio Web Publicado:** `[https://formulariobullying.infinityfreeapp.com/?i=1]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Esta plataforma web sirve para consientizar a los jovenes estudiantes sobre el bullying que existe en las escuelas de todo mexico. Y lo que pueden llegar a provocar con esas conductas, se muestran graficas de preguntas echas a jovenes en las cuales se ven la gran cantidad de casos sobre el bullying y te permite contestar el formulario, el sitio funciona como un espacio seguro donde la comunidad escolar puede comprender las dimenciones del acoso escolar a traves de datos reales visualizacion de estadisitcas con testimonios reales.]`

### 2.2 Problema que resuelve
* `[COMPLETAR AQUÍ: Punto 1 - Canal digital seguro y anónimo para reportar situaciones de convivencia.]`
* `[COMPLETAR AQUÍ: Punto 2 - Difulgación de recursos informativos y de apoyo para estudiantes.]`

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse sobre el bullying que sucede, y que expresen sus experiencias con el.
2. **Docentes y Orientadores:** Para poder revisar lo que los jovenes sienten al ser victimas del bullying y poder orientarlos.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :---|                       |                     |                        |
| **Frontend**             |Html5 y el Css3              Estandar        |estilos visuales y diseño responsivo                     |                        |
| **Backend**              | PHP                      |8.0 o superior                     |logica del servidor y manejo de formularios                        |
| **Base de Datos**        |Mysql                       |superior de la anterior                     |                        |almacenamineto de datos y registros de usuarios
| **Servidor Local**       |XAMMP                       | 8.0                    | es el entorno local de Apache y del MySQL                       |
| **Hosting Remoto**       |InfinityFree                       |pagina web                     |Alojamiento en la nube gratuito para subir la web                        |
| **Gestión BD Remota**    | phpMyAdmin                      | superior                    | administracio de las tablas y las consultas                       |
| **Transferencia FTP**    |                  |                     |                        |
| **Control de Versiones** |Git y git hub                       |superior                     |Los historiales de los cambios y el respaldo                        |
| **Editor de Código**     |Visual Studio code                       |estable                      |Toda la edicion del codigo y las fuentes de ese codigo                        |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion_bullying/
├── css/
│   └── estilos.css           # Estilos visuales y diseño responsivo
|   |__ estilos2.css
|   |__ estilos3.css               
├── img/                      
│   ├── logo.webp             # Recursos gráficos optimizados (WebP / JPG)
│   └── imagen1.webp
|   |__ imagen2.webp
|   |__ imagen3.webp   
|── conexion.php              # Conexión PDO segura a la base de datos MySQL
├── formulario.php            # Formulario y procesador POST de datos
├── index.php                 # Página de inicio / Pantalla principal
├── schema.sql                # Script de creación de tablas para phpMyAdmin
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: Pagina principal sobre la pagina web que se trata sobre el bullying sobre su prevencion donde se presenta la informacion 
* **`conexion.php`**: Se establce la conexion sobre la pagina web para que la puedan explorar que esto se conecat a la base de datos Mysql 
* **`formulario.php`**: El formulario sobre la prevencion de bullying se procesan los datos enviados por varios metodos el formulario puede llegarce a contestarse cada uno de los alumnos
* **`schema.sql`**: LAs tablas necesarias para poder importar las bases de datos en phpMyAdmin

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [https://formulariobullying.infinityfreeapp.com/?i=1]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_bullying';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `https://formulariobullying.infinityfreeapp.com/?i=1`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "epiz_XXXX_web";
   $user     = "epiz_XXXX";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `usuarios`
|    Campo   |       Tipo     |     Llave   |       Descripción      |
|------------|----------------|-------------|------------------------|
| `id`       | `INT (11)`     | Primary Key | Autoincremental        |
| `nombre`   | `VARCHAR(50)`  | NOT NULL    | Nombre del Usuario     |
| `password` | `varchar(255)` | NOT NULL    | Contraseña del usuario |

### 7.2 Esquema de la Tabla `formulario`
|    Campo       |       Tipo     |     Llave   |       Descripción                |
|----------------|----------------|-------------|----------------------------------|
| `id`           | `INT (11)`     | Primary Key | Autoincremental                  |
| `usuario_id`   | `VARCHAR(50)`  | NOT NULL    | Clave Foranea del id del Usuario |
| `genero`       | `varchar(255)` | NOT NULL    | Genero del Usuario               |
| `p1`           | `varchar(50)`  | NOT NULL    | Pregunta uno del cuestionario    |
| `p2`           | `varchar(50)`  | NOT NULL    | Pregunta dos del cuestionario    |
| `p3`           | `varchar(50)`  | NOT NULL    | Pregunta tres del cuestionario   |
| `p4`           | `varchar(50)`  | NOT NULL    | Pregunta cuatro del cuestionario |
| `p5`           | `varchar(30)`  | NOT NULL    | Pregunta cinco del cuestionario  |
| `p6`           | `varchar(30)`  | NOT NULL    | Pregunta seis del cuestionario   |
| `p7`           | `varchar(30)`  | NOT NULL    | Pregunta siete del cuestionario  |
| `p8`           | `varchar(50)`  | NOT NULL    | Pregunta ocho del cuestionario   |
| `p9`           | `varchar(50)`  | NOT NULL    | Pregunta nueve del cuestionario  |
| `p10`          | `varchar(50)`  | NOT NULL    | Pregunta diez del cuestionario   |
| `p11`          | `varchar(50)`  | NOT NULL    | Pregunta once del cuestionario   |
| `p12`          | `varchar(50)`  | NOT NULL    | Pregunta doce del cuestionario   |


### 7.2 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.
La pagina web tiene bien estructurada sus partes ya qye contiene un formulario que puedes contestar sin ningun problema y se registrara tu respuesta en la base de datos que hicimos en esta ocacion para este proyecto.
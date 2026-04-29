<div align="center">

  <h1>Sistema de Permisos de Administración en Yii2</h1>
  <p>
    Implementación de control de acceso por roles para complementar el RBAC del sistema,
    asegurando que cada usuario solo pueda ejecutar las acciones permitidas según su perfil.
  </p>

</div>

<hr>

<h2>Objetivo</h2>

<p>
  Este módulo fue desarrollado para resolver problemas de permisos dentro del sistema,
  centralizando la validación de accesos en el backend y reduciendo el riesgo de que un usuario
  entre a funciones que no le corresponden.
</p>

<h2>Esquema de Permisos de Administración</h2>

<p>
  La siguiente imagen muestra la distribución de permisos por módulo, acción y rol dentro del sistema.
  Sirve como guía visual para comprender qué usuarios pueden consultar, crear, actualizar o eliminar
  información en cada apartado administrativo.
</p>

<div align="center">
  <img src="Esquema%20de%20Permisos%20de%20Administración.jpeg" alt="Esquema de Permisos de Administración" style="max-width:100%; border:1px solid #dcdcdc; border-radius:12px;">
</div>

<h3>Cómo interpretar el esquema</h3>

<ul>
  <li><strong>Filas:</strong> representan los módulos administrativos y sus acciones CRUD.</li>
  <li><strong>Columnas:</strong> representan los roles del sistema.</li>
  <li><strong>Marcadores:</strong> indican los permisos habilitados para cada combinación de rol y acción.</li>
  <li><strong>Colores:</strong> se utilizan para resaltar visualmente permisos, restricciones o jerarquías dentro de la matriz.</li>
</ul>

<h3>Lectura general</h3>

<ul>
  <li><strong>Superusuario</strong> y <strong>Admin</strong> concentran la mayor cantidad de accesos.</li>
  <li><strong>Jefe de Carrera</strong>, <strong>Coordinador</strong> y <strong>Desarrollo Académico</strong> manejan permisos intermedios.</li>
  <li><strong>Docente</strong> y <strong>Capturista</strong> tienen permisos más limitados, enfocados a consultas o acciones específicas.</li>
  <li><strong>Usuario</strong> queda restringido a operaciones muy puntuales o de solo lectura, según la configuración del sistema.</li>
</ul>

<h2>¿Qué hace el controlador?</h2>

<p>
  El controlador <a href="AsignaturaController.php">AsignaturaController.php</a> administra el CRUD
  del modelo <strong>Asignatura</strong> y, al mismo tiempo, controla el acceso a sus acciones mediante
  reglas de permisos por rol.
</p>

<h3>Función principal</h3>

<p>
  Su propósito es garantizar que solo los usuarios autorizados puedan ver, crear, actualizar o eliminar
  asignaturas, tomando como referencia el rol asignado y el estado del usuario.
</p>

<h3>Acciones que controla</h3>

<ul>
  <li><strong>index:</strong> muestra el listado de asignaturas.</li>
  <li><strong>view:</strong> muestra el detalle de una asignatura específica y sus temas relacionados.</li>
  <li><strong>create:</strong> permite registrar una nueva asignatura.</li>
  <li><strong>update:</strong> permite editar una asignatura existente.</li>
  <li><strong>delete:</strong> elimina una asignatura únicamente si no tiene dependencias relacionadas.</li>
</ul>

<h3>Validación de permisos</h3>

<p>
  Dentro del método <strong>behaviors()</strong> se define la lógica de acceso por rol. El controlador:
</p>

<ul>
  <li>Obtiene el rol del usuario autenticado.</li>
  <li>Verifica que el usuario esté activo.</li>
  <li>Aplica reglas diferentes según el nivel del rol.</li>
  <li>Restringe acciones sensibles como la eliminación.</li>
</ul>

<h2>Descripción detallada del controlador</h2>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">1. behaviors()</h3>
  <p>
    Define las reglas de acceso al controlador. Dependiendo del rol del usuario, se habilitan o restringen
    acciones específicas. También se controla que las acciones de eliminación solo puedan ejecutarse por
    peticiones POST.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">2. actionIndex()</h3>
  <p>
    Carga el listado principal de asignaturas utilizando <strong>AsignaturaSearch</strong>.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">3. actionView()</h3>
  <p>
    Muestra una asignatura específica y también consulta sus temas relacionados mediante <strong>TemasSearch</strong>.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">4. actionCreate()</h3>
  <p>
    Permite registrar una nueva asignatura en la base de datos.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">5. actionUpdate()</h3>
  <p>
    Permite modificar los datos de una asignatura ya existente.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">6. actionDelete()</h3>
  <p>
    Elimina una asignatura solo si no existen relaciones dependientes con temas, instrumentaciones
    o asignaciones. Si hay dependencias, el sistema evita el borrado para mantener la integridad de los datos.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">7. findModel()</h3>
  <p>
    Busca una asignatura por su identificador. Si no existe, devuelve un error 404.
  </p>
</div>

<div style="border:1px solid #e5e5e5; border-radius:12px; padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0;">8. actionList()</h3>
  <p>
    Genera opciones HTML para mostrar asignaturas filtradas por plan. Se utiliza normalmente en listas
    desplegables dinámicas.
  </p>
</div>

<h2>Relación entre el esquema y el controlador</h2>

<p>
  El esquema visual y el controlador trabajan juntos para resolver el control de accesos dentro del sistema:
</p>

<ul>
  <li>El esquema documenta cómo deben distribuirse los permisos por rol.</li>
  <li>El controlador aplica esas reglas en tiempo de ejecución.</li>
  <li>El usuario solo ve y ejecuta las acciones que le corresponden.</li>
  <li>Se evita el acceso manual a rutas restringidas aunque el usuario intente ingresar por URL.</li>
</ul>

<h2>Beneficios de esta implementación</h2>

<ul>
  <li>Centraliza la lógica de permisos en el backend.</li>
  <li>Mejora la seguridad del sistema.</li>
  <li>Evita inconsistencias entre la interfaz y las rutas del servidor.</li>
  <li>Facilita el mantenimiento y la escalabilidad del módulo.</li>
  <li>Complementa correctamente el RBAC ya implementado en Yii2.</li>
</ul>

<h2>Conclusión</h2>

<p>
  Esta implementación permite administrar los permisos de forma clara, ordenada y segura.
  El controlador <a href="AsignaturaController.php">AsignaturaController.php</a> funciona como
  pieza central del control de acceso, mientras que el esquema visual sirve como referencia para
  comprender la distribución de privilegios dentro del sistema.
</p>
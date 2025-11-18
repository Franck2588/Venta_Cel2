<?php

/* Database connection values */
define("DB_HOST", "localhost");
define("DB", "phone_storeA");
define("DB_USER", "root");
define("DB_PASS", "");

/* Default options - Ahora inicia en login */
define("DEFAULT_CONTROLLER", "usuario");
define("DEFAULT_ACTION", "login");

/* Configuración de sesiones */
define("SESSION_LIFETIME", 604800); // 7 días en segundos
define("COOKIE_LIFETIME", 604800); // 7 días

/* Rutas de archivos */
define("UPLOAD_DIR", "uploads/");
define("MAX_FILE_SIZE", 5242880); // 5MB

?>
<?php

$env = [
    [
        'name' => 'Configuración General',
        'slug' => 'setup',
        'icon' => 'bi bi-gear',
        'fields' => [
            ['separator' => 'Sistema', 'title' => 'Nombre del Proyecto', 'key' => 'APP_NAME', 'value' => 'Mi Sistema', 'placeholder' => 'Ej. ALEVER'],
            ['title' => 'URL del Sitio', 'key' => 'APP_URL', 'value' => 'http://localhost', 'placeholder' => 'https://tudominio.mx'],
            ['title' => 'Subdominios Ignorados', 'key' => 'IGNORE_SUBDOMAINS', 'value' => 'www,127', 'help' => 'Subdominios separados por coma que no corresponden a una empresa (ej. www,app).'],
            ['title' => 'Modo Depuración (Debug)', 'key' => 'APP_DEBUG', 'value' => 'false', 'ftype' => 'bool', 'help' => 'Actívalo solo temporalmente si necesitas diagnosticar un error 500.'],
            ['title' => 'Deshabilitar Página de Inicio (Landing)', 'key' => 'DISABLE_LANDING', 'value' => 'true', 'ftype' => 'bool', 'help' => 'Si está activo, el sistema abrirá directamente en la pantalla de Login.'],
            ['title' => 'Entorno de la Aplicación', 'key' => 'APP_ENV', 'value' => 'production', 'ftype' => 'select', 'data' => ['local' => 'Local (Pruebas)', 'production' => 'Producción']],
            [
                'separator' => 'Envíos de Campañas y Recordatorios (Global)',
                'title' => 'Modo de envío de Campañas y Recordatorios',
                'key' => 'CAMPAIGN_SEND_MODE',
                'value' => 'normal',
                'ftype' => 'select',
                'help' => 'Cron HTTP usa: */5 * * * * curl -s https://movil.alever.mx/ejecutar-cola | Cron CLI usa: * * * * * /usr/bin/flock -n /tmp/wpbox_queue.lock /usr/local/bin/php /ruta/al/proyecto/artisan wpbox:process-queue >/dev/null 2>&1',
                'data' => [
                    'normal' => 'Normal (envío inmediato; puede tardar si son muchos mensajes)',
                    'cron' => 'Cron HTTP (encola en Jobs y procesa con /ejecutar-cola)',
                    'cron_cli' => 'Cron CLI Optimizado (procesa por consola en cPanel sin saturar el sitio)',
                ],
            ],
        ],
    ],
    [
        'name' => 'Notificaciones (Pusher)',
        'slug' => 'plugins',
        'icon' => 'bi bi-bell',
        'fields' => [
            ['separator' => 'Pusher (Notificaciones en Tiempo Real)', 'title' => 'Pusher App ID', 'key' => 'PUSHER_APP_ID', 'value' => '', 'help' => 'Identificador de tu aplicación en Pusher.'],
            ['title' => 'Pusher App Key', 'key' => 'PUSHER_APP_KEY', 'value' => ''],
            ['title' => 'Pusher App Secret', 'key' => 'PUSHER_APP_SECRET', 'value' => ''],
            ['title' => 'Pusher App Cluster', 'key' => 'PUSHER_APP_CLUSTER', 'value' => 'us2', 'placeholder' => 'Ej. us2, mt1, eu'],
            ['title' => 'Driver de Transmisión (Broadcast)', 'key' => 'BROADCAST_DRIVER', 'value' => 'log', 'ftype' => 'select', 'data' => ['pusher' => 'Pusher (Tiempo real)', 'log' => 'Log (Desactivado)']],
        ],
    ],
    [
        'name' => 'Correo (SMTP)',
        'slug' => 'smtp',
        'icon' => 'bi bi-envelope-at',
        'fields' => [
            ['separator' => 'Servidor de Correo Saliente', 'title' => 'Driver de Correo', 'key' => 'MAIL_MAILER', 'value' => 'smtp', 'ftype' => 'select', 'data' => ['smtp' => 'SMTP', 'sendmail' => 'PHP Sendmail']],
            ['title' => 'Servidor (Host)', 'key' => 'MAIL_HOST', 'value' => '', 'placeholder' => 'Ej. smtp.gmail.com'],
            ['title' => 'Puerto', 'key' => 'MAIL_PORT', 'value' => '587', 'help' => 'Puertos comunes: 465 (SSL) o 587 (TLS).'],
            ['title' => 'Encriptación', 'key' => 'MAIL_ENCRYPTION', 'value' => 'tls', 'ftype' => 'select', 'data' => ['' => 'Ninguna', 'tls' => 'TLS (puerto 587)', 'ssl' => 'SSL (puerto 465)', 'starttls' => 'STARTTLS']],
            ['title' => 'Usuario SMTP', 'key' => 'MAIL_USERNAME', 'value' => ''],
            ['title' => 'Contraseña SMTP', 'key' => 'MAIL_PASSWORD', 'value' => ''],
            ['title' => 'Correo Remitente (From Address)', 'key' => 'MAIL_FROM_ADDRESS', 'value' => '', 'placeholder' => 'no-responder@tudominio.mx'],
            ['title' => 'Nombre Remitente (From Name)', 'key' => 'MAIL_FROM_NAME', 'value' => 'Sistema'],
        ],
    ],
];

return [
    'env' => $env,
];
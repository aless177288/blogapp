<?php

namespace App\Support;

/**
 * Fuente única de verdad para el perfil profesional, stack, proyectos y experiencia.
 * Actualiza aquí tus enlaces reales (GitHub, LinkedIn, Email, CV y proyectos).
 */
class PortfolioProfile
{
    public static function data(): array
    {
        return [
            'name' => 'Esteban Valles',
            'brand' => 'Esteban Valles',
            'role' => 'Desarrollador Full-Stack · Laravel, React, Docker & IoT',
            'short_role' => 'Full-Stack Developer',
            'availability' => 'Disponible para nuevas oportunidades · Remoto / Híbrido',
            'location' => 'Nuevo Laredo, Tamaulipas, México (UTC-6)',
            'avatar' => '/img/vallespng.png',
            'headline' => 'Diseño y despliego aplicaciones web rápidas, mantenibles y listas para producción.',
            'summary' => 'Más de 5 años construyendo software de extremo a extremo: desde APIs y backends sólidos en Laravel y FastAPI, hasta interfaces limpias, despliegue optimizado en Docker/Linux e integración con dispositivos IoT.',

            // Enlaces clave para reclutadores (reemplaza por tus URLs reales)
            'links' => [
                'email' => 'contacto@estebanvalles.info',
                'github' => 'https://github.com/estebanvalles',
                'linkedin' => 'https://www.linkedin.com/in/estebanvalles',
                'twitter' => 'https://twitter.com/aless177288',
                'cv_url' => '#contacto', // Cambia a '/cv/Esteban-Valles-CV.pdf' cuando subas tu PDF a public/cv/
                'cv_label' => 'Solicitar / Ver CV',
            ],

            // Métricas rápidas escaneables en 5 segundos
            'highlights' => [
                [
                    'value' => '5+ años',
                    'label' => 'Experiencia en desarrollo',
                ],
                [
                    'value' => 'Full-Stack',
                    'label' => 'Laravel · React · FastAPI',
                ],
                [
                    'value' => 'DevOps & IoT',
                    'label' => 'Docker · Linux · ESP32',
                ],
            ],

            // Stack técnico organizado por capas (fácil de cruzar contra una vacante)
            'skills' => [
                [
                    'category' => 'Backend & APIs',
                    'icon' => 'fa-solid fa-server',
                    'description' => 'Arquitectura limpia, APIs REST, autenticación y optimización de consultas.',
                    'items' => ['PHP 8', 'Laravel', 'FastAPI', 'Python', 'Node.js', 'REST APIs', 'Eloquent ORM'],
                ],
                [
                    'category' => 'Frontend & UI',
                    'icon' => 'fa-solid fa-layer-group',
                    'description' => 'Interfaces responsivas, accesibles y enfocadas en velocidad de carga.',
                    'items' => ['JavaScript', 'React', 'Tailwind CSS', 'HTML5 / CSS3', 'Blade', 'Bootstrap'],
                ],
                [
                    'category' => 'Bases de Datos',
                    'icon' => 'fa-solid fa-database',
                    'description' => 'Modelado relacional, indexación, prevención de N+1 y ajuste de memoria.',
                    'items' => ['MariaDB', 'MySQL', 'SQL', 'Optimización de índices', 'Migraciones & Seeders'],
                ],
                [
                    'category' => 'DevOps & Linux',
                    'icon' => 'fa-solid fa-cubes',
                    'description' => 'Contenedores ligeros, servidores web y despliegue en VPS de recursos limitados.',
                    'items' => ['Docker', 'Docker Compose', 'Nginx', 'Linux', 'DigitalOcean', 'PHP-FPM / OPcache', 'Git'],
                ],
                [
                    'category' => 'IoT & Hardware',
                    'icon' => 'fa-solid fa-microchip',
                    'description' => 'Telemetría en tiempo real, automatización física y prototipado.',
                    'items' => ['ESP32', 'Arduino', 'MQTT', 'Electrónica', 'Fusion 360', 'Impresión 3D'],
                ],
            ],

            // Proyectos destacados en formato Case Study (Problema -> Solución -> Impacto)
            'projects' => [
                [
                    'category' => 'SaaS · Flutter · IA',
                    'title' => 'Kortez — Gestión de barberías con WhatsApp e IA',
                    'problem' => 'Organizar citas, atención, cobros y comisiones de distintas barberías, manteniendo separados sus datos.',
                    'solution' => 'API con FastAPI y PostgreSQL, aplicación Flutter para Android y Web e integración con WhatsApp y OpenAI para recopilar solicitudes de reserva con confirmación humana.',
                    'impact' => 'Demostración desplegada en DigitalOcean con HTTPS, administración de barberías y controles para pausar la IA.',
                    'stack' => ['Flutter', 'FastAPI', 'PostgreSQL', 'OpenAI', 'WhatsApp Cloud API', 'Docker'],
                    'repo_url' => null,
                    'demo_url' => 'https://demo.estebanvalles.info',
                    'download_url' => 'https://demo.estebanvalles.info/downloads/kortez-demo-0.1.0.apk',
                    'download_version' => '0.1.0',
                    'download_size' => '58.6 MB',
                    'featured' => true,
                ],
                [
                    'category' => 'Full-Stack · DevOps',
                    'title' => 'Plataforma Blog & Portafolio Optimizada para VPS',
                    'problem' => 'Ejecutar una app Laravel completa con base de datos y panel admin en servidores económicos de 512 MB – 1 GB de RAM sin caídas por memoria.',
                    'solution' => 'Contenerización con Docker Compose (PHP-FPM ondemand, Nginx Alpine con Gzip y MariaDB tuneado a 64 MB de buffer), consultas sin N+1, caché de vistas y contacto vía Telegram Bot API con rate limiting.',
                    'impact' => 'Consumo base < 50 MB en PHP-FPM, pruebas automatizadas con PHPUnit y arquitectura limpia SOLID.',
                    'stack' => ['Laravel 8', 'PHP 8.2', 'Docker', 'Nginx', 'MariaDB', 'PHPUnit'],
                    'repo_url' => 'https://github.com/estebanvalles',
                    'demo_url' => '/',
                    'featured' => true,
                ],
                [
                    'category' => 'IoT · Backend',
                    'title' => 'Sistema de Telemetría y Monitoreo con ESP32 & MQTT',
                    'problem' => 'Capturar y visualizar métricas de sensores distribuidos en tiempo real con baja latencia y hardware accesible.',
                    'solution' => 'Nodos ESP32 comunicados mediante broker MQTT hacia un backend ligero de ingesta y panel web de consulta y alertas.',
                    'impact' => 'Monitoreo continuo 24/7 con reconexión automática y registro histórico consultable.',
                    'stack' => ['ESP32', 'MQTT', 'FastAPI', 'Docker', 'Linux'],
                    'repo_url' => 'https://github.com/estebanvalles',
                    'demo_url' => null,
                    'featured' => false,
                ],
                [
                    'category' => 'Web App · Gestión',
                    'title' => 'Panel Administrativo CMS con Gestión Multimedia',
                    'problem' => 'Administrar publicaciones técnicas, etiquetas relacionales y galerías de imágenes sin dejar archivos huérfanos en disco.',
                    'solution' => 'CRUD protegido por autenticación, Form Requests desacoplados, relaciones Many-to-Many y eventos de modelo Eloquent para borrado en cascada en storage.',
                    'impact' => 'Flujo editorial ágil, seguro y con limpieza automática de almacenamiento.',
                    'stack' => ['Laravel', 'Eloquent', 'MySQL', 'JavaScript', 'Blade'],
                    'repo_url' => 'https://github.com/estebanvalles',
                    'demo_url' => null,
                    'featured' => false,
                ],
            ],

            // Trayectoria profesional (reemplaza o amplía con tus puestos reales)
            'experience' => [
                [
                    'period' => '2021 — Actualidad',
                    'role' => 'Desarrollador Full-Stack Independiente',
                    'company' => 'Proyectos Web, APIs & Automatización',
                    'achievements' => [
                        'Diseño y desarrollo de aplicaciones web a medida con Laravel, PHP 8, JavaScript y bases de datos MySQL/MariaDB.',
                        'Despliegue y administración de entornos Linux/Docker en VPS con Nginx, SSL, OPcache y optimización de recursos.',
                        'Integración de APIs externas (Telegram Bot API, webhooks, servicios REST) y soluciones de telemetría IoT con ESP32/MQTT.',
                    ],
                ],
                [
                    'period' => '2019 — 2021',
                    'role' => 'Desarrollador de Software & Soporte de Sistemas',
                    'company' => 'Desarrollo Web, Bases de Datos e Infraestructura',
                    'achievements' => [
                        'Desarrollo y mantenimiento de aplicaciones internas web y de escritorio orientadas a gestión operativa.',
                        'Diseño de consultas SQL, respaldos automatizados y administración de redes y sistemas operativos.',
                        'Documentación técnica y acompañamiento directo a usuarios finales y clientes.',
                    ],
                ],
            ],

            // Formación y aprendizaje continuo
            'education' => [
                [
                    'period' => 'Formación Profesional',
                    'title' => 'Ingeniería / Desarrollo de Software y Sistemas',
                    'institution' => 'Especialización en Desarrollo Web, Bases de Datos y Linux',
                    'details' => 'Enfoque práctico en arquitectura backend, administración de servidores, redes y electrónica aplicada.',
                ],
                [
                    'period' => 'Actualización Continua',
                    'title' => 'Arquitectura Laravel, Docker, APIs Modernas & IoT',
                    'institution' => 'Pruebas automatizadas (PHPUnit), FastAPI, React y despliegue en la nube',
                    'details' => 'Documentación abierta de aprendizajes y guías prácticas en el blog técnico.',
                ],
            ],
        ];
    }
}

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
                'github' => 'https://github.com/aless177288',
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
                    'label' => 'FastAPI · Laravel · Flutter · Next.js',
                ],
                [
                    'value' => 'DevOps & IoT',
                    'label' => 'Docker · Linux · PostgreSQL · ESP32',
                ],
            ],

            // Stack técnico organizado por capas (fácil de cruzar contra una vacante)
            'skills' => [
                [
                    'category' => 'Backend & APIs',
                    'icon' => 'fa-solid fa-server',
                    'description' => 'Arquitectura multi-tenant, APIs REST, autenticación JWT/Argon2 y optimización.',
                    'items' => ['Python', 'FastAPI', 'SQLAlchemy', 'PHP 8', 'Laravel', 'Node.js', 'Fastify', 'JWT & RBAC'],
                ],
                [
                    'category' => 'Frontend & Mobile',
                    'icon' => 'fa-solid fa-layer-group',
                    'description' => 'Aplicaciones móviles multiplataforma e interfaces web rápidas y responsivas.',
                    'items' => ['Flutter', 'Dart', 'Next.js', 'React', 'TypeScript', 'Tailwind CSS', 'Blade'],
                ],
                [
                    'category' => 'Bases de Datos',
                    'icon' => 'fa-solid fa-database',
                    'description' => 'Modelado relacional, migraciones con Alembic/Laravel, índices y ajuste de memoria.',
                    'items' => ['PostgreSQL', 'Alembic', 'MariaDB', 'MySQL', 'SQL', 'Optimización de índices'],
                ],
                [
                    'category' => 'DevOps & Linux',
                    'icon' => 'fa-solid fa-cubes',
                    'description' => 'Contenedores ligeros, proxy inverso Nginx, HTTPS y despliegue en VPS.',
                    'items' => ['Docker', 'Docker Compose', 'Nginx', 'Linux', 'DigitalOcean', 'Certbot SSL', 'Git'],
                ],
                [
                    'category' => 'IoT & Integraciones IA',
                    'icon' => 'fa-solid fa-microchip',
                    'description' => 'Automatización física con microcontroladores y asistentes conversacionales con IA.',
                    'items' => ['ESP32', 'Arduino', 'OpenAI API', 'WhatsApp Webhooks', 'Electrónica', 'Impresión 3D'],
                ],
            ],

            // Proyectos destacados en formato Case Study (Problema -> Solución -> Impacto)
            'projects' => [
                [
                    'category' => 'SaaS Multi-Tenant · Mobile & Backend',
                    'title' => 'Barbershop Kortez — Plataforma SaaS de Gestión Integral para Barberías',
                    'problem' => 'Centralizar agenda, walk-ins, servicios, caja y comisiones de múltiples barberías en una sola plataforma escalable con aislamiento total de datos y roles por negocio.',
                    'solution' => 'App móvil mobile-first en Flutter desacoplada de una API REST en Python 3.12 + FastAPI + PostgreSQL (SQLAlchemy 2 y Alembic), seguridad JWT + Argon2, RBAC multi-tenant, Docker Compose y prototipo de asistente por WhatsApp con OpenAI.',
                    'impact' => 'Arquitectura SaaS validada en Docker con 43 pruebas automatizadas exitosas en 6.65 s, precios históricos inmutables en citas y trazabilidad completa entre agenda, caja y comisiones.',
                    'stack' => ['Flutter', 'FastAPI', 'PostgreSQL', 'SQLAlchemy', 'Docker', 'JWT', 'OpenAI', 'WhatsApp API'],
                    'repo_url' => null,
                    'demo_url' => '/blog/barbershop-kortez',
                    'demo_label' => 'Ver caso de estudio',
                    'featured' => true,
                ],
                [
                    'category' => 'Full-Stack · Producción',
                    'title' => 'Pino Burger — Menú Digital, Carrito y Analítica Web',
                    'problem' => 'Dotar al restaurante de presencia digital propia con menú interactivo, promociones, sucursales y medición real de intención de compra.',
                    'solution' => 'Arquitectura en dos repositorios: frontend en Next.js 16 + React + TypeScript y API en Fastify + PostgreSQL 17, desplegados en contenedores Docker detrás de Nginx con HTTPS y Google Tag Manager + Analytics.',
                    'impact' => 'En producción en pinoburger.com con catálogo completo, carrito de compras e instrumentación analítica lista para decisiones comerciales.',
                    'stack' => ['Next.js', 'React', 'TypeScript', 'Fastify', 'PostgreSQL', 'Docker', 'Nginx'],
                    'repo_url' => 'https://github.com/aless177288/pino-burger-web',
                    'demo_url' => 'https://pinoburger.com',
                    'featured' => false,
                ],
                [
                    'category' => 'Full-Stack · Laravel & DevOps',
                    'title' => 'Centinelas de San José — Registro y Confirmación de Asistentes',
                    'problem' => 'Digitalizar el registro y confirmación de asistentes para un evento presencial, reemplazando procesos manuales por una web rápida y móvil.',
                    'solution' => 'Aplicación en Laravel 13 y PHP 8.4 con flujo dedicado de registro y confirmación, desplegada de forma aislada en Linux + Nginx sobre DigitalOcean con dominio y SSL propios.',
                    'impact' => 'Operó en producción para el evento presencial del 20 de noviembre de 2026 con gestión eficiente de ciclo de vida en VPS compartido.',
                    'stack' => ['Laravel 13', 'PHP 8.4', 'MySQL', 'Nginx', 'Linux', 'DigitalOcean'],
                    'repo_url' => 'https://github.com/aless177288/centinelas',
                    'demo_url' => '/blog/centinelas-san-jose',
                    'demo_label' => 'Ver caso de estudio',
                    'featured' => false,
                ],
                [
                    'category' => 'Full-Stack · DevOps',
                    'title' => 'Plataforma Blog & Portafolio Optimizada para VPS',
                    'problem' => 'Ejecutar una app Laravel completa con base de datos y panel admin en un VPS compartido de 1 GB de RAM sin caídas por memoria.',
                    'solution' => 'Contenerización con Docker Compose (PHP-FPM ondemand, OPcache, Nginx Alpine con Gzip y MariaDB tuneado a 64 MB de buffer), consultas sin N+1 y contacto vía Telegram Bot API con rate limiting.',
                    'impact' => 'Consumo base < 50 MB en PHP-FPM, pruebas automatizadas con PHPUnit y convivencia sin conflictos junto a otros servicios productivos.',
                    'stack' => ['Laravel', 'PHP 8.2', 'Docker', 'Nginx', 'MariaDB', 'PHPUnit'],
                    'repo_url' => 'https://github.com/aless177288/blogapp',
                    'demo_url' => '/',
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

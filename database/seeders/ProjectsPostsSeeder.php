<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProjectsPostsSeeder extends Seeder
{
    /**
     * Inserta o actualiza de forma idempotente el catálogo completo de 15 proyectos.
     * Diseñado para respaldar todo el portafolio técnico en código y restaurarlo en
     * cualquier servidor nuevo sin perder trabajo ni tocar usuarios existentes.
     *
     * @return void
     */
    public function run()
    {
        // 1. Asegurar categorías base del blog
        $baseCategories = [
            'Full-Stack',
            'Backend Development',
            'Frontend Development',
            'DevOps & Linux',
            'Internet of Things',
            'Artificial Intelligence',
            '3D Printing',
            'Electronics',
            'Personal Projects',
        ];

        $categoryMap = [];
        foreach ($baseCategories as $categoryName) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $categoryMap[$categoryName] = $category->id;
        }

        // 2. Eliminar el post de ejemplo inicial si todavía existe
        $placeholder = Post::where('url', 'mi-primer-post')->first();
        if ($placeholder) {
            $placeholder->delete();
        }

        // 3. Catálogo completo de 15 proyectos (Barbershop Kortez / Kaviro siempre en #1)
        $projects = [
            // #1 — PROYECTO ESTRELLA
            [
                'title'        => 'Barbershop Kortez (Kaviro) — Plataforma SaaS de Gestión Integral para Barberías',
                'url'          => 'barbershop-kortez',
                'published_at' => Carbon::parse('2026-12-03 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Flutter',
                    'FastAPI',
                    'PostgreSQL',
                    'Docker',
                    'Python',
                    'Dart',
                    'SQLAlchemy',
                    'Alembic',
                    'JWT',
                    'OpenAI',
                    'WhatsApp API',
                    'Multi-Tenant',
                ],
                'excerpt'      => 'Plataforma SaaS multi-negocio para barberías (Barbershop Manager / Kaviro) con app móvil en Flutter, API REST en FastAPI + PostgreSQL, caja, comisiones y asistente por WhatsApp.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Proyecto Estrella · SaaS Multi-Tenant (Barbershop Kortez / Kaviro):</strong> Plataforma móvil y backend independiente construida con <strong>Flutter</strong>, <strong>FastAPI</strong>, <strong>PostgreSQL</strong> y <strong>Docker</strong>, validada con <strong>43 pruebas automatizadas exitosas en 6.65 segundos</strong> y diseñada para operar múltiples barberías con aislamiento total de datos.
</blockquote>

<h2>El reto de negocio</h2>
<p>Las barberías independientes y negocios con múltiples sucursales necesitan centralizar sus operaciones diarias: administrar citas, atender clientes sin cita (<em>walk-ins</em>), controlar servicios realizados, gestionar empleados y mantener visibilidad real sobre ingresos y comisiones.</p>
<p>El objetivo de <strong>Barbershop Kortez / Kaviro</strong> fue diseñar una plataforma SaaS escalable que permita administrar distintas barberías desde un mismo sistema, garantizando aislamiento estricto de datos por establecimiento y herramientas específicas para propietarios, administradores, barberos y recepcionistas.</p>

<h2>Solución y arquitectura técnica</h2>
<p>Se implementó una arquitectura cliente-servidor desacoplada con una aplicación móvil <em>mobile-first</em> en <strong>Flutter (Dart)</strong> y un backend independiente en <strong>Python 3.12</strong> con <strong>FastAPI</strong> y <strong>Uvicorn</strong>. La persistencia relacional corre en <strong>PostgreSQL</strong> con <strong>SQLAlchemy 2</strong> y migraciones controladas por <strong>Alembic</strong>, centralizando la configuración mediante <strong>Pydantic Settings</strong>.</p>
<p>La seguridad emplea tokens <strong>JWT</strong>, contraseñas protegidas con <strong>Argon2</strong> y control de acceso basado en membresías y roles por negocio. Toda la infraestructura del backend se ejecuta en <strong>Docker Compose</strong> sobre una imagen <code>python:3.12-slim</code>, exponiendo endpoints de monitoreo <code>/health</code> y <code>/health/db</code>.</p>

<h2>Funcionalidades clave</h2>
<ul>
    <li><strong>Arquitectura SaaS Multi-Tenant:</strong> Administración de múltiples barberías mediante entidades <code>Business</code>, <code>User</code> y <code>Membership</code>, con identificadores UUID y aislamiento de datos por negocio.</li>
    <li><strong>Control de acceso basado en roles (RBAC):</strong> Permisos diferenciados para <code>owner</code>, <code>admin</code>, <code>barber</code> y <code>receptionist</code> según la membresía del usuario en cada establecimiento.</li>
    <li><strong>Aplicación móvil en Flutter:</strong> Cliente móvil preparado para operación diaria desde dispositivos Android.</li>
    <li><strong>Citas programadas y walk-ins:</strong> Flujo completo con ciclo de estados <code>pending</code>, <code>confirmed</code>, <code>in_progress</code>, <code>completed</code> y <code>cancelled</code>, manejando zona horaria operativa <code>America/Matamoros</code>.</li>
    <li><strong>Precios históricos inmutables:</strong> Cada reservación conserva el nombre y precio exacto del servicio al momento de agendar, protegiendo la integridad contable ante cambios futuros en el catálogo.</li>
    <li><strong>Módulo de caja y comisiones:</strong> Registro de cobros vinculados a servicios completados y cálculo trazable de comisiones por barbero.</li>
    <li><strong>Ecosistema de IA y WhatsApp:</strong> Integración con el prototipo conversacional de WhatsApp Business + FastAPI + OpenAI para automatizar atención y programación de citas.</li>
</ul>

<h2>Decisiones de arquitectura y validación</h2>
<p>La resolución del contexto multi-tenant se centralizó en dependencias dedicadas como <code>get_current_user</code>, <code>get_current_membership</code> y diagnósticos con <code>diagnose_business_access</code>, evitando cruces de información entre negocios. El backend se desplegó y validó en red local mediante Docker (<code>192.168.100.50:8000</code>), respaldado por una suite de <strong>43 pruebas automatizadas exitosas en 6.65 segundos</strong>.</p>
HTML,
            ],

            // #2 — PINO BURGER
            [
                'title'        => 'Pino Burger — Plataforma Web para Restaurante con Menú Digital y Gestión de Pedidos',
                'url'          => 'pino-burger',
                'published_at' => Carbon::parse('2026-11-28 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Next.js',
                    'React',
                    'Fastify',
                    'Prisma',
                    'PostgreSQL',
                    'TypeScript',
                    'Node.js',
                    'Docker',
                    'Nginx',
                    'Google Analytics',
                    'Google Tag Manager',
                    'DigitalOcean',
                ],
                'excerpt'      => 'Plataforma web en producción para restaurante construida con Next.js, React, Fastify, Prisma y PostgreSQL, con menú digital, carrito, analítica y despliegue Docker en DigitalOcean.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>En producción:</strong> Disponible en <a href="https://pinoburger.com" target="_blank" rel="noopener">pinoburger.com</a>. Arquitectura desacoplada en dos repositorios con <strong>Next.js</strong>, <strong>React</strong>, <strong>Fastify</strong>, <strong>Prisma</strong> y <strong>PostgreSQL</strong> corriendo en Docker detrás de Nginx con HTTPS.
</blockquote>

<h2>El reto</h2>
<p>El restaurante requería una plataforma digital propia para exhibir su menú, promociones semanales y sucursales en Laredo, Texas y Nuevo Laredo, además de ofrecer un carrito de compras e instrumentación analítica para medir qué productos generan mayor interés e intención de compra.</p>

<h2>Solución técnica</h2>
<p>El proyecto se dividió en dos repositorios independientes: <code>pino-burger-web</code> desarrollado con <strong>Next.js 16</strong>, <strong>React 19</strong> y <strong>TypeScript</strong>, y <code>pino-burger-api</code> construido con <strong>Node.js</strong>, <strong>Fastify</strong>, <strong>TypeScript</strong>, <strong>Prisma ORM</strong> y <strong>PostgreSQL 17</strong>.</p>
<p>Los servicios corren en contenedores aislados con <strong>Docker Compose</strong> en DigitalOcean, publicados mediante <strong>Nginx</strong> como proxy inverso con certificado HTTPS gestionado por Certbot. Se integró <strong>Google Tag Manager</strong> junto con <strong>Google Analytics</strong> en el layout principal para analizar visitas e interacciones con el catálogo y el carrito.</p>

<h2>Funcionalidades clave</h2>
<ul>
    <li><strong>Menú digital responsive:</strong> Catálogo completo de hamburguesas, combos, tacos, burritos y promociones por día.</li>
    <li><strong>Carrito de compras:</strong> Flujo interactivo para seleccionar productos y medir intención de compra.</li>
    <li><strong>Backend tipado con Fastify y Prisma:</strong> API REST para categorías, productos y pedidos, con endpoint <code>/api/health</code> y soporte contemplado para WebSockets en <code>/ws</code>.</li>
    <li><strong>Despliegue reproducible:</strong> Imágenes Docker de producción aisladas en un servidor compartido con otros servicios.</li>
</ul>

<h2>Enlaces del proyecto</h2>
<ul>
    <li><strong>Sitio en vivo:</strong> <a href="https://pinoburger.com" target="_blank" rel="noopener">pinoburger.com</a></li>
    <li><strong>Repositorio frontend:</strong> <a href="https://github.com/aless177288/pino-burger-web" target="_blank" rel="noopener">github.com/aless177288/pino-burger-web</a></li>
</ul>
HTML,
            ],

            // #3 — SISTEMA DE GESTIÓN DOCUMENTAL NOTARIAL
            [
                'title'        => 'Sistema de Gestión Documental Notarial — Automatización de Expedientes y Generación de DOCX',
                'url'          => 'sistema-gestion-documental-notarial',
                'published_at' => Carbon::parse('2026-11-24 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'React',
                    'Laravel',
                    'PostgreSQL',
                    'DOCX Generation',
                    'REST API',
                    'PHP',
                ],
                'excerpt'      => 'Plataforma full-stack con React, Laravel y PostgreSQL para administrar expedientes notariales y automatizar la generación de documentos DOCX estructurados.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Automatización Documental:</strong> Aplicación full-stack construida con <strong>React</strong>, <strong>Laravel</strong> y <strong>PostgreSQL</strong> orientada a agilizar el control de expedientes y la generación programática de documentos <code>.docx</code> en entorno notarial.
</blockquote>

<h2>El reto</h2>
<p>Los flujos notariales manejan grandes volúmenes de expedientes, plantillas repetitivas y datos sensibles de partes involucradas. Redactar y actualizar manualmente cada documento en procesadores de texto incrementa el riesgo de errores de captura, inconsistencias en datos y retrasos operativos.</p>

<h2>Solución técnica</h2>
<p>Se diseñó una aplicación web desacoplada combinando una interfaz dinámica en <strong>React</strong> con un backend robusto en <strong>Laravel</strong> y persistencia relacional en <strong>PostgreSQL</strong>. El sistema centraliza la captura estructurada de expedientes y genera automáticamente documentos en formato <strong>DOCX</strong> listos para revisión, impresión o firma.</p>

<h2>Capacidades clave</h2>
<ul>
    <li><strong>Gestión centralizada de expedientes:</strong> Registro estructurado de información documental y control relacional respaldado por PostgreSQL.</li>
    <li><strong>Generación automática de DOCX:</strong> Producción programática de documentos Word a partir de los datos capturados, reduciendo retrabajo y errores tipográficos.</li>
    <li><strong>Arquitectura API + SPA:</strong> Separación limpia entre el frontend en React y las reglas de negocio, validaciones y generación documental en Laravel.</li>
</ul>
HTML,
            ],

            // #4 — CENTINELAS DE SAN JOSÉ
            [
                'title'        => 'Centinelas de San José — Plataforma Web de Registro y Confirmación de Asistentes',
                'url'          => 'centinelas-san-jose',
                'published_at' => Carbon::parse('2026-11-20 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Laravel',
                    'PHP',
                    'Docker',
                    'Nginx',
                    'MySQL',
                    'Linux',
                    'DigitalOcean',
                    'HTTPS',
                ],
                'excerpt'      => 'Aplicación web en Laravel y PHP para gestionar el registro y confirmación de asistentes de un evento presencial, desplegada con Docker, Nginx y HTTPS.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Producción en VPS:</strong> Plataforma pública de registro utilizada para el evento presencial <em>Centinelas de San José</em> (20 de noviembre de 2026), desplegada de forma aislada en DigitalOcean con dominio y certificado HTTPS propios.
</blockquote>

<h2>El reto</h2>
<p>La organización del evento requería sustituir los registros manuales por un portal web móvil y rápido para publicar la información del encuentro, recibir registros de participantes y entregar confirmación inmediata.</p>

<h2>Solución implementada</h2>
<p>Se desarrolló una aplicación con <strong>Laravel 13</strong> y <strong>PHP 8.4</strong>, organizando el flujo en rutas claras: presentación del evento (<code>GET /</code>), procesamiento del registro (<code>POST /registro</code>) y pantalla de confirmación (<code>GET /confirmacion</code>).</p>
<p>El despliegue se realizó sobre <strong>Linux (Ubuntu)</strong>, <strong>Docker</strong> y <strong>Nginx</strong> en DigitalOcean, completamente aislado de otros proyectos del servidor bajo <a href="https://centinelasdesanjose.online" target="_blank" rel="noopener">centinelasdesanjose.online</a>, permitiendo además pausar el servicio tras finalizar el evento para optimizar el uso de recursos.</p>

<h2>Enlaces del proyecto</h2>
<ul>
    <li><strong>Repositorio en GitHub:</strong> <a href="https://github.com/aless177288/centinelas" target="_blank" rel="noopener">github.com/aless177288/centinelas</a></li>
    <li><strong>Dominio del proyecto:</strong> <a href="https://centinelasdesanjose.online" target="_blank" rel="noopener">centinelasdesanjose.online</a></li>
</ul>
HTML,
            ],

            // #5 — LEGALIZACIONES RIVERA
            [
                'title'        => 'Legalizaciones Rivera — Plataforma Web con React, FastAPI e Inteligencia Artificial',
                'url'          => 'legalizaciones-rivera',
                'published_at' => Carbon::parse('2026-11-15 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'React',
                    'FastAPI',
                    'Artificial Intelligence',
                    'Python',
                    'Linux Mint',
                    'REST API',
                ],
                'excerpt'      => 'Sistema web desarrollado con React, FastAPI e integración de Inteligencia Artificial sobre entorno Linux Mint para agilizar procesos de gestión y trámites.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Full-Stack &amp; IA Aplicada:</strong> Solución web construida con <strong>React</strong> y <strong>FastAPI</strong> integrando capacidades de <strong>Inteligencia Artificial</strong> y operada sobre entorno <strong>Linux Mint</strong>.
</blockquote>

<h2>Contexto y reto</h2>
<p>Los procesos de gestión y trámites administrativos en despachos de legalización demandan organización constante de información, validación de datos y atención ágil a clientes. <strong>Legalizaciones Rivera</strong> busca digitalizar y asistir este flujo combinando una aplicación web moderna con herramientas de inteligencia artificial.</p>

<h2>Solución técnica</h2>
<p>La arquitectura combina un frontend interactivo desarrollado en <strong>React</strong> con una API REST rápida y asíncrona en <strong>Python / FastAPI</strong>, integrando módulos de <strong>IA</strong> para apoyar la operación y desplegada/desarrollada sobre un entorno controlado en <strong>Linux Mint</strong>.</p>

<h2>Pilares técnicos</h2>
<ul>
    <li><strong>Interfaz web en React:</strong> Experiencia fluida orientada a la operación diaria del negocio.</li>
    <li><strong>Backend en FastAPI:</strong> Endpoints modernos, validación estructurada y conexión directa con librerías de Python e IA.</li>
    <li><strong>Integración de IA:</strong> Automatización y asistencia inteligente aplicada a flujos administrativos reales.</li>
    <li><strong>Entorno Linux Mint:</strong> Administración local controlada y preparada para despliegue independiente.</li>
</ul>
HTML,
            ],

            // #6 — WHATSAPP BARBERSHOP
            [
                'title'        => 'WhatsApp BarberShop — Asistente Automatizado de Citas con Meta Webhooks, FastAPI y OpenAI',
                'url'          => 'whatsapp-barbershop',
                'published_at' => Carbon::parse('2026-11-10 12:00:00'),
                'category'     => 'Artificial Intelligence',
                'tags'         => [
                    'WhatsApp Business',
                    'Meta Webhooks',
                    'FastAPI',
                    'OpenAI',
                    'Python',
                    'Webhooks',
                ],
                'excerpt'      => 'Servicio conversacional para barberías basado en WhatsApp Business, Meta Webhooks, FastAPI y OpenAI para automatizar la atención al cliente y agendado de citas.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Automatización Conversacional:</strong> Integración directa entre <strong>WhatsApp Business</strong>, <strong>Meta Webhooks</strong>, <strong>FastAPI</strong> y <strong>OpenAI</strong> diseñada para reducir la carga operativa en recepción y atender clientes 24/7.
</blockquote>

<h2>El reto</h2>
<p>En una barbería, una gran parte del tiempo del personal se consume respondiendo mensajes repetitivos por WhatsApp sobre disponibilidad, precios y reservaciones. Automatizar este canal de forma natural permite mejorar la experiencia del cliente sin interrumpir el servicio en silla.</p>

<h2>Arquitectura implementada</h2>
<p>Se construyó un microservicio en <strong>FastAPI</strong> que recibe eventos entrantes desde los <strong>webhooks de Meta (WhatsApp Business API)</strong>, procesa la intención del cliente mediante modelos de <strong>OpenAI</strong> y devuelve respuestas estructuradas orientadas a la programación de citas.</p>
<p>El flujo fue validado en tiempo real mediante exposición segura con túneles de prueba y diseñado como pieza modular del ecosistema <strong>Barbershop Kortez / Kaviro</strong>, proyectado para escalar a números de WhatsApp independientes por cada barbería.</p>

<h2>Aspectos clave</h2>
<ul>
    <li>Verificación y consumo de eventos entrantes desde <strong>Meta Webhooks</strong> para WhatsApp Business.</li>
    <li>Orquestación conversacional en <strong>Python + FastAPI</strong> conectada con la API de <strong>OpenAI</strong>.</li>
    <li>Diseño desacoplado listo para conectarse con la API de disponibilidad y reservaciones multi-tenant.</li>
</ul>
HTML,
            ],

            // #7 — FOOTBALL LEAGUE MANAGER
            [
                'title'        => 'Football League Manager — Plataforma Web y Móvil de Administración de Ligas de Fútbol',
                'url'          => 'football-league-manager',
                'published_at' => Carbon::parse('2026-11-05 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Laravel',
                    'REST API',
                    'React',
                    'Flutter',
                    'PHP',
                    'Mobile',
                ],
                'excerpt'      => 'Sistema multiplataforma para administrar ligas de fútbol compuesto por una REST API en Laravel, panel web en React y aplicación móvil en Flutter.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Arquitectura Multiplataforma:</strong> Backend centralizado mediante <strong>REST API en Laravel</strong> consumido de forma simultánea por un cliente web en <strong>React</strong> y una aplicación móvil en <strong>Flutter</strong>.
</blockquote>

<h2>El reto</h2>
<p>Administrar una liga de fútbol exige coordinar equipos, jugadores, jornadas, resultados y estadísticas sin caer en registros manuales dispersos. Además, organizadores y participantes necesitan acceder a la información tanto desde escritorio como desde sus teléfonos móviles.</p>

<h2>Solución técnica</h2>
<p><strong>Football League Manager</strong> separa por completo la lógica de negocio y persistencia de las interfaces de usuario. El núcleo opera como una <strong>API REST en Laravel</strong> que centraliza las reglas de la competición, mientras un frontend web en <strong>React</strong> facilita la administración y una app en <strong>Flutter</strong> ofrece acceso móvil.</p>

<h2>Componentes del ecosistema</h2>
<ul>
    <li><strong>Backend API en Laravel:</strong> Modelado relacional de entidades deportivas, validación y endpoints RESTful.</li>
    <li><strong>Cliente web en React:</strong> Panel administrativo para gestionar torneos, equipos y registros de la liga.</li>
    <li><strong>Aplicación móvil en Flutter:</strong> Experiencia móvil multiplataforma conectada a la misma API central.</li>
</ul>
HTML,
            ],

            // #8 — SISTEMA DE RIEGO INTELIGENTE
            [
                'title'        => 'Sistema de Riego Inteligente — Automatización IoT con ESP32, MQTT y Google Cloud',
                'url'          => 'sistema-riego-esp32',
                'published_at' => Carbon::parse('2026-10-30 12:00:00'),
                'category'     => 'Internet of Things',
                'tags'         => [
                    'ESP32',
                    'MQTT',
                    'Google Cloud',
                    'IoT',
                    'Electrónica',
                    'Automatización',
                ],
                'excerpt'      => 'Proyecto IoT de automatización de riego basado en microcontrolador ESP32, mensajería ligera MQTT e integración con infraestructura en Google Cloud.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>IoT &amp; Cloud:</strong> Integración de hardware embebido con <strong>ESP32</strong>, comunicación en tiempo real mediante protocolo <strong>MQTT</strong> y servicios en <strong>Google Cloud</strong> para automatizar procesos de irrigación.
</blockquote>

<h2>El reto</h2>
<p>La supervisión manual del riego suele ser inconsistente y propensa al desperdicio de agua. Conectar el control físico del riego con la nube permite automatizar ciclos y habilitar monitoreo y control remoto confiable.</p>

<h2>Arquitectura IoT implementada</h2>
<p>El proyecto emplea un microcontrolador <strong>ESP32</strong> para ejecutar la lógica de control embebida y accionar la etapa electrónica de irrigación. La telemetría y los comandos se intercambian mediante el protocolo ligero <strong>MQTT</strong>, ideal para dispositivos con recursos restringidos, integrándose con <strong>Google Cloud</strong> como infraestructura de respaldo y conectividad.</p>

<h2>Pilares técnicos</h2>
<ul>
    <li><strong>Control embebido con ESP32:</strong> Programación de microcontrolador e integración directa con electrónica de potencia/control.</li>
    <li><strong>Comunicación MQTT:</strong> Arquitectura publicación/suscripción de baja latencia y bajo consumo de ancho de banda.</li>
    <li><strong>Integración con Google Cloud:</strong> Conexión del dispositivo físico con infraestructura cloud para escalabilidad y supervisión remota.</li>
</ul>
HTML,
            ],

            // #9 — DEVOPS MANAGER
            [
                'title'        => 'DevOps Manager — Dashboard de Administración de Proyectos y Contenedores',
                'url'          => 'devops-manager',
                'published_at' => Carbon::parse('2026-10-25 12:00:00'),
                'category'     => 'DevOps & Linux',
                'tags'         => [
                    'Docker',
                    'Linux',
                    'DevOps',
                    'Dashboard',
                    'Nginx',
                    'VPS',
                ],
                'excerpt'      => 'Dashboard centralizado para supervisar y administrar el ciclo de vida de múltiples proyectos, servicios y contenedores Docker alojados en infraestructura VPS.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Control de Infraestructura:</strong> Panel enfocado en administrar múltiples aplicaciones y contenedores desde un solo lugar, nacido de la necesidad real de operar varios servicios productivos en un mismo VPS.
</blockquote>

<h2>El reto</h2>
<p>Al administrar varios proyectos independientes en un mismo servidor Linux (como aplicaciones Next.js, Laravel, APIs FastAPI y bases de datos), gestionar el encendido, apagado, consumo de memoria y estado de cada contenedor exclusivamente por consola SSH se vuelve repetitivo y propenso a errores.</p>

<h2>Solución</h2>
<p><strong>DevOps Manager</strong> propone un dashboard centralizado para visualizar el inventario de proyectos y contenedores, supervisar su estado operativo y gestionar su ciclo de vida —por ejemplo, detener aplicaciones temporales o de eventos pasados para liberar RAM y reactivarlas cuando se necesiten— manteniendo el aislamiento entre servicios.</p>

<h2>Objetivos clave</h2>
<ul>
    <li>Visibilidad unificada de proyectos activos, puertos internos y estado de contenedores Docker.</li>
    <li>Control del ciclo de vida de servicios (iniciar, detener, reiniciar) para optimizar recursos en VPS de baja memoria.</li>
    <li>Estandarización de la operación multi-proyecto en servidores Linux.</li>
</ul>
HTML,
            ],

            // #10 — AI CODE SUPERVISOR
            [
                'title'        => 'AI Code Supervisor — Supervisión y Auditoría de Código Asistida por IA',
                'url'          => 'ai-code-supervisor',
                'published_at' => Carbon::parse('2026-10-20 12:00:00'),
                'category'     => 'Artificial Intelligence',
                'tags'         => [
                    'Artificial Intelligence',
                    'Code Review',
                    'Auditoria',
                    'Software Engineering',
                    'Automation',
                ],
                'excerpt'      => 'Herramienta enfocada en supervisión, revisión y auditoría automatizada de código fuente mediante modelos de inteligencia artificial para elevar estándares de calidad.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Calidad de Software &amp; IA:</strong> Sistema diseñado para apoyar procesos de revisión de código, detección temprana de problemas arquitectónicos y auditoría técnica asistida por Inteligencia Artificial.
</blockquote>

<h2>El reto</h2>
<p>Mantener estándares consistentes de seguridad, legibilidad y buenas prácticas en múltiples repositorios consume un tiempo considerable en revisiones manuales, especialmente al trabajar como desarrollador independiente o en equipos pequeños.</p>

<h2>Enfoque del proyecto</h2>
<p><strong>AI Code Supervisor</strong> aplica modelos de inteligencia artificial como capa de supervisión técnica para analizar código fuente, identificar riesgos potenciales, señalar oportunidades de refactorización y reforzar controles de calidad antes de llevar cambios a producción.</p>

<h2>Líneas de trabajo</h2>
<ul>
    <li>Análisis automatizado de estructura, mantenibilidad y posibles vulnerabilidades comunes.</li>
    <li>Generación de retroalimentación técnica accionable para acelerar revisiones de Pull Requests.</li>
    <li>Apoyo a la estandarización de convenciones entre proyectos multi-lenguaje.</li>
</ul>
HTML,
            ],

            // #11 — AI BARBERSHOP ASSISTANT
            [
                'title'        => 'AI BarberShop Assistant — Inteligencia Artificial Aplicada a la Operación de Barberías',
                'url'          => 'ai-barbershop-assistant',
                'published_at' => Carbon::parse('2026-10-15 12:00:00'),
                'category'     => 'Artificial Intelligence',
                'tags'         => [
                    'Artificial Intelligence',
                    'OpenAI',
                    'SaaS',
                    'Automation',
                    'Barbershop',
                ],
                'excerpt'      => 'Iniciativa de inteligencia artificial aplicada al dominio de barberías para asistir consultas, automatizar tareas operativas y potenciar la plataforma Barbershop Kortez.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>IA Vertical de Negocio:</strong> Módulo de experimentación y diseño de flujos inteligentes enfocados específicamente en los procesos diarios de una barbería moderna.
</blockquote>

<h2>Contexto</h2>
<p>Como complemento natural de la plataforma SaaS <strong>Barbershop Kortez / Kaviro</strong>, <strong>AI BarberShop Assistant</strong> explora cómo los modelos de lenguaje y la automatización inteligente pueden resolver cuellos de botella concretos del sector: atención a clientes, recomendación de horarios, seguimiento de citas y apoyo administrativo.</p>

<h2>Enfoque</h2>
<ul>
    <li>Diseño de prompts y reglas de dominio adaptadas al vocabulario, servicios y horarios reales de barberías.</li>
    <li>Integración conceptual con canales de mensajería y lógica de agenda del backend SaaS.</li>
    <li>Enfoque práctico orientado a reducir tareas repetitivas del personal de recepción y administración.</li>
</ul>
HTML,
            ],

            // #12 — AI ENGINEERING LABORATORY
            [
                'title'        => 'AI Engineering Laboratory — Laboratorio de Ingeniería e Integración de IA',
                'url'          => 'ai-engineering-laboratory',
                'published_at' => Carbon::parse('2026-10-10 12:00:00'),
                'category'     => 'Artificial Intelligence',
                'tags'         => [
                    'Artificial Intelligence',
                    'LLM',
                    'OpenAI',
                    'Python',
                    'Prototyping',
                ],
                'excerpt'      => 'Espacio estructurado de experimentación, pruebas de integración y prototipado de arquitecturas basadas en modelos de Inteligencia Artificial aplicables a software real.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>I+D en Ingeniería de IA:</strong> Entorno de laboratorio para evaluar modelos, patrones de integración y arquitecturas de IA antes de llevarlos a productos comerciales.
</blockquote>

<h2>Propósito</h2>
<p>El ecosistema de Inteligencia Artificial evoluciona con gran rapidez. <strong>AI Engineering Laboratory</strong> funciona como banco de pruebas controlado para validar capacidades de modelos, comparar proveedores, diseñar flujos estructurados y medir viabilidad técnica antes de incorporar nuevas funciones a aplicaciones de producción.</p>

<h2>Áreas de experimentación</h2>
<ul>
    <li>Evaluación comparativa de APIs de modelos de lenguaje y respuestas estructuradas.</li>
    <li>Patrones de diseño para agentes, webhooks conversacionales y asistentes especializados.</li>
    <li>Transferencia directa de prototipos validados hacia proyectos reales como Barbershop Kortez y Legalizaciones Rivera.</li>
</ul>
HTML,
            ],

            // #13 — INTEGRACIÓN WEB-POS
            [
                'title'        => 'Integración Web-POS — Sincronización de Plataforma Web con Punto de Venta',
                'url'          => 'integracion-web-pos',
                'published_at' => Carbon::parse('2026-10-05 12:00:00'),
                'category'     => 'Backend Development',
                'tags'         => [
                    'POS Integration',
                    'Webhooks',
                    'REST API',
                    'Backend',
                    'E-Commerce',
                ],
                'excerpt'      => 'Arquitectura de integración entre plataforma web y sistema de punto de venta (POS) para unificar catálogo, operaciones y flujo comercial.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Integración de Sistemas Comerciales:</strong> Puente técnico orientado a conectar los pedidos y operaciones de una plataforma web con el sistema de punto de venta (POS) físico del negocio.
</blockquote>

<h2>El reto</h2>
<p>Cuando un comercio opera una tienda o menú digital separado de su punto de venta físico, el personal termina capturando dos veces cada pedido, lo que provoca errores en cocina o caja, desincronización de precios y pérdida de trazabilidad.</p>

<h2>Enfoque de integración</h2>
<p>El proyecto <strong>Integración Web-POS</strong> aborda la comunicación entre la capa web y el ecosistema de punto de venta, estructurando contratos de datos, mapeo de productos/pedidos y manejo de errores para lograr una operación omnicanal consistente.</p>

<h2>Beneficios arquitectónicos</h2>
<ul>
    <li>Reducción de doble captura manual entre canales digitales y caja física.</li>
    <li>Consistencia de catálogo, precios y estados de operación entre web y punto de venta.</li>
    <li>Base preparada para automatizar flujos de ventas en negocios físicos con presencia digital.</li>
</ul>
HTML,
            ],

            // #14 — BLOG DESARROLLADO CON LARAVEL
            [
                'title'        => 'Blog & Portafolio Profesional en Laravel — Optimizado para VPS con Docker y Tailwind CSS',
                'url'          => 'blog-laravel-tailwind',
                'published_at' => Carbon::parse('2026-09-28 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Laravel',
                    'Tailwind CSS',
                    'PHP',
                    'Docker',
                    'Nginx',
                    'MariaDB',
                    'PHPUnit',
                ],
                'excerpt'      => 'Plataforma de portafolio y blog técnico desarrollada con Laravel y Tailwind CSS, contenerizada en Docker para correr en VPS de 1 GB de RAM con panel CMS y pruebas PHPUnit.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>En producción aquí mismo:</strong> Esta plataforma (<a href="https://estebanvalles.info" target="_blank" rel="noopener">estebanvalles.info</a>) está construida con <strong>Laravel</strong>, <strong>Tailwind CSS</strong>, <strong>Docker</strong>, <strong>Nginx</strong> y <strong>MariaDB</strong>, afinada para convivir sin fricción en un VPS de 1 GB de RAM.
</blockquote>

<h2>El reto</h2>
<p>Construir un portafolio profesional y blog técnico autoadministrable con panel CMS, gestión multimedia y formulario de contacto inmediato, capaz de operar con gran velocidad y bajo consumo de memoria en un Droplet compartido con otras aplicaciones en producción.</p>

<h2>Solución técnica</h2>
<p>La aplicación implementa rutas administrativas protegidas, <em>Form Requests</em> dedicados, relaciones Many-to-Many para etiquetas, borrado automático de imágenes físicas mediante eventos de Eloquent, <em>Eager Loading</em> para evitar consultas N+1, rate limiting en el contacto vía Telegram Bot API y pruebas automatizadas con PHPUnit.</p>
<p>En infraestructura, corre con <strong>Docker Compose</strong> usando PHP 8.2-FPM en modo <code>ondemand</code> con OPcache, Nginx Alpine con compresión Gzip y MariaDB ajustado con buffer de 64 MB detrás de Nginx + Certbot SSL.</p>

<h2>Enlaces del proyecto</h2>
<ul>
    <li><strong>Sitio en vivo:</strong> <a href="https://estebanvalles.info" target="_blank" rel="noopener">estebanvalles.info</a></li>
    <li><strong>Repositorio en GitHub:</strong> <a href="https://github.com/aless177288/blogapp" target="_blank" rel="noopener">github.com/aless177288/blogapp</a></li>
</ul>
HTML,
            ],

            // #15 — FLUTTER AI CHAT TEST
            [
                'title'        => 'Flutter AI Chat Test — Experimentación de Chat Conversacional con IA en Móvil',
                'url'          => 'flutter-ai-chat-test',
                'published_at' => Carbon::parse('2026-09-20 12:00:00'),
                'category'     => 'Artificial Intelligence',
                'tags'         => [
                    'Flutter',
                    'Dart',
                    'Artificial Intelligence',
                    'Mobile',
                    'Chat UI',
                ],
                'excerpt'      => 'Prototipo móvil en Flutter enfocado en la experimentación de interfaces de chat y consumo de respuestas de Inteligencia Artificial desde dispositivos móviles.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Prototipado Móvil + IA:</strong> Aplicación experimental construida en <strong>Flutter</strong> para explorar flujos conversacionales, manejo de estado en mensajes y experiencia de usuario en chats impulsados por Inteligencia Artificial.
</blockquote>

<h2>Objetivo</h2>
<p>Validar de forma rápida cómo estructurar una interfaz conversacional fluida en <strong>Flutter</strong> conectada a servicios de Inteligencia Artificial, probando ciclos de petición/respuesta, renderizado de historial de mensajes y experiencia móvil responsiva.</p>

<h2>Aprendizajes aplicados</h2>
<ul>
    <li>Diseño de componentes de mensajería y manejo de estado asíncrono en Flutter / Dart.</li>
    <li>Consumo de APIs de IA desde cliente móvil con retroalimentación visual de carga y errores.</li>
    <li>Base experimental reutilizable para integrar asistentes inteligentes dentro de apps móviles productivas.</li>
</ul>
HTML,
            ],
        ];

        foreach ($projects as $projectData) {
            $categoryId = $categoryMap[$projectData['category']]
                ?? Category::firstOrCreate(['name' => $projectData['category']])->id;

            $post = Post::updateOrCreate(
                ['url' => $projectData['url']],
                [
                    'title'        => $projectData['title'],
                    'excerpt'      => $projectData['excerpt'],
                    'body'         => $projectData['body'],
                    'published_at' => $projectData['published_at'],
                    'category_id'  => $categoryId,
                ]
            );

            $tagIds = [];
            foreach ($projectData['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }

            $post->tags()->sync($tagIds);
        }

        // Limpiar caché de categorías del menú para reflejar cambios al instante
        cache()->forget('nav_categories');

        if ($this->command) {
            $this->command->info('ProjectsPostsSeeder: ' . count($projects) . ' proyectos insertados/actualizados correctamente (Barbershop Kortez / Kaviro como principal).');
        }
    }
}

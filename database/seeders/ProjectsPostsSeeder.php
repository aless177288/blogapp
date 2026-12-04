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
     * Inserta o actualiza de forma idempotente los posts de proyectos del portafolio.
     * No trunca usuarios ni elimina publicaciones creadas manualmente en /admin.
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

        // 3. Definición de proyectos (ordenados por relevancia, con Barbershop Kortez como proyecto estrella)
        $projects = [
            [
                'title'        => 'Barbershop Kortez — Plataforma SaaS de Gestión Integral para Barberías',
                'url'          => 'barbershop-kortez',
                'published_at' => Carbon::parse('2026-12-03 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Flutter',
                    'FastAPI',
                    'PostgreSQL',
                    'Python',
                    'Dart',
                    'SQLAlchemy',
                    'Alembic',
                    'Docker',
                    'JWT',
                    'OpenAI',
                    'WhatsApp API',
                    'Multi-Tenant',
                ],
                'excerpt'      => 'Plataforma SaaS multi-negocio para barberías con aplicación móvil en Flutter, API REST en FastAPI + PostgreSQL, caja, comisiones y prototipo de asistente por WhatsApp con OpenAI.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Proyecto Estrella · SaaS Multi-Tenant:</strong> Plataforma móvil y backend independiente construida con <strong>Flutter</strong>, <strong>FastAPI</strong>, <strong>PostgreSQL</strong> y <strong>Docker</strong>, validada con <strong>43 pruebas automatizadas exitosas en 6.65 segundos</strong> y preparada para operar múltiples barberías con aislamiento total de datos.
</blockquote>

<h2>El reto de negocio</h2>
<p>Las barberías independientes y negocios con múltiples sucursales necesitan centralizar sus operaciones diarias: administrar citas, controlar los servicios realizados, gestionar a sus empleados y mantener visibilidad real sobre ingresos y comisiones.</p>
<p>Muchos establecimientos dependen todavía de agendas manuales y registros dispersos que dificultan el seguimiento financiero y operativo. El objetivo de <strong>Barbershop Kortez</strong> fue diseñar una solución SaaS escalable capaz de administrar distintas barberías desde una misma plataforma, garantizando el aislamiento de la información de cada negocio y ofreciendo herramientas específicas para propietarios, administradores, barberos y recepcionistas.</p>

<h2>Solución y arquitectura técnica</h2>
<p>Se construyó una arquitectura cliente-servidor desacoplada con una aplicación móvil <em>mobile-first</em> en <strong>Flutter (Dart)</strong> y un backend independiente en <strong>Python 3.12</strong> con <strong>FastAPI</strong> y <strong>Uvicorn</strong>. La persistencia relacional se implementa sobre <strong>PostgreSQL</strong> con <strong>SQLAlchemy 2</strong> y control de migraciones mediante <strong>Alembic</strong>, centralizando la configuración con <strong>Pydantic Settings</strong>.</p>
<p>La seguridad se apoya en autenticación <strong>JWT</strong>, hashing de contraseñas con <strong>Argon2</strong> y autorización granular basada en membresías y roles por negocio. Toda la infraestructura del backend se empaqueta con <strong>Docker Compose</strong> sobre una imagen <code>python:3.12-slim</code>, incluyendo endpoints de monitoreo <code>/health</code> y <code>/health/db</code>.</p>

<h2>Funcionalidades clave</h2>
<ul>
    <li><strong>Arquitectura SaaS Multi-Tenant:</strong> Administración de múltiples barberías mediante las entidades <code>Business</code>, <code>User</code> y <code>Membership</code>, con aislamiento estricto de datos por negocio.</li>
    <li><strong>Control de acceso por roles (RBAC):</strong> Roles diferenciados para <code>owner</code>, <code>admin</code>, <code>barber</code> y <code>receptionist</code> vinculados a la membresía dentro de cada establecimiento.</li>
    <li><strong>Aplicación móvil en Flutter:</strong> Cliente independiente orientado a operación ágil desde dispositivos Android.</li>
    <li><strong>Gestión integral de citas y walk-ins:</strong> Flujo completo para reservaciones programadas y clientes sin cita previa, con ciclo de estados <code>pending</code>, <code>confirmed</code>, <code>in_progress</code>, <code>completed</code> y <code>cancelled</code>.</li>
    <li><strong>Inmutabilidad de precios históricos:</strong> Cada cita conserva el nombre y precio exacto del servicio al momento de la reservación, evitando inconsistencias contables si el catálogo cambia después.</li>
    <li><strong>Catálogo de servicios, clientes y barberos:</strong> Administración centralizada de personal, clientela y oferta comercial.</li>
    <li><strong>Módulo de caja y comisiones:</strong> Registro de cobros vinculados a servicios completados y cálculo trazable de comisiones por barbero.</li>
    <li><strong>Prototipo de asistente inteligente por WhatsApp:</strong> Integración conversacional con <strong>FastAPI</strong>, <strong>Meta Webhook</strong> y <strong>OpenAI</strong> para automatizar la programación de citas y reducir carga operativa en recepción.</li>
</ul>

<h2>Decisiones de arquitectura y retos resueltos</h2>

<h3>1. Modelo SaaS Multi-Tenant y contexto de autorización</h3>
<p>El modelo relacional gira en torno a <code>Business</code>, <code>User</code>, <code>Membership</code>, <code>Barber</code>, <code>Service</code>, <code>Client</code> y <code>Appointment</code>, utilizando identificadores <strong>UUID</strong> y restricciones en PostgreSQL para blindar la integridad referencial. La entidad <code>Membership</code> permite que un mismo usuario pertenezca a uno o varios negocios con roles distintos sin acoplar el sistema a una sola barbería.</p>
<p>La resolución del contexto de acceso se gestiona mediante dependencias dedicadas como <code>get_current_user</code>, <code>get_current_membership</code> y diagnósticos con <code>diagnose_business_access</code>, impidiendo que un usuario consulte o altere datos de otro establecimiento.</p>

<h3>2. Ciclo operativo de citas y manejo de zonas horarias</h3>
<p>Además de controlar la transición de estados de cada cita y contemplar tanto reservaciones anticipadas como atención <em>walk-in</em>, se incorporó el manejo explícito de zona horaria tomando <code>America/Matamoros</code> como referencia operativa para mantener consistencia en horarios y reportes diarios.</p>

<h3>3. Trazabilidad entre operación diaria, caja y comisiones</h3>
<p>Conectar la agenda con los módulos de caja y comisiones permite mantener trazabilidad directa entre cada servicio completado, el cobro efectuado y la participación correspondiente de cada barbero, eliminando hojas de cálculo o controles manuales externos.</p>

<h3>4. Automatización conversacional con WhatsApp y OpenAI</h3>
<p>Como línea de evolución del producto, se construyó un prototipo de asistente por WhatsApp conectado a un servicio FastAPI y un webhook de Meta (validado mediante túneles temporales con <code>ngrok</code>). Tras una exploración inicial con Gemini, la integración migró a <strong>OpenAI</strong>, proyectando la arquitectura para escalar hacia números de WhatsApp independientes por cada barbería registrada.</p>

<h2>Impacto y validación técnica</h2>
<ul>
    <li><strong>Base comercial SaaS escalable:</strong> Separación limpia entre app móvil, API REST y persistencia, lista para sumar clientes web administrativos o nuevas integraciones.</li>
    <li><strong>Despliegue validado en Docker:</strong> Backend operado y probado en red local (<code>192.168.100.50:8000</code>) con verificación de servicio y base de datos mediante <code>/health</code> y <code>/health/db</code>.</li>
    <li><strong>Calidad comprobada:</strong> Suite automatizada con <strong>43 pruebas exitosas en 6.65 segundos</strong> cubriendo reglas de negocio, seguridad multi-tenant y flujos críticos.</li>
</ul>
HTML,
            ],
            [
                'title'        => 'Centinelas de San José — Plataforma Web de Registro y Confirmación de Asistentes',
                'url'          => 'centinelas-san-jose',
                'published_at' => Carbon::parse('2026-11-20 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Laravel',
                    'PHP',
                    'MySQL',
                    'JavaScript',
                    'Docker',
                    'Nginx',
                    'Linux',
                    'DigitalOcean',
                    'HTTPS',
                ],
                'excerpt'      => 'Aplicación web en Laravel 13 y PHP 8.4 para gestionar el registro y confirmación de asistentes de un evento presencial, desplegada en Linux con Nginx y HTTPS.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Producción y ciclo de vida en VPS:</strong> Plataforma pública de registro utilizada para el evento presencial <em>Centinelas de San José</em> (20 de noviembre de 2026), desplegada de forma independiente en DigitalOcean con dominio propio y certificado SSL.
</blockquote>

<h2>El reto</h2>
<p>La organización del evento presencial requería reemplazar los registros manuales por un portal web accesible desde móviles y escritorio que permitiera consultar la información del encuentro, capturar datos de asistentes y entregar una confirmación inmediata al finalizar el registro.</p>

<h2>Solución implementada</h2>
<p>Se desarrolló una aplicación web con <strong>Laravel 13.40</strong> y <strong>PHP 8.4</strong>, estructurada mediante rutas y controladores limpios que separan la presentación pública (<code>GET /</code>), la recepción y validación del formulario (<code>POST /registro</code>) y la pantalla de confirmación (<code>GET /confirmacion</code>).</p>
<p>El despliegue se diseñó sobre <strong>Ubuntu 22.04</strong> y <strong>Nginx</strong> en DigitalOcean, completamente aislado de otros servicios Node.js que convivían en el mismo servidor, operando bajo el dominio <a href="https://centinelasdesanjose.online" target="_blank" rel="noopener">centinelasdesanjose.online</a> con certificado HTTPS.</p>

<h2>Funcionalidades clave</h2>
<ul>
    <li>Página pública responsiva con información y detalles del evento.</li>
    <li>Formulario web para captura de registros de participantes.</li>
    <li>Procesamiento estructurado en <code>POST /registro</code> y confirmación dedicada en <code>GET /confirmacion</code>.</li>
    <li>Aislamiento completo respecto a otras aplicaciones alojadas en el mismo Droplet.</li>
    <li>Configuración de dominio independiente, Nginx y certificado HTTPS.</li>
    <li>Operación orientada al ciclo de vida del evento, permitiendo detener el servicio al concluir para liberar recursos del servidor y conservar el proyecto listo para reutilización.</li>
</ul>

<h2>Arquitectura y gestión operativa</h2>
<p>El proyecto se gestionó en desarrollo con Composer 2.8 y Node.js 22, manteniéndose desacoplado de las dependencias de otros sistemas del servidor en <code>/var/www/centinelas</code>. Al concluir el evento, la arquitectura facilitó administrar el encendido y apagado del servicio para optimizar el consumo de RAM y CPU en un VPS compartido.</p>

<h2>Enlaces del proyecto</h2>
<ul>
    <li><strong>Repositorio en GitHub:</strong> <a href="https://github.com/aless177288/centinelas" target="_blank" rel="noopener">github.com/aless177288/centinelas</a></li>
    <li><strong>Dominio del proyecto:</strong> <a href="https://centinelasdesanjose.online" target="_blank" rel="noopener">centinelasdesanjose.online</a></li>
</ul>
HTML,
            ],
            [
                'title'        => 'Pino Burger — Plataforma Web para Restaurante con Menú Digital y Gestión de Pedidos',
                'url'          => 'pino-burger',
                'published_at' => Carbon::parse('2026-11-18 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Next.js',
                    'React',
                    'TypeScript',
                    'Fastify',
                    'Node.js',
                    'PostgreSQL',
                    'Docker',
                    'Nginx',
                    'Google Analytics',
                    'Google Tag Manager',
                    'DigitalOcean',
                ],
                'excerpt'      => 'Plataforma web en producción para restaurante con menú digital, promociones, sucursales, carrito de compras y analítica, desplegada con Docker y Nginx en DigitalOcean.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>En producción:</strong> Disponible en <a href="https://pinoburger.com" target="_blank" rel="noopener">pinoburger.com</a>. Arquitectura desacoplada en dos repositorios (Next.js + Fastify + PostgreSQL) ejecutándose en contenedores Docker detrás de Nginx con HTTPS y analítica instrumentada.
</blockquote>

<h2>El reto</h2>
<p>El restaurante necesitaba una plataforma digital propia para mostrar su menú, promociones por día de la semana y ubicaciones en Laredo, Texas y Nuevo Laredo, además de permitir que los clientes exploraran productos y los agregaran a un carrito de compras. También era fundamental medir el tráfico y el comportamiento de los usuarios para cuantificar la intención de compra antes de desplegar un flujo completo de pedidos en línea.</p>

<h2>Solución técnica</h2>
<p>El sistema se organizó en dos repositorios independientes: <code>pino-burger-web</code> con <strong>Next.js 16</strong>, <strong>React 19</strong> y <strong>TypeScript</strong>, y <code>pino-burger-api</code> con <strong>Node.js</strong>, <strong>Fastify</strong>, <strong>TypeScript</strong> y <strong>PostgreSQL 17</strong>.</p>
<p>Los servicios de frontend, API y base de datos corren en contenedores aislados con <strong>Docker Compose</strong> sobre DigitalOcean, expuestos mediante <strong>Nginx</strong> como proxy inverso con certificado HTTPS gestionado por Certbot. En el layout principal de Next.js se integró <strong>Google Tag Manager</strong> junto con <strong>Google Analytics</strong> para recopilar métricas de navegación y preparar eventos de interacción con el menú y el carrito.</p>

<h2>Funcionalidades clave</h2>
<ul>
    <li><strong>Menú digital interactivo:</strong> Catálogo responsive de hamburguesas clásicas, BBQ, especiales, combos, tacos y burritos con fotografías y precios.</li>
    <li><strong>Carrito de compras:</strong> Flujo para agregar y revisar productos, sirviendo como base para medir intención de compra.</li>
    <li><strong>Promociones y sucursales:</strong> Sección de ofertas semanales e información de ubicaciones en ambos lados de la frontera.</li>
    <li><strong>API REST en Fastify + TypeScript:</strong> Gestión independiente de categorías, productos y pedidos, con endpoint de salud <code>/api/health</code> y soporte contemplado para WebSockets en <code>/ws</code>.</li>
    <li><strong>Analítica web:</strong> Integración de Google Tag Manager y Google Analytics para analizar visitas, productos más consultados y oportunidades de conversión.</li>
</ul>

<h2>Infraestructura y despliegue reproducible</h2>
<p>Uno de los retos principales fue integrar el despliegue dentro de un servidor DigitalOcean compartido con otras aplicaciones. La aplicación web se enruta internamente desde el puerto <code>3001</code> hacia el <code>3000</code> del contenedor Next.js, mientras que la API y PostgreSQL permanecen aislados en su red de contenedores. Las imágenes de producción se construyen sin montajes directos de código fuente para asegurar despliegues reproducibles y limpios en cada actualización.</p>

<h2>Enlaces del proyecto</h2>
<ul>
    <li><strong>Sitio en vivo:</strong> <a href="https://pinoburger.com" target="_blank" rel="noopener">pinoburger.com</a></li>
    <li><strong>Repositorio frontend:</strong> <a href="https://github.com/aless177288/pino-burger-web" target="_blank" rel="noopener">github.com/aless177288/pino-burger-web</a></li>
</ul>
HTML,
            ],
            [
                'title'        => 'Sistema de Riego Inteligente — Automatización de Riego mediante ESP32',
                'url'          => 'sistema-riego-esp32',
                'published_at' => Carbon::parse('2026-10-20 12:00:00'),
                'category'     => 'Internet of Things',
                'tags'         => [
                    'ESP32',
                    'IoT',
                    'Microcontroladores',
                    'Electrónica',
                    'Automatización',
                ],
                'excerpt'      => 'Proyecto de automatización de riego basado en microcontrolador ESP32, integrando programación embebida y electrónica aplicada para controlar procesos de irrigación.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Sistemas Embebidos &amp; IoT:</strong> Integración práctica entre programación de microcontroladores ESP32 y electrónica aplicada para automatizar ciclos de irrigación.
</blockquote>

<h2>El reto</h2>
<p>La gestión manual del riego exige supervisión constante y suele provocar una distribución irregular o desperdicio de agua. Este proyecto aborda la automatización del proceso de irrigación mediante un microcontrolador programable capaz de ejecutar lógica de control de forma autónoma.</p>

<h2>Solución e integración hardware-software</h2>
<p>Se utilizó un <strong>ESP32</strong> como unidad central de control para ejecutar las rutinas de automatización e interactuar directamente con los componentes electrónicos encargados del accionamiento del riego.</p>
<p>El desarrollo pone el foco en la interacción confiable entre el firmware y el comportamiento físico del sistema, estructurando la lógica de control local con miras a una operación predecible y extensible hacia futuras capas de conectividad IoT.</p>

<h2>Aspectos clave trabajados</h2>
<ul>
    <li>Uso del microcontrolador <strong>ESP32</strong> como plataforma de control embebido.</li>
    <li>Diseño y programación de la lógica de automatización de ciclos de riego.</li>
    <li>Integración directa de software embebido con circuitos y componentes electrónicos.</li>
    <li>Experimentación aplicada en automatización física y sistemas IoT.</li>
</ul>
HTML,
            ],
            [
                'title'        => 'Football League Manager — Sistema de Administración de Ligas de Fútbol',
                'url'          => 'football-league-manager',
                'published_at' => Carbon::parse('2026-10-05 12:00:00'),
                'category'     => 'Full-Stack',
                'tags'         => [
                    'Software Development',
                    'Sports Management',
                    'Database Design',
                    'Business Logic',
                ],
                'excerpt'      => 'Proyecto de software orientado a centralizar la administración de ligas de fútbol, equipos, participantes y reglas de negocio deportivas.',
                'body'         => <<<'HTML'
<blockquote>
    <strong>Modelado de Dominio y Gestión Deportiva:</strong> Aplicación enfocada en estructurar la información y los procesos administrativos necesarios para operar una competición de fútbol de forma centralizada.
</blockquote>

<h2>El reto</h2>
<p>Administrar una liga de fútbol implica coordinar equipos, jugadores, calendarios y registros administrativos. Cuando estos datos se gestionan de forma manual o en archivos dispersos, resulta complejo mantener consistencia a lo largo de la temporada.</p>

<h2>Enfoque y arquitectura de dominio</h2>
<p><strong>Football League Manager</strong> nació como una herramienta orientada a centralizar la información deportiva y modelar adecuadamente las entidades y relaciones propias de una competición.</p>
<p>El desarrollo priorizó el diseño limpio de la lógica de negocio y la integridad de los registros administrativos para simplificar el seguimiento operativo de la liga.</p>

<h2>Pilares del proyecto</h2>
<ul>
    <li>Centralización de información administrativa de equipos, participantes y actividades deportivas.</li>
    <li>Diseño relacional orientado a la consistencia de datos dentro de una competición.</li>
    <li>Encapsulamiento de reglas de negocio para procesos de gestión deportiva.</li>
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
            $this->command->info('ProjectsPostsSeeder: ' . count($projects) . ' proyectos insertados/actualizados correctamente (Barbershop Kortez como principal).');
        }
    }
}

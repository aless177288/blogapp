@extends('layout')

@section('meta-title', $profile['name'] . ' — ' . $profile['role'])
@section('meta-description', $profile['summary'])

@section('content')
    {{-- 1. HERO EJECUTIVO: Escaneable en 5 segundos por un reclutador --}}
    <section class="hero" id="inicio">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <div class="availability-pill">
                        <span class="availability-dot" aria-hidden="true"></span>
                        <span>{{ $profile['availability'] }}</span>
                    </div>

                    <p class="hero-role">{{ $profile['role'] }}</p>
                    <h1 class="hero-title">{{ $profile['headline'] }}</h1>
                    <p class="hero-summary">{{ $profile['summary'] }}</p>

                    <div class="hero-actions">
                        <a href="#proyectos" class="btn btn-primary">
                            <i class="fa-solid fa-briefcase"></i>
                            Ver proyectos
                        </a>
                        <a href="{{ $profile['links']['cv_url'] }}" class="btn btn-secondary">
                            <i class="fa-regular fa-file-lines"></i>
                            {{ $profile['links']['cv_label'] }}
                        </a>
                        <a href="{{ route('blog.index') }}" class="btn btn-ghost">
                            <i class="fa-regular fa-newspaper"></i>
                            Blog técnico
                        </a>
                    </div>

                    <div class="hero-quick-links">
                        <a href="{{ $profile['links']['github'] }}" target="_blank" rel="noopener" class="quick-link">
                            <i class="fa-brands fa-github"></i>
                            GitHub
                        </a>
                        <a href="{{ $profile['links']['linkedin'] }}" target="_blank" rel="noopener" class="quick-link">
                            <i class="fa-brands fa-linkedin"></i>
                            LinkedIn
                        </a>
                        <button type="button" class="quick-link" data-copy="{{ $profile['links']['email'] }}">
                            <i class="fa-regular fa-copy"></i>
                            <span data-copy-label>{{ $profile['links']['email'] }}</span>
                        </button>
                    </div>
                </div>

                <aside class="hero-card" aria-label="Resumen de perfil">
                    <div class="hero-avatar-wrap">
                        <img src="{{ $profile['avatar'] }}" alt="Retrato de {{ $profile['name'] }}" class="hero-avatar">
                    </div>
                    <h2 class="hero-card-name">{{ $profile['name'] }}</h2>
                    <p class="hero-card-location">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $profile['location'] }}</span>
                    </p>
                    <div class="pill-list">
                        <span class="tech-pill tech-pill--accent">Laravel</span>
                        <span class="tech-pill tech-pill--accent">PHP 8</span>
                        <span class="tech-pill">React</span>
                        <span class="tech-pill">Docker</span>
                        <span class="tech-pill">Linux</span>
                        <span class="tech-pill">ESP32 / IoT</span>
                    </div>
                </aside>
            </div>

            <div class="hero-kpis">
                @foreach($profile['highlights'] as $kpi)
                    <div class="kpi-box">
                        <span class="kpi-value">{{ $kpi['value'] }}</span>
                        <span class="kpi-label">{{ $kpi['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. STACK TÉCNICO POR CAPAS --}}
    <section class="section" id="stack">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">01 / Stack Técnico</span>
                    <h2 class="section-title">Tecnologías y áreas de dominio</h2>
                    <p class="section-desc">Organizado por capas para validar rápidamente compatibilidad con perfiles Backend, Full-Stack, DevOps o IoT.</p>
                </div>
            </div>

            <div class="skills-grid">
                @foreach($profile['skills'] as $group)
                    <div class="skill-card">
                        <div class="skill-card-head">
                            <span class="skill-icon" aria-hidden="true">
                                <i class="{{ $group['icon'] }}"></i>
                            </span>
                            <h3>{{ $group['category'] }}</h3>
                        </div>
                        <p>{{ $group['description'] }}</p>
                        <div class="pill-list">
                            @foreach($group['items'] as $item)
                                <span class="tech-pill">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PROYECTOS DESTACADOS (CASE STUDIES) --}}
    <section class="section section--alt" id="proyectos">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">02 / Proyectos Destacados</span>
                    <h2 class="section-title">Soluciones construidas y resultados</h2>
                    <p class="section-desc">Cada proyecto resume el reto técnico, la arquitectura aplicada y el impacto concreto.</p>
                </div>
                <a href="{{ $profile['links']['github'] }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                    <i class="fa-brands fa-github"></i>
                    Más repositorios en GitHub
                </a>
            </div>

            <div class="projects-grid">
                @foreach($profile['projects'] as $project)
                    <article class="project-card {{ !empty($project['featured']) ? 'project-card--featured' : '' }}">
                        <div class="project-top">
                            <span class="project-category">{{ $project['category'] }}</span>
                            @if(!empty($project['featured']))
                                <span class="project-featured-badge">Destacado</span>
                            @endif
                        </div>

                        <h3 class="project-title">{{ $project['title'] }}</h3>

                        <div class="project-details">
                            <p><span class="project-label">Reto:</span> {{ $project['problem'] }}</p>
                            <p><span class="project-label">Solución:</span> {{ $project['solution'] }}</p>
                            <div class="project-impact">
                                <strong>Impacto:</strong> {{ $project['impact'] }}
                            </div>
                        </div>

                        <div class="project-footer">
                            <div class="pill-list">
                                @foreach($project['stack'] as $tech)
                                    <span class="tech-pill">{{ $tech }}</span>
                                @endforeach
                            </div>

                            <div class="project-links">
                                @if(!empty($project['repo_url']))
                                    <a href="{{ $project['repo_url'] }}" target="_blank" rel="noopener" class="project-link">
                                        <i class="fa-brands fa-github"></i>
                                        Código
                                    </a>
                                @endif
                                @if(!empty($project['demo_url']))
                                    @php
                                        $isExternalDemo = \Illuminate\Support\Str::startsWith($project['demo_url'], ['http://', 'https://']);
                                    @endphp
                                    <a
                                        href="{{ $project['demo_url'] }}"
                                        @if($isExternalDemo) target="_blank" rel="noopener" @endif
                                        class="project-link"
                                    >
                                        <i class="fa-solid {{ $isExternalDemo ? 'fa-arrow-up-right-from-square' : 'fa-book-open' }}"></i>
                                        {{ $project['demo_label'] ?? 'Ver en vivo' }}
                                    </a>
                                @endif
                                @if(!empty($project['app_url']))
                                    <a href="{{ $project['app_url'] }}" target="_blank" rel="noopener" class="project-link">
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        Abrir Kortez Web
                                    </a>
                                @endif
                                @if(!empty($project['download_url']))
                                    <a href="{{ $project['download_url'] }}" class="btn btn-primary btn-sm">
                                        <i class="fa-brands fa-android" aria-hidden="true"></i>
                                        Descargar APK Android
                                    </a>
                                @endif
                            </div>
                            @if(!empty($project['download_url']))
                                <div>
                                    <p>Kortez Demo · versión {{ $project['download_version'] }} · {{ $project['download_size'] }}.
                                        Requiere una cuenta habilitada; <a href="#contacto">solicita acceso</a>.</p>
                                    <details>
                                        <summary>Cómo instalar o actualizar en Android</summary>
                                        <ol>
                                            <li>Descarga el APK desde tu teléfono y abre el archivo descargado.</li>
                                            <li>Si Android lo solicita, autoriza la instalación desde tu navegador.</li>
                                            <li>Elige Instalar o Actualizar. No necesitas desinstalar la versión anterior.</li>
                                            <li>Abre Kortez Demo e inicia sesión con tu cuenta.</li>
                                        </ol>
                                        <p>Se distribuye fuera de Google Play. Después de instalar puedes desactivar el permiso de instalación del navegador.
                                            Si Android muestra un conflicto de firma, solicita soporte antes de desinstalar.</p>
                                    </details>
                                    <p><a href="{{ route('kortez.privacy') }}">Política de privacidad de Kortez</a></p>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. EXPERIENCIA Y FORMACIÓN --}}
    <section class="section" id="experiencia">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">03 / Trayectoria</span>
                    <h2 class="section-title">Experiencia y formación</h2>
                    <p class="section-desc">Resumen directo de roles, responsabilidades clave y actualización técnica continua.</p>
                </div>
            </div>

            <div class="resume-grid">
                <div>
                    <h3 class="resume-col-title">
                        <i class="fa-solid fa-briefcase"></i>
                        Experiencia Profesional
                    </h3>
                    <div class="timeline">
                        @foreach($profile['experience'] as $exp)
                            <article class="timeline-item">
                                <span class="timeline-period">{{ $exp['period'] }}</span>
                                <h4 class="timeline-role">{{ $exp['role'] }}</h4>
                                <p class="timeline-org">{{ $exp['company'] }}</p>
                                <ul class="timeline-list">
                                    @foreach($exp['achievements'] as $achievement)
                                        <li>{{ $achievement }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="resume-col-title">
                        <i class="fa-solid fa-graduation-cap"></i>
                        Formación y Especialización
                    </h3>
                    <div class="timeline">
                        @foreach($profile['education'] as $edu)
                            <article class="timeline-item">
                                <span class="timeline-period">{{ $edu['period'] }}</span>
                                <h4 class="timeline-role">{{ $edu['title'] }}</h4>
                                <p class="timeline-org">{{ $edu['institution'] }}</p>
                                <p class="timeline-text">{{ $edu['details'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. ARTÍCULOS TÉCNICOS RECIENTES --}}
    <section class="section section--alt" id="blog">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">04 / Blog Técnico</span>
                    <h2 class="section-title">Artículos y notas de ingeniería</h2>
                    <p class="section-desc">Publicaciones sobre backend, arquitectura, Docker, Linux e IoT donde documento decisiones reales de código.</p>
                </div>
                <a href="{{ route('blog.index') }}" class="btn btn-secondary btn-sm">
                    Ver todos los artículos
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            @if(isset($categories) && $categories->count() > 0)
                <div class="category-bar" aria-label="Categorías del blog">
                    <a href="{{ route('blog.index') }}" class="category-chip is-active">Todas</a>
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category) }}" class="category-chip">{{ $category->name }}</a>
                    @endforeach
                </div>
            @endif

            @if($posts->count() > 0)
                <div class="posts-grid">
                    @foreach($posts as $post)
                        @include('partials.post-card', ['post' => $post])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>Próximamente se publicarán nuevos artículos técnicos.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 6. CONTACTO DIRECTO PARA RECLUTADORES --}}
    <section class="section" id="contacto">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">05 / Contacto</span>
                    <h2 class="section-title">¿Conversamos sobre una vacante o proyecto?</h2>
                    <p class="section-desc">Puedes contactarme por tu canal preferido o enviar un mensaje directo que llega al instante a mi Telegram.</p>
                </div>
            </div>

            <div class="contact-grid">
                <div class="contact-panel">
                    <h3 style="margin-top: 0; font-size: 1.1rem;">Canales directos</h3>
                    <p style="margin: 0; font-size: 0.9rem; color: var(--ink-muted);">
                        Respuesta habitual en menos de 24 horas. Disponible para entrevistas técnicas en horario CST/UTC-6.
                    </p>

                    <div class="contact-channels">
                        <div class="channel-row">
                            <div class="channel-info">
                                <span class="channel-icon"><i class="fa-regular fa-envelope"></i></span>
                                <div>
                                    <span class="channel-label">Correo electrónico</span>
                                    <span class="channel-value">{{ $profile['links']['email'] }}</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $profile['links']['email'] }}">
                                <span data-copy-label>Copiar</span>
                            </button>
                        </div>

                        <div class="channel-row">
                            <div class="channel-info">
                                <span class="channel-icon"><i class="fa-brands fa-linkedin-in"></i></span>
                                <div>
                                    <span class="channel-label">LinkedIn</span>
                                    <span class="channel-value">Perfil profesional y experiencia</span>
                                </div>
                            </div>
                            <a href="{{ $profile['links']['linkedin'] }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Abrir</a>
                        </div>

                        <div class="channel-row">
                            <div class="channel-info">
                                <span class="channel-icon"><i class="fa-brands fa-github"></i></span>
                                <div>
                                    <span class="channel-label">GitHub</span>
                                    <span class="channel-value">Repositorios y código fuente</span>
                                </div>
                            </div>
                            <a href="{{ $profile['links']['github'] }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Abrir</a>
                        </div>

                        <div class="channel-row">
                            <div class="channel-info">
                                <span class="channel-icon"><i class="fa-solid fa-location-dot"></i></span>
                                <div>
                                    <span class="channel-label">Ubicación y modalidad</span>
                                    <span class="channel-value">{{ $profile['location'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-panel">
                    <h3 style="margin-top: 0; font-size: 1.1rem;">Mensaje rápido directo</h3>
                    <p style="margin: 0 0 1.25rem; font-size: 0.9rem; color: var(--ink-muted);">
                        Se envía de forma instantánea vía Telegram Bot API (protegido contra spam).
                    </p>

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="contact-name">Tu nombre o empresa</label>
                            <input
                                type="text"
                                id="contact-name"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Ej. Carlos Méndez — Tech Recruiter"
                                required
                            >
                            @error('name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contact-whatsapp">Email, LinkedIn o WhatsApp para responderte</label>
                            <input
                                type="text"
                                id="contact-whatsapp"
                                name="whatsapp"
                                class="form-control"
                                value="{{ old('whatsapp') }}"
                                placeholder="reclutador@empresa.com / linkedin.com/in/... / +52..."
                                required
                            >
                            @error('whatsapp')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contact-message">Detalles de la oportunidad o proyecto</label>
                            <textarea
                                id="contact-message"
                                name="message"
                                class="form-control"
                                placeholder="Rol, stack principal, modalidad o enlace a la vacante..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fa-regular fa-paper-plane"></i>
                            Enviar mensaje directo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

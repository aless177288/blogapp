@php
    $profile = $profile ?? \App\Support\PortfolioProfile::data();
    $isPortfolio = request()->routeIs('home', 'portafolio');
    $isBlog = request()->routeIs('blog.index', 'posts.show', 'category.show');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta-title', $profile['name'] . ' | ' . $profile['short_role'])</title>
    <meta name="description" content="@yield('meta-description', $profile['summary'])">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="/css/portfolio-theme.css">

    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="Inicio — {{ $profile['name'] }}">
                <span class="brand-mark">EV</span>
                <span class="brand-meta">
                    <span>{{ $profile['brand'] }}</span>
                    <span class="brand-sub">{{ $profile['short_role'] }}</span>
                </span>
            </a>

            <nav class="nav-menu" id="primary-nav" aria-label="Navegación principal">
                <ul class="nav-links">
                    <li>
                        <a href="{{ route('home') }}" class="{{ $isPortfolio ? 'is-active' : '' }}">Portafolio</a>
                    </li>
                    <li>
                        <a href="{{ $isPortfolio ? '#stack' : route('home') . '#stack' }}">Stack</a>
                    </li>
                    <li>
                        <a href="{{ $isPortfolio ? '#proyectos' : route('home') . '#proyectos' }}">Proyectos</a>
                    </li>
                    <li>
                        <a href="{{ $isPortfolio ? '#experiencia' : route('home') . '#experiencia' }}">Experiencia</a>
                    </li>
                    <li>
                        <a href="{{ route('blog.index') }}" class="{{ $isBlog ? 'is-active' : '' }}">Blog</a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}">Admin</a>
                        </li>
                    @endauth
                </ul>
            </nav>

            <div class="nav-actions">
                <div class="nav-actions-desktop">
                    <a href="{{ $isPortfolio ? '#contacto' : route('home') . '#contacto' }}" class="btn btn-primary btn-sm">
                        <i class="fa-regular fa-paper-plane"></i>
                        Contactar
                    </a>
                </div>
                <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container flash-wrap">
                <div class="flash flash--success" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container flash-wrap">
                <div class="flash flash--error" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <p class="footer-brand">{{ $profile['name'] }}</p>
                    <p class="footer-note">{{ $profile['role'] }} · {{ $profile['location'] }}</p>
                </div>

                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Portafolio</a></li>
                    <li><a href="{{ route('home') }}#proyectos">Proyectos</a></li>
                    <li><a href="{{ route('home') }}#experiencia">Experiencia</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog Técnico</a></li>
                    <li><a href="{{ route('kortez.privacy') }}">Privacidad de Kortez</a></li>
                    <li><a href="{{ $profile['links']['github'] }}" target="_blank" rel="noopener">GitHub</a></li>
                    <li><a href="{{ $profile['links']['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a></li>
                </ul>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $profile['name'] }}. Construido con Laravel, Docker y Nginx.</span>
                <span>{{ $profile['availability'] }}</span>
            </div>
        </div>
    </footer>

    {{-- Botón flotante de contacto rápido vía Telegram --}}
    <button type="button" class="telegram-float" id="telegram-button" title="Enviar mensaje directo" aria-label="Abrir chat de contacto directo">
        <i class="fa-brands fa-telegram"></i>
    </button>

    <div class="chat-popup" id="telegram-chat" role="dialog" aria-labelledby="telegram-chat-title">
        <div class="chat-header">
            <h4 id="telegram-chat-title">
                <i class="fa-brands fa-telegram"></i>
                Mensaje directo
            </h4>
            <button type="button" class="chat-close" id="close-chat" aria-label="Cerrar">&times;</button>
        </div>
        <form action="{{ route('contact.send') }}" method="POST" class="chat-form-body">
            @csrf
            <p class="chat-intro">¿Tienes una vacante o proyecto? Envíame un mensaje directo a mi Telegram y te respondo hoy mismo.</p>

            <div class="form-group">
                <label class="form-label" for="popup-name">Nombre / Empresa</label>
                <input class="form-control" type="text" placeholder="Ej. Ana López · Reclutamiento" name="name" id="popup-name" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="popup-contact">Email, LinkedIn o WhatsApp</label>
                <input class="form-control" type="text" placeholder="ana@empresa.com o +52..." name="whatsapp" id="popup-contact" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="popup-message">Mensaje</label>
                <textarea class="form-control" placeholder="Cuéntame sobre la vacante o proyecto..." name="message" id="popup-message" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fa-regular fa-paper-plane"></i>
                Enviar mensaje
            </button>
        </form>
    </div>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Menú móvil
            var navToggle = document.getElementById('nav-toggle');
            var primaryNav = document.getElementById('primary-nav');
            if (navToggle && primaryNav) {
                navToggle.addEventListener('click', function () {
                    var open = primaryNav.classList.toggle('is-open');
                    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
                primaryNav.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        primaryNav.classList.remove('is-open');
                        navToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Popup rápido de Telegram
            var chatButton = document.getElementById('telegram-button');
            var chatPopup = document.getElementById('telegram-chat');
            var closeButton = document.getElementById('close-chat');
            if (chatButton && chatPopup && closeButton) {
                chatButton.addEventListener('click', function () {
                    chatPopup.classList.add('is-open');
                    chatButton.style.display = 'none';
                });
                closeButton.addEventListener('click', function () {
                    chatPopup.classList.remove('is-open');
                    chatButton.style.display = 'flex';
                });
            }

            // Copiar al portapapeles (Email / Enlace de artículo)
            document.querySelectorAll('[data-copy]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var text = btn.getAttribute('data-copy');
                    var labelEl = btn.querySelector('[data-copy-label]') || btn;
                    var originalText = labelEl.textContent;

                    var onCopied = function () {
                        labelEl.textContent = '¡Copiado!';
                        setTimeout(function () {
                            labelEl.textContent = originalText;
                        }, 1800);
                    };

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(text).then(onCopied);
                    } else {
                        var input = document.createElement('input');
                        input.value = text;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        document.body.removeChild(input);
                        onCopied();
                    }
                });
            });
        });
    </script>
</body>
</html>

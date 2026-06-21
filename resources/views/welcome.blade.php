<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vale studio</title>
    <style>
        :root {
            --bg: #F8F6F2;
            --surface: #ffffff;
            --surface-soft: #f2eee8;
            --text: #1E1E1E;
            --muted: #6f685f;
            --accent: #B9A694;
            --accent-deep: #a38f7c;
            --border: rgba(30, 30, 30, 0.1);
            --dark: #1f1d1b;
            --light: #f7f3ee;
            --shadow: 0 16px 40px rgba(30, 30, 30, 0.05);
            --radius-lg: 28px;
            --radius-md: 20px;
            --radius-sm: 14px;
            --container: 1200px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            overflow-x: hidden;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            color: inherit;
            background: none;
            border: 0;
            cursor: pointer;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .container {
            width: min(var(--container), calc(100% - 2rem));
            margin: 0 auto;
        }

        .serif {
            font-family: "Playfair Display", Georgia, "Times New Roman", serif;
        }

        .top-strip {
            background: var(--dark);
            color: #f6f1eb;
            text-align: center;
            font-size: 0.82rem;
            letter-spacing: 0.04em;
            padding: 0.7rem 1rem;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(248, 246, 242, 0.96);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
        }

        .brand {
            display: inline-flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .brand-title {
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: 0.22em;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 0.76rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .menu-toggle {
            justify-self: end;
            width: 2.9rem;
            height: 2.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--surface);
        }

        .menu-toggle svg,
        .header-icons svg,
        .trust-icon svg,
        .socials svg {
            width: 1.2rem;
            height: 1.2rem;
            stroke: currentColor;
        }

        .header-nav {
            grid-column: 1 / -1;
            display: none;
            padding-top: 0.5rem;
        }

        .header-nav.is-open {
            display: block;
        }

        .header-nav ul {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
            margin: 0;
            padding: 1rem 0 0;
            list-style: none;
            border-top: 1px solid var(--border);
        }

        .header-nav a,
        .header-icons a {
            color: var(--text);
        }

        .header-nav a {
            font-size: 0.96rem;
        }

        .header-actions {
            display: none;
            align-items: center;
            gap: 0.75rem;
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .icon-button {
            width: 2.7rem;
            height: 2.7rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--surface);
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .hero {
            padding: 2rem 0 4rem;
        }

        .hero-grid {
            display: grid;
            gap: 1.4rem;
        }

        .hero-media {
            overflow: hidden;
            border-radius: var(--radius-lg);
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .hero-media img {
            width: 100%;
            min-height: 22rem;
            object-fit: cover;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0.4rem 0;
        }

        .eyebrow {
            margin-bottom: 1rem;
            color: var(--accent-deep);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .hero h1,
        .section-heading h2,
        .experience-copy h2 {
            margin: 0;
            font-family: "Playfair Display", Georgia, "Times New Roman", serif;
            font-weight: 500;
            line-height: 1.02;
            letter-spacing: -0.03em;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 7vw, 5.3rem);
            max-width: 10ch;
        }

        .hero p {
            max-width: 34rem;
            margin: 1.2rem 0 0;
            color: var(--muted);
            font-size: 1rem;
        }

        .hero-actions-row {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.9rem;
            margin-top: 1.8rem;
        }

        .button-dark,
        .button-soft,
        .service-card button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 3.25rem;
            padding: 0.95rem 1.45rem;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .button-dark,
        .service-card button {
            background: var(--dark);
            color: #f8f6f2;
        }

        .button-soft {
            background: transparent;
            color: var(--text);
            border-color: var(--border);
        }

        .button-caption {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .section {
            padding: 1.5rem 0 4rem;
        }

        .section-heading {
            margin-bottom: 1.7rem;
        }

        .section-heading.center {
            text-align: center;
        }

        .section-heading h2 {
            font-size: clamp(2rem, 5vw, 3.4rem);
        }

        .section-heading p {
            margin: 0.85rem auto 0;
            max-width: 36rem;
            color: var(--muted);
        }

        .categories-grid,
        .services-grid,
        .secondary-services-grid,
        .trust-grid,
        .footer-grid {
            display: grid;
            gap: 1rem;
        }

        .category-card {
            position: relative;
            min-height: 18rem;
            overflow: hidden;
            border-radius: var(--radius-md);
            background: #ddd;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s ease;
        }

        .category-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(30, 30, 30, 0.04) 25%, rgba(30, 30, 30, 0.5) 100%);
        }

        .category-card span {
            position: absolute;
            left: 1.3rem;
            right: 1.3rem;
            bottom: 1.25rem;
            z-index: 1;
            color: #ffffff;
            font-family: "Playfair Display", Georgia, "Times New Roman", serif;
            font-size: 1.5rem;
        }

        .services-grid,
        .secondary-services-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .service-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: var(--surface);
            box-shadow: 0 10px 30px rgba(30, 30, 30, 0.03);
        }

        .service-card img {
            width: 100%;
            aspect-ratio: 4 / 4.5;
            object-fit: cover;
            background: var(--surface-soft);
        }

        .service-copy {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 0.7rem;
            padding: 1.2rem;
        }

        .service-category {
            color: var(--accent-deep);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .service-name {
            font-family: "Playfair Display", Georgia, "Times New Roman", serif;
            font-size: 1.3rem;
            line-height: 1.2;
        }

        .service-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.7rem;
            margin-top: auto;
        }

        .service-price {
            font-size: 1rem;
            font-weight: 700;
        }

        .service-detail {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .experience-panel {
            display: grid;
            gap: 1.5rem;
            padding: 1.25rem;
            border: 1px solid var(--border);
            border-radius: calc(var(--radius-lg) + 4px);
            background: var(--surface);
        }

        .experience-media {
            overflow: hidden;
            border-radius: var(--radius-md);
            min-height: 26rem;
        }

        .experience-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .experience-copy {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0.5rem;
        }

        .experience-copy h2 {
            font-size: clamp(2rem, 5vw, 3.6rem);
            max-width: 12ch;
        }

        .experience-copy p {
            margin: 1rem 0 0;
            max-width: 35rem;
            color: var(--muted);
        }

        .service-list {
            display: grid;
            gap: 0.8rem;
            margin: 1.6rem 0 0;
            padding: 0;
            list-style: none;
        }

        .service-list li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--text);
        }

        .service-list li::before {
            content: "";
            width: 0.7rem;
            height: 0.7rem;
            flex: 0 0 auto;
            border-radius: 999px;
            background: var(--accent);
        }

        .trust-strip {
            padding: 1rem 0 4rem;
        }

        .trust-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .trust-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.72);
        }

        .trust-icon {
            width: 3rem;
            height: 3rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: var(--surface-soft);
            color: var(--dark);
        }

        .trust-card strong {
            display: block;
            margin-bottom: 0.15rem;
        }

        .trust-card span {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .site-footer {
            padding: 3rem 0 2.5rem;
            border-top: 1px solid var(--border);
            background: #f3efe9;
        }

        .footer-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .footer-brand p,
        .footer-column a,
        .footer-column p {
            color: var(--muted);
            font-size: 0.96rem;
        }

        .footer-brand .brand-title {
            margin-bottom: 0.75rem;
        }

        .footer-column h3 {
            margin: 0 0 1rem;
            font-size: 0.95rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .footer-links {
            display: grid;
            gap: 0.7rem;
        }

        .socials {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .socials a {
            width: 2.6rem;
            height: 2.6rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.6);
        }

        .footer-bottom {
            margin-top: 2rem;
            padding-top: 1.2rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.88rem;
        }

        a:hover,
        button:hover,
        .icon-button:hover,
        .socials a:hover,
        .header-nav a:hover {
            opacity: 0.92;
        }

        .button-dark:hover,
        .service-card button:hover {
            background: #34302b;
            transform: translateY(-1px);
        }

        .button-soft:hover {
            border-color: rgba(30, 30, 30, 0.24);
            background: rgba(255, 255, 255, 0.65);
        }

        .category-card:hover img,
        .category-card:focus-within img {
            transform: scale(1.05);
        }

        .icon-button:hover,
        .menu-toggle:hover,
        .socials a:hover {
            background: #fffdfa;
            border-color: rgba(30, 30, 30, 0.18);
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid rgba(185, 166, 148, 0.45);
            outline-offset: 3px;
        }

        @media (min-width: 640px) {
            .categories-grid,
            .services-grid,
            .secondary-services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .trust-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 900px) {
            .header-inner {
                grid-template-columns: auto 1fr auto;
                padding: 1.2rem 0;
            }

            .menu-toggle {
                display: none;
            }

            .header-nav {
                display: block;
                grid-column: auto;
                padding: 0;
            }

            .header-nav ul {
                flex-direction: row;
                justify-content: center;
                gap: 2rem;
                padding: 0;
                border-top: 0;
            }

            .header-actions {
                display: flex;
            }

            .hero {
                padding: 3rem 0 5rem;
            }

            .hero-grid {
                grid-template-columns: minmax(0, 1.02fr) minmax(0, 0.98fr);
                align-items: center;
                gap: 3rem;
            }

            .hero-media {
                order: 2;
            }

            .hero-content {
                order: 1;
            }

            .hero-actions-row {
                flex-direction: row;
                align-items: center;
                flex-wrap: wrap;
            }

            .categories-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .services-grid,
            .secondary-services-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .experience-panel {
                grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
                padding: 1.5rem;
            }

            .trust-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .footer-grid {
                grid-template-columns: 1.2fr 0.8fr 0.8fr 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="top-strip">
        Reservas por WhatsApp - Tratamientos capilares y cortes clasicos con atencion personalizada
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="#inicio" class="brand" aria-label="Vale studio inicio">
                <span class="brand-title serif">VALE STUDIO</span>
                <span class="brand-subtitle">Belleza / Cuidado / Bienestar</span>
            </a>

            <button
                class="menu-toggle"
                type="button"
                aria-expanded="false"
                aria-controls="main-navigation"
                aria-label="Abrir menu"
                data-menu-toggle
            >
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                </svg>
            </button>

            <nav id="main-navigation" class="header-nav" aria-label="Navegacion principal" data-menu>
                <ul>
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#mujeres">Mujeres</a></li>
                    <li><a href="#tratamientos">Tratamientos</a></li>
                    <li><a href="#hombres">Hombres</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <div class="header-icons" aria-label="Acciones rapidas">
                    <a href="#servicios" class="icon-button" aria-label="Ver servicios">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5" />
                            <path d="M16 16l4.5 4.5" stroke-linecap="round" />
                        </svg>
                    </a>
                    <a href="https://wa.me/569XXXXXXXX?text=Hola,%20quiero%20consultar%20por%20una%20hora" class="icon-button" aria-label="Contactar por WhatsApp" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                            <path d="M20 11.5a8 8 0 0 1-11.7 7l-4.3 1 1.1-4.1A8 8 0 1 1 20 11.5Z" stroke-linejoin="round" />
                            <path d="M9 9.4c.2 1.8 2 3.6 3.8 3.8" stroke-linecap="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="inicio" class="hero">
            <div class="container hero-grid">
                <div class="hero-media">
                    <img
                        src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80"
                        alt="Modelo en sesión de belleza con acabado editorial y cuidado capilar profesional"
                    >
                </div>

                <div class="hero-content">
                    <span class="eyebrow">Centro de belleza</span>
                    <h1>Tu ritual de belleza empieza aqui</h1>
                    <p>
                        Atencion personalizada en tratamientos capilares para mujeres y cortes basicos para hombres,
                        con una experiencia serena, profesional y enfocada en resultados naturales.
                    </p>

                    <div class="hero-actions-row">
                        <a
                            href="https://wa.me/56972384624?text=Hola,%20quiero%20consultar%20por%20una%20hora"
                            class="button-dark"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Reservar por WhatsApp
                        </a>
                        <span class="button-caption">Asesoria inicial y atencion por orden de llegada.</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="servicios" class="section">
            <div class="container">
                <div class="section-heading">
                    <h2>Categorias destacadas</h2>
                </div>

                <div class="categories-grid">
                    <a href="#tratamientos" class="category-card">
                        <img
                            src="https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=900&q=80"
                            alt="Rutina de cuidado facial en un entorno de belleza con presentacion limpia"
                        >
                        <span>Cuidado facial</span>
                    </a>

                    <a href="#tratamientos" class="category-card">
                        <img
                            src="https://images.unsplash.com/photo-1527799820374-dcf8d9d4a388?auto=format&fit=crop&w=900&q=80"
                            alt="Aplicacion de coloracion capilar en salon de belleza"
                        >
                        <span>Coloracion</span>
                    </a>

                    <a href="#tratamientos" class="category-card">
                        <img
                            src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=900&q=80"
                            alt="Tratamiento capilar profesional con cabello brillante y peinado prolijo"
                        >
                        <span>Tratamientos capilares</span>
                    </a>

                    <a href="#contacto" class="category-card">
                        <img
                            src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=900&q=80"
                            alt="Espacio de bienestar con ambiente calido y detalles de cuidado personal"
                        >
                        <span>Bienestar</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="mujeres" class="section">
            <div class="container">
                <div class="section-heading center">
                    <h2>Servicios destacados para mujeres</h2>
                    <p>Opciones clasicas para cuidado, reparacion y estilo del cabello.</p>
                </div>

                <div class="services-grid">
                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1526758097130-bab247274f58?auto=format&fit=crop&w=900&q=80"
                            alt="Mujer recibiendo tratamiento de hidratacion capilar en salon"
                        >
                        <div class="service-copy">
                            <span class="service-category">Tratamiento</span>
                            <strong class="service-name">Hidratacion profunda</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $28.900</span>
                                <span class="service-detail">Ideal para cabello seco y opaco</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=900&q=80"
                            alt="Cabello con acabado brillante luego de tratamiento reparador"
                        >
                        <div class="service-copy">
                            <span class="service-category">Tratamiento</span>
                            <strong class="service-name">Nutricion y brillo</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $32.500</span>
                                <span class="service-detail">Suavidad, brillo y control de frizz</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80"
                            alt="Proceso de coloracion femenina en un centro de belleza"
                        >
                        <div class="service-copy">
                            <span class="service-category">Color</span>
                            <strong class="service-name">Coloracion clasica</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $39.900</span>
                                <span class="service-detail">Cobertura uniforme y acabado natural</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1612817288484-6f916006741a?auto=format&fit=crop&w=900&q=80"
                            alt="Mujer con peinado suave y terminacion de salon"
                        >
                        <div class="service-copy">
                            <span class="service-category">Styling</span>
                            <strong class="service-name">Brushing y ondas suaves</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $18.900</span>
                                <span class="service-detail">Terminacion prolija para eventos o dia a dia</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="tratamientos" class="section">
            <div class="container">
                <div class="experience-panel">
                    <div class="experience-media">
                        <img
                            src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1100&q=80"
                            alt="Profesional de belleza trabajando en tratamiento capilar en un estudio elegante"
                        >
                    </div>

                    <div class="experience-copy">
                        <span class="eyebrow">Experiencia Vale studio</span>
                        <h2>Belleza que se siente autentica</h2>
                        <p>
                            Creamos experiencias que combinan diagnostico personalizado, tecnica profesional y una
                            propuesta estetica serena para cuidar el cabello femenino y ofrecer cortes masculinos
                            clasicos, comodos y faciles de mantener.
                        </p>

                        <ul class="service-list">
                            <li>Coloracion personalizada</li>
                            <li>Tratamientos profesionales</li>
                            <li>Peinados y styling</li>
                            <li>Asesoria de imagen</li>
                        </ul>

                        <div style="margin-top: 1.8rem;">
                            <a
                                href="https://wa.me/569XXXXXXXX?text=Hola,%20quiero%20consultar%20por%20una%20hora"
                                class="button-soft"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Agenda tu evaluacion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="hombres" class="section">
            <div class="container">
                <div class="section-heading">
                    <h2>Cortes basicos para hombres</h2>
                </div>

                <div class="secondary-services-grid">
                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=900&q=80"
                            alt="Hombre recibiendo corte clasico con atencion profesional"
                        >
                        <div class="service-copy">
                            <span class="service-category">Corte</span>
                            <strong class="service-name">Corte clasico</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $12.900</span>
                                <span class="service-detail">Laterales limpios y largo superior equilibrado</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=900&q=80"
                            alt="Hombre en silla de barberia durante corte prolijo"
                        >
                        <div class="service-copy">
                            <span class="service-category">Corte</span>
                            <strong class="service-name">Corte maquina y tijera</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $14.900</span>
                                <span class="service-detail">Acabado comodo para rutina diaria</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=900&q=80"
                            alt="Hombre con corte corto limpio y perfilado natural"
                        >
                        <div class="service-copy">
                            <span class="service-category">Corte</span>
                            <strong class="service-name">Corte corto ejecutivo</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $13.900</span>
                                <span class="service-detail">Presentacion sobria y facil de peinar</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>

                    <article class="service-card">
                        <img
                            src="https://images.unsplash.com/photo-1500840216050-6ffa99d75160?auto=format&fit=crop&w=900&q=80"
                            alt="Servicio masculino de perfilado y orden general del cabello"
                        >
                        <div class="service-copy">
                            <span class="service-category">Mantencion</span>
                            <strong class="service-name">Perfilado y orden</strong>
                            <div class="service-meta">
                                <span class="service-price">Desde $10.900</span>
                                <span class="service-detail">Repaso rapido para mantener la forma del corte</span>
                            </div>
                            <button type="button">Reservar</button>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="trust-strip">
            <div class="container">
                <div class="trust-grid">
                    <article class="trust-card">
                        <div class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <path d="M12 20s7-3.7 7-9.5V5.8L12 3 5 5.8v4.7C5 16.3 12 20 12 20Z" stroke-linejoin="round" />
                                <path d="m9.5 12 1.7 1.7L15 10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <strong>Atencion personalizada</strong>
                            <span>Cada recomendacion se adapta a tu objetivo y estilo.</span>
                        </div>
                    </article>

                    <article class="trust-card">
                        <div class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <rect x="3.5" y="6.5" width="17" height="11" rx="2" />
                                <path d="M3.5 10.5h17" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div>
                            <strong>Pagos seguros</strong>
                            <span>Compra con confianza y procesos claros de atencion.</span>
                        </div>
                    </article>

                    <article class="trust-card">
                        <div class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                                <path d="M4 7h11v8H4z" />
                                <path d="M15 10h2.8l2.2 2.4V15H15" stroke-linejoin="round" />
                                <circle cx="8" cy="17.5" r="1.5" />
                                <circle cx="17.5" cy="17.5" r="1.5" />
                            </svg>
                        </div>
                        <div>
                            <strong>Envios a todo Chile</strong>
                            <span>Despachos para acompanar tu rutina donde estes.</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer id="contacto" class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="brand-title serif">VALE STUDIO</div>
                    <p>
                        Centro de estetica ficticio con propuesta editorial, tratamientos capilares para mujeres y
                        cortes basicos para hombres en un entorno sobrio y profesional.
                    </p>
                    <div class="socials" aria-label="Redes sociales">
                        <a href="#contacto" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="4" />
                                <circle cx="12" cy="12" r="3.5" />
                                <circle cx="17.2" cy="6.8" r="0.8" fill="currentColor" stroke="none" />
                            </svg>
                        </a>
                        <a href="#contacto" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                                <path d="M13.2 20v-7h2.5l.4-3h-2.9V8.1c0-.9.3-1.6 1.6-1.6H16V4a14 14 0 0 0-2-.1c-2.1 0-3.5 1.3-3.5 3.8V10H8v3h2.5v7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <a href="#contacto" aria-label="Pinterest">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" aria-hidden="true">
                                <path d="M12 20c4.4 0 8-3.6 8-8s-3.6-8-8-8-8 3.6-8 8c0 3.1 1.8 5.8 4.4 7.1" />
                                <path d="M10.7 15.9c.4-.7.6-1.4.8-2.2l.5-2c.4.8 1.5 1.4 2.7 1.4 2.6 0 4.4-2.4 4.4-5.5 0-2.4-2-4.7-5.1-4.7-3.8 0-5.8 2.7-5.8 5 0 1.4.5 2.7 1.7 3.1.2.1.4 0 .5-.2l.2-.9c.1-.2 0-.3-.2-.5-.4-.5-.7-1.1-.7-2 0-2.5 1.9-4.8 4.9-4.8 2.7 0 4.1 1.6 4.1 3.8 0 2.9-1.3 5.3-3.2 5.3-1.1 0-1.9-.9-1.7-2.1.3-1.4.9-3 .9-4 0-.9-.5-1.7-1.5-1.7-1.2 0-2.1 1.2-2.1 2.9 0 1 .4 1.7.4 1.7l-1.6 6.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Navegacion</h3>
                    <div class="footer-links">
                        <a href="#inicio">Inicio</a>
                        <a href="#servicios">Servicios</a>
                        <a href="#mujeres">Mujeres</a>
                        <a href="#tratamientos">Tratamientos</a>
                        <a href="#hombres">Hombres</a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Atencion</h3>
                    <div class="footer-links">
                        <a href="#contacto">Preguntas frecuentes</a>
                        <a href="#contacto">Horarios de atencion</a>
                        <a href="#contacto">Reservas y cambios</a>
                        <a href="https://wa.me/569XXXXXXXX?text=Hola,%20quiero%20consultar%20por%20una%20hora" target="_blank" rel="noopener noreferrer">Reservas por WhatsApp</a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Contacto</h3>
                    <div class="footer-links">
                        <p>WhatsApp: +56 9 0000 0000</p>
                        <p>Correo: contacto@aurastudio.cl</p>
                        <p>Ubicacion: Santiago, Chile</p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                (c) {{ date('Y') }} Vale studio. Landing estatica demostrativa para centro de estetica ficticio.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var toggle = document.querySelector('[data-menu-toggle]');
            var menu = document.querySelector('[data-menu]');

            if (!toggle || !menu) {
                return;
            }

            toggle.addEventListener('click', function () {
                var isOpen = menu.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                toggle.setAttribute('aria-label', isOpen ? 'Cerrar menu' : 'Abrir menu');
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 900) {
                        menu.classList.remove('is-open');
                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.setAttribute('aria-label', 'Abrir menu');
                    }
                });
            });
        })();
    </script>
</body>
</html>

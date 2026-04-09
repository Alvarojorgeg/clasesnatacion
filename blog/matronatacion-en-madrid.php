<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="es-ES">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Matronatación a domicilio en Madrid (Verano) — Clases de natación para bebés</title>
  <meta name="description" content="Clases de matronatación a domicilio en Madrid solo en verano. Natación para bebés con madre o padre en piscina privada o de comunidad. Profesor titulado, metodología segura y lúdica. Reserva por WhatsApp." />
  <link rel="canonical" href="<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php" />
  <link rel="icon" href="<?php echo $base_url; ?>/favicon.ico" type="image/x-icon" />
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />

  <!-- Performance -->
  <link rel="preload" as="image" href="<?php echo $base_url; ?>/img/fondo.webp" fetchpriority="high">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

  <!-- CSS global -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'"/>
  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css?v=1" />

  <!-- Overrides específicos de esta página (mobile-first) -->
  <style>
    /* Fila texto + imagen, 100% responsive */
    .duo-row{display:flex;flex-wrap:wrap;align-items:center;gap:clamp(16px,3vw,28px)}
    .duo-text{flex:1 1 420px;max-width:640px}
    .duo-media{flex:1 1 320px;max-width:520px}
    .duo-media .media-frame{width:100%}
    .duo-media img{width:100%;height:auto;display:block}

    /* Botones */
    .duo-text .btn{display:inline-flex;align-items:center;justify-content:center;min-width:auto;padding:.72rem 1.2rem;white-space:nowrap}
    @media (max-width:900px){ .duo-text,.duo-media{flex:1 1 100%;max-width:100%} }
    @media (max-width:560px){ .duo-text .btn{display:flex;width:100%;margin:0 0 .6rem 0} }

    /* Consejos (tarjetas) */
    .tips-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:clamp(12px,2vw,16px);margin-top:1rem}
    .tip{background:var(--light-bg);border-radius:12px;padding:1rem 1.1rem;box-shadow:var(--soft);text-align:left}
    .tip h3{font-size:1.02rem;margin-bottom:.35rem;color:var(--accent)}
    .tip p{font-size:.97rem;margin:0}
    .tip small{color:#506070}

    /* Por edades (bebés) */
    .ages{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:clamp(12px,2vw,16px);text-align:left}
    .age-card{background:#fff;border:1px solid #e8eef4;border-radius:12px;padding:1rem;box-shadow:var(--soft)}
    .age-card h4{margin:0 0 .35rem;color:var(--accent-dark)}
    .age-card ul{margin:.35rem 0 0 1rem}
    .age-card li{margin:.25rem 0}

    /* Micro ajustes de lectura */
    .bullets li{line-height:1.5}

    /* Bloque CTA flotante en móvil (opcional) */
    @media (max-width:640px){
      .sticky-cta{position:sticky;bottom:10px;z-index:30}
      .sticky-cta .btn-whatsapp{width:100%}
    }
  </style>

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="article" />
  <meta property="og:locale" content="es_ES" />
  <meta property="og:title" content="Matronatación a domicilio en Madrid (Verano) — Clases de natación para bebés" />
  <meta property="og:description" content="Clases de natación para bebés con mamá o papá en tu piscina. Seguridad, vínculo y juego. Verano, Madrid." />
  <meta property="og:url" content="<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php" />
  <meta property="og:image" content="<?php echo $base_url; ?>/img/foto11.webp" />
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Matronatación a domicilio en Madrid (Verano)">
  <meta name="twitter:description" content="A domicilio, en tu piscina privada o de comunidad. Profesor titulado.">
  <meta name="twitter:image" content="<?php echo $base_url; ?>/img/foto11.webp">

  <!-- JSON-LD -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@graph":[
      {
        "@type":"Article",
        "@id":"<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php#art",
        "headline":"Matronatación a domicilio en Madrid — Clases de natación para bebés en verano",
        "mainEntityOfPage":"<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php",
        "image":["<?php echo $base_url; ?>/img/foto11.webp"],
        "author":{"@type":"Person","name":"Álvaro"},
        "datePublished":"2026-05-01",
        "dateModified":"2026-05-01"
      },
      {
        "@type":"Service",
        "@id":"<?php echo $base_url; ?>/#servicio-matronatacion",
        "name":"Matronatación a domicilio en Madrid",
        "serviceType":"Clases de natación para bebés con padre o madre",
        "url":"<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php",
        "areaServed":"Madrid, España",
        "audience":{"@type":"PeopleAudience","audienceType":"Infants"},
        "offers":{"@type":"Offer","price":"30","priceCurrency":"EUR","description":"Sesión de 1h a domicilio en piscina privada o de comunidad (solo verano)","availabilityStarts":"2026-05-01","availabilityEnds":"2026-08-31"},
        "provider":{"@type":"LocalBusiness","@id":"<?php echo $base_url; ?>/#negocio"}
      },
      {
        "@type":"FAQPage",
        "@id":"<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php#faq",
        "mainEntity":[
          {"@type":"Question","name":"¿Desde qué edad pueden empezar?","acceptedAnswer":{"@type":"Answer","text":"Desde los 6 meses, siempre con un adulto acompañante dentro del agua. Adaptamos objetivos por etapa (6–12, 12–24, 24–36 meses)."}},
          {"@type":"Question","name":"¿Dónde se realiza la matronatación?","acceptedAnswer":{"@type":"Answer","text":"A domicilio, en tu piscina privada o de la comunidad, dentro de Madrid. Trabajamos solo en temporada de verano."}},
          {"@type":"Question","name":"¿Es seguro para mi bebé?","acceptedAnswer":{"@type":"Answer","text":"Sí. Profesor titulado, metodología gradual, control de temperatura y normas de seguridad acuática. El adulto está siempre dentro del agua con el bebé."}},
          {"@type":"Question","name":"¿Cómo reservo?","acceptedAnswer":{"@type":"Answer","text":"Escríbenos por WhatsApp indicando tu zona, edades y horarios. Te damos hueco según agenda de verano."}}
        ]
      }
    ]
  }
  </script>
</head>
<body>

<?php include '../header.php'; ?>

<header class="page-hero" style="--hero-bg: url('<?php echo $base_url; ?>/img/fondo.webp')">
  <div class="content">
    <h1>Matronatación a domicilio en Madrid (solo verano)</h1>
    <p>Clases de <strong>natación para bebés</strong> con mamá o papá en <strong>tu piscina privada o de la comunidad</strong>. Seguridad, juego y vínculo afectivo.</p>
    <div class="btn-container" style="margin-top:.75rem">
      <a class="btn-whatsapp" href="https://wa.me/34694260633" target="_blank" rel="noopener">💬 Reservar por WhatsApp</a>
      <a class="btn-call" href="tel:+34694260633">📞 Llamar ahora</a>
    </div>
    <p style="margin-top:.6rem;color:#eaf3ff;">Plazas limitadas · Temporada de mayo a agosto</p>
  </div>
</header>

<section aria-labelledby="beneficios">
  <h2 id="beneficios">Por qué las familias eligen nuestra matronatación</h2>
  <div class="features">
    <div class="feature"><h3>👶 Bebé siempre acompañado</h3><p>Trabajo 1 a 1 con el <strong>adulto dentro del agua</strong>. Ritmo tranquilo y respetuoso.</p></div>
    <div class="feature"><h3>🛟 Seguridad acuática real</h3><p>Flotación asistida, entradas/salidas seguras, señales para pedir ayuda y control postural.</p></div>
    <div class="feature"><h3>❤️ Vínculo y confianza</h3><p>Juegos sensoriales y contacto piel con piel para disfrutar sin miedo.</p></div>
    <div class="feature"><h3>🏠 A domicilio en Madrid</h3><p>En <strong>tu piscina</strong>, donde el bebé se siente en casa. Material incluido.</p></div>
  </div>

</section>

<section aria-labelledby="metodo" class="duo-columns">
  <h2 id="metodo">Método lúdico y seguro (paso a paso)</h2>

  <div class="duo-row">
    <div class="duo-text">
      <ul class="bullets">
        <li>Evaluación inicial: hábitos, temperatura, reacción al agua y postura.</li>
        <li>Rutina suave: <strong>canciones, salpicaduras</strong> y contacto con el agua en brazos.</li>
        <li>Progresión: soplo, <strong>flotación dorsal</strong> con apoyo y desplazamientos cortos.</li>
        <li>Normas básicas: entrada/salida por bordillo y señales de calma.</li>
        <li>Después de la clase: mini-resumen para la familia y 1 ejercicio sencillo para casa.</li>
      </ul>

      <div style="margin-top:1rem">
        <a class="btn btn-primary" href="<?php echo $base_url; ?>/#precios">Ver precios de verano</a>
        &nbsp;
        <a class="btn btn-outline" href="<?php echo $base_url; ?>/">Volver al inicio</a>
      </div>

      <p style="margin-top:.9rem;font-size:.95rem;color:#506070;">Objetivo: que el bebé <strong>disfrute</strong>, el adulto <strong>gane seguridad</strong> y la familia tenga <strong>rutinas claras</strong> en el agua.</p>
    </div>

    <div class="duo-media">
      <figure class="media-frame ratio-4x3">
        <img src="<?php echo $base_url; ?>/img/foto11.webp"
             alt="Matronatación a domicilio: bebé con su padre en la piscina"
             loading="lazy" decoding="async" width="1200" height="900">
      </figure>
    </div>
  </div>
</section>

<!-- Consejos para padres (aporta valor + SEO + confianza) -->
<section aria-labelledby="tips">
  <h2 id="tips">Consejos rápidos para padres primerizos</h2>
  <p>Pequeños gestos que marcan la diferencia antes y después de cada sesión.</p>
  <div class="tips-grid">
    <article class="tip">
      <h3>Temperatura y horario</h3>
      <p>Elige horas suaves (mañana/tarde) y evita el mediodía. Toalla a mano, gorro y crema solar.</p>
      <small>La comodidad del bebé es la prioridad.</small>
    </article>
    <article class="tip">
      <h3>Entrada tranquila</h3>
      <p>Primero pies, luego piernas; contacto en brazos y canción corta. Nada de prisas.</p>
      <small>Así se evita el rechazo.</small>
    </article>
    <article class="tip">
      <h3>Señales del bebé</h3>
      <p>Si bosteza o se irrita, pausamos y salimos. Mejor sesiones breves y positivas que largas.</p>
    </article>
    <article class="tip">
      <h3>Rutina post-baño</h3>
      <p>Ducha tibia, secado rápido y agua para evitar deshidratación. 5 minutos de calma.</p>
    </article>
  </div>

  <div class="btn-container" style="margin-top:1rem;">
    <a class="btn-whatsapp" href="https://wa.me/34694260633" target="_blank" rel="noopener">💬 Preguntar disponibilidad en mi zona</a>
  </div>
</section>

<!-- Qué se trabaja por etapas de edad (SEO + claridad) -->
<section aria-labelledby="edades" class="duo-columns">
  <h2 id="edades">Qué trabajamos por edades (6–36 meses)</h2>
  <div class="ages">
    <div class="age-card">
      <h4>6–12 meses</h4>
      <ul>
        <li>Familiarización sensorial con el agua.</li>
        <li>Flotación dorsal en brazos.</li>
        <li>Contacto piel con piel y canciones.</li>
      </ul>
    </div>
    <div class="age-card">
      <h4>12–24 meses</h4>
      <ul>
        <li>Soplo y burbujas con juego.</li>
        <li>Desplazamientos cortos con apoyo.</li>
        <li>Entrada y salida por bordillo con ayuda.</li>
      </ul>
    </div>
    <div class="age-card">
      <h4>24–36 meses</h4>
      <ul>
        <li>Autonomía controlada con material.</li>
        <li>Control postural y equilibrio.</li>
        <li>Normas básicas de seguridad.</li>
      </ul>
    </div>
  </div>
</section>

<!-- CTA de conversión centrado -->
<section class="pricing-section" style="background:#fff;">
  <div class="pricing-grid">
    <div class="price-card special"
         style="grid-column:1 / -1; justify-self:center; max-width:560px; width:100%;">
      <h3>🎉 Clase de prueba (matronatación a domicilio)</h3>
      <p>Madrid · Solo temporada de verano</p>
      <p class="highlight">20 €</p>
      <p>Con madre o padre dentro del agua</p>

      <div class="btn-container" style="margin-top:1rem;">
        <a href="https://wa.me/34694260633"
           class="btn-whatsapp"
           target="_blank"
           rel="noopener">
           💬 Reservar por WhatsApp
        </a>
        <a class="btn-call" href="tel:+34694260633">📞 Llamar ahora</a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ con intención de compra -->
<section id="faq" aria-labelledby="faq-title">
  <h2 id="faq-title">Preguntas frecuentes sobre matronatación</h2>
  <div class="faq-container">
    <div class="faq-item">
      <h3>¿Cuánto dura una sesión?</h3>
      <p>Entre <strong>25 y 40 minutos efectivos</strong> según la edad y el estado del bebé. La duración la marca su bienestar.</p>
    </div>
    <div class="faq-item">
      <h3>¿Qué necesito preparar?</h3>
      <p>Toalla, crema, gorro si procede y <strong>adulto acompañante</strong> con bañador. Nosotros llevamos el material de apoyo.</p>
    </div>
    <div class="faq-item">
      <h3>¿Podemos invitar a otra familia?</h3>
      <p>Sí, podemos organizar <strong>mini-grupos</strong> en la misma piscina por turnos. Consúltanos precios y horarios.</p>
    </div>
    <div class="faq-item">
      <h3>¿En qué zonas trabajáis?</h3>
      <p>En <strong>Madrid capital y zonas cercanas</strong>. Escríbenos por WhatsApp con tu dirección y te confirmamos disponibilidad.</p>
    </div>
  </div>

  <div class="btn-container" style="margin-top:1rem;">
    <a class="btn-whatsapp" href="https://wa.me/34694260633" target="_blank" rel="noopener">💬 Pedir hueco para este verano</a>
  </div>
</section>

<?php include '../footer.php'; ?>

</body>
</html>

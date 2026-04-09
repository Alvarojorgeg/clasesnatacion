<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="es-ES">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Natación para niños en Madrid — A domicilio, segura y divertida</title>
  <meta name="description" content="Clases de natación para niños en Madrid, 100% a domicilio. Método lúdico, seguridad acuática y progreso por hitos. Material incluido. Verano 2026." />
  <link rel="canonical" href="<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php" />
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
    /* ===== Duo columnas (texto + imagen) — 100% responsive ===== */
    .duo-row{display:flex;flex-wrap:wrap;align-items:center;gap:clamp(16px,3vw,32px)}
    .duo-text{flex:1 1 420px;max-width:640px}
    .duo-media{flex:1 1 320px;max-width:520px}
    .duo-media .media-frame{width:100%}
    .duo-media img{width:100%;height:auto;display:block}

    /* Botones de la caja de método: centrados y fluidos */
    .duo-text .btn{display:inline-flex;align-items:center;justify-content:center;min-width:auto;padding:.72rem 1.2rem;white-space:nowrap}
    @media (max-width:900px){ .duo-text,.duo-media{flex:1 1 100%;max-width:100%} }
    @media (max-width:560px){ .duo-text .btn{display:flex;width:100%;margin:0 0 .6rem 0} }

    /* Bloque Consejos (tarjetas) */
    .tips-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:clamp(12px,2.2vw,18px);margin-top:1rem}
    .tip{background:var(--light-bg);border-radius:12px;padding:1rem 1.1rem;box-shadow:var(--soft);text-align:left}
    .tip h3{font-size:1.05rem;margin-bottom:.35rem;color:var(--accent)}
    .tip p{font-size:.98rem;margin:0}
    .tip small{color:#506070}

    /* Por edades */
    .ages{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:clamp(12px,2.2vw,18px);text-align:left}
    .age-card{background:#fff;border:1px solid #e8eef4;border-radius:12px;padding:1rem;box-shadow:var(--soft)}
    .age-card h4{margin:0 0 .35rem;color:var(--accent-dark)}
    .age-card ul{margin:.35rem 0 0 1rem}
    .age-card li{margin:.25rem 0}

    /* Micro-ajustes de lectura en móvil */
    .bullets li{line-height:1.5}
  </style>

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="article" />
  <meta property="og:locale" content="es_ES" />
  <meta property="og:title" content="Natación para niños en Madrid — A domicilio, segura y divertida" />
  <meta property="og:description" content="Clases de natación infantil en Madrid con profesor titulado. A domicilio en tu piscina." />
  <meta property="og:url" content="<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php" />
  <meta property="og:image" content="<?php echo $base_url; ?>/img/foto20.webp" />
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Natación para niños en Madrid — A domicilio, segura y divertida">
  <meta name="twitter:description" content="Método lúdico y progreso por hitos. Profesor titulado.">
  <meta name="twitter:image" content="<?php echo $base_url; ?>/img/foto20.webp">

  <!-- JSON-LD -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@graph":[
      {
        "@type":"Article",
        "@id":"<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php#art",
        "headline":"Natación para niños en Madrid — A domicilio, segura y divertida",
        "mainEntityOfPage":"<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php",
        "image":["<?php echo $base_url; ?>/img/foto11.webp"],
        "author":{"@type":"Person","name":"Álvaro"},
        "datePublished":"2026-05-01",
        "dateModified":"2026-05-01"
      },
      {
        "@type":"Service",
        "@id":"<?php echo $base_url; ?>/#servicio-ninos",
        "name":"Natación para niños a domicilio en Madrid",
        "serviceType":"Clases de natación infantil a domicilio",
        "url":"<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php",
        "provider":{"@type":"LocalBusiness","@id":"<?php echo $base_url; ?>/#negocio","name":"Clases de Natación Infantil Madrid"},
        "areaServed":"Madrid, España",
        "audience":{"@type":"PeopleAudience","audienceType":"Children"},
        "offers":{"@type":"Offer","price":"30","priceCurrency":"EUR","description":"Sesión particular de 1h (hasta 3 niños)","availabilityStarts":"2026-05-01","availabilityEnds":"2026-08-31"}
      },
      {
        "@type":"FAQPage",
        "@id":"<?php echo $base_url; ?>/blog/natacion-para-ninos-en-madrid.php#faq",
        "mainEntity":[
          {"@type":"Question","name":"¿Hace falta saber nadar?","acceptedAnswer":{"@type":"Answer","text":"No. Adaptamos el contenido al nivel: familiarización, flotación, desplazamientos y técnica básica."}},
          {"@type":"Question","name":"¿Dónde se realiza?","acceptedAnswer":{"@type":"Answer","text":"En tu piscina privada o comunitaria. Llevamos el material y nos adaptamos al espacio."}},
          {"@type":"Question","name":"¿Cuántos niños por clase?","acceptedAnswer":{"@type":"Answer","text":"Hasta 3 por sesión compartida, alternando tiempos individuales y parte grupal."}},
          {"@type":"Question","name":"¿Cómo reservo?","acceptedAnswer":{"@type":"Answer","text":"Escríbenos por WhatsApp y te proponemos día y hora."}}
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
    <h1>Natación para niños en Madrid</h1>
    <p>Clases a domicilio en tu piscina. Método lúdico y seguro, con objetivos semanales y material incluido.</p>
    <div class="btn-container" style="margin-top:.75rem">
      <a class="btn-whatsapp" href="https://wa.me/34694260633" target="_blank" rel="noopener">💬 Reservar por WhatsApp</a>
      <a class="btn-call" href="tel:+34694260633">📞 Llamar ahora</a>
    </div>
  </div>
</header>

<section aria-labelledby="beneficios">
  <h2 id="beneficios">¿Por qué elegir nuestras clases?</h2>
  <div class="features">
    <div class="feature"><h3>👶 Enfoque infantil</h3><p>Metodología adaptada por edades y niveles, desde familiarización a primeros largos.</p></div>
    <div class="feature"><h3>🛟 Seguridad primero</h3><p>Entradas/salidas, pedir ayuda, flotación y control postural desde el primer día.</p></div>
    <div class="feature"><h3>🎯 Progreso por hitos</h3><p>Objetivos semanales: flotar, soplar, deslizar, desplazarse y coordinar respiración.</p></div>
    <div class="feature"><h3>🎒 Material incluido</h3><p>Churros, aros, tablitas y juegos acuáticos para aprender jugando.</p></div>
  </div>
</section>

<section aria-labelledby="metodo" class="duo-columns">
  <h2 id="metodo">Método lúdico con resultados</h2>

  <!-- Fila responsive SIN estilos inline -->
  <div class="duo-row">
    <div class="duo-text">
      <ul class="bullets">
        <li>Evaluación inicial: miedo, soplo, flotación y autonomía.</li>
        <li>Plan por hitos semanal (burbuja, flotación dorsal/ventral, desplazamientos).</li>
        <li>Juego guiado con material para interiorizar técnica sin presiones.</li>
        <li>Informe a familias tras la sesión + pequeñas tareas para reforzar.</li>
      </ul>

      <div style="margin-top:1rem">
        <a class="btn btn-primary" href="<?php echo $base_url; ?>/#precios">Ver precios</a>
        &nbsp;
        <a class="btn btn-outline" href="<?php echo $base_url; ?>/blog.php">Consejos para familias</a>
      </div>
    </div>

    <div class="duo-media">
      <figure class="media-frame ratio-4x3">
        <img src="<?php echo $base_url; ?>/img/foto11.webp"
             alt="Clases de natación para niños en piscina privada"
             loading="lazy" decoding="async" width="1200" height="900">
      </figure>
    </div>
  </div>
</section>

<!-- NUEVA SECCIÓN: Consejos rápidos para familias -->
<section aria-labelledby="tips">
  <h2 id="tips">Consejos rápidos para familias</h2>
  <p>Ideas sencillas para reforzar el aprendizaje y disfrutar del agua con seguridad, dentro y fuera de la piscina.</p>
  <div class="tips-grid">
    <article class="tip">
      <h3>Rutina de 5 minutos</h3>
      <p>Antes de la clase, 3 respiraciones profundas + 2 deslizamientos con soplo. Activa el cuerpo y baja nervios.</p>
      <small>Ideal para peques con algo de respeto al agua.</small>
    </article>
    <article class="tip">
      <h3>Juego del tesoro</h3>
      <p>Tira 3 aros a poca profundidad; que los recoja soplando burbujas. Trabaja apnea corta y orientación.</p>
      <small>Siempre con adulto dentro del agua.</small>
    </article>
    <article class="tip">
      <h3>Salida segura</h3>
      <p>Practica “mano-codo-rodilla-fuera” en el bordillo. Es la habilidad de seguridad nº1 para los primeros días.</p>
    </article>
    <article class="tip">
      <h3>Chequeo solar</h3>
      <p>Crema 30 min antes, reaplicar cada 2 h, gorra entre sesiones y agua a mano. La hidratación mejora el rendimiento.</p>
    </article>
  </div>
</section>

<!-- NUEVA SECCIÓN: Qué aprenderán por edades -->
<section aria-labelledby="edades" class="duo-columns">
  <h2 id="edades">Qué aprenderán por edades</h2>
  <div class="ages">
    <div class="age-card">
      <h4>0-3 años</h4>
      <ul>
        <li>Familiarización y juego simbólico.</li>
        <li>Flotación dorsal con apoyo.</li>
        <li>Entrada/salida con ayuda.</li>
      </ul>
    </div>
    <div class="age-card">
      <h4>4–5 años</h4>
      <ul>
        <li>Deslizamiento y propulsión básica.</li>
        <li>Autonomía 5–8 m con tabla.</li>
        <li>Reglas de seguridad y pedir ayuda.</li>
      </ul>
    </div>
    <div class="age-card">
      <h4>6–8 años</h4>
      <ul>
        <li>Secuencia crol + espalda inicial.</li>
        <li>Respiración lateral adaptada.</li>
        <li>Primeros 10–15 m continuos.</li>
      </ul>
    </div>
    <div class="age-card">
      <h4>9+ años</h4>
      <ul>
        <li>Mejora técnica y resistencia.</li>
        <li>Virajes sencillos y control postural.</li>
        <li>Objetivos personales (25 m, tiempos, etc.).</li>
      </ul>
    </div>
  </div>
</section>

<section class="pricing-section" style="background:#fff;">
  <div class="pricing-grid">
    <div class="price-card special"
         style="grid-column:1 / -1; justify-self:center; max-width:560px; width:100%;">
      <h3>🎉 Clase Inicial con Descuento</h3>
      <p>Natación infantil a domicilio · Madrid · Verano 2026</p>
      <p class="highlight">20 €</p>
      <p>Exclusiva para nuevos clientes</p>

      <div class="btn-container" style="margin-top:1rem;">
        <a href="https://wa.me/34694260633" 
           class="btn-whatsapp" 
           target="_blank" 
           rel="noopener">
           💬 Reservar por WhatsApp
        </a>
      </div>
    </div>
  </div>

</section>

<?php include '../footer.php'; ?>

</body>
</html>

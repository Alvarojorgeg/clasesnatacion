<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es-ES">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Cache-Control" content="public, max-age=31536000">

  <link rel="icon" href="<?php echo $base_url; ?>/favicon.ico">
  <title>Clases de Natación Infantil a Domicilio en Madrid | Verano 2026</title>
  <meta name="description" content="Clases de natación infantil a domicilio en Madrid para niños. Verano 2026. Profesor titulado, aprendizaje con juegos y seguridad en tu piscina privada o de urbanización. Reserva ya tu plaza.">

  <!-- Canonical + (opcional) hreflang si solo tienes es-ES -->
  <link rel="canonical" href="<?php echo $base_url; ?>/">
  <!-- <link rel="alternate" href="<?php echo $base_url; ?>/" hreflang="es-ES"> -->

  <!-- Rendimiento -->
  <link rel="preload" as="image" href="<?php echo $base_url; ?>/img/fondo.webp" fetchpriority="high">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <!-- Si necesitas Font Awesome, mejor defer en el body; si no, quítalo para aligerar -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_ES">
  <meta property="og:url" content="<?php echo $base_url; ?>/">
  <meta property="og:title" content="Clases de Natación Infantil a Domicilio en Madrid | Verano 2026">
  <meta property="og:description" content="Clases para niños en tu piscina privada o urbanización. Profesor titulado, método único y seguro. Reserva por WhatsApp.">
  <meta property="og:image" content="<?php echo $base_url; ?>/img/profesor-alvaro.webp">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Clases de Natación Infantil a Domicilio en Madrid | Verano 2026">
  <meta name="twitter:description" content="Clases para niños en tu piscina. Profesor titulado y método seguro. Reserva tu plaza.">
  <meta name="twitter:image" content="<?php echo $base_url; ?>/img/profesor-alvaro.webp">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "WebSite",
        "@id": "<?php echo $base_url; ?>/#website",
        "url": "<?php echo $base_url; ?>/",
        "name": "Clases de Natación Infantil a Domicilio (Madrid)",
        "inLanguage": "es-ES",
        "potentialAction": {
          "@type": "SearchAction",
          "target": "<?php echo $base_url; ?>/?s={search_term_string}",
          "query-input": "required name=search_term_string"
        }
      },
      {
        "@type": "LocalBusiness",
        "@id": "<?php echo $base_url; ?>/#negocio",
        "name": "Clases de Natación Infantil a Domicilio (Madrid)",
        "url": "<?php echo $base_url; ?>/",
        "image": "<?php echo $base_url; ?>/img/profesor-alvaro.webp",
        "telephone": "+34694260633",
        "priceRange": "15-30€",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "C. de Juan Martín El Empecinado, 6-8",
          "addressLocality": "Madrid",
          "postalCode": "28045",
          "addressRegion": "Comunidad de Madrid",
          "addressCountry": "ES"
        },
        "geo": {
          "@type": "GeoCoordinates",
          "latitude": 40.398,
          "longitude": -3.686
        },
        "areaServed": [
          { "@type": "Place", "name": "Madrid" },
          { "@type": "Place", "name": "Arganzuela" },
          { "@type": "Place", "name": "Retiro" },
          { "@type": "Place", "name": "Hortaleza" },
          { "@type": "Place", "name": "Fuencarral-El Pardo" },
          { "@type": "Place", "name": "Pozuelo de Alarcón" },
          { "@type": "Place", "name": "Boadilla del Monte" },
          { "@type": "Place", "name": "Alcobendas" },
          { "@type": "Place", "name": "La Moraleja" },
          { "@type": "Place", "name": "Majadahonda" }
        ],
        "openingHoursSpecification": [{
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
          "opens": "09:00",
          "closes": "21:00"
        }],
        "sameAs": [
          "https://www.instagram.com/clasesnatacion.es",
          "https://www.facebook.com/clasesnatacion.es",
          "https://g.page/r/clasesnatacion.es"
        ]
      },
      {
        "@type": "Service",
        "@id": "<?php echo $base_url; ?>/#servicio-ninos-domicilio",
        "serviceType": "Clases de natación a domicilio para niños en Madrid",
        "provider": { "@id": "<?php echo $base_url; ?>/#negocio" },
        "areaServed": [
          { "@type": "Place", "name": "Madrid" },
          { "@type": "Place", "name": "Arganzuela" },
          { "@type": "Place", "name": "Retiro" },
          { "@type": "Place", "name": "Hortaleza" },
          { "@type": "Place", "name": "Fuencarral-El Pardo" },
          { "@type": "Place", "name": "Pozuelo de Alarcón" },
          { "@type": "Place", "name": "Boadilla del Monte" },
          { "@type": "Place", "name": "Alcobendas" },
          { "@type": "Place", "name": "La Moraleja" },
          { "@type": "Place", "name": "Majadahonda" }
        ],
        "audience": { "@type": "PeopleAudience", "audienceType": "Children" },
        "offers": [
          {
            "@type": "Offer",
            "name": "Clase inicial",
            "price": "20",
            "priceCurrency": "EUR",
            "description": "Evaluación y adaptación al agua para niños.",
            "availabilityStarts": "2026-05-01",
            "availabilityEnds": "2026-08-31"
          },
          {
            "@type": "Offer",
            "name": "Sesión particular 1h (hasta 3 menores)",
            "price": "30",
            "priceCurrency": "EUR",
            "description": "Clase de 60 minutos en piscina privada o comunitaria.",
            "availabilityStarts": "2026-05-01",
            "availabilityEnds": "2026-08-31"
          },
          {
            "@type": "Offer",
            "name": "Bono 4 sesiones",
            "price": "100",
            "priceCurrency": "EUR",
            "description": "Pack de 4 sesiones con objetivos por nivel.",
            "availabilityStarts": "2026-05-01",
            "availabilityEnds": "2026-08-31"
          }
        ]
      },
      {
        "@type": "FAQPage",
        "@id": "<?php echo $base_url; ?>/#faq",
        "mainEntity": [
          {"@type":"Question","name":"¿Desde qué edad pueden empezar?","acceptedAnswer":{"@type":"Answer","text":"Desde los 3 años. A esa edad ya pueden flotar, soplar y jugar en el agua con seguridad."}},
          {"@type":"Question","name":"¿Dónde se imparten las clases?","acceptedAnswer":{"@type":"Answer","text":"En tu piscina privada o comunitaria en Madrid y alrededores. El profesor lleva el material."}},
          {"@type":"Question","name":"¿Cuántas clases hacen falta?","acceptedAnswer":{"@type":"Answer","text":"En 4–6 sesiones suelen perder el miedo y flotar; con 8–10 logran autonomía básica."}},
          {"@type":"Question","name":"¿Son seguras las clases?","acceptedAnswer":{"@type":"Answer","text":"Sí. Son impartidas por instructor titulado en natación y socorrismo, especializado en niños."}}
        ]
      },
      {
        "@type": "BreadcrumbList",
        "@id": "<?php echo $base_url; ?>/#migas",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Inicio", "item": "<?php echo $base_url; ?>/" }
        ]
      }
    ]
  }
  </script>

  <!-- Carga diferida de Google Maps cuando el usuario llega a #mapa -->
  <script>
    function loadMapSDK(){
      if(window._gmapsLoaded) return;
      window._gmapsLoaded = true;
      var s=document.createElement('script');
      s.src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAxxtlHD41PjtgL_qBr2tbhZGi8cwNZi8E&libraries=places&language=es&region=ES";
      s.async = true; s.defer = true;
      document.head.appendChild(s);
    }
    document.addEventListener('DOMContentLoaded',()=>{
      const trigger = document.querySelector('#mapa');
      if(!trigger) return;
      const io = new IntersectionObserver(e=>{
        if(e[0].isIntersecting){ loadMapSDK(); io.disconnect(); }
      },{rootMargin:"300px"});
      io.observe(trigger);
    });
  </script>

  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css?v=1">
</head>

<body>

<?php include 'header.php'; ?>

<header class="hero-header">
  <div class="content">
    <h1>Clases de Natación Infantil a Domicilio en Madrid <br> Verano 2026</h1>
    <p><strong>Profesor titulado</strong> en tu piscina (Madrid). <strong>Aprende con juegos y seguridad</strong> con planes por nivel: perder el miedo, flotar, desplazarse y dominar estilos. <strong>Verano 2026</strong>.</p>
    <div class="btn-container">
      <a href="https://wa.me/34694260633" class="btn-whatsapp" target="_blank" rel="noopener">💬 Reserva por WhatsApp</a>
      <a href="tel:+34694260633" class="btn-call">📞 Llamar ahora</a>
    </div>
  </div>
</header>


<section class="why-us" id="por-que-elegirnos">
  <h2>¿Por qué elegirnos?</h2>
  <p class="lead">Más de <strong>50 familias</strong> confían cada <strong>verano</strong> en nuestras clases de natación infantil 🏊‍♂️</p>

<div class="why-grid">
  <div class="why-item">💸 Precios más bajos<div class="why-text">Ofrecemos los precios más competitivos de todo Madrid. Además, la primera clase tiene descuento, al igual que si invitas a un amigo.</div></div>
  <div class="why-item">🏊‍♂️ Incluye material<div class="why-text">Disponemos de tablitas, churros, juguetes, pelotas, aros… todo lo necesario para ayudar al alumno a conseguir un progreso excelente.</div></div>
  <div class="why-item">🚗 Desplazamiento incluido<div class="why-text">Nos desplazamos hasta ti totalmente gratis. Son clases a domicilio, ¡lo más cómodo para ti!</div></div>
  <div class="why-item">👨‍🏫 Profesor con experiencia<div class="why-text">Más de 5 años de experiencia en la enseñanza a niños y bebés. Profesor con un trato cercano, cariñoso y muy divertido.</div></div>
  <div class="why-item">🏠 Servicio a domicilio<div class="why-text">No necesitas moverte de casa, nosotros vamos hacia ti.</div></div>
  <div class="why-item">📞 Contacto 24/7 con el profesor<div class="why-text">Podrás hablar con el profesor en cualquier momento para resolver dudas, además de reservar o cancelar tus clases fácilmente.</div></div>
  <div class="why-item">⏰ Horario flexible<div class="why-text">Nos adaptamos a ti. Reserva la hora y el día que mejor te venga.</div></div>
  <div class="why-item">💳 Paga al finalizar<div class="why-text">Puedes pagar al finalizar la clase en efectivo o por Bizum, lo que te sea más cómodo.</div></div>
</div>

</section>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const items=document.querySelectorAll('.why-item');
  items.forEach(item=>{
    item.addEventListener('click',e=>{
      e.stopPropagation();
      const open=item.classList.contains('active');
      items.forEach(i=>i.classList.remove('active'));
      if(!open)item.classList.add('active');
    });
  });
});
</script>






<!--
<section class="pricing-section" style="margin-bottom:2rem;">
  <div class="content">
    <h2>Clases personalizadas para niños en tu piscina este verano</h2>
    <p>Servicio a domicilio en Madrid con <strong>profesor titulado</strong> y <strong>método único y efectivo</strong>. Plazas limitadas para <strong>verano 2026</strong>.</p>
  </div>
</section>
-->
<section class="reviews-carousel" aria-label="Opiniones de padres">
  <h2>Opiniones de padres</h2>

  <div class="reviews" data-speed="0.35" role="region" aria-roledescription="carrusel" aria-live="polite" tabindex="0" aria-label="Carrusel de reseñas, arrastra o usa las flechas del teclado">
    <div class="reviews-track" id="reviewsTrack">
      <!-- 1 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Profesor con ganas de enseñar, mi hijo aprendió mucho con él en la piscina de mi urbanización."</p>
        <span>- Kyoku</span>
      </div>
      <!-- 2 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Álvaro vino a mi urbanización a dar clases a mi hija el verano pasado; con 6 clases ya estaba sin miedo al agua. Lo recomiendo."</p>
        <span>- Álvaro C.</span>
      </div>
      <!-- 3 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Álvaro dio clases a mi hija el año pasado y le quitó el miedo al agua. Por fin nada sola. Buen profesor."</p>
        <span>- Miguel Ángel J.</span>
      </div>
      <!-- 4 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Muy contenta. En 2024 dio clase a mi hijo y salió encantado. Buen profesional y buen ambiente."</p>
        <span>- Paloma J.</span>
      </div>
      <!-- 5 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Excelente profesor, puntual y educado. Todo perfecto."</p>
        <span>- Nadia N.</span>
      </div>
      <!-- 6 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"La clase fue espectacular; dinámica y muy divertida. ¡Repetiremos!"</p>
        <span>- Roberto J.</span>
      </div>
      <!-- 7 -->
      <div class="review-card">
        <div class="stars">⭐️⭐️⭐️⭐️⭐️</div>
        <p>"Encantado. Las clases de mis peques han tenido resultado. Muy profesionales."</p>
        <span>- Charlie H.</span>
      </div>
    </div>
  </div>

  <div class="reviews-actions">
    <a
      class="btn-google"
      href="<?php echo isset($google_reviews_url) ? $google_reviews_url : 'https://search.google.com/local/reviews?placeid=ChIJ3VdeT1CjniMR6XS8LatBzws'; ?>"
      target="_blank" rel="noopener"
      aria-label="Abrir reseñas en Google en una nueva pestaña"
    >⭐ Ver reseñas en Google</a>
  </div>
</section>

<script>
  // Carrusel: auto-scroll + arrastre + teclado (7 reseñas, loop suave)
  (function() {
    const container = document.querySelector('.reviews-carousel .reviews');
    const track = document.getElementById('reviewsTrack');
    const rootCarousel = document.querySelector('.reviews-carousel');
    if (!container || !track) return;

    let speed = parseFloat(container.getAttribute('data-speed')) || 0.35; // px/frame
    let paused = false;
    let x = 0;

    function fillTrackForLoop() {
      const containerWidth = container.clientWidth;
      let trackWidth = track.scrollWidth;
      const original = Array.from(track.children);
      while (trackWidth < containerWidth * 2.2) {
        original.forEach(card => track.appendChild(card.cloneNode(true)));
        trackWidth = track.scrollWidth;
      }
    }
    fillTrackForLoop();

    function step() {
      if (!paused) {
        x -= speed;
        const firstHalfWidth = track.scrollWidth / 2;
        if (-x >= firstHalfWidth) x += firstHalfWidth; // reset suave
        track.style.transform = `translateX(${x}px)`;
      }
      requestAnimationFrame(step);
    }
    requestAnimationFrame(step);

    container.addEventListener('mouseenter', () => paused = true, {passive:true});
    container.addEventListener('mouseleave', () => paused = false, {passive:true});

    let isDown = false;
    let startClientX = 0;
    let startX = 0;

    function onDown(clientX) {
      isDown = true;
      paused = true;
      rootCarousel.classList.add('grabbing');
      startClientX = clientX;
      startX = x;
    }
    function onMove(clientX) {
      if (!isDown) return;
      const dx = clientX - startClientX;
      x = startX + dx;
      track.style.transform = `translateX(${x}px)`;
    }
    function onUp() {
      if (!isDown) return;
      isDown = false;
      rootCarousel.classList.remove('grabbing');
      paused = false;
    }

    container.addEventListener('mousedown', e => onDown(e.clientX));
    window.addEventListener('mousemove', e => onMove(e.clientX));
    window.addEventListener('mouseup', onUp);

    container.addEventListener('touchstart', e => onDown(e.touches[0].clientX), {passive: true});
    window.addEventListener('touchmove', e => onMove(e.touches[0].clientX), {passive: true});
    window.addEventListener('touchend', onUp);

    container.addEventListener('dragstart', e => e.preventDefault());

    let resizeTO;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTO);
      resizeTO = setTimeout(() => {
        x = 0;
        track.style.transform = 'translateX(0)';
        const cards = Array.from(track.children);
        const half = Math.ceil(cards.length / 2);
        while (track.children.length > half) track.removeChild(track.lastElementChild);
        fillTrackForLoop();
      }, 200);
    });

    container.addEventListener('keydown', (e) => {
      const STEP = 120;
      if (e.key === 'ArrowLeft') { e.preventDefault(); paused = true; x += STEP; track.style.transform = `translateX(${x}px)`; }
      if (e.key === 'ArrowRight') { e.preventDefault(); paused = true; x -= STEP; track.style.transform = `translateX(${x}px)`; }
      if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
        clearTimeout(container._resumeTO);
        container._resumeTO = setTimeout(() => paused = false, 1500);
      }
    });

    window.setReviewsSpeed = function(v) { speed = Math.max(0.05, Number(v) || speed); };
  })();
</script>

<section id="modalidades">
  <h2>Modalidades de clases</h2>

    <p>En nuestras <strong>sesiones a domicilio</strong> podrán apuntar hasta <strong>tres alumnos</strong> en la misma hora (hermanos, amigos de la urbanización). De esta forma <strong>aprovecharemos el tiempo completo</strong> y los peques <strong>se divertirán mucho más</strong> al motivarse viendo a sus amigos.</p>

  <div class="duo-columns" style="margin-top:1.25rem;">
    <ul>
      <li><strong>1 niño (sesión individual):</strong> Atención 100% personalizada y aprendizaje rápido adaptado a su nivel.</li>
      <li><strong>2 niños (misma hora):</strong> Más motivación y juegos, aprovechando al máximo el tiempo juntos o por turnos.</li>
      <li><strong>3 niños (misma hora):</strong> Opción más económica para aprender jugando con amigos.</li>
      <li><strong>Duración:</strong> Clases de 60 minutos en tu piscina privada o comunitaria.</li>
    </ul>
  </div>

</section>

<section class="pricing-section">
  <h2 id="precios">Precios y packs de verano</h2>
  <div class="pricing-grid">
    <div class="price-card special">
      <h3>Clase Inicial con Descuento</h3>
      <p>Perfecta para probar sin compromiso</p>
      <p class="highlight">20 €</p>
      <p>Exclusiva para nuevos clientes</p>
    </div>
    <div class="price-card">
      <h3>Sesión Particular</h3>
      <p>1 hora de clase para hasta 3 menores</p>
      <p class="highlight">30 €</p>
      <p>Con materiales y desplazamiento incluidos</p>
    </div>
    <div class="price-card">
      <h3>Bono de 4 Sesiones</h3>
      <p>Reserva anticipada con ahorro</p>
      <p class="highlight">100 €</p>
      <p>Equivale a 25 € por clase</p>
    </div>
    <div class="price-card">
      <h3>TODO INCLUIDO</h3>
      <p>Material y desplazamiento</p>
      <p class="highlight">¡GRATIS!</p>
      <p>Pregunta condiciones</p>
    </div>
  </div>

  <p style="margin-top: 2rem; font-size: 0.95rem; color: #666;">
    El traslado está cubierto hasta <strong>2 km</strong> desde Atocha. A partir de esa distancia, se aplicará un suplemento de <strong>1 € por km</strong>.
  </p>
  <div class="btn-container" style="margin-top:1.5rem;">
    <a href="https://wa.me/34694260633" class="btn-whatsapp" target="_blank" rel="noopener">
      💬 Reservar clase por WhatsApp
    </a>
  </div>
</section>

<section class="about-profesor" id="profesor-alvaro">
  <h2>Conoce al Profesor Álvaro</h2>

  <div class="profesor-wrapper">
    <figure class="profesor-foto">
      <img src="<?php echo $base_url; ?>/img/profesor-alvaro.webp"
           alt="Álvaro González, profesor de natación a domicilio en Madrid"
           loading="lazy" decoding="async" width="900" height="1200">
    </figure>

    <div class="profesor-texto">
      <p><strong>Álvaro</strong> es profesor titulado en natación y socorrismo, con más de <strong>5 años de experiencia</strong> enseñando a niños. Se especializa en ayudar a los peques a perder el miedo al agua con juegos y una actitud siempre positiva.</p>
      <div class="profesor-cards">
        <div class="prof-card">🏊‍♂️ Instructor certificado</div>
        <div class="prof-card">🧒 Experto en natación infantil y bebés</div>
        <div class="prof-card">📍 Experiencia en escuelas de natación</div>
        <div class="prof-card">🤝 Amable y paciente con los niños</div>
      </div>

      <blockquote class="prof-quote">
        “Cuando el niño sonríe y pide volver a la piscina, sabemos que vamos por buen camino.”
      </blockquote>
    </div>
  </div>
</section>


<section class="curriculum-box" id="metodologia">
  <h2>Nuestra Metodología</h2>

  <p>Nuestra forma de enseñar es <strong>única</strong> y permite <strong>avances muy rápidos</strong>. Trabajamos con <strong>ejercicios sencillos</strong> al principio para ir progresando poco a poco, aumentando su dificultad. Además, realizamos <strong>juegos súper divertidos</strong>, ya que lo mejor para los niños es que se lo pasen bien. La idea es que las clases no les aburran, sino que <strong>tengan ganas de venir</strong>.</p>

  <h2 style="margin-top:1.8rem;">¿Cómo son las clases?</h2>

  <div class="duo-columns" style="margin-top:1rem;">
    <ul>
      <li><strong>Calentamiento:</strong> Se comienza con un nado suave, con la ayuda del profesor, para familiarizarse con el agua y calentar el cuerpo antes del esfuerzo.</li>
      <li><strong>Parte principal:</strong> En esta parte se practican, con ayuda del material, diferentes posiciones y métodos para aprender la lección correspondiente a la clase.</li>
      <li><strong>Vuelta a la calma:</strong> Se finaliza con un juego divertido (con juguetes, aros, pelotas…) para terminar la sesión con diversión y relajación.</li>
    </ul>
    <div class="btn-container" style="margin-top:1.5rem;">
    <a href="https://wa.me/34694260633" class="btn-whatsapp" target="_blank" rel="noopener">
      💬 Reservar clase por WhatsApp
    </a>
  </div>
  </div>
</section>


<section>
  <h2>Beneficios de las clases de natación a domicilio</h2>
  <div class="duo-columns">
    <ul>
      <li>Tu hijo aprenderá a nadar en pocas clases y ganará seguridad en el agua.</li>
      <li>Podrás disfrutar del verano tranquilo, sin preocuparte por su seguridad.</li>
      <li>Evita accidentes: sabrá reaccionar y mantenerse a flote con confianza.</li>
    </ul>
    <ul>
      <li>Mejorará su coordinación, fuerza y autoestima mientras se divierte.</li>
      <li>Aprenderá jugando, sin miedo ni presión.</li>
      <li>Una habilidad para toda la vida, que le dará libertad y autonomía.</li>
    </ul>
  </div>
</section>

<section class="bloques-natacion" id="clases-verano">
  <!-- BLOQUE 1 -->
  <div class="bloque">
    <figure>
      <img src="<?php echo $base_url; ?>/img/foto1.webp" 
           alt="Clases de natación infantil a domicilio en Madrid con profesor titulado">
    </figure>
    <div class="texto">
      <h2>Clases de natación infantil en tu piscina este verano</h2>
      <p>Este verano, tu hijo puede <strong>aprender a nadar en casa</strong> con un <strong>profesor titulado</strong> y especializado en niños. Trabajamos <strong>flotación, respiración y confianza</strong> con juegos, para que aprenda sin miedo y se divierta. Las clases son <strong>a domicilio</strong>, cómodas, seguras y adaptadas a su nivel.</p>
    </div>
  </div>

  <!-- BLOQUE 2 -->
  <div class="bloque">
    <figure>
      <img src="<?php echo $base_url; ?>/img/foto2.webp" 
           alt="Aprender a nadar jugando con profesor particular en Madrid">
    </figure>
    <div class="texto">
      <h2>Aprender a nadar jugando: método divertido y eficaz</h2>
      <p>Los niños aprenden más rápido cuando se sienten seguros y se divierten. Nuestro método combina <strong>juegos acuáticos, técnicas básicas y refuerzo positivo</strong>. En pocas sesiones pierden el miedo, ganan autonomía y empiezan a nadar solos. Ideal para niños de <strong>3 a 10 años</strong> en <strong>piscinas privadas o comunitarias</strong>.</p>
    </div>
  </div>

  <!-- BLOQUE 3 -->
  <div class="bloque">
    <figure>
      <img src="<?php echo $base_url; ?>/img/foto3.webp" 
           alt="Monitor de natación infantil enseñando seguridad en el agua a niños">
    </figure>
    <div class="texto">
      <h2>Más que nadar: seguridad y tranquilidad para los padres</h2>
      <p>Enseñamos a los niños a <strong>reaccionar en el agua</strong>, <strong>flotar con autonomía</strong> y <strong>respetar las normas de seguridad acuática</strong>. Así disfrutan del verano con confianza y tú con tranquilidad. Incluye material, desplazamiento y seguimiento personalizado del progreso.</p>
    </div>
  </div>
</section>





<section>
  <h2>Blog y Recursos</h2>
  <div class="secondary-links">
    <div class="secondary-link">
      <a href="<?php echo $base_url; ?>/quienes-somos.php">Conoce al profesor y nuestra metodología</a>
      <p>Descubre quién imparte las clases, su experiencia y cómo trabajamos la seguridad y el aprendizaje infantil.</p>
    </div>

    <div class="secondary-link">
      <a href="<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php">Matronatación en Madrid</a>
      <p>Todo sobre la natación temprana y la adaptación de bebés al medio acuático de forma segura y divertida.</p>
    </div>

    <div class="secondary-link">
      <a href="<?php echo $base_url; ?>/blog/natacion-para-niños-en-madrid.php">Natación infantil en Madrid</a>
      <p>Consejos, niveles y beneficios de las clases de natación para niños en piscinas privadas o comunitarias.</p>
    </div>

    <div class="secondary-link">
      <a href="<?php echo $base_url; ?>/precios-clases-natacion-madrid.php">Precios y packs de verano</a>
      <p>Consulta nuestras tarifas, descuentos por grupos y bonos familiares para clases a domicilio.</p>
    </div>
  </div>
</section>

<section id="zonas">
  <h2>Zonas donde trabajamos (Madrid y alrededores)</h2>
  <p style="max-width:820px;margin:0 auto 1rem;">
    Impartimos <strong>clases de natación a domicilio para niños en Madrid</strong> en tu piscina privada o comunitaria. 
    Reservas por orden de agenda durante la <strong>temporada de verano</strong>. Si tu zona no está en la lista, 
    escríbenos por WhatsApp y te confirmamos disponibilidad.
  </p>

  <div class="secondary-links" style="margin-top:1rem;">
    <!-- 1 -->
    <div class="secondary-link">
      <strong>Arganzuela</strong>
      <p>Méndez Álvaro, Legazpi, Delicias, Chopera, Atocha–Palos, Madrid Río.</p>
    </div>

    <!-- 2 -->
    <div class="secondary-link">
      <strong>Retiro</strong>
      <p>Pacífico, Ibiza, Niño Jesús, Adelfas, Estrella.</p>
    </div>

    <!-- 3 -->
    <div class="secondary-link">
      <strong>Centro &amp; Salamanca</strong>
      <p>Embajadores/Lavapiés, Palacio, Cortes, Goya, Castellana, Lista.</p>
    </div>

    <!-- 4 -->
    <div class="secondary-link">
      <strong>Chamartín</strong>
      <p>Hispanoamérica, Nueva España, El Viso, Castilla, Prosperidad.</p>
    </div>

    <!-- 5 -->
    <div class="secondary-link">
      <strong>Tetuán &amp; Moncloa-Aravaca</strong>
      <p>Cuatro Caminos, Castillejos, Bellas Vistas, Aravaca, Valdemarín, Puerta de Hierro.</p>
    </div>

    <!-- 6 -->
    <div class="secondary-link">
      <strong>Hortaleza &amp; Barajas</strong>
      <p>Conde Orgaz, Piovera, Sanchinarro, Valdebebas, Alameda de Osuna.</p>
    </div>

    <!-- 7 -->
    <div class="secondary-link">
      <strong>Fuencarral-El Pardo &amp; Ciudad Lineal</strong>
      <p>Mirasierra, Montecarmelo, Las Tablas, Arroyo del Fresno, Arturo Soria.</p>
    </div>

    <!-- 8 -->
    <div class="secondary-link">
      <strong>Municipios cercanos</strong>
      <p>Pozuelo de Alarcón, Somosaguas, La Finca, Alcobendas, La Moraleja, El Encinar, Majadahonda, Monte del Pilar, Zona Golf, Boadilla del Monte, Sector&nbsp;B, Las Lomas.</p>
    </div>
  </div>

  <div class="btn-container" style="margin-top:1rem;">
    <a href="https://wa.me/34694260633" class="btn-whatsapp" target="_blank" rel="noopener">💬 Consultar en WhatsApp</a>
    <a href="tel:+34694260633" class="btn-call">📞 Llamar ahora</a>
  </div>
</section>

<section id="faqs">
  <h2>Preguntas frecuentes sobre natación infantil a domicilio</h2>
  <div class="faq-container">
    <div class="faq-item">
      <h3>¿Desde qué edad pueden empezar?</h3>
      <p>Desde los <strong>3 años</strong>. A esa edad ya pueden flotar, soplar y jugar en el agua de forma segura.</p>
    </div>

    <div class="faq-item">
      <h3>¿Dónde se imparten las clases?</h3>
      <p>En la <strong>piscina de tu casa o comunidad</strong> en <strong>Madrid y alrededores</strong>. El profesor se desplaza con todo el material.</p>
    </div>

    <div class="faq-item">
      <h3>¿Cuántas clases hacen falta?</h3>
      <p>En unas <strong>4 a 6 sesiones</strong> los niños suelen perder el miedo y aprender a flotar y desplazarse solos.</p>
    </div>

    <div class="faq-item">
      <h3>¿Son seguras las clases?</h3>
      <p>Sí. Están impartidas por un <strong>profesor titulado en natación y socorrismo</strong>, con experiencia infantil.</p>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>

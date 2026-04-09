<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es-ES">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?php echo $base_url; ?>/favicon.ico">
  <title>Quiénes Somos — Profesor Álvaro | Natación infantil a domicilio en Madrid</title>
  <meta name="description" content="Conoce a Álvaro, instructor de natación infantil a domicilio en Madrid. Método lúdico, seguridad acuática y progreso por hitos. Verano 2026.">
  <link rel="canonical" href="<?php echo $base_url; ?>/quienes-somos.php">
  <link rel="alternate" href="<?php echo $base_url; ?>/quienes-somos.php" hreflang="es-ES">
  <link rel="alternate" href="<?php echo $base_url; ?>/quienes-somos.php" hreflang="x-default">

  <!-- Rendimiento -->
  <link rel="preload" as="image" href="<?php echo $base_url; ?>/img/fondo.webp" imagesrcset="<?php echo $base_url; ?>/img/fondo.webp" fetchpriority="high">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_ES">
  <meta property="og:title" content="Quiénes Somos — Profesor Álvaro | Natación infantil a domicilio en Madrid">
  <meta property="og:description" content="Metodología lúdica y segura. Progreso por hitos. Clases en tu piscina o urbanización.">
  <meta property="og:url" content="<?php echo $base_url; ?>/quienes-somos.php">
  <meta property="og:image" content="<?php echo $base_url; ?>/img/profesor-alvaro.webp">
  <meta name="twitter:card" content="summary_large_image">

  

  <!-- JSON-LD -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@graph":[
      {
        "@type":"WebPage",
        "@id":"<?php echo $base_url; ?>/quienes-somos.php#webpage",
        "url":"<?php echo $base_url; ?>/quienes-somos.php",
        "name":"Quiénes Somos — Profesor Álvaro | Natación infantil a domicilio en Madrid",
        "inLanguage":"es-ES",
        "isPartOf":{"@id":"<?php echo $base_url; ?>/#website"}
      },
      {
        "@type":"Person",
        "@id":"<?php echo $base_url; ?>/quienes-somos.php#alvaro",
        "name":"Álvaro González",
        "image":"<?php echo $base_url; ?>/img/profesor-alvaro.webp",
        "jobTitle":"Instructor de natación infantil y socorrista",
        "worksFor":{"@id":"<?php echo $base_url; ?>/#negocio"},
        "knowsAbout":["natación infantil","seguridad acuática","matronatación","juegos acuáticos"],
        "sameAs":[ "https://www.instagram.com/tu_perfil","https://www.facebook.com/tu_pagina" ]
      },
      {
        "@type":"BreadcrumbList",
        "@id":"<?php echo $base_url; ?>/quienes-somos.php#migas",
        "itemListElement":[
          {"@type":"ListItem","position":1,"name":"Inicio","item":"<?php echo $base_url; ?>/"},
          {"@type":"ListItem","position":2,"name":"Quiénes somos","item":"<?php echo $base_url; ?>/quienes-somos.php"}
        ]
      }
    ]
  }
  </script>

  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css?v=1">
</head>
<body>

<?php include 'header.php'; ?>

<header class="hero-header" aria-label="Cabecera con imagen de piscina">
  <div class="content">
    <h1>Quiénes Somos</h1>
  </div>
</header>

<!-- PERFIL -->
<section aria-labelledby="perfil">
  <h2 id="perfil">Profesor Álvaro — Natación infantil a domicilio</h2>
  <div class="flex">
    <div class="media-col">
      <figure class="media-frame ratio-3x4 portrait portrait-sm" role="img" aria-label="Retrato del profesor Álvaro">
        <img src="<?php echo $base_url; ?>/img/profesor-alvaro.webp"
          alt="Álvaro, instructor de natación infantil en Madrid"
          loading="lazy" decoding="async" width="900" height="1200">
      </figure>

    </div>
    <div class="text-col">
      <div class="card">
        <p><strong>Hola, soy Álvaro</strong>. Desde hace más de <strong>5 años</strong> acompaño a peques de Madrid para que disfruten del agua con <strong>seguridad y confianza</strong>. Trabajo a domicilio en tu <strong>piscina privada o de urbanización</strong>, con una metodología lúdica que combina juego, técnica y rutinas de seguridad.</p>
        <ul class="bullets" style="margin-top:1rem">
          <li>Instructor certificado en enseñanza acuática y salvamento.</li>
          <li>Especialista en <strong>natación infantil</strong> y <strong>matronatación</strong>.</li>
          <li>Experiencia en clubes y piscinas privadas.</li>
          <li>Comunicación continua con familias: objetivos, avances y mini-tareas.</li>
        </ul>
        <p style="margin-top:.6rem">Mi meta: que cada niño <em>quiera</em> volver a la piscina y que las familias vean <strong>progresos reales</strong> semana a semana.</p><br>
        <a class="btn-call btn-wide btn-fit" href="<?php echo $base_url; ?>/#precios">Ver precios</a>
        <a class="btn-whatsapp btn-wide btn-fit" href="https://wa.me/34694260633" target="_blank" rel="noopener">💬 Reservar por WhatsApp</a>
      </div>
    </div>
  </div>
</section>
<!-- ================= TITULACIONES DEL PROFESOR ================= -->
<section class="certs" aria-labelledby="titulaciones">
  <h2 id="titulaciones">Titulaciones del profesor</h2>
  <p class="certs-lead">Entiendemos que confiar en alguien nuevo cuesta, por eso quiero que sepas que soy profesor titulado en natación infantil y matronatación, con certificación en socorrismo y muchos años de experiencia con peques.</p>

  <div class="certs-grid">
    <!-- 1. Profesor de natación -->
    <figure class="cert-item">
      <button class="cert-thumb"
              data-full="<?php echo $base_url; ?>/img/tt2.webp"
              data-caption="Profesor de Natación — Enseñanza acuática">
        <img src="<?php echo $base_url; ?>/img/tt2.webp"
             alt="Diploma de Profesor de Natación"
             loading="lazy" decoding="async">
      </button>
      <figcaption>Profesor de natación</figcaption>
    </figure>

    <!-- 2. Matronatación y niños -->
    <figure class="cert-item">
      <button class="cert-thumb"
              data-full="<?php echo $base_url; ?>/img/tt1.webp"
              data-caption="Profesor de Natación — Matronatación y niños">
        <img src="<?php echo $base_url; ?>/img/tt1.webp"
             alt="Diploma de matronatación y niños"
             loading="lazy" decoding="async">
      </button>
      <figcaption>Matronatación y niños</figcaption>
    </figure>

    <!-- 3. Instructor de socorrismo -->
    <figure class="cert-item">
      <button class="cert-thumb"
              data-full="<?php echo $base_url; ?>/img/tt3.webp"
              data-caption="Instructor de Socorrismo — Seguridad acuática">
        <img src="<?php echo $base_url; ?>/img/tt3.webp"
             alt="Diploma de instructor de socorrismo"
             loading="lazy" decoding="async">
      </button>
      <figcaption>Instructor de socorrismo</figcaption>
    </figure>
  </div>
</section>

<!-- ===== Lightbox / Modal para ver las imágenes en grande ===== -->
<div class="certs-modal" id="certsModal" aria-hidden="true" role="dialog" aria-label="Visualizador de titulaciones">
  <div class="certs-backdrop" data-close></div>
  <figure class="certs-view">
    <button class="certs-close" type="button" aria-label="Cerrar" data-close>&times;</button>
    <img id="certsImg" src="" alt="">
    <figcaption id="certsCap"></figcaption>
  </figure>
</div>



<script>
  // Lightbox simple y accesible
  (function(){
    const modal = document.getElementById('certsModal');
    const modalImg = document.getElementById('certsImg');
    const modalCap = document.getElementById('certsCap');
    let lastFocus = null;

    function open(src, cap, alt){
      lastFocus = document.activeElement;
      modalImg.src = src;
      modalImg.alt = alt || cap || 'Titulación';
      modalCap.textContent = cap || '';
      modal.classList.add('active');
      modal.setAttribute('aria-hidden','false');
      // foco en cerrar
      modal.querySelector('.certs-close').focus();
      document.body.style.overflow='hidden';
    }
    function close(){
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden','true');
      modalImg.src='';
      document.body.style.overflow='';
      if(lastFocus) lastFocus.focus();
    }

    document.addEventListener('click', (e)=>{
      const btn = e.target.closest('.cert-thumb');
      if(btn){
        const src = btn.getAttribute('data-full');
        const cap = btn.getAttribute('data-caption') || '';
        const img = btn.querySelector('img');
        open(src, cap, img ? img.alt : '');
      }
      if(e.target.matches('[data-close]')) close();
    });

    document.addEventListener('keydown', (e)=>{
      if(e.key === 'Escape' && modal.classList.contains('active')) close();
    });
  })();
</script>
<!-- =============== /TITULACIONES DEL PROFESOR =============== -->

<!-- METODOLOGÍA -->
<section aria-labelledby="metodo">
  <h2 id="metodo">Cómo trabajamos (sin prisas, con método)</h2>
  <div class="flex">
    <div class="text-col">
      <div class="card">
        <h3 style="color:var(--accent);margin-bottom:.5rem">Pasos de cada programa</h3>
        <ul class="bullets">
          <li><strong>Evaluación inicial</strong>: miedos, flotación, soplo y autonomía.</li>
          <li><strong>Plan por hitos</strong>: micro-objetivos por semana (flotar, soplar, desplazarse).</li>
          <li><strong>Juego guiado</strong>: aros, churros y circuitos para interiorizar técnica.</li>
          <li><strong>Seguridad acuática</strong>: entradas/salidas, pedir ayuda, hidratación y crema solar.</li>
          <li><strong>Informe a familias</strong> tras cada sesión + ejercicios sencillos para reforzar.</li>
        </ul>
      </div>
    </div>
    <div class="media-col">
      <figure class="media-frame ratio-4x3">
        <img src="<?php echo $base_url; ?>/img/foto11.webp" alt="Clase lúdica de natación infantil en piscina privada" loading="lazy" decoding="async" width="1200" height="900">
      </figure>
    </div>
  </div>
</section>



<!-- CTA NARANJA (única en naranja) -->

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

<!-- LÍNEA DE TIEMPO -->
<section aria-labelledby="progreso">
  <h2 id="progreso">Progreso orientativo (según nivel de partida)</h2>
  <p>Los tiempos dependen de la edad y la experiencia previa, pero esta guía ayuda a visualizar el camino. Siempre priorizamos seguridad y disfrute.</p>

  <div class="timeline">
    <div class="t-row">
      <div class="t-card"><div class="t-title">Clase 1–2 · Confianza y flotación</div><p>Familiarización, soplo, burbujas, flotación dorsal/ventral con apoyo y entradas seguras al agua.</p></div>
      <div class="t-pin" aria-hidden="true"></div>
      <div></div>
    </div>
    <div class="t-row">
      <div></div>
      <div class="t-pin" aria-hidden="true"></div>
      <div class="t-card"><div class="t-title">Clase 3–4 · Desplazamientos y coordinación</div><p>Patada con tabla, deslizamientos, giros básicos y autonomía de 5–8 m con control postural.</p></div>
    </div>
    <div class="t-row">
      <div class="t-card"><div class="t-title">Clase 5–6 · Primeros largos</div><p>Secuencia de <strong>crol básico</strong> y <strong>espalda</strong>; respiración adaptada; distancias de 10–15 m.</p></div>
      <div class="t-pin" aria-hidden="true"></div>
      <div></div>
    </div>
    <div class="t-row">
      <div></div>
      <div class="t-pin" aria-hidden="true"></div>
      <div class="t-card"><div class="t-title">Clase 7–8 · Técnica y seguridad</div><p>Perfeccionar brazada y respiración; saltos controlados; normas de seguridad y juego libre responsable.</p></div>
    </div>
  </div>

  <p style="margin-top:1rem"><em>Nota:</em> si tu hijo ya flota y se desplaza, solemos alcanzar <strong>25 m crol</strong> alrededor de la semana 3–4 (6–8 clases), afinando técnica después.</p>
</section>

<section aria-labelledby="credenciales" class="right">
  <h2 id="credenciales">Enseñanza de calidad y cercanía</h2>
  <div class="flex right">
    <!-- Imagen -->
    <div class="media-col">
      <figure class="media-frame ratio-4x3">
        <img src="<?php echo $base_url; ?>/img/foto2.webp"
             alt="Clases de natación infantil a domicilio en Madrid, profesor ayudando a niña"
             loading="lazy" decoding="async" width="1200" height="900">
      </figure>
    </div>

    <!-- Texto -->
    <div class="text-col">
      <div class="card">
        <h3 style="color:var(--accent);margin-bottom:.5rem">Formación y experiencia</h3>
        <ul class="bullets">
          <li>Instructor titulado en <strong>natación infantil</strong> y <strong>enseñanza acuática a bebés</strong>.</li>
          <li>Clases personalizadas y <strong>100% a domicilio</strong> en piscinas privadas o de urbanización.</li>
          <li>Metodología basada en <strong>confianza, juego y seguridad</strong> en el agua.</li>
        </ul>

        <h3 style="color:var(--accent);margin:.9rem 0 .4rem">Zonas donde trabajamos</h3>
        <p>
          Disponibles en <strong>Arganzuela</strong> (Legazpi, Méndez Álvaro, Delicias),
          <strong>Retiro</strong> (Atocha, Pacífico, Ibiza),
          <strong>Hortaleza</strong> (Conde Orgaz, Sanchinarro, Valdebebas),
          <strong>Fuencarral–El Pardo</strong> (Montecarmelo, Las Tablas, Mirasierra)
          y municipios como <strong>Pozuelo</strong>, <strong>Boadilla</strong>,
          <strong>Alcobendas</strong> y <strong>Majadahonda</strong>.
        </p>

        <div style="margin-top:.6rem">
          <a class="btn btn-primary" href="<?php echo $base_url; ?>/#zonas">Ver zonas</a>
          &nbsp;
          <a class="btn btn-outline" href="<?php echo $base_url; ?>/blog.php/">Consejos para familias</a>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- RESEÑAS -->
<section class="reviews-carousel" aria-label="Opiniones de padres">
  <h2>Opiniones de padres</h2>
  <div class="reviews" data-speed="0.35" role="region" aria-roledescription="carrusel" aria-live="polite" tabindex="0" aria-label="Carrusel de reseñas, arrastra o usa las flechas del teclado">
    <div class="reviews-track" id="reviewsTrack">
      <div class="review-card"><div class="stars">⭐️⭐️⭐️⭐️⭐️</div><p>"Muy contenta: en 2024 dio clases a mi hijo y salió encantado. Buen profesional y buen ambiente."</p><span>- Paloma J.</span></div>
      <div class="review-card"><div class="stars">⭐️⭐️⭐️⭐️⭐️</div><p>"Excelente profesor. Puntual y educado. Con 6 clases ya no tenía miedo al agua."</p><span>- Nadia N.</span></div>
      <div class="review-card"><div class="stars">⭐️⭐️⭐️⭐️⭐️</div><p>"Mi hijo aprendió muchísimo en la piscina de la urba. ¡Repetiremos!"</p><span>- Kyoku</span></div>
      <div class="review-card"><div class="stars">⭐️⭐️⭐️⭐️⭐️</div><p>"Le quitó el miedo al agua a mi hija y ahora nada sola. Muy agradecidos."</p><span>- Miguel Á.</span></div>
      <div class="review-card"><div class="stars">⭐️⭐️⭐️⭐️⭐️</div><p>"Profesional y con muchísima paciencia. 100% recomendado."</p><span>- Pablo C.</span></div>
    </div>
  </div>
  <div class="reviews-actions">
    <a class="btn-google" href="<?php echo isset($google_reviews_url) ? $google_reviews_url : 'https://search.google.com/local/reviews?placeid=ChIJ3VdeT1CjniMR6XS8LatBzws'; ?>" target="_blank" rel="noopener">⭐ Ver reseñas en Google</a>
  </div>
</section>

<script>
  // Carrusel: auto-scroll + arrastre + teclado (igual que en Home)
  (function(){
    const container=document.querySelector('.reviews-carousel .reviews');
    const track=document.getElementById('reviewsTrack');
    const root=document.querySelector('.reviews-carousel');
    if(!container||!track) return;
    let speed=parseFloat(container.getAttribute('data-speed'))||0.35, paused=false, x=0;

    function fill(){ const w=container.clientWidth; let tw=track.scrollWidth; const original=[...track.children];
      while(tw < w*2.2){ original.forEach(c=>track.appendChild(c.cloneNode(true))); tw=track.scrollWidth; } }
    fill();

    function step(){ if(!paused){ x-=speed; const half=track.scrollWidth/2; if(-x>=half) x+=half; track.style.transform=`translateX(${x}px)`; } requestAnimationFrame(step); }
    requestAnimationFrame(step);

    container.addEventListener('mouseenter',()=>paused=true,{passive:true});
    container.addEventListener('mouseleave',()=>paused=false,{passive:true});

    let isDown=false,startCX=0,startX=0;
    const down=cx=>{isDown=true;paused=true;root.classList.add('grabbing');startCX=cx;startX=x}
    const move=cx=>{if(!isDown)return; const dx=cx-startCX; x=startX+dx; track.style.transform=`translateX(${x}px)`;}
    const up=()=>{if(!isDown)return; isDown=false; root.classList.remove('grabbing'); paused=false;}
    container.addEventListener('mousedown',e=>down(e.clientX));
    window.addEventListener('mousemove',e=>move(e.clientX));
    window.addEventListener('mouseup',up);
    container.addEventListener('touchstart',e=>down(e.touches[0].clientX),{passive:true});
    window.addEventListener('touchmove',e=>move(e.touches[0].clientX),{passive:true});
    window.addEventListener('touchend',up);
    container.addEventListener('dragstart',e=>e.preventDefault());

    let rTO; window.addEventListener('resize',()=>{clearTimeout(rTO);
      rTO=setTimeout(()=>{x=0;track.style.transform='translateX(0)';const cards=[...track.children];const half=Math.ceil(cards.length/2);while(track.children.length>half) track.removeChild(track.lastElementChild); fill();},200)});
    container.addEventListener('keydown',e=>{const STEP=120;
      if(e.key==='ArrowLeft'){e.preventDefault();paused=true;x+=STEP;track.style.transform=`translateX(${x}px)`;}
      if(e.key==='ArrowRight'){e.preventDefault();paused=true;x-=STEP;track.style.transform=`translateX(${x}px)`;}
      if(e.key==='ArrowLeft'||e.key==='ArrowRight'){clearTimeout(container._resumeTO);container._resumeTO=setTimeout(()=>paused=false,1500);}
    });
    window.setReviewsSpeed=v=>{speed=Math.max(0.05,Number(v)||speed);}
  })();
</script>

<!-- FAQS -->
<section aria-labelledby="faqs">
  <h2 id="faqs">Preguntas frecuentes</h2>
  <div class="faq-grid">
    <div class="faq-item"><h3>¿Cuántas clases necesita mi hijo?</h3><p>Con miedo y sin flotación, solemos ver cambios notables en <strong>1–2 clases</strong>; autonomía básica entre <strong>5–6</strong>, según edad y práctica.</p></div>
    <div class="faq-item"><h3>¿Dais clase en nuestra piscina comunitaria?</h3><p>Sí, nos desplazamos a tu urbanización en Madrid y buscamos horarios tranquilos.</p></div>
    <div class="faq-item"><h3>¿Qué incluye la clase?</h3><p>Material adaptado (churros, aros, tablitas) y mini-informe de progreso para la familia.</p></div>
    <div class="faq-item"><h3>¿Cómo reservo?</h3><p>Escríbenos por <a href="https://wa.me/34694260633" target="_blank" rel="noopener">WhatsApp</a> y te proponemos día y hora en tu zona.</p></div>
  </div>
</section>

<!-- ==== Sección de últimos artículos del blog ==== -->
<section>
  <h2>Consejos recientes para familias</h2>
  <p>Descubre los últimos artículos del blog sobre natación infantil, seguridad y juegos acuáticos en casa.</p>
  
  <div class="blog-list">
    <?php
    $blogDir = __DIR__ . '/blog/'; // Carpeta física del blog
    $webBlogPath = $base_url . '/blog/'; // Ruta web del blog

    if (is_dir($blogDir)) {
        $files = scandir($blogDir);
        $blogFiles = [];

        // Recoger solo archivos PHP (artículos)
        foreach ($files as $file) {
            if (strpos($file, '.php') !== false) {
                $blogFiles[filemtime($blogDir . $file)] = $file; // Guardar fecha de modificación
            }
        }

        // Ordenar por fecha descendente
        krsort($blogFiles);

        // Mostrar máximo 6 artículos
        $counter = 0;
        foreach ($blogFiles as $file) {
            if ($counter >= 6) break;
            $cleanName = str_replace(['-', '.php'], [' ', ''], $file);
            $cleanName = ucwords($cleanName);

            echo '<div class="blog-item">';
            echo '<a href="' . $webBlogPath . $file . '">' . htmlspecialchars($cleanName) . '</a>';
            echo '</div>';

            $counter++;
        }
    } else {
        echo '<p>No se encontraron artículos en el blog.</p>';
    }
    ?>
  </div>
</section>




<?php include 'footer.php'; ?>

</body>
</html>

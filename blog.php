<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es-ES">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Blog — Consejos de Natación Infantil, Seguridad y Juegos | Madrid</title>
  <meta name="description" content="Consejos prácticos para familias: seguridad acuática, juegos en la piscina, matronatación y progresos por hitos." />
  <link rel="canonical" href="<?php echo $base_url; ?>/blog.php" />
  <link rel="icon" href="<?php echo $base_url; ?>/favicon.ico" type="image/x-icon" />

  <!-- Performance -->
  <link rel="preload" as="image" href="<?php echo $base_url; ?>/img/fondo.webp" fetchpriority="high">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

  <!-- CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'"/>
  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css?v=1" />

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="es_ES" />
  <meta property="og:title" content="Blog — Consejos de Natación Infantil, Seguridad y Juegos | Madrid" />
  <meta property="og:description" content="Artículos cortos y prácticos para disfrutar y progresar con seguridad en el agua." />
  <meta property="og:url" content="<?php echo $base_url; ?>/blog.php" />
  <meta property="og:image" content="<?php echo $base_url; ?>/img/foto20.webp" />
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Blog — Consejos de Natación Infantil, Seguridad y Juegos | Madrid">
  <meta name="twitter:description" content="Lecturas útiles para familias: juegos, seguridad y progresos por niveles.">
  <meta name="twitter:image" content="<?php echo $base_url; ?>/img/foto20.webp">

  <!-- RSS (útil para indexación y suscripciones) -->
  <link rel="alternate" type="application/rss+xml" title="RSS del blog" href="<?php echo $base_url; ?>/rss.xml" />

<?php
  // --- Carga y listado de posts ---
  $blogDir      = __DIR__ . '/blog/';
  $webBlogPath  = $base_url . '/blog/';
  $postsFound   = [];
  if (is_dir($blogDir)) {
    foreach (scandir($blogDir) as $file) {
      if ($file === '.' || $file === '..') continue;
      if (substr($file, -4) !== '.php') continue;
      $full = $blogDir . $file;
      $postsFound[filemtime($full)] = $file; // ordenar por fecha de modificación
    }
    krsort($postsFound);
  }

  // Si no hay posts todavía, mejor no indexar esta página
  if (empty($postsFound)) {
    echo '<meta name="robots" content="noindex, follow">';
  }
?>
  <!-- JSON-LD Blog + ItemList dinámico -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Blog",
    "url": "<?php echo $base_url; ?>/blog.php",
    "name": "Blog de natación infantil y seguridad",
    "description": "Consejos para familias sobre natación infantil, seguridad acuática y juegos.",
    "blogPosts": []
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ItemList",
    "itemListElement": [
    <?php
      // Construir ItemList con los 12 más recientes
      $idx = 0;
      $max = 12;
      if (!empty($postsFound)) {
        foreach ($postsFound as $mtime => $file) {
          if ($idx >= $max) break;
          $url   = $webBlogPath . rawurlencode($file);
          $title = null;

          // Intentar extraer <title> del post
          $raw = @file_get_contents($blogDir . $file);
          if ($raw && preg_match('/<title>(.*?)<\/title>/is', $raw, $m)) {
            $title = trim(strip_tags($m[1]));
          }
          // Fallback al nombre de archivo
          if (!$title) {
            $title = str_replace(['-', '_', '.php'], [' ', ' ', ''], $file);
            if (function_exists('mb_convert_case')) {
              $title = mb_convert_case($title, MB_CASE_TITLE, 'UTF-8');
            } else {
              $title = ucwords($title);
            }
          }

          $position = $idx + 1;
          echo json_encode([
            '@type'   => 'ListItem',
            'position'=> $position,
            'url'     => $url,
            'name'    => $title
          ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
          $idx++;
          if ($idx < $max && $idx < count($postsFound)) echo ",";
        }
      }
    ?>
    ]
  }
  </script>
</head>
<body>

<?php include 'header.php'; ?>

<header class="page-hero" style="--hero-bg: url('<?php echo $base_url; ?>/img/fondo.webp')">
  <div class="content">
    <h1>Blog</h1>
    <p>Natación infantil, seguridad acuática, matronatación y juegos para disfrutar del agua con confianza.</p>
  </div>
</header>

<section aria-labelledby="ultimos-articulos">
  <h2 id="ultimos-articulos">Últimos artículos</h2>
  <p>Lecturas cortas y útiles para que tus peques progresen con seguridad y se lo pasen en grande.</p>

  <div class="blog-list">
    <?php
      if (!empty($postsFound)) {
        $count = 0; $max = 12;
        foreach ($postsFound as $mtime => $file) {
          if ($count >= $max) break;

          $filePath = $blogDir . $file;
          $url      = $webBlogPath . rawurlencode($file);

          // Título desde <title> si existe
          $title = null; $excerpt = '';
          $raw = @file_get_contents($filePath);

          if ($raw && preg_match('/<title>(.*?)<\/title>/is', $raw, $m)) {
            $title = trim(strip_tags($m[1]));
          }
          if (!$title) {
            $title = str_replace(['-', '_', '.php'], [' ', ' ', ''], $file);
            if (function_exists('mb_convert_case')) {
              $title = mb_convert_case($title, MB_CASE_TITLE, 'UTF-8');
            } else {
              $title = ucwords($title);
            }
          }

          // Excerpt desde meta description o primer <p>
          if ($raw && preg_match('/<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)["\']/i', $raw, $m)) {
            $excerpt = trim($m[1]);
          } elseif ($raw && preg_match('/<p[^>]*>(.*?)<\/p>/is', $raw, $m)) {
            $tmp = strip_tags($m[1]);
            $tmp = preg_replace('/\s+/', ' ', $tmp);
            $excerpt = mb_substr(trim($tmp), 0, 160) . (mb_strlen($tmp) > 160 ? '…' : '');
          }

          echo '<article class="blog-item">';
          echo   '<a class="blog-link" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">'
                   . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
                 . '</a>';
          if ($excerpt) {
            echo '<p class="blog-excerpt" style="margin:.4rem 0 0;">' . htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8') . '</p>';
          }
          echo   '<p class="blog-meta" style="font-size:.9rem;color:#666;margin:.25rem 0 0;">'
                   . 'Actualizado: ' . date('d/m/Y', $mtime)
                 . '</p>';
          echo '</article>';

          $count++;
        }
      } else {
        echo '<p>No se encontraron artículos todavía.</p>';
      }
    ?>
  </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>

<?php include 'config.php'; ?>

<!-- ====== NAVBAR FINAL ====== -->
<style>
:root{
  --primary:#25d366;
  --accent:#0072ff;
  --text:#003366;
  --nav-bg:#ffffff;
  --nav-shadow:0 2px 6px rgba(0,0,0,.1);
}

/* Barra principal */
nav{
  background:var(--nav-bg);
  padding:.6rem 2rem;
  box-shadow:var(--nav-shadow);
  position:sticky;
  top:0;
  z-index:1000;
}
.navbar-container{
  display:flex;
  align-items:center;
  justify-content:space-between;
  max-width:1200px;
  margin:0 auto;
}

/* Logo original */
.navbar-logo{
  display:flex;
  align-items:center;
  text-decoration:none;
  color:var(--text);
  font-weight:700;
  font-size:1.5rem;
}
.navbar-logo img{
  width:40px;
  height:40px;
  border-radius:50%;
  margin-right:.5rem;
}

/* Menú */
.navbar-menu{
  list-style:none;
  display:flex;
  gap:1.5rem;
  align-items:center;
  margin:0;
}
.navbar-menu a{
  text-decoration:none;
  color:var(--text);
  font-weight:600;
  transition:color .2s;
}
.navbar-menu a:hover{ color:var(--accent); }

/* Icono hamburguesa */
.menu-icon{
  display:none;
  font-size:1.8rem;
  cursor:pointer;
  color:var(--text);
}
.menu-toggle{ display:none; }

/* Dropdown (Servicios) */
.dropdown{
  position:relative;
  display:flex;
  flex-direction:column;
  align-items:center;
}
.dropdown > input[type="checkbox"]{ display:none; }
.dropdown > label{
  display:flex;
  align-items:center;
  gap:.3rem;
  cursor:pointer;
  font-weight:600;
  color:var(--text);
}
.dropdown-menu{
  opacity:0;
  visibility:hidden;
  position:absolute;
  top:calc(100% + .35rem);
  left:50%;
  transform:translateX(-50%);
  background:#fff;
  box-shadow:0 8px 16px rgba(0,0,0,.1);
  border-radius:10px;
  overflow-y:auto;
  max-height:60vh;
  min-width:200px;
  flex-direction:column;
  list-style:none;
  padding:0;
  margin:0;
  z-index:1000;
  transition:opacity .2s ease, visibility .2s ease;
}
.dropdown-menu li{ width:100%; }
.dropdown-menu a{
  display:block;
  padding:.7rem 1rem;
  color:var(--text);
  font-weight:500;
  text-decoration:none;
  text-align:center;
}
.dropdown-menu a:hover{
  background:#eaf6ff;
  color:var(--accent);
}

/* Hover en escritorio */
@media (min-width:769px){
  .dropdown:hover .dropdown-menu{
    opacity:1;
    visibility:visible;
    display:flex;
  }
}

/* CTA “Reserva” */
.btn-nav{
  display:inline-flex;
  align-items:center;
  gap:.5rem;
  padding:.62rem 1.05rem;
  border-radius:999px;
  background:var(--primary);
  color:#fff !important;
  font-weight:700;
  line-height:1;
  box-shadow:0 6px 16px rgba(0,0,0,.12);
  transition:transform .12s ease, filter .2s ease;
  white-space:nowrap;
}
.btn-nav:hover{
  transform:translateY(-1px);
  filter:brightness(.96);
}
.btn-nav .ico{
  display:inline-block;
  font-size:1.05em;
  line-height:1;
}

/* ======= Responsive ======= */
@media (max-width:768px){
  .menu-icon{ display:block; }

  .navbar-menu{
    position:absolute;
    top:70px; left:0; right:0;
    height:calc(100vh - 70px);
    background:#fff;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    padding:1rem 1rem 2rem;
    gap:1rem;
    display:none;
    overflow-y:auto;
  }

  .menu-toggle:checked + .menu-icon + .navbar-menu{ display:flex; }

  /* Fondo blanco sólido para que no se vea la página detrás */
  .navbar-menu::before{
    content:"";
    position:fixed;
    inset:0;
    background:#ffffff;
    z-index:-1;
  }

  /* Submenú móvil */
  .dropdown{ width:100%; align-items:center; }
  .dropdown-menu{
    display:none;
    width:92%;
    border-radius:8px;
    padding:.5rem 0;
    margin-top:.5rem;
    opacity:1;
    visibility:visible;
    overflow-y:auto;
    max-height:320px;
    background:#fff;
  }
  .dropdown input[type="checkbox"]:checked + label + .dropdown-menu{ display:flex; }
  .dropdown-menu a{ text-align:center; }

  /* CTA centrado y proporcionado */
  .cta-item{
    width:100%;
    display:flex;
    justify-content:center;
    margin-top:.25rem;
  }
  .cta-item .btn-nav{
    padding:.7rem 1.1rem;
    font-size:1rem;
  }

  /* Ajuste logo móvil */
  .navbar-logo{ font-size:1.3rem; }
}

/* Tablet */
@media (min-width:769px) and (max-width:1024px){
  .btn-nav{ padding:.58rem 1rem; font-size:.96rem; }
}
</style>

<nav class="navbar" role="navigation" aria-label="Principal">
  <div class="navbar-container">
    <!-- Logo original -->
    <a href="<?php echo $base_url; ?>/" class="navbar-logo">
      <img src="<?php echo $base_url; ?>/img/logo.webp" alt="Logo Clases de Natación" width="40" height="40" loading="eager" decoding="async">
      Clases de Natación
    </a>

    <!-- Menú hamburguesa -->
    <input type="checkbox" id="menu-toggle" class="menu-toggle" aria-hidden="true">
    <label for="menu-toggle" class="menu-icon" aria-label="Abrir menú">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </label>

    <!-- Menú principal -->
    <ul class="navbar-menu" id="site-menu">
      <li><a href="<?php echo $base_url; ?>/">Inicio</a></li>

      <!-- Servicios con submenú -->
      <li class="dropdown">
        <input type="checkbox" id="srv-toggle" aria-hidden="true">
        <label for="srv-toggle" aria-haspopup="true" aria-expanded="false">
          Servicios <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </label>
        <ul class="dropdown-menu" role="menu" aria-label="Servicios">
          <li role="none">
            <a role="menuitem" href="<?php echo $base_url; ?>/blog/natacion-para-niños-en-madrid.php">
              Clases infantiles (1–12 años)
            </a>
          </li>
          <li role="none">
            <a role="menuitem" href="<?php echo $base_url; ?>/blog/matronatacion-en-madrid.php">
              Matronatación (bebés)
            </a>
          </li>
        </ul>
      </li>

      <li><a href="<?php echo $base_url; ?>/precios-clases-natacion-madrid.php">Precios</a></li>
      <li><a href="<?php echo $base_url; ?>/quienes-somos.php">Quiénes somos</a></li>
      <li><a href="<?php echo $base_url; ?>/blog.php">Blog</a></li>

      <!-- CTA -->
      <li class="cta-item">
        <a href="https://wa.me/34694260633" class="btn-nav" aria-label="Reserva por WhatsApp" target="_blank" rel="noopener">
          <span class="ico" aria-hidden="true">📅</span><span>Reserva</span>
        </a>
      </li>
    </ul>
  </div>
</nav>
<!-- ====== /NAVBAR FINAL ====== -->

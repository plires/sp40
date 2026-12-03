<header>

  <i id="hamburger" class="fas fa-bars transition"></i>

  <a class="content_logo transition" href="./">
    <img class="logo transition" src="./img/logo-small-sp40.webp" alt="logo small sp40">
  </a>

  <div class="menu_rrss">
    <a
      href="#"
      class="transition mail"
      data-bs-toggle="modal"
      data-bs-target="#contactModal">
      <i class="transition fa-regular fa-envelope"></i>
    </a>
  </div>

  <nav id="menu" class="transition">
    <ul>
      <li>
        <img class="logo_menu" src="./img/logo-menu.png" alt="logo menu sp40">
      </li>
      <li><a class="arimo transition" href="#presentation" onclick="menuToggle()">About us</a></li>
      <li class="btn_nav_desktop"><a class="arimo transition" href="#concept_desktop" onclick="menuToggle()">Concept</a></li>
      <li class="btn_nav_mobile"><a class="arimo transition" href="#concept_mobile" onclick="menuToggle()">Concept</a></li>
      <li><a class="arimo transition" href="#gallery" onclick="menuToggle()">Gallery</a></li>
      <li><a class="arimo transition" href="#history" onclick="menuToggle()">History</a></li>
      <li><a class="arimo transition" href="#design" onclick="menuToggle()">Design</a></li>
      <li><a class="arimo transition" href="#engineering" onclick="menuToggle()">Engineering</a></li>
      <li><a class="arimo transition" href="#bespoke" onclick="menuToggle()">Bespoke</a></li>
      <li><a class="arimo transition" href="#technical-data" onclick="menuToggle()">Technical data</a></li>
      <li>
        <div class="icons">
          <a class="transition" href="<?= RRSS_FACEBOOK ?>" target="_blank" rel="noopener noreferrer">
            <i class="transition fa-brands fa-facebook"></i>
          </a>
          <a class="transition" href="<?= RRSS_INSTAGRAM ?>" target="_blank" rel="noopener noreferrer">
            <i class="transition fa-brands fa-instagram"></i>
          </a>
          <a class="transition" href="<?= RRSS_YOUTUBE ?>" target="_blank" rel="noopener noreferrer">
            <i class="transition fa-brands fa-youtube"></i>
          </a>
          <a
            class="transition"
            href="#"
            data-bs-toggle="modal"
            data-bs-target="#contactModal">
            <i class="transition fa-regular fa-envelope"></i>
          </a>
        </div>
      </li>
    </ul>
  </nav>

</header>
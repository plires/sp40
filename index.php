<?php require_once __DIR__ . '/includes/env-loader.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="SP40 Restomod was founded by the same team behind Iconic Auto Sports, a low-volume car manufacturer established by Francisco Orden and Arturo Arrebillaga.">
  <title>SP40 Restomod</title>

  <!-- Favicons -->
  <?php include('includes/favicon.php'); ?>

  <link rel="stylesheet" type="text/css" href="./node_modules/normalize.css/normalize.css">
  <link rel="stylesheet" type="text/css" href="./node_modules/@fortawesome/fontawesome-free/css/all.css">
  <link rel="stylesheet" type="text/css" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="./node_modules/popover-plugin/dist/popover.min.css">
  <link rel="stylesheet" type="text/css" href="./node_modules/aos/dist/aos.css" />
  <link rel="stylesheet" href="css/app.css">
</head>

<body>

  <?php $current = 'index'; ?>

  <!-- Modal -->
  <?php include('includes/contacto-modal.php'); ?>

  <!-- Header -->
  <?php include('includes/header.php'); ?>

  <!-- PAGE -->
  <sction class="page">

    <!-- Slide -->
    <section class="container-fluid carousel-fade slides_home">

      <div class="row">

        <div class="col-md-12 p-0">

          <div id="carouselHomeControls" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-inner">

              <div id="slide_1" class="carousel-item active">
                <div class="content">
                  <h1>
                    Art &amp; Engineering<br>
                    <span>Conceived as one.</span>
                  </h1>
                </div>
              </div>

              <div id="slide_2" class="carousel-item">
                <div class="content">
                  <h2>
                    Art &amp; Engineering<br>
                    <span>Conceived as one.</span>
                  </h2>
                </div>
              </div>

              <div id="slide_3" class="carousel-item">
                <div class="content">
                  <h2>
                    Art &amp; Engineering<br>
                    <span>Conceived as one.</span>
                  </h2>
                </div>
              </div>

              <div id="slide_4" class="carousel-item">
                <div class="content">
                  <h2>
                    Art &amp; Engineering<br>
                    <span>Conceived as one.</span>
                  </h2>
                </div>
              </div>

              <div id="slide_5" class="carousel-item">
                <div class="content">
                  <h2>
                    Art &amp; Engineering<br>
                    <span>Conceived as one.</span>
                  </h2>
                </div>
              </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselHomeControls" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselHomeControls" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>

          </div>

        </div>

      </div>

    </section>
    <!-- Slide end -->

    <!-- Presentation -->
    <section data-aos="fade-up" id="presentation" class="container-fluid presentation">
      <div class="row">

        <div class="col-lg-5 offset-lg-1 data">
          <img class="img-fluid logo" src="./img/presentation-logo.webp" alt="logo concept sp40">

          <div>
            <h2 class="arimo section-title">about us</h2>
            <h3 class="section-subtitle">Our philosophy. Our vision.</h3>
            <p class="section-lead">
              Driving is more than transportation. It is an experience worth preserving.
            </p>
            <p>
              In an era increasingly defined by automation and digitalization, SP40 was born from a different philosophy: to celebrate the art of driving in its purest form. Founded by Arturo Arrebillaga and Francisco Orden, SP40 brings together timeless automotive design, contemporary engineering, and a passion for the emotional connection between driver and machine.
            </p>
            <p>
              We believe the spirit of a classic deserves to live on, not frozen in time, but reimagined for a new era. We do not restore the past—we reinterpret it. Our creations are conceived from a blank canvas, combining the character of iconic designs with modern technology and a distinctive identity of their own.
            </p>
            <p>
              SP40 is where heritage, innovation, and the pure pleasure of driving converge.
            </p>
          </div>

          <div class="barra first">
            <div class="up">
              <h5>classic</h5>
              <h5>100%</h5>
            </div>
            <div class="complete"></div>
          </div>

          <div class="barra">
            <div class="up">
              <h5>modern</h5>
              <h5>100%</h5>
            </div>
            <div class="complete"></div>
          </div>

          <div class="barra">
            <div class="up">
              <h5>carbon fiber body</h5>
              <h5>100%</h5>
            </div>
            <div class="complete"></div>
          </div>

        </div>

        <div class="col-lg-6 img">
          <img src="./img/presentation2.jpg" class="img-fluid" alt="presentation sp40">
        </div>

      </div>
    </section>
    <!-- Presentation end -->

    <!-- Features Mobile -->
    <section data-aos="fade-up" id="concept_mobile" class="container-fluid features_mobile">
      <div class="row">
        <div class="col-md-10 offset-md-1">
          <div id="carouselConceptControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

              <!-- Engine -->
              <div class="carousel-item active">
                <img src="./img/features/engine-features.jpg" class="d-block w-100" alt="engine sp40">
                <div class="content">
                  <h3 class="arimo">engine</h3>
                  <p class="arimo description">
                    Coyote V8 - 5.0L Engine
                  </p>
                  <div class="numbers">
                    <p class="number_a">+460<span>horsepower</span></p>
                    <p class="number_b">+420<span>LB-FT TORQUE</span></p>
                  </div>
                </div>
              </div>
              <!-- Engine end -->

              <!-- Transmision -->
              <div class="carousel-item">
                <img src="./img/features/transmision-features.webp" class="d-block w-100" alt="Transmission sp40">
                <div class="content">
                  <h3 class="arimo">Transmission</h3>
                  <p class="arimo description">
                    Tremec 5 speed manual gearbox
                  </p>
                </div>
              </div>
              <!-- Transmision end -->

              <!-- Suspension -->
              <div class="carousel-item">
                <img src="./img/features/suspension-features.jpg" class="d-block w-100" alt="suspension sp40">
                <div class="content">
                  <h3 class="arimo">suspension</h3>
                  <p class="arimo description">
                    Independent front and rear, limited slip differential
                  </p>
                </div>
              </div>
              <!-- Suspension end -->

              <!-- Brakes -->
              <div class="carousel-item">
                <img src="./img/features/brakes-features.jpg" class="d-block w-100" alt="brakes sp40">
                <div class="content">
                  <h3 class="arimo">brakes</h3>
                  <p class="arimo description">
                    Brembo Brakes: front 6 piston, rear 4 piston
                  </p>
                </div>
              </div>
              <!-- Brakes end -->

              <!-- Exhaust -->
              <div class="carousel-item">
                <img src="./img/features/exhaust-features.jpg" class="d-block w-100" alt="exhaust sp40">
                <div class="content">
                  <h3 class="arimo">EXHAUST SYSTEM</h3>
                  <p class="arimo description">
                    Full stainless steel headers, mufflers and pipes
                  </p>
                </div>
              </div>
              <!-- Exhaust end -->

              <!-- Wheels -->
              <div class="carousel-item">
                <img src="./img/features/wheels-features.jpg" class="d-block w-100" alt="wheels sp40">
                <div class="content">
                  <h3 class="arimo">wheels</h3>
                  <p class="arimo description">
                    Michelin Pilot Sport Front 235/45/20 - Rear 275/35/20
                  </p>
                </div>
              </div>
              <!-- Wheels end -->

              <!-- Body -->
              <div class="carousel-item">
                <img src="./img/features/body-features.jpg" class="d-block w-100" alt="body sp40">
                <div class="content">
                  <h3 class="arimo">body</h3>
                  <p class="arimo description">
                    Full carbon fiber body
                  </p>
                </div>
              </div>
              <!-- Body end -->

              <!-- Interior -->
              <div class="carousel-item">
                <img src="./img/features/interior-features.jpg" class="d-block w-100" alt="interior sp40">
                <div class="content">
                  <h3 class="arimo">interior</h3>
                  <p class="arimo description">
                    Genuine leather upholstery selection and customized dasboards
                  </p>
                </div>
              </div>
              <!-- Interior end -->

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselConceptControls" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselConceptControls" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </section>
    <!-- Features Mobile end -->

    <!-- Features Desktop -->
    <section data-aos="fade-up" id="concept_desktop" class="container-fluid features_desktop">
      <div class="row">
        <div class="col-md-12 p-0 img">

          <div class="text-center franja pb-3 pt-3 mb-3">
            <img class="img-fluid logoSp40Speed" src="./img/sp40-speed.png" alt="logo sp40 + speed">
          </div>
          <p class="subtitulo">Click <img src="./img/features/btn-more.png" class="d-inline icon" alt="button more samll sp40">buttons to see details</p>

          <!-- Engine -->
          <div data-popover-target="#engine-popover-target" class="popover-ele btn_features btn_engine"></div>

          <div id="engine-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/engine-features.jpg" alt="engine featured desktop">
              <div class="content">
                <h3 class="arimo">engine</h3>
                <p>
                  Coyote V8 - 5.0L Engine
                </p>
              </div>
            </div>
          </div>
          <!-- Engine end -->

          <!-- Transmision -->
          <div data-popover-target="#transmision-popover-target" class="popover-ele btn_features btn_transmision"></div>

          <div id="transmision-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/transmision-features.webp" alt="transmision featured desktop">
              <div class="content">
                <h3 class="arimo">transmision</h3>
                <p>
                  Tremec 5 speed manual gearbox
                </p>
              </div>
            </div>
          </div>
          <!-- Transmision end -->

          <!-- Suspension -->
          <div data-popover-target="#suspension-popover-target" class="popover-ele btn_features btn_suspension"></div>

          <div id="suspension-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/suspension-features.jpg" alt="suspension featured desktop">
              <div class="content">
                <h3 class="arimo">suspension</h3>
                <p>
                  Independent front and rear, limited slip differential
                </p>
              </div>
            </div>
          </div>
          <!-- Suspension end -->

          <!-- Brakes -->
          <div data-popover-target="#brakes-popover-target" class="popover-ele btn_features btn_brakes"></div>

          <div id="brakes-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/brakes-features.jpg" alt="brakes featured desktop">
              <div class="content">
                <h3 class="arimo">brakes</h3>
                <p>
                  Brembo Brakes: front 6 piston, rear 4 piston
                </p>
              </div>
            </div>
          </div>
          <!-- Brakes end -->

          <!-- Exhaust -->
          <div data-popover-target="#exhaust-popover-target" class="popover-ele btn_features btn_exhaust"></div>

          <div id="exhaust-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/exhaust-features.jpg" alt="exhaust featured desktop">
              <div class="content">
                <h3 class="arimo">exhaust SYSTEM </h3>
                <p>
                  Full stainless steel headers, mufflers and pipes
                </p>
              </div>
            </div>
          </div>
          <!-- Exhaust end -->

          <!-- Wheels -->
          <div data-popover-target="#wheels-popover-target" class="popover-ele btn_features btn_wheels"></div>

          <div id="wheels-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/wheels-features.jpg" alt="wheels featured desktop">
              <div class="content">
                <h3 class="arimo">wheels</h3>
                <p>
                  Michelin Pilot Sport Front 235/45/20 - Rear 275/35/20
                </p>
              </div>
            </div>
          </div>
          <!-- Wheels end -->

          <!-- Body -->
          <div data-popover-target="#body-popover-target" class="popover-ele btn_features btn_body"></div>
          <div id="body-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/body-features.jpg" alt="body featured desktop">
              <div class="content">
                <h3 class="arimo">body</h3>
                <p>
                  Full carbon fiber body
                </p>
              </div>
            </div>
          </div>
          <!-- Body end -->

          <!-- Interior -->
          <div data-popover-target="#interior-popover-target" class="popover-ele btn_features btn_interior"></div>
          <div id="interior-popover-target">
            <div class="pop-comp-content content_card">
              <img class="img_featured" src="./img/features/interior-features.jpg" alt="interior featured desktop">
              <div class="content">
                <h3 class="arimo">interior</h3>
                <p>
                  Genuine leather upholstery selection and customized dasboards
                </p>
              </div>
            </div>
          </div>
          <!-- Interior end -->

        </div>
      </div>
    </section>
    <!-- Features Desktop end -->

    <!-- Gallery -->
    <section data-aos="fade-up" id="gallery" class="container-fluid gallery">
      <div class="row">

        <div class="col-md-5 offset-md-1 data">
          <img src="./img/gallery/galeria-izq-a.jpg" class="img-fluid" alt="gallery left a sp40">
          <p>Exclusively crafted. Timeless design. Rebel spirit</p>
          <img src="./img/gallery/galeria-izq-b2.jpg" class="img-fluid" alt="gallery left b sp40">
        </div>

        <div class="col-md-5 img">
          <img src="./img/gallery/galeria-der.png" class="img-fluid" alt="gallery right sp40">
        </div>

      </div>
    </section>
    <!-- Gallery end -->

    <!-- History -->
    <section data-aos="fade-up" id="history" class="container-fluid about history">
      <div class="row">

        <div class="col-lg-10 offset-lg-1 data">
          <h2 class="arimo">history</h2>
          <h3 class="section-subtitle">A legacy of craftsmanship. A vision for the future.</h3>

          <p>
            Our story begins with Iconic Auto Sports, the bespoke coachbuilding atelier we founded in Buenos Aires.
          </p>

          <p>
            Combining engineering expertise, a passion for historic automobiles, and the craftsmanship of our dedicated team, we earned three consecutive awards for Best Argentine Automotive Craftsmanship at Autoclásica:
          </p>

          <ul class="awards">
            <li><strong>2016</strong> — Mercedes-Benz SSK Count Trossi</li>
            <li><strong>2017</strong> — Alfa Romeo Disco Volante Fianchi Stretti</li>
            <li><strong>2018</strong> — 1934 Ford Model 40 Special Speedster</li>
          </ul>

          <p>
            The third award marked a turning point in our journey. Creating our interpretation of Edsel Ford's legendary Speedster inspired us to pursue a new ambition: to go beyond recreating automotive history and conceive an entirely new automobile.
          </p>

          <p>
            To further strengthen our engineering capabilities, we brought renowned chassis designer Pedro Campo into our technical team, adding his extensive expertise in chassis design and vehicle development.
          </p>

          <p>
            In 2021, we obtained factory homologation in Argentina under Law 26.938 and our World Manufacturer Identifier (WMI), issued by the Society of Automotive Engineers (SAE) in accordance with ISO 3780. In 2023, the SP40 successfully completed its national homologation tests, including structural resistance, slalom, and braking evaluations, obtaining approval for registration and road use in Argentina.
          </p>

          <p>
            That ambition became the SP40 Speedster, the culmination of our coachbuilding heritage, specialized engineering expertise, and distinctly independent design philosophy.
          </p>

          <p>
            To learn more about the original 1934 Ford Model 40 Special Speedster Boattail <a class="transition" href="https://www.motortrend.com/vehicle-genres/12q3-1934-ford-model-40-special-speedster/" rel="noopener" target="_blank">CLICK HERE</a>
          </p>

          <div class="carousel history-photo">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="./img/history/slide-history-1-large.webp" class="d-block w-100" alt="1934 Ford Model 40 Special Speedster at Autoclásica 2018">
                <div class="carousel-caption d-none d-md-block">
                  <h5>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2018</h5>
                  <p>1934 Ford 40 Special Speedster Boattail Evocation.</p>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- History end -->

    <!-- Design & Inspiration -->
    <section id="design" class="container-fluid about">

      <div data-aos="fade-up" id="about-second-col" class="row">

        <div class="col-lg-10 offset-lg-1">

          <div class="data">
            <h2 class="arimo">design &amp; inspiration</h2>
            <h3 class="section-subtitle">The art of driving, reimagined.</h3>
            <p class="section-lead">
              Some cars are built to move us. Others are created to make us feel.
            </p>
            <p>
              In 1934, Edsel Ford envisioned a one-of-a-kind Speedster, blending European-inspired elegance with the pioneering spirit of American engineering.
            </p>
            <p>
              Nearly a century later, that vision inspired the creation of the SP40 Speedster: not a reproduction of the past, but a contemporary reimagination of its spirit.
            </p>
            <p>
              Inspired by the flowing lines of the Streamline Moderne era, SP40 brings sculpture and engineering together in a distinctive design. Beneath its timeless silhouette lie a purpose-built chassis, a naturally aspirated V8, a manual transmission, and a handcrafted carbon-fiber body.
            </p>
            <p>
              <strong>Individually commissioned. Limited to 40 examples worldwide.</strong>
            </p>

            <img src="./img/about-large.webp" class="img-fluid" alt="SP40 Speedster front three-quarter view">

          </div>

        </div>
      </div>
    </section>
    <!-- Design & Inspiration end -->

    <!-- Engineering & Craftsmanship -->
    <section id="engineering" class="container-fluid about">

      <div data-aos="fade-up" class="row">

        <div class="col-lg-10 offset-lg-1">

          <div class="data">
            <h2 class="arimo">engineering &amp; craftsmanship</h2>
            <h3 class="section-subtitle">Where precision meets passion.</h3>
            <p class="section-lead">
              True craftsmanship cannot be rushed.
            </p>
            <p>
              Each SP40 represents twelve months of dedicated work, bringing together modern engineering, traditional coachbuilding and meticulous hand craftsmanship.
            </p>
            <p>
              From its Purpose-built spaceframe chassis to its sculpted carbon-fiber body, every element is conceived as part of a coherent whole, where form and function are inseparable.
            </p>
            <p>
              Engineering delivers precision, performance and reliability. The human touch gives each automobile its individual character.
            </p>
            <p>
              <strong>Precision in every component. Art in every detail.</strong>
            </p>

            <div class="row g-3 photo-pair">
              <div class="col-md-6">
                <img src="./img/sections/foto-1.webp" class="img-fluid" alt="SP40 Ford Coyote V8 engine bay" loading="lazy">
              </div>
              <div class="col-md-6">
                <img src="./img/sections/foto-2.webp" class="img-fluid" alt="SP40 cockpit with leather upholstery and wooden dashboard" loading="lazy">
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- Engineering & Craftsmanship end -->

    <!-- Bespoke -->
    <section id="bespoke" class="container-fluid about">

      <div data-aos="fade-up" class="row">

        <div class="col-lg-10 offset-lg-1">

          <div class="data">
            <h2 class="arimo">bespoke</h2>
            <h3 class="section-subtitle">Your vision. Your SP40.</h3>
            <p class="section-lead">
              True exclusivity is owning something that could only belong to you.
            </p>
            <p>
              Every SP40 is individually commissioned and tailored to its owner's vision. From body colors, anodized finishes, aluminum details, leather upholstery, carpeting, and dashboard materials to gearshift knobs crafted in selected woods or metals, every detail can be personalized.
            </p>
            <p>
              Each car can also be configured according to its intended use, whether as a road-focused driver's car or with a more track-oriented setup.
            </p>
            <p>
              Every SP40 is accompanied by its own bespoke book, documenting its individual manufacturing journey through photographs and detailed descriptions, alongside the history of Ford, the original Edsel Ford Speedster, and the heritage of the atelier and SP40.
            </p>
            <p>
              <strong>
                Forty examples. Forty individual expressions. Each one uniquely yours.
              </strong>
            </p>
          </div>

        </div>
      </div>
    </section>
    <!-- Bespoke end -->

    <!-- Technical Data -->
    <section data-aos="fade-up" id="technical-data" class="container-fluid technical">
      <div class="row">

        <div class="col-lg-5 offset-lg-1 p-0 img">
          <img src="./img/sections/foto-3.webp" class="img-fluid" alt="SP40 Speedster side detail" loading="lazy">
        </div>

        <div class="col-lg-5 data">
          <h2 class="arimo">technical data</h2>
          <ul>
            <li>Full carbon fiber body</li>
            <li>Purpose built spaceframe chassis</li>
            <li>Ford Coyote V8 +480hp</li>
            <li>Limited slip differential</li>
            <li>Brembo brakes: front 6 piston, rear 4 piston</li>
            <li>Wheels: Front 20”x8.5” - Rear 20”x10”</li>
            <li>5 speed manual gearbox</li>
            <li>Dry weight 1190kg</li>
            <li>Wheelbase 3,078mm (121.2 in)</li>
            <li>Track width 2,000mm (78.74 in)</li>
            <li>Weight distribution: 46% front - 54% rear</li>
          </ul>
        </div>

      </div>
    </section>
    <!-- Technical Data end -->

    <!-- Team -->
    <section data-aos="fade-up" class="container-fluid team">
      <div class="row">

        <div class="col-md-10 offset-md-1">
          <h2 class="arimo">the team</h2>
        </div>

        <div class="col-md-8 offset-md-2">
          <div class="row">

            <div class="col-md-4 content_team">
              <img src="./img/team/team-1.jpg" class="img-fluid" alt="team 1 sp40">
              <h3 class="arimo">pedro<br>campo</h3>
              <p>Automotive designer and specialist <br>in competition aerodynamics</p>
            </div>

            <div class="col-md-4 content_team">
              <img src="./img/team/team-fran.webp" class="img-fluid" alt="team 2 sp40">
              <h3 class="arimo">francisco<br>orden</h3>
              <p>Co-founder - Iconic Auto Sports & SP40 Restomod</p>
            </div>

            <div class="col-md-4 content_team">
              <img src="./img/team/team-3.jpg" class="img-fluid" alt="team 3 sp40">
              <h3 class="arimo">Arturo<br>Arrebillaga</h3>
              <p>Co-founder - Iconic Auto Sports & SP40 Restomod</p>
            </div>

          </div>
        </div>

      </div>

      </div>
    </section>
    <!-- Team end -->

    <!-- Lauch -->
    <section data-aos="fade-up" class="container-fluid lauch">
      <div class="row">

        <div class="col-md-12 content">
          <img src="./img/logo-sp40-large.png" class="img-fluid" alt="logo sp40 large">
          <h2 class="arimo">&nbsp;</h2>
          <button
            data-bs-toggle="modal"
            data-bs-target="#contactModal"
            class="btn btn-primary arimo transition">CONTACT
          </button>
        </div>

      </div>
    </section>
    <!-- Lauch end -->

  </sction>
  <!-- PAGE end -->

  <!-- Footer -->
  <?php include('includes/footer.php'); ?>

  <script src="./node_modules/jquery/dist/jquery.min.js"></script>
  <script type="text/javascript" src="./node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
  <script>window.RECAPTCHA_KEY_SITE = <?= json_encode(RECAPTCHA_KEY_SITE) ?>;</script>
  <script src="https://www.google.com/recaptcha/api.js?render=<?= urlencode(RECAPTCHA_KEY_SITE) ?>"></script>
  <script type="text/javascript" src="./node_modules/aos/dist/aos.js"></script>
  <script src="./node_modules/popover-plugin/dist/popover.min.js"></script>
  <script src="./node_modules/jquery-easing/dist/jquery.easing.1.3.umd.min.js"></script>
  <script type="text/javascript" src="js/app.js"></script>

  <?php

  if (isset($_GET['errors']) || isset($_GET['msg_contacto'])) {

  ?>
    <script>
      var modal = new bootstrap.Modal(document.getElementById('contactModal'), {
        keyboard: false
      })

      modal.show()
    </script>
  <?php

  }

  ?>

  <script>
    PopoverComponent.init({
      ele: '.popover-ele'
    });
  </script>

</body>

</html>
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
                    Inspired by American muscle<br>
                    <span>and European design</span>
                  </h1>
                </div>
              </div>

              <div id="slide_2" class="carousel-item">
                <div class="content">
                  <h2>
                    Inspired by American muscle<br>
                    <span>and European design</span>
                  </h2>
                </div>
              </div>

              <div id="slide_3" class="carousel-item">
                <div class="content">
                  <h2>
                    Inspired by American muscle<br>
                    <span>and European design</span>
                  </h2>
                </div>
              </div>

              <div id="slide_4" class="carousel-item">
                <div class="content">
                  <h2>
                    Inspired by American muscle<br>
                    <span>and European design</span>
                  </h2>
                </div>
              </div>

              <div id="slide_5" class="carousel-item">
                <div class="content">
                  <h2>
                    Inspired by American muscle<br>
                    <span>and European design</span>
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
            <h3>We love classic cars.</h3>
            <p>
              Everything about them, the curves, the design, the feeling of riding history, but many times the sweet & souer sensation invades all these beautiful emotions when clogged carburators, worn contact breaker points, spark plug stucks or simply fatigued spare parts not working frustrates the dreamed road trip or ride in our classic car. So we created the SP40 Restomod, a unique car that combines the best of both worlds. Modern technology and the elegance of a classic.
            </p>

            <h4>How did we do this?</h4>
            <p>
              Inspired by our award winning 1934 Ford 40 Special Speedster Boattail we designed a powerful, attractive and functional car. We took the lines and the design of the original model and developed it together with the best technologies in motoration, electronics, chassis and supreme body construction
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
    <section data-aos="fade-up" class="container-fluid about history">
      <div class="row">

        <div class="col-lg-10 offset-lg-1 data">
          <h2 class="arimo">history</h2>

          <p>
            SP40 Restomod was founded by the same team behind Iconic Auto Sports, a low-volume car manufacturer established by Francisco Orden and Arturo Arrebillaga. Both are passionate about cars and set out to create something new— a place where people could find their dream, truly unique iconic car. By combining Arturo’s industrial engineering skills, Francisco’s classic car expertise, and a dedicated team of engineers, designers, metal-sheet artisans, and specialized mechanics, they earned three Autoclásica awards:
          </p>

          <p>
            <strong>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2016</strong><br>
            1931 Mercedes-Benz SSK Count Trossi Evocation
          </p>

          <p>
            <strong>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2017</strong><br>
            1952 Alfa Romeo DV C52 Fianchi Stretti Evocation
          </p>

          <p>
            <strong>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2018</strong><br>
            1934 Ford 40 Special Speedster Boattail Evocation
          </p>

          <p>
            Winning the award with the 1934 Ford 40 Special Speedster Boattail sparked the desire to create their own SP40 Restomod Speedster. To build this car, every single component had to be designed and fabricated individually. This marked the beginning of their journey—going back to the roots by blending classic American muscle with European design elegance.
          </p>

          <p>
            To learn more about the original 1934 Ford Model 40 Special Speedster Boattail <a class="transition" href="https://www.motortrend.com/vehicle-genres/12q3-1934-ford-model-40-special-speedster/" rel="noopener" target="_blank">CLICK HERE</a>
          </p>

          <div id="carouselHistoryCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselHistoryCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselHistoryCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselHistoryCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="./img/history/slide-history-1-large.webp" class="d-block w-100" alt="slide 1 history sp40">
                <div class="carousel-caption d-none d-md-block">
                  <h5>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2018</h5>
                  <p>1934 Ford 40 Special Speedster Boattail Evocation.</p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="./img/history/slide-history-2-large.webp" class="d-block w-100" alt="slide 2 history sp40">
                <div class="carousel-caption d-none d-md-block">
                  <h5>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2017</h5>
                  <p>1952 Alfa Romeo DV C52 Fianchi Stretti Evocation </p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="./img/history/slide-history-3-large.webp" class="d-block w-100" alt="slide 3 history sp40">
                <div class="carousel-caption d-none d-md-block">
                  <h5>Best Argentinian Handcrafted Coachbuilders - Autoclásica 2016</h5>
                  <p>1931 Mercedes-Benz SSK Count Trossi Evocation</p>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselHistoryCaptions" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselHistoryCaptions" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>

        </div>

      </div>

    </section>
    <!-- History end -->

    <!-- About Us -->
    <section id="about" class="container-fluid about">

      <div data-aos="fade-up" id="about-second-col" class="row">

        <div class="col-lg-10 offset-lg-1">

          <div class="data">
            <h2 class="arimo">about us</h2>
            <p>
              In an era of autonomous and digitalized cars, SP40 Restomod LLC was founded in 2023 with a clear purpose: to preserve the soul of analog, hand-crafted machines. Restomods allow the timeless beauty of classic design to coexist with modern performance and reliability. While purists may prefer untouched restorations, we honor history by creating something new—without compromising its legacy.
            </p>
            <p>
              SP40 Restomod specializes in exclusive restomod automobiles, merging exceptional craftsmanship with contemporary engineering. Our mission is to deliver vehicles that blend elegance, emotion, and precision for a driving experience rooted in pure pleasure. Each car is a bespoke piece, crafted for collectors who value rarity, artistry, and authenticity.
            </p>
            <p>
              Design and innovation define SP40’s identity. Every component reflects a fusion of technical mastery and artistic intent, shaping a new aesthetic language for modern enthusiasts. Inspired by the belief that an automobile can be both a machine and a work of art, we create vehicles that are timeless and unmistakably unique.
            </p>
            <p>
              The story begins with the SP40 Speedster—our first expression of this vision. Speedsters have long symbolized freedom, beauty in motion, and emotion in simplicity. The SP40 continues that legacy, where heritage and modern engineering unite in a single sculptural form. Known simply as the SP40, every future variant will preserve this spirit—an enduring emblem of exclusivity and the pure art of driving.
            </p>

            <img src="./img/about-large.webp" class="img-fluid" alt="about us sp40">

          </div>

        </div>
    </section>
    <!-- About Us end -->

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
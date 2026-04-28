<?php include_once 'header.php'; ?>

<!-- Lightbox CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<main id="main">

  <!-- ======= Breadcrumbs ======= -->
  <section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li>Press & Media</li>
      </ol>
      <h2>Press & Media</h2>
    </div>
  </section><!-- End Breadcrumbs -->

  <!-- ======= Press & Media Section ======= -->
  <section id="press-media" class="about section-bg">
    <div class="container" data-aos="fade-up">
      <div class="section-title text-center">
        <h3>Excerpts from Newspaper Published for Global Sanskrit Forum</h3>
      </div>

      <div class="row">
        <?php 
         // First, show newest JPEG images in order: news37, news36, news35, news34 - Yahan se Latest Images section added on hoga
          $new_images = ["news39.JPEG", "news38.JPEG","news37.JPEG", "news36.JPEG", "news35.JPEG", "news34.JPEG"];
          foreach ($new_images as $img) {
              $imgPath = "assets/img/" . $img;
              if (file_exists($imgPath)) {
                  echo '<div class="col-lg-4 col-md-6 col-sm-12 mb-4 text-center">';
                  echo '<a href="' . $imgPath . '" data-lightbox="news-gallery">';
                  echo '<div style="width:100%; height:250px; overflow:hidden; margin:auto; border:1px solid #ddd; border-radius:8px; box-shadow:0 0 6px rgba(0,0,0,0.1);">';
                  echo '<img src="' . $imgPath . '" alt="News Coverage" style="width:100%; height:100%; object-fit:cover;">';
                  echo '</div>';
                  echo '</a>';
                  echo '</div>';
              }
          }
          // Then, show newest JPEG images in order: news33, news32, news31, news30
          $new_images = ["news33.JPEG", "news32.JPEG", "news31.JPEG", "news30.JPEG"];
          foreach ($new_images as $img) {
              $imgPath = "assets/img/" . $img;
              if (file_exists($imgPath)) {
                  echo '<div class="col-lg-4 col-md-6 col-sm-12 mb-4 text-center">';
                  echo '<a href="' . $imgPath . '" data-lightbox="news-gallery">';
                  echo '<div style="width:100%; height:250px; overflow:hidden; margin:auto; border:1px solid #ddd; border-radius:8px; box-shadow:0 0 6px rgba(0,0,0,0.1);">';
                  echo '<img src="' . $imgPath . '" alt="News Coverage" style="width:100%; height:100%; object-fit:cover;">';
                  echo '</div>';
                  echo '</a>';
                  echo '</div>';
              }
          }

          // Then, show existing images from news0.jpeg to news29.jpeg
          for ($i = 0; $i <= 29; $i++) {
              $imgPath = "assets/img/news" . $i . ".jpeg";
              if (file_exists($imgPath)) {
                  echo '<div class="col-lg-4 col-md-6 col-sm-12 mb-4 text-center">';
                  echo '<a href="' . $imgPath . '" data-lightbox="news-gallery">';
                  echo '<div style="width:100%; height:250px; overflow:hidden; margin:auto; border:1px solid #ddd; border-radius:8px; box-shadow:0 0 6px rgba(0,0,0,0.1);">';
                  echo '<img src="' . $imgPath . '" alt="News Coverage" style="width:100%; height:100%; object-fit:cover;">';
                  echo '</div>';
                  echo '</a>';
                  echo '</div>';
              }
          }
        ?>
      </div>

    </div>
  </section><!-- End Press & Media Section -->

</main>

<?php include_once 'footer.php'; ?>

<!-- Lightbox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>




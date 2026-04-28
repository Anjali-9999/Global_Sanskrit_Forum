<?php include_once 'header.php'; ?> 

<style>
  /* Gallery section background */
  #photo-gallery {
    background-color: #f8f9fa;
  }

  /* Container for each image */
  #photo-gallery .gallery-item {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
  }

  #photo-gallery .gallery-item:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 10;
  }

  /* Make images fill container and crop nicely */
  #photo-gallery .gallery-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
  }

  /* Flex container with gap (scoped to gallery only) */
  #photo-gallery .row.g-4 {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    justify-content: center;
  }

  /* Column sizing for gallery only */
  #photo-gallery .col-lg-4, 
  #photo-gallery .col-md-6 {
    flex: 1 1 calc(33.33% - 24px);
    max-width: calc(33.33% - 24px);
  }

  @media (max-width: 992px) {
    #photo-gallery .col-lg-4, 
    #photo-gallery .col-md-6 {
      flex: 1 1 calc(50% - 24px);
      max-width: calc(50% - 24px);
    }
  }

  @media (max-width: 576px) {
    #photo-gallery .col-lg-4, 
    #photo-gallery .col-md-6 {
      flex: 1 1 100%;
      max-width: 100%;
    }
  }
</style>

<main id="main">
  <section id="photo-gallery" class="py-5">
    <div class="container">
      <div class="section-title text-center mb-5">
        <h2>Photo Gallery</h2>
      </div>

      <div class="row g-4">

        <?php
        // Landscape images
        $landscape_images = [
          "sans-img-1.jpeg", "sans-img-2.jpeg", "sans-img-3.jpeg", 
          "sans-img-4.jpeg", "sans-img-5.jpg", "sans-img-6.jpeg",
          "100.jpeg", "101.jpeg", "103.jpeg", "104.jpeg", "105.jpeg"
        ];

        // Portrait images
        $portrait_images = [
          "106.jpeg", "107.jpeg", "108.jpeg", "109.jpeg", "110.jpeg", "111.jpeg", "112.jpeg"
        ];

        function printGalleryImages($images) {
          foreach ($images as $img) {
            echo '<div class="col-lg-4 col-md-6">';
            echo '<a href="assets/img/' . $img . '" class="glightbox gallery-item" data-gallery="gallery">';
            echo '<div class="gallery-item">';
            echo '<img src="assets/img/' . $img . '" alt="Event Image" loading="lazy" />';
            echo '</div>';
            echo '</a>';
            echo '</div>';
          }
        }

        printGalleryImages($landscape_images);
        printGalleryImages($portrait_images);
        ?>
        
      </div>
    </div>
  </section>
</main>

<?php include_once 'footer.php'; ?>






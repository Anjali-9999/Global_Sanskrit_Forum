<?php include_once 'header.php'; ?>  <!-- Include the header -->

<main id="main">
  <section id="video-gallery" class="py-5">
    <div class="container">
      <div class="section-title text-center">
        <h2>Video Gallery</h2>
        <p>Explore the video content of our events</p>
      </div>
      <div class="row">
        <!-- Video 1: Local Video (sans-video.mp4) -->
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="video-embed">
            <video width="100%" controls>
              <source src="assets/img/sans-video.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>

        <!-- Video 2: Embedded YouTube Video -->
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="video-embed">
            <!-- YouTube Embed Code -->
            <iframe width="100%" height="315" src="https://www.youtube.com/embed/7EHyRZD-hpg?si=Wf5pKASVdnZirEd7" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include_once 'footer.php'; ?>  <!-- Include the footer -->


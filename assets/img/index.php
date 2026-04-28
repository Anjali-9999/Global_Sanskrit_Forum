<?php include_once 'header.php'; ?>

<div id="main">
<!-- Swiper Slider Section -->
<div class="swiper mySwiper" style="width:100%; height:450px;">
  <div class="swiper-wrapper">
    <div class="swiper-slide">
      <img src="assets/img/sans-img-3.jpeg" alt="Slide 1" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="swiper-slide">
      <img src="assets/img/sans-img-8.jpeg" alt="Slide 2" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="swiper-slide">
      <img src="assets/img/Screenshot 2025-08-03 033621.png" alt="Slide 3" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="swiper-slide">
      <img src="assets/img/aug-update.jpeg" alt="Slide 4" style="width:100%; height:100%; object-fit:cover;">
    </div>
  </div>

  <!-- Pagination and navigation -->
  <div class="swiper-pagination"></div>
  <div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div>
</div>    

<marquee width="100%" direction="left" height="25px" class="h5"
         onMouseOver="this.stop()" onMouseOut="this.start()"
         style="font-weight: bold; color: maroon; cursor: pointer;">
  <i class="bi bi-caret-right-fill"></i>
  <img src="" width="30" alt="Image" onerror="this.onerror=null; this.remove();">
  Welcome to The Official Website of Global Sanskrit Forum. &nbsp;&nbsp;
  <a href="upcoming_seminar.php" style="color: maroon; text-decoration: ;">
   <i class="bi bi-caret-right-fill"></i> Click here for Upcoming Seminars !!
  </a>
</marquee>



    
<section id="cta" class="cta">
  <div class="container">
    <div class="row">
      <div class="col-md-4 text-center" style="align-self: center; align-items: center;">
        <img src="assets/img/gsf-logo.jpg" class="img-fluid mb-3" alt="">
        <img src="assets/img/final-logo.png" class="img-fluid" alt="Global Sanskrit Forum Logo">
      </div>
      <div class="col-md-8">
        <h4><b><u>Welcome to Global Sanskrit Forum</u></b></h4>
        <p style="text-align: justify; font-size: 18px;">
                        With an aim and vision to revive and promote the timeless relevance of Sanskrit in the modern world 
                        the Global Sanskrit Forum (GSF) was conceived as an academic platform uniting scholars, educators,  
                        and enthusiasts of Sanskrit language and culture. Initiated as a digital forum for intellectual exchange,
                        GSF has since evolved into a dynamic global movement engaged in fostering scholarly dialogue, research,
                        and educational outreach. Since its inception, GSF has remained committed to re-establishing Sanskrit as a 
                        vital medium for knowledge, spirituality, and intercultural understanding worldwide.In addition to its academic
                        endeavors, GSF actively organizes conferences, seminars, and workshops that provide opportunities for meaningful
                        interaction between traditional scholars and modern researchers.The forum publishes journals, books, and 
                        dissemination of invaluable Sanskrit texts. Through collaborations with universities, cultural institutions,
                        and linguistic organizations across the globe, GSF continues to nurture a strong network of individuals
                        dedicated to advancing Sanskrit studies. To further this mission, GSF has also initiated cultural exchange 
                        programs that connect communities across continents, celebrating the shared heritage and philosophical depth of 
                        Sanskrit traditions.Through digital media and multilingual initiatives, the Forum is bridging gaps and making its 
                        resources available to a wider audience.Each effort taken by GSF moves closer to a world where Sanskrit is not just 
                        studied as an ancient language but embraced as a living and evolving treasure of human civilization.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- COUNTER Section -->
<!-- ======= Counter Section ======= -->
<section id="counts" class="counts section-bg">
  <div class="container" data-aos="fade-up">
    <div class="row justify-content-center">

      <div class="col-lg-3 col-md-6 mt-5 mt-md-0 d-flex align-items-center">
        <div class="count-box">
          <i class="bi bi-people"></i>
          <span class="purecounter" data-purecounter-start="0" data-purecounter-end="1000" data-purecounter-duration="1">0</span>
          <p>Members Enrolled</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mt-5 mt-md-0 d-flex align-items-center">
        <div class="count-box">
          <i class="bi bi-journal-richtext"></i>
          <span class="purecounter" data-purecounter-start="0" data-purecounter-end="350" data-purecounter-duration="1">0</span>
          <p>Conferences Conducted</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mt-5 mt-lg-0 d-flex align-items-center">
        <div class="count-box">
          <i class="bi bi-person-check-fill"></i>
          <span class="purecounter" data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1">0</span>
          <p>Resource Persons</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mt-5 mt-lg-0 d-flex align-items-center">
        <div class="count-box">
          <i class="bi bi-clock-history"></i>
          <span class="purecounter" data-purecounter-start="0" data-purecounter-end="500" data-purecounter-duration="1">0</span>
          <p>Active Days</p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- End Counter Section -->

<!-- JavaScript for Counter -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    const target = +counter.getAttribute('data-target');
    const duration = 1000; // 1 second
    const steps = 60; // smoothness
    const increment = target / steps;
    let count = 0;
    let interval = setInterval(() => {
      count += increment;
      if (count >= target) {
        count = target;
        clearInterval(interval);
      }
      counter.innerText = Math.floor(count);
    }, duration / steps);
  });
});
</script>
<!-- End COUNTER -->

<!-- FOCAL AREAS Section -->
<section id="focal-areas" class="counts">
  <div class="container">
    <div class="row gy-4 gx-4">
      <h2 style="font-weight: 600; font-size: 28px; margin-bottom: 40px; color: #454; text-align: center;">
        Focal Areas
      </h2>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-book"></i>
          <p><strong>Comparative Study of Classical Languages and Sanskrit</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-globe2"></i>
          <p><strong>Sanskrit and Computational Linguistics</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-heart"></i>
          <p><strong>Translation and Interpretation of Sanskrit Classics</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-chat-dots"></i>
          <p><strong>Manuscriptology and Preservation of Sanskrit Texts</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-globe"></i>
          <p><strong>Sanskrit Grammar and Linguistics (Vyākaraṇa)</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-chat-dots-fill"></i>
          <p><strong>Indian Philosophy and Darśana Traditions</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-journal-text"></i>
          <p><strong>Sanskrit Poetics and Aesthetics (Sāhitya and Alaṅkāra)</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-map"></i>
          <p><strong>Vedic Literature and Interpretation</strong></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
        <div class="count-box text-center">
          <i class="bi bi-translate"></i>
          <p><strong>Ancient Indian Sciences in Sanskrit Texts (Āyurveda, Jyotiṣa) etc.</strong></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include_once 'footer.php'; ?>





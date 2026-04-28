<?php include 'header.php'; ?>

<main id="main">
  <section class="py-5">
    <div class="container">
      <div class="section-title text-center mb-5">
        <h2 style="color: #b97100;">Delhi Prant Office Members</h2>
        <p class="text-muted">Global Sanskrit Forum – Delhi</p>
      </div>

      <div class="row justify-content-center g-4">
        
        <!-- Prof. Daya Shankar Tiwari -->
        <div class="col-md-6">
          <div class="profile-card p-4 h-100">
            <div class="text-center">
              <a href="assets/img/delhi.jpeg" class="glightbox" data-title="Prof. Daya Shankar Tiwari">
                <img src="assets/img/delhi.jpeg" alt="Prof. Daya Shankar Tiwari" class="img-fluid profile-img rounded-circle mb-3">
              </a>
              <h5 class="profile-name">Prof. Daya Shankar Tiwari</h5>
              <p class="profile-role">President, Global Sanskrit Forum, Delhi Prant</p>
              <p class="profile-info">Professor, Department of Sanskrit, University of Delhi</p>
              <p class="profile-special"><strong>Specialisation:</strong> Sahitya & Vaidik Mathematics</p>
            </div>
          </div>
        </div>

        <!-- Prof. Jawahar Lal -->
        <div class="col-md-6">
          <div class="profile-card p-4 h-100">
            <div class="text-center">
              <a href="assets/img/delhi2.jpg" class="glightbox" data-title="Prof. Jawahar Lal">
                <img src="assets/img/delhi2.jpg" alt="Prof. Jawahar Lal" class="img-fluid profile-img rounded-circle mb-3">
              </a>
              <h5 class="profile-name">Prof. Jawahar Lal</h5>
              <p class="profile-role">Vice-President, Global Sanskrit Forum, Delhi Prant</p>
              <p class="profile-info">Professor, Dept. of Sarvadarshan, Shree Lal Bahadur Shastri National Sanskrit University, New Delhi</p>
              <p class="profile-special"><strong>Specialisation:</strong> Sarvadarshan</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>

<!-- Lightbox JS -->
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script>
  const lightbox = GLightbox({ selector: '.glightbox' });
</script>

<!-- Custom Styling -->
<style>
  .profile-card {
    background: #fdf6f0; /* soft cream */
    border: 1px solid #f3e6d8;
    border-radius: 15px;
    transition: box-shadow 0.3s;
    color: #333;
  }

  .profile-img {
    max-width: 160px;
    height: 160px;
    object-fit: cover;
    border: 4px solid #eee;
    transition: transform 0.3s, border-color 0.3s;
  }

  .profile-card:hover .profile-img {
    transform: scale(1.07);
    border-color: #b97100;
  }

  .profile-name {
    font-size: 20px;
    font-weight: bold;
    color: #b97100;
  }

  .profile-role,
  .profile-info,
  .profile-special {
    font-size: 15px;
    color: #4b4b4b;
    font-weight: 600;
    line-height: 1.5;
  }

  .profile-special strong {
    color: #b97100;
  }
</style>






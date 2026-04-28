<?php include_once 'header.php'; ?>

<style>
  /* Container Styling */
  .content-box {
    background-color: #ffffff;
    padding: 30px 35px;
    border-radius: 12px;
    margin: 40px auto;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    max-width: 700px;
    text-align: left;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: box-shadow 0.3s ease;
  }

  .content-box:hover {
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
  }

  /* Main Title */
  .section-title {
    font-family: 'Georgia', serif;
    font-weight: bold;
    color: #2c2c2c;
    font-size: 36px;
    text-align: center;
    margin-top: 50px;
    margin-bottom: 10px;
  }

  /* Subtitle */
  .section-subtitle {
    font-size: 18px;
    text-align: center;
    color: #666;
    margin-bottom: 35px;
  }

  /* Decorative Divider */
  hr.title-divider {
    width: 90px;
    border: 2px solid #cc8800;
    border-radius: 2px;
    margin: 0 auto 45px;
  }

  /* Contact Info Styling */
  .contact-info {
    font-size: 18px;
    line-height: 1.8;
    color: #333;
  }

  .contact-info p {
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    transition: color 0.3s ease;
    cursor: default;
  }

  .contact-info p:hover {
    color: #cc8800;
  }

  .contact-info i {
    color: #cc8800;
    margin-right: 12px;
    font-size: 20px;
    transition: transform 0.3s ease, color 0.3s ease;
  }

  .contact-info p:hover i {
    transform: scale(1.2);
    color: #000;
  }

  .contact-info strong {
    font-weight: 600;
    margin-right: 5px;
  }
</style>

<main id="main">
  <div class="container">
    <!-- Page Heading -->
    <h1 class="section-title">Contact Us</h1>
    <p class="section-subtitle">Get in touch with the Global Sanskrit Forum</p>
    <hr class="title-divider">

    <!-- Contact Info Box -->
    <section class="content-box">
      <div class="contact-info">
        <p><i class="bi bi-geo-alt-fill"></i><strong>Address:</strong> Biscomaun Bhawan, Gandhi Maidan, Patna, Bihar – 800001</p>
        <p><i class="bi bi-telephone-fill"></i><strong>Phone:</strong> +91 87895 07760</p>
      </div>
    </section>
  </div>
</main>

<?php include_once 'footer.php'; ?>
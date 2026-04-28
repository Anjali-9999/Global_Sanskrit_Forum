<?php include_once 'header.php'; ?>

<main id="main">
  <section id="states-office-members" class="py-5">
    <div class="container">
      <div class="section-title text-center">
        <h2>States Office Members</h2>
        <p>Meet the Office Members of Each State</p>
      </div>

      <div class="row gy-4 justify-content-center">
        <?php
        $states = [
          "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh", 
          "Goa", "Gujarat", "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka", 
          "Kerala", "Madhya Pradesh", "Maharashtra", "Manipur", "Meghalaya", "Mizoram", 
          "Nagaland", "Odisha", "Punjab", "Rajasthan", "Sikkim", "Tamil Nadu", "Telangana", 
          "Tripura", "Uttar Pradesh", "Uttarakhand", "West Bengal"
        ];

        foreach ($states as $state) {
          $slug = strtolower(str_replace(' ', '-', $state)) . '.php';
          echo '<div class="col-lg-3 col-md-4 col-sm-6 text-center">
                  <a href="' . $slug . '" style="text-decoration: none; color: inherit;">
                    <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-center">
                      <h5 class="card-title mb-0">' . $state . '</h5>
                      
                    </div>
                  </div>
                  </a>
                </div>';
        }
        ?>
      </div>
    </div>
  </section>
</main>

<?php include_once 'footer.php'; ?>




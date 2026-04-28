<?php 
 include_once 'header.php'; 
?>

<main id="main">

    <!-- Commented-out section for breadcrumbs -->
    <?php // <section id="breadcrumbs" class="breadcrumbs">
    //   <div class="container">
    //     <ol>
    //       <li><a href="index.html">Home</a></li>
    //       <li>Membership</li>
    //       <li>Life Membership</li>
    //     </ol>
    //     <h2>Life Membership</h2>
    //   </div>
    // </section><!-- End Breadcrumbs --> ?>

<main id="main">

    <!-- Interactive, Professional Message Section -->
    <section id="update-message" class="update-message">
        <div class="container">
            <h2 class="interactive-message">Will be Updated Soon!!</h2>
        </div>
    </section>

<main id="main">

    <!-- Professional, Interactive Message Section -->
    <section id="update-message" class="update-message">
        <div class="container">
            <h2 class="interactive-message">We will be back soon with more Info. Thank YOU :)</h2>
        </div>
    </section>

</main>

<?php  include_once 'footer.php'; ?>

<style>
    /* Basic styling for the interactive message */
    .interactive-message {
        font-size: 36px; /* Larger font for prominence */
        font-weight: 600; /* Semi-bold for a professional feel */
        text-align: center;
        color: #333; /* Neutral starting color */
        opacity: 0; /* Initially invisible for fade-in effect */
        transform: scale(0.95); /* Start slightly scaled down */
        transition: all 1s ease; /* Smooth transition for all properties */
        animation: fadeIn 1.5s ease-out forwards, scaleUp 1s ease-out forwards, colorChange 5s ease-in-out infinite;
    }

    /* Fade-in animation for the message */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    /* Scale-up animation when the page loads */
    @keyframes scaleUp {
        0% {
            transform: scale(0.95);
        }
        100% {
            transform: scale(1);
        }
    }

    /* Smooth color change animation */
    @keyframes colorChange {
        0% {
            color: #333; /* Initial dark neutral color */
        }
        25% {
            color: #007BFF; /* Soft professional blue */
        }
        50% {
            color: #28a745; /* Subtle green */
        }
        75% {
            color: #ff9900; /* Warm yellow-orange */
        }
        100% {
            color: #333; /* Return to neutral */
        }
    }
</style>
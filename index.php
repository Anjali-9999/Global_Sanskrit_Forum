<?php include('db_connect.php'); ?>
<?php include_once 'header.php'; ?>


<div id="main">
  
 <!-- ===== SWIPER HERO ===== -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>

:root{
  --hero-h:560px;
  --frame-radius:10px;
}

/* hero */
.hero-swiper{
  position:relative;
  width:100%;
  height:var(--hero-h);
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
}

/* blurred background */
.hero-swiper::before{
  content:"";
  position:absolute;
  inset:0;
  background-image:var(--bg);
  background-size:cover;
  background-position:center;
  filter:blur(12px);
  transform:scale(1.05);
  z-index:0;
}

/* swiper */
.hero-swiper .swiper{
  width:100%;
  height:100%;
  z-index:2;
}

.swiper-slide{
  display:flex;
  align-items:center;
  justify-content:center;
}

/* frame */
.slide-frame{
  width:90%;
  max-width:850px;
  height:85%;
  border:8px solid #fff;
  border-radius:var(--frame-radius);
  overflow:hidden;
  box-shadow:0 20px 60px rgba(0,0,0,.35);
  background:#fff;
  position:relative;
  transition:.6s;
}

/* hover animation */
.slide-frame:hover{
  transform:scale(1.03);
}

/* image */
.slide-frame img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  transition:transform 1s ease;
}

.slide-frame:hover img{
  transform:scale(1.08);
}

/* caption */
.slide-caption{
  position:absolute;
  bottom:0;
  width:100%;
  padding:10px;

  background:linear-gradient(
    to top,
    rgba(0,0,0,0.8),
    rgba(0,0,0,0.3),
    transparent
  );

  color:#ffd700;
  font-size:18px;
  font-weight:700;
  text-align:center;

  font-family:"Noto Serif Devanagari", serif;
  text-shadow:0 0 6px rgba(255,215,0,.8);
}

/* arrows */
.swiper-button-next,
.swiper-button-prev{
  color:#7b1e1e;
}

/* responsive */
@media(max-width:900px){
  :root{--hero-h:420px;}
}

@media(max-width:600px){
  :root{--hero-h:300px;}

  .slide-frame{
    width:95%;
    height:80%;
    border-width:6px;
  }

  .slide-caption{
    font-size:14px;
  }
}

</style>


<!-- HERO -->
<div class="hero-swiper" id="heroSwiper">

<div class="swiper myHeroSwiper">

<div class="swiper-wrapper">

<!-- SLIDE -->
<div class="swiper-slide" data-bg="assets/img/L4.JPG">
<div class="slide-frame">

<img src="assets/img/L4.JPG">

<div class="slide-caption">
Lucknow University Conference Hall
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/bali6.jpeg">
<div class="slide-frame">

<img src="assets/img/bali6.jpeg">

<div class="slide-caption">
Bali International Sanskrit Conference
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L11.JPG">
<div class="slide-frame">

<img src="assets/img/L11.JPG">

<div class="slide-caption">
तृतीय वैश्विक विदुषी सम्मेलन 2026  प्रो. कपिल मेहता  USA(प्रसिद्ध साइंसटिस्ट)
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/sans-img-9.jpeg">
<div class="slide-frame">

<img src="assets/img/sans-img-9.jpeg">

<div class="slide-caption">
International Sanskrit Scholars Meet
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/sans-img-3.jpeg">
<div class="slide-frame">

<img src="assets/img/sans-img-3.jpeg">

<div class="slide-caption">
Vidushi Conference Cultural Session
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/l1.JPG">
<div class="slide-frame">

<img src="assets/img/l1.JPG">

<div class="slide-caption">
Global Sanskrit Forum Seminar
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L7.JPG">
<div class="slide-frame">

<img src="assets/img/L7.JPG">

<div class="slide-caption">
तृतीय वैश्विक विदुषी सम्मेलन 2026
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L8.JPG">
<div class="slide-frame">

<img src="assets/img/L8.JPG">

<div class="slide-caption">
तृतीय वैश्विक विदुषी सम्मेल - न 2026          
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L2.JPG">
<div class="slide-frame">

<img src="assets/img/L2.JPG">

<div class="slide-caption">
तृतीय वैश्विक विदुषी सम्मेलन 2026
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L3.JPG">
<div class="slide-frame">

<img src="assets/img/L3.JPG">

<div class="slide-caption">
Sanskrit Knowledge Tradition Event तृतीय वैश्विक विदुषी सम्मेलन 2026
</div>

</div>
</div>


<div class="swiper-slide" data-bg="assets/img/L14.jpg">
<div class="slide-frame">

<img src="assets/img/L14.jpg">

<div class="slide-caption">
Global Sanskrit Forum Conference तृतीय वैश्विक विदुषी सम्मेलन 2026
</div>

</div>
</div>



</div>

<div class="swiper-pagination"></div>
<div class="swiper-button-prev"></div>
<div class="swiper-button-next"></div>

</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

const hero = document.getElementById("heroSwiper");

function updateBG(swiper){
const active = swiper.slides[swiper.activeIndex];
const bg = active.getAttribute("data-bg");
hero.style.setProperty("--bg",`url('${bg}')`);
}

const swiper = new Swiper(".myHeroSwiper",{

loop:true,
autoplay:{delay:4000,disableOnInteraction:false},
speed:900,

pagination:{
el:".swiper-pagination",
clickable:true
},

navigation:{
nextEl:".swiper-button-next",
prevEl:".swiper-button-prev"
},

on:{
init:updateBG,
slideChange:updateBG
}

});

</script>

<!-- ===== END HERO ===== -->


<!-- ===== VIDUSHI CONFERENCE HIGHLIGHT ===== -->

<style>
.vidushi-highlight{
  max-width:1100px;
  margin:50px auto;
  padding:35px 30px;
  background:linear-gradient(135deg,#fff8f2,#fff1e6);
  border-left:6px solid #7b1e1e;
  border-radius:14px;
  box-shadow:0 15px 40px rgba(0,0,0,.12);
}

.vidushi-title{
  font-size:26px;
  font-weight:800;
  color:#7b1e1e;
  margin-bottom:15px;
}

.vidushi-text{
  font-size:16px;
  line-height:1.8;
  color:#333;
  text-align:justify;
}

.vidushi-text strong{
  color:#7b1e1e;
}

@media(max-width:600px){
  .vidushi-title{font-size:20px;}
  .vidushi-text{font-size:15px;}
}
</style>


<section class="vidushi-highlight">

<h2 class="vidushi-title">
तृतीय वैश्विक विदुषी सम्मेलन 2026
</h2>

<p class="vidushi-text">

<strong>तृतीय वैश्विक विदुषी सम्मेलन 2026</strong> का सफल आयोजन 
<strong>7–8 मार्च 2026</strong> को <strong>मालवीय हॉल, लखनऊ विश्वविद्यालय</strong>, 
लखनऊ (ऑफलाइन) तथा <strong>9–11 मार्च 2026</strong> को ऑनलाइन माध्यम से सम्पन्न हुआ।  
यह सम्मेलन <strong>“शक्ति अपनी पूर्णकला में स्फुरित”</strong> विषय पर आयोजित किया गया।

यह कार्यक्रम <strong>विदुषी समूह, ग्लोबल संस्कृत फोरम</strong> तथा 
<strong>संस्कृत एवं प्राकृत भाषा विभाग, लखनऊ विश्वविद्यालय</strong> सहित कई प्रतिष्ठित संस्थानों के 
संयुक्त तत्वावधान में सम्पन्न हुआ।

इस सम्मेलन में:

• <strong>4 विश्वविद्यालयों के कुलपति</strong> उपस्थित रहे  
• <strong>360 से अधिक शोधपत्र</strong> प्रस्तुत किए गए  
• <strong>15 से अधिक देशों</strong> के विद्वानों ने सहभागिता की  
• <strong>5 पुस्तकों</strong> तथा <strong>अस्मिता मैगज़ीन (मार्च अंक)</strong> का लोकार्पण हुआ  

सांस्कृतिक संध्या में <strong>फूलों की होली</strong> का शुभारम्भ 
<strong>डॉ. भीमराव आंबेडकर विश्वविद्यालय, आगरा</strong> के कुलपति द्वारा किया गया।

यह सम्मेलन <strong>नारी-शक्ति, भारतीय ज्ञान परम्परा और वैश्विक विद्वत् संवाद</strong> को एक सशक्त मंच प्रदान करता है।

ज्ञान, शोध और सांस्कृतिक उन्नयन में रुचि रखने वाली प्रत्येक महिला—  
चाहे वह गृहिणी हो, प्रोफेशनल, छात्रा या किसी भी आयु-वर्ग से हो—  
<strong>ग्लोबल संस्कृत फोरम एवं विदुषी समूह</strong> से जुड़ सकती है।

संस्कृत का पूर्वज्ञान आवश्यक नहीं है;  
<strong>ज्ञान के उद्देश्य से जुड़ने की इच्छाशक्ति ही पर्याप्त है।</strong>

<br><br>

<strong>प्रत्येक विदुषी का ग्लोबल संस्कृत फोरम एवं विदुषी समूह में हार्दिक स्वागत है।</strong>

</p>

</section>

<!-- ===== END ===== -->

 

<!-- ===== LATEST NEWS / ANNOUNCEMENTS SECTION ===== -->

<style>
.news-section{
  padding:70px 20px;
  background:#ffffff;
}

.news-title{
  text-align:center;
  font-size:34px;
  font-weight:800;
  color:#7b1e1e;
  margin-bottom:30px;
}

/* ticker */
.news-ticker{
  max-width:1100px;
  margin:0 auto 40px auto;
  overflow:hidden;
  border-radius:12px;
  background:linear-gradient(90deg,#7b1e1e,#c0392b);
  color:#fff;
}

.ticker-track{
  display:flex;
  gap:60px;
  white-space:nowrap;
  padding:12px 20px;
  animation:tickerMove 18s linear infinite;
  font-weight:600;
}

@keyframes tickerMove{
  from{ transform:translateX(100%); }
  to{ transform:translateX(-100%); }
}

/* cards grid */
.news-grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:22px;
}

.news-card{
  background:#fff;
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 15px 40px rgba(0,0,0,.12);
  transition:.4s ease;
  transform:translateY(25px);
  opacity:0;
}

.news-card.visible{
  transform:translateY(0);
  opacity:1;
}

.news-card:hover{
  transform:translateY(-6px);
  box-shadow:0 25px 60px rgba(0,0,0,.18);
}

.news-img{
  height:160px;
  overflow:hidden;
}

.news-img img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .6s ease;
}

.news-card:hover img{
  transform:scale(1.08);
}

.news-body{
  padding:18px;
}

.news-date{
  font-size:13px;
  color:#c0392b;
  font-weight:700;
  margin-bottom:6px;
}

.news-text{
  font-size:15px;
  color:#333;
  line-height:1.6;
  margin-bottom:12px;
}

.news-link{
  font-size:13px;
  font-weight:700;
  color:#7b1e1e;
  text-decoration:none;
}

.news-link:hover{
  text-decoration:underline;
}

/* mobile */
@media(max-width:600px){
  .news-title{ font-size:26px; }
}
</style>


<section class="news-section" id="news">

  <h2 class="news-title">Latest News, Announcements & Upcoming Conferences</h2>

  <!-- ===== TICKER ===== -->
  <!-- ===== CLICKABLE NEWS TICKER ===== -->
<style>
.news-ticker{
  max-width:1100px;
  margin:0 auto 40px auto;
  overflow:hidden;
  border-radius:12px;
  background:linear-gradient(90deg,#7b1e1e,#c0392b);
}

.ticker-track{
  display:flex;
  gap:60px;
  white-space:nowrap;
  padding:12px 20px;
  animation:tickerMove 18s linear infinite;
}

.ticker-track a{
  color:#fff;
  font-weight:600;
  text-decoration:none;
  transition:.8s;
}

.ticker-track a:hover{
  text-decoration:underline;
  opacity:.9;
}

@keyframes tickerMove{
  from{ transform:translateX(100%); }
  to{ transform:translateX(-100%); }
}
</style>




<div class="news-ticker">
  <div class="ticker-track">
      
      <p>📢 <a href='https://us06web.zoom.us/j/81246847318?pwd=63H0zX4RP5r8StG4rlupvmVWo98bOs.1'>एक दिवसीय राष्ट्रीय ई-संगोष्ठी - राजस्थान प्रान्त</a></p><p>📢 <a href='https://us06web.zoom.us/j/84446628005?pwd=vrkuKBSx2qhrdb9gWtCQQBMpvuHiIb.1'>विदुषी समूह उत्तर प्रदेश प्रान्त द्वारा आयोजित एक दिवसीय अंतर्राष्ट्रीय ई-संगोष्ठी में सादर आमन्त्रित हैं।* *विषय:* भारतीय ज्ञान परम्परा में ज्ञान की अवधारणा</a></p><p>📢 <a href='https://us06web.zoom.us/j/88935859289?pwd=FUbgEERqB4UY6exOk5bObRJcQRU8gP.1'>ग्लोबल संस्कृत फोरम द्वारा आयोजित एक दिवसीय राष्ट्रीय ई-संगोष्ठी में सादर आमन्त्रित हैं</a></p><p>📢 <a href='https://globalsanskritforum.org/'>Vidushi Samooh, Delhi Prant  One Day National Webinar  Topic: धर्मशास्त्रों में मानवाधिकारों की अवधारणा</a></p>      
      <a href="https://forms.gle/C7GS4Ci1TFRMkb8CA" target="_blank">
      📢 संस्कृत विभाग, उलुबेरिया कॉलेज (IQAC) एवं ग्लोबल संस्कृत फोरम - पश्चिम बंगाल प्रान्त द्वारा आयोजित एकदिवसीय अंतरराष्ट्रीय संगोष्ठीRegistration Link 
    </a>



    <a href="https://chat.whatsapp.com/LTK3D9BOqIA1kEIByD8znj" target="_blank">
      📢 Join official WhatsApp study groups for updates
    </a>

  </div>
</div>
<!-- ===== END TICKER ===== -->


  <!-- ===== NEWS CARDS ===== -->
  <div class="news-grid">
      
        
         <!-- EVENT 2 -->
     <div class="news-card"><div class="news-img"><img src="uploads/1775810866WhatsApp Image 2026-04-10 at 12.48.05 PM.jpeg" alt=""></div><div class="news-body"><div class="news-date">Date: 11.04.2026 Time: 06:00 P.M.</div><div class="news-text">Vidushi Samooh, Delhi Prant  One Day National Webinar  Topic: धर्मशास्त्रों में मानवाधिकारों की अवधारणा</div><a href="https://globalsanskritforum.org/" class="news-link">Read More →</a></div></div><div class="news-card"><div class="news-img"><img src="uploads/1775629185WhatsApp Image 2026-04-08 at 9.23.07 AM.jpeg" alt=""></div><div class="news-body"><div class="news-date">Date: 08/04/2026 Time: 06.00 Evening</div><div class="news-text">ग्लोबल संस्कृत फोरम द्वारा आयोजित एक दिवसीय राष्ट्रीय ई-संगोष्ठी में सादर आमन्त्रित हैं</div><a href="https://us06web.zoom.us/j/88935859289?pwd=FUbgEERqB4UY6exOk5bObRJcQRU8gP.1" class="news-link">Read More →</a></div></div><div class="news-card"><div class="news-img"><img src="uploads/1775324997FB_IMG_1775324374389.jpg" alt=""></div><div class="news-body"><div class="news-date">April 7</div><div class="news-text">विदुषी समूह उत्तर प्रदेश प्रान्त द्वारा आयोजित एक दिवसीय अंतर्राष्ट्रीय ई-संगोष्ठी में सादर आमन्त्रित हैं।* *विषय:* भारतीय ज्ञान परम्परा में ज्ञान की अवधारणा</div><a href="https://us06web.zoom.us/j/84446628005?pwd=vrkuKBSx2qhrdb9gWtCQQBMpvuHiIb.1" class="news-link">Read More →</a></div></div><div class="news-card"><div class="news-img"><img src="uploads/1774081834GSF RJ 22 03 2026_20260321_135958_0000.png" alt=""></div><div class="news-body"><div class="news-date">22 MAR 2026</div><div class="news-text">एक दिवसीय राष्ट्रीय ई-संगोष्ठी - राजस्थान प्रान्त</div><a href="https://us06web.zoom.us/j/81246847318?pwd=63H0zX4RP5r8StG4rlupvmVWo98bOs.1" class="news-link">Read More →</a></div></div>
    <div class="news-card">
      <div class="news-img">
        <img src="assets/img/L4.JPG" alt="">
      </div>
      <div class="news-body">
        <div class="news-date">March 2026</div>
        <div class="news-text">Third Global Vidushi Conference 7th and 8th March - Lucknow , Five‑day international conference bringing together Sanskrit scholars and researchers worldwide.</div>
        <a href="https://drive.google.com/drive/folders/1wdS45qppI_1aWxpbpsjvkEjEH4taiP-o?usp=drive_link" class="news-link">Photo Gallery →</a>
      </div>
    </div>

    <div class="news-card">
      <div class="news-img">
        <img src="assets/img/sans-img-9.jpeg" alt="">
      </div>
      <div class="news-body">
        <div class="news-date">January 2026</div>
        <div class="news-text">International conference exploring global perspectives of Indian knowledge systems.</div>
        <a href="#" class="news-link">Read More →</a>
      </div>
    </div>

   
  </div>
</section>


<script>
/* reveal animation */
const newsCards = document.querySelectorAll(".news-card");

const newsObserver = new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      entry.target.classList.add("visible");
    }
  });
},{threshold:.2});

newsCards.forEach(card=> newsObserver.observe(card));
</script>

<!-- ===== END NEWS SECTION ===== -->


<!-- ===== ASMItAA + SHLOK SECTION START ===== -->

<style>
/* ===== ASMItAA BANNER ===== */
.asmitaa-banner{
  width:100%;
  margin:30px 0 10px 0;
  padding:16px 15px;
  text-align:center;

  background:linear-gradient(90deg,#ffd700,#ffb347,#ffd700);
  color:#5a0000;

  font-size:18px;
  font-weight:700;
  letter-spacing:.5px;

  border-radius:12px;
  box-shadow:0 8px 25px rgba(0,0,0,.25);

  animation:blinkGlow 2s infinite;
}

.asmitaa-banner a{
  color:#5a0000;
  text-decoration:none;
  display:block;
}

/* icon animation */
.asmitaa-banner .icon{
  margin-right:10px;
  display:inline-block;
  animation:pulse 1.5s infinite;
}

@keyframes pulse{
  0%{ transform:scale(1); }
  50%{ transform:scale(1.3); }
  100%{ transform:scale(1); }
}

@keyframes blinkGlow{
  0%,100%{
    box-shadow:0 0 10px rgba(255,215,0,0.6);
  }
  50%{
    box-shadow:0 0 25px rgba(255,215,0,1);
  }
}

/* hover */
.asmitaa-banner:hover{
  transform:translateY(-3px);
  background:linear-gradient(90deg,#ffb347,#ffd700,#ffb347);
}

/* ===== SHLOK STRIP ===== */
.shlok-strip{
  width:100%;
  background:linear-gradient(90deg,#ff9933,#7b1e1e);
  color:#fff;
  text-align:center;
  padding:14px 18px;
  font-family:"Noto Serif Devanagari", serif;
  border-radius:10px;
  box-shadow:0 2px 12px rgba(0,0,0,.18);
}

.shlok-text{
  font-size:18px;
  font-weight:600;
  animation:fadeSlide 1s ease;
}

.shlok-meaning{
  font-size:15px;
  margin-top:8px;
  opacity:.9;
}

/* animation */
@keyframes fadeSlide{
  from{opacity:0; transform:translateY(8px);}
  to{opacity:1; transform:translateY(0);}
}

/* mobile */
@media(max-width:600px){
  .asmitaa-banner{
    font-size:14px;
    padding:12px;
  }
  .shlok-text{font-size:16px;}
  .shlok-meaning{font-size:13px;}
}
</style>


<!-- ===== ASMItAA BANNER ===== -->
<div class="asmitaa-banner">
  <a href="https://asmitaa.co.in" target="_blank">
    <span class="icon">🕉️</span>
ASMITAA
भारतीय ज्ञान परंपरा आधारित पत्रिका
Indian Knowledge Systems (IKS) based Magazine— Visit Website - Click Here -  <strong>asmitaa.co.in</strong>
  </a>
</div>

<!-- ===== SHLOK STRIP ===== -->
<div class="shlok-strip">
  <div class="shlok-meaning" id="shlokMeaning"></div>
</div>


<script>
// ===== SHLOK LIST =====
const shloks = [
{
text:"कर्मण्येवाधिकारस्ते मा फलेषु कदाचन।",
meaning:"तुम्हारा अधिकार केवल कर्म करने में है, फल में नहीं।"
},
{
text:"विद्या ददाति विनयं विनयाद् याति पात्रताम्।",
meaning:"विद्या विनम्रता देती है और विनम्रता से पात्रता आती है।"
},
{
text:"सर्वे भवन्तु सुखिनः सर्वे सन्तु निरामयाः।",
meaning:"सब सुखी हों, सब निरोग हों।"
},
{
text:"न हि ज्ञानेन सदृशं पवित्रमिह विद्यते।",
meaning:"इस संसार में ज्ञान के समान पवित्र कुछ नहीं।"
}
];

let i = 0;

function changeShlok(){
  document.getElementById("shlokText").textContent = shloks[i].text;
  document.getElementById("shlokMeaning").textContent = shloks[i].meaning;

  i = (i + 1) % shloks.length;
}

setInterval(changeShlok, 5000);
changeShlok();
</script>

<!-- ===== ASMItAA + SHLOK SECTION END ===== -->


<!-- ===== SANSKRIT SHLOK STRIP ===== -->
<style>
.shlok-strip{
  width:100%;
  background:linear-gradient(90deg,#ff9933,#7b1e1e);
  color:#fff;
  text-align:center;
  padding:10px 15px;
  font-family:"Noto Serif Devanagari", serif;
  box-shadow:0 2px 12px rgba(0,0,0,.18);
  overflow:hidden;
}

.shlok-text{
  font-size:16px;
  font-weight:600;
  animation:fadeSlide 1s ease;
}

.shlok-meaning{
  font-size:20px;
  margin-top:16px;
  opacity:.9;
}

/* animation */
@keyframes fadeSlide{
  from{opacity:0; transform:translateY(8px);}
  to{opacity:1; transform:translateY(0);}
}

/* mobile */
@media(max-width:600px){
  .shlok-text{font-size:16px;}
  .shlok-meaning{font-size:13px;}
}
</style>

<div class="shlok-strip">
  <div class="shlok-text" id="shlokText">Please Wait...</div>
  <div class="shlok-meaning" id="shlokMeaning"></div>
</div>

<script>
// ===== श्लोक सूची =====
const shloks = [
{
text:"कर्मण्येवाधिकारस्ते मा फलेषु कदाचन।",
meaning:"तुम्हारा अधिकार केवल कर्म करने में है, फल में नहीं।"
},
{
text:"विद्या ददाति विनयं विनयाद् याति पात्रताम्।",
meaning:"विद्या विनम्रता देती है और विनम्रता से पात्रता आती है।"
},
{
text:"सर्वे भवन्तु सुखिनः सर्वे सन्तु निरामयाः।",
meaning:"सब सुखी हों, सब निरोग हों।"
},
{
text:"न हि ज्ञानेन सदृशं पवित्रमिह विद्यते।",
meaning:"इस संसार में ज्ञान के समान पवित्र कुछ नहीं।"
}
];

let i = 0;

function changeShlok(){
  document.getElementById("shlokText").textContent = shloks[i].text;
  document.getElementById("shlokMeaning").textContent = shloks[i].meaning;

  i = (i + 1) % shloks.length;
}

// हर 10 सेकंड में बदलें
setInterval(changeShlok, 5000);
changeShlok();
</script>
<!-- ===== END SHLOK STRIP ===== -->


<!-- ================= PREMIUM CTA (BIG LOGO FINAL) ================= -->
<section id="cta" class="cta-premium">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Logos -->
      <div class="col-md-4 text-center cta-logos">
        <!-- BIGGER like original -->
        <img src="assets/img/gsf-logo.jpg" class="img-fluid mb-3 logo-main" alt="">
        <img src="assets/img/logo.png" class="img-fluid logo-sub" alt="Global Sanskrit Forum Logo">
      </div>

      <!-- Right Content -->
      <div class="col-md-8">
        <div class="cta-card">

          <h4 class="cta-title">Welcome to Global Sanskrit Forum</h4>

          <p class="cta-text">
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
  </div>
</section>




<!-- ===== END EVENTS SECTION ===== -->


<!-- COUNTER Section -->
<!-- ===== COLORFUL ANIMATED COUNTER SECTION ===== -->
<style>
#counts.color-counts{
  padding:60px 20px;
  background:linear-gradient(135deg,#fdfbfb,#ebedee);
}

/* grid */
.color-counts .counts-grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:22px;
}

/* card */
.color-counts .count-box{
  position:relative;
  padding:28px 20px;
  border-radius:18px;
  color:#fff;
  text-align:center;
  overflow:hidden;
  transform:translateY(30px) scale(.95);
  opacity:0;
  transition:all .6s ease;
  box-shadow:0 15px 40px rgba(0,0,0,.12);
}

/* gradient colors for each card */
.color-counts .count-box:nth-child(1){ background:linear-gradient(135deg,#ff7a18,#ffb347); }
.color-counts .count-box:nth-child(2){ background:linear-gradient(135deg,#6a11cb,#2575fc); }
.color-counts .count-box:nth-child(3){ background:linear-gradient(135deg,#11998e,#38ef7d); }
.color-counts .count-box:nth-child(4){ background:linear-gradient(135deg,#ff416c,#ff4b2b); }

/* visible animation */
.color-counts .count-box.visible{
  transform:translateY(0) scale(1);
  opacity:1;
}

/* glow hover */
.color-counts .count-box:hover{
  transform:translateY(-6px) scale(1.03);
  box-shadow:0 20px 60px rgba(0,0,0,.25);
}

/* icon */
.color-counts .count-box i{
  font-size:34px;
  margin-bottom:12px;
  display:inline-block;
  animation:floatIcon 3s ease-in-out infinite;
}

/* floating icon animation */
@keyframes floatIcon{
  0%,100%{ transform:translateY(0); }
  50%{ transform:translateY(-6px); }
}

/* number */
.color-counts .count-num{
  font-size:38px;
  font-weight:800;
  letter-spacing:1px;
  margin:6px 0;
}

/* label */
.color-counts .count-label{
  font-size:15px;
  opacity:.95;
}

/* mobile */
@media(max-width:520px){
  .color-counts .count-num{ font-size:28px; }
}
</style>


<section id="counts" class="color-counts">
  <div class="counts-grid">

    <div class="count-box" data-delay="0">
      <i class="bi bi-people"></i>
      <div class="count-num" data-target="1000">0</div>
      <div class="count-label">Members Enrolled</div>
    </div>

    <div class="count-box" data-delay="100">
      <i class="bi bi-journal-richtext"></i>
      <div class="count-num" data-target="350">0</div>
      <div class="count-label">Conferences Conducted</div>
    </div>

    <div class="count-box" data-delay="200">
      <i class="bi bi-person-check-fill"></i>
      <div class="count-num" data-target="150">0</div>
      <div class="count-label">Resource Persons</div>
    </div>

    <div class="count-box" data-delay="300">
      <i class="bi bi-clock-history"></i>
      <div class="count-num" data-target="500">0</div>
      <div class="count-label">Active Days</div>
    </div>

  </div>
</section>


<script>
(function(){
  const section = document.querySelector("#counts");
  const boxes = section.querySelectorAll(".count-box");
  const nums  = section.querySelectorAll(".count-num");

  function animate(el,target){
    let start=0;
    const duration=1500;
    const step=target/(duration/16);

    function update(){
      start+=step;
      if(start<target){
        el.textContent=Math.floor(start);
        requestAnimationFrame(update);
      }else{
        el.textContent=target.toLocaleString();
      }
    }
    update();
  }

  const observer=new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){

        boxes.forEach((box,i)=>{
          setTimeout(()=>box.classList.add("visible"), i*150);
        });

        nums.forEach(n=>{
          if(!n.dataset.done){
            animate(n,parseInt(n.dataset.target));
            n.dataset.done=true;
          }
        });

        observer.disconnect();
      }
    });
  },{threshold:.3});

  observer.observe(section);
})();
</script>
<!-- ===== END COLORFUL COUNTER ===== -->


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

<!-- ===== SANSKRIT THEME FOCAL AREAS ===== -->
<style>
.focal-section{
  padding:70px 20px;
  background:linear-gradient(135deg,#fdfcfb,#f5f1eb);
}

.focal-title{
  text-align:center;
  font-size:36px;
  font-weight:800;
  color:#7b1e1e;
  margin-bottom:45px;
  letter-spacing:1px;
}

.focal-grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
  gap:24px;
}

/* card */
.focal-card{
  display:block;
  padding:30px 22px;
  border-radius:18px;
  color:#fff;
  text-align:center;
  transform:translateY(40px) scale(.95);
  opacity:0;
  transition:all .6s ease;
  box-shadow:0 18px 45px rgba(0,0,0,.15);
  cursor:default; /* click disabled feel */
}

/* ===== COLORS ===== */
.focal-card:nth-child(1){background:linear-gradient(135deg,#ff9933,#ff5e00);}
.focal-card:nth-child(2){background:linear-gradient(135deg,#7b1e1e,#c0392b);}
.focal-card:nth-child(3){background:linear-gradient(135deg,#1e3c72,#2a5298);}
.focal-card:nth-child(4){background:linear-gradient(135deg,#0f9b0f,#38ef7d);}
.focal-card:nth-child(5){background:linear-gradient(135deg,#b8860b,#ffd700);}
.focal-card:nth-child(6){background:linear-gradient(135deg,#4b0082,#8a2be2);}
.focal-card:nth-child(7){background:linear-gradient(135deg,#8b4513,#d2691e);}
.focal-card:nth-child(8){background:linear-gradient(135deg,#00695c,#26a69a);}

/* reveal */
.focal-card.visible{
  transform:translateY(0) scale(1);
  opacity:1;
}

/* hover */
.focal-card:hover{
  transform:translateY(-10px) scale(1.05);
  box-shadow:0 30px 70px rgba(123,30,30,.35);
}

/* icon */
.focal-card i{
  font-size:40px;
  margin-bottom:14px;
  display:inline-block;
  animation:floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-10px);}
}

.focal-card p{
  font-size:17px;
  font-weight:600;
  line-height:1.5;
  margin:0;
}

@media(max-width:600px){
  .focal-title{font-size:26px;}
}
</style>

<section class="focal-section" id="focal-areas">

  <h2 class="focal-title">Focal Areas</h2>

  <div class="focal-grid">

    <div class="focal-card">
      <i class="bi bi-book"></i>
      <p>Comparative Study of Classical Languages and Sanskrit</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-globe2"></i>
      <p>Sanskrit and Computational Linguistics</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-heart"></i>
      <p>Translation and Interpretation of Sanskrit Classics</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-chat-dots"></i>
      <p>Manuscriptology and Preservation of Sanskrit Texts</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-chat-dots-fill"></i>
      <p>Indian Philosophy and Darśana Traditions</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-journal-text"></i>
      <p>Sanskrit Poetics and Aesthetics (Sāhitya and Alaṅkāra)</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-map"></i>
      <p>Vedic Literature and Interpretation</p>
    </div>

    <div class="focal-card">
      <i class="bi bi-translate"></i>
      <p>Ancient Indian Sciences in Sanskrit Texts (Āyurveda, Jyotiṣa) etc.</p>
    </div>

  </div>
</section>

<script>
const focalCards=document.querySelectorAll(".focal-card");

const observer=new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      entry.target.classList.add("visible");
    }
  });
},{threshold:.2});

focalCards.forEach(card=>observer.observe(card));
</script>
<!-- ===== END ===== --><div id="premiumGreetingBanner"
     style="
        background: linear-gradient(135deg,#7b1e1e,#b33a3a,#d46a6a);
        color:#fff;
        text-align:center;
        padding:14px 10px;
        font-size:18px;
        font-weight:600;
        border-radius:10px;
        margin:15px 10px;
        box-shadow:0 8px 25px rgba(0,0,0,0.25);
        letter-spacing:0.4px;
     ">

  <span id="liveGreetingDateTime">
    🌙 Good Night / शुभ रात्रि  </span>
</div>

<script>
function updateDateTime() {
  const now = new Date();

  const options = {
    weekday: 'long',
    day: '2-digit',
    month: 'long',
    year: 'numeric'
  };

  const datePart = now.toLocaleDateString('en-IN', options);
  const timePart = now.toLocaleTimeString('en-IN');

  document.getElementById("liveGreetingDateTime").innerHTML =
    `🌙 Good Night / शुभ रात्रि — ${datePart} — ${timePart}`;
}

setInterval(updateDateTime, 1000);
updateDateTime();
</script>
<div style="text-align:center;font-size:20px;font-weight:bold;">







<div style="
width:260px;
margin:20px auto;
padding:15px;
background:#8b0000;
color:white;
border-radius:10px;
text-align:center;
font-family:Arial;
box-shadow:0 5px 15px rgba(0,0,0,0.3);
">

<div style="font-size:18px;font-weight:bold;margin-bottom:10px;">
📊 Website Analytics
</div>

<div style="margin:5px 0;">

</div>

<div style="margin:5px 0;">
📅 Today Hits: 96</div>


</div>
<style>
    :root { 
        --saffron: #FF9933; 
        --deep-saffron: #e68a00;
        --dark-blue: #1a1a2e; 
        --light-gold: #fcf4e8;
    }

    body {
        background-color: var(--light-gold);
        /* Subtle Sanskrit Texture Background */
        background-image: url('https://www.transparenttextures.com/patterns/parchment.png'); 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Hero Section with Parallax effect */
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1605331861050-6893693278c1?q=80&w=2000'); /* Sanskrit Wallpaper */
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 95vh;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        clip-path: polygon(0 0, 100% 0, 100% 90%, 0% 100%); /* Bottom curve */
    }

    .shlok-text { 
        font-size: 1.8rem; 
        font-weight: 500;
        color: var(--saffron); 
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    /* Glassmorphism for Research Cards */
    #library .card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    #library .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        background: rgba(255, 255, 255, 1);
    }

    /* Beautiful Section Dividers */
    h2.fw-bold {
        position: relative;
        display: inline-block;
        color: var(--dark-blue);
    }

    /* Events Section Background */
    #events {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        position: relative;
        overflow: hidden;
    }

    /* Adding a watermark/background image to Events section */
    #events::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('https://www.transparenttextures.com/patterns/mandala.png');
        opacity: 0.1;
        pointer-events: none;
    }

    .card.bg-secondary {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(10px);
    }

    .navbar {
        box-shadow: 0 2px 15px rgba(0,0,0,0.3);
    }

    .btn-saffron {
        background: linear-gradient(45deg, var(--saffron), var(--deep-saffron));
        border: none;
        box-shadow: 0 4px 15px rgba(255, 153, 51, 0.3);
        transition: all 0.3s;
    }

    .btn-saffron:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(255, 153, 51, 0.5);
    }

    .badge {
        background-color: var(--saffron) !important;
        color: white !important;
    }

</style>
<section class="py-5" id="library">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Digital Research Library</h2>
            <div style="width: 80px; height: 3px; background: var(--saffron); margin: 10px auto;"></div>
            <p class="text-muted">Explore verified contributions from our scholarly community</p>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form action="#library" method="GET" class="d-flex shadow-sm">
                    <input type="text" name="search" class="form-control border-0" placeholder="Search by title, author or category..." value="<?php echo $_GET['search'] ?? ''; ?>">
                    <button class="btn btn-saffron px-4" type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php
            // Query define karein
            $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
            
            $query = "SELECT research_papers.*, users.full_name 
                      FROM research_papers 
                      JOIN users ON research_papers.scholar_id = users.id 
                      WHERE research_papers.status = 1";
            
            if ($search != '') {
                $query .= " AND (title LIKE '%$search%' OR category LIKE '%$search%' OR full_name LIKE '%$search%')";
            }
            
            $query .= " ORDER BY submitted_at DESC";
            $result = mysqli_query($conn, $query);

            // Bracket logic start
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-3" style="border-radius: 12px; border-top: 4px solid var(--saffron) !important;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-light text-dark border"><?php echo $row['category']; ?></span>
                                <small class="text-muted"><?php echo date('M Y', strtotime($row['submitted_at'])); ?></small>
                            </div>
                            <h5 class="fw-bold mb-2"><?php echo $row['title']; ?></h5>
                            <p class="text-muted mb-3" style="font-size: 0.9rem;">
                                <i class="fas fa-user-graduate me-1 text-warning"></i> Scholar: <?php echo $row['full_name']; ?>
                            </p>
                            <div class="mt-auto">
                               <a href="view_paper.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-dark btn-sm w-100">
                                 <i class="fas fa-file-pdf me-2"></i> View Full Paper
                              </a>
                            </div>
                        </div>
                    </div>
                    <?php
                } // While loop ka bracket close
            } else {
                ?>
                <div class='text-center py-5 w-100'>
                    <i class='fas fa-book-open fa-3x text-light mb-3'></i>
                    <p class='text-muted'>No approved papers found matching your search.</p>
                </div>
                <?php
            } // If condition ka bracket close
            ?>
        </div>
    </div>
    </section>
<section class="py-5 bg-dark text-white" id="events">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-warning">Upcoming Shastrartha</h2>
            <div style="width: 80px; height: 3px; background: var(--saffron); margin: 10px auto;"></div>
            <p>Join our live intellectual debates and webinars</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php
            // Database se Events fetch karein
            $event_query = "SELECT * FROM events ORDER BY event_date ASC";
            $event_result = mysqli_query($conn, $event_query);

            if (mysqli_num_rows($event_result) > 0) {
                while ($event = mysqli_fetch_assoc($event_result)) {
                    ?>
                    <div class="col-md-5">
                        <div class="card bg-secondary border-0 shadow-lg text-white">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning text-dark rounded-circle p-3 me-3">
                                        <i class="fas fa-calendar-alt fa-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0 fw-bold"><?php echo $event['title']; ?></h4>
                                        <small class="text-warning">
                                            <i class="fas fa-clock me-1"></i> 
                                            <?php echo date('d M, Y', strtotime($event['event_date'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <p class="card-text text-light">Join us for an enlightening session on ancient wisdom and modern research.</p>
                                
                                <a href="<?php echo $event['meet_link']; ?>" target="_blank" class="btn btn-saffron w-100 fw-bold py-2">
                                    <i class="fas fa-video me-2"></i> Join Now (Google Meet)
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center'><p class='text-muted'>Naye events jald hi ghoshit kiye jayenge.</p></div>";
            }
            ?>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Wait for the page to load
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Smooth Scroll to Library if a search was performed
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('search')) {
            const librarySection = document.getElementById('library');
            if (librarySection) {
                librarySection.scrollIntoView({ behavior: 'smooth' });
            }
            
            // 2. Auto-focus the search input so user can type again immediately
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                // Move cursor to the end of the text
                const val = searchInput.value;
                searchInput.value = '';
                searchInput.value = val;
                searchInput.focus();
            }
        }
    });
</script>
<?php include_once 'footer.php'; ?>
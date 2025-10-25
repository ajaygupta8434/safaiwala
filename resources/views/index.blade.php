
 @extends('layouts.main')
 @section('content')
     
@if(session('success'))
    <div id="success-alert" 
         style="position: fixed; top: 20px; right: 20px; background: #4CAF50; color: white; padding: 15px; border-radius: 5px; z-index: 9999;">
        {{ session('success') }}
    </div>

    <script>
        // 3 sec baad alert automatic hide ho jaye
        setTimeout(() => {
            document.getElementById('success-alert').style.display = 'none';
        }, 3000);
    </script>
@endif



    <section id="banner"  class="banner" style="   background: url('images/banner.jpeg') no-repeat center center/cover;">
  <!-- Dark Overlay -->
  <div class="overlay"></div>
        <div class="inner">
    <h1>Over 20 years of
        <br>
        cleaning expertise
    </h1>
 </div>
 <!-- Down Arrow Anchor -->
  <a href="#one" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>



 <!-- one -->
    <section id="one"  class="banner" style="   background: url('images/banner1.jpg') no-repeat center center/cover;">
        <div class="inner current">  
      <h2>A CLEAN HOME IS OUR BUSINESS</h2>
      <p>Call SafaiWala Cleaning Service at 8434674111</p>
      <a href="#footer" class="btn">REQUEST A CLEANING</a>
 </div>
 <a href="#two" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>

     <!-- Two -->
    <section id="two"  class="banner" style="   background: url('images/banner2.jpg') no-repeat center center/cover;">
 
  <!-- Dark Overlay -->
  <div class="overlay"></div>
       <div class="inner current">  
      <h2>QUALITY SERVICE. UNMATCHED VALUE</h2>
      <p>Over 20 Years Of Cleaning Service Expertise You Can Trust</p>
      <a href="#footer" class="btn">REQUEST A CLEANING</a>
 </div>
 <a href="#three" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>

     <!-- three -->
    <section id="three"  class="banner" style="   background: url('images/banner1.jpg') no-repeat center center/cover;">
         <div class="inner current">  
      <h2>WE CLEAN...YOU DONT'T HAVE TO</h2>
      <p>Professional, Affordable Reliable Cleaning Service</p>
      <a href="#footer" class="btn">REQUEST A CLEANING</a>
 </div>
 <a href="#four" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>

     <!-- four -->
    <section id="four"  class="banner" style="   background: url('images/banner2.jpg') no-repeat center center/cover;">
 
  <!-- Dark Overlay -->
  <div class="overlay"></div>
        <div class="inner current">  
      <h2>LINCENSED,BONDED AND INSURED</h2>
      <p>We Bring Our Own Cleaning Supplies & Eqipment</p>
      <a href="#footer" class="btn">REQUEST A CLEANING</a>
 </div>
 <a href="#five" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>
<!-- five -->
    <section id="five"  class="banner" style="   background: url('images/banner1.jpg') no-repeat center center/cover;">
        <div class="inner current">  
      <h2>YOUR HOME HEALTHER & CLEANER</h2>
      <p>We Restore The Beauty And Freshness Of Your Home</p>
      <a href="#footer" class="btn">REQUEST A CLEANING</a>
 </div>
 <a href="#footer" class="down-btn">
    <i class="fa-solid fa-angle-down"></i>
  </a>
    </section>


     @endsection

    <footer id="footer" class="footer">
  <div class="footer-container">
     <h2>REQUEST A CLEANNING</h2>
    <p>Send us your request and we'll get back to you!</p>

    <form class="footer-form" method="POST" action="{{route('footerForm.store')}}">
     @csrf
      <div class="form-row">
            <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      </div>
      <input type="text" name="phone" placeholder="Your Phone" required>
      <textarea name="message" rows="4" placeholder="Your Message" required></textarea>
      <div class="form-btn">
       <button type="submit" class="btn-form send">SEND REQUEST</button>
        <a href="#banner" class="btn-form back">GO BACK</a>
      </div>
    </form>

  </div>
    <div>
        
</footer>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener("click", function(e) {
    e.preventDefault(); // default jump hatana
    document.querySelector(this.getAttribute("href")).scrollIntoView({
      behavior: "smooth" // smooth scroll
    });
  });
});

</script>

<script>
function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  if (sidebar.style.width === "250px") {
    sidebar.style.width = "0";
  } else {
    sidebar.style.width = "250px";
  }
}
</script>

</body>
</html>
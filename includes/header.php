<header class="site-navbar js-sticky-header site-navbar-target" role="banner">
  <div class="container">
    <div class="row align-items-center position-relative">
      <div class="site-logo">
        <a href="index.php" class="text-black">
          <span id="logo-text" class="text-primary">Parline Track</span>
        </a>
      </div>
      <div class="col-12">
        <nav class="site-navigation text-right ml-auto d-none d-lg-block" role="navigation">
          <ul class="site-menu main-menu js-clone-nav ml-auto">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="#about-section" class="nav-link">About Us</a></li>
            <li><a href="#contact-section" class="nav-link">Contact Us</a></li>
            <li><a href="login.php" class="nav-link">Login</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</header>

<script>
function updateLogoText() {
  const logoText = document.getElementById('logo-text');
  if (window.innerWidth < 992) {
    logoText.textContent = 'Parline Track';
  } else {
    logoText.textContent = 'Parline Track';
  }
}
updateLogoText();
window.addEventListener('resize', updateLogoText);
</script>

<?php
$highlights = [
    'Marketing Consultation' => 'Maximize your online presence with targeted campaigns.',
    'Digital Marketing Services' => 'Comprehensive digital marketing for lasting results.',
    'Branding Services' => 'we build new brands and rebrand existing ones',
];
$clients = [
    'Maidan Clinic', 'Canary', 'Aqarat', 'Boodai', 'Al Boom Marine',
    'Al Bassam Group', 'Wethaq', 'Adasat', 'Urban Event', 'Cubical',
    'Hamel Al Mesk', 'Smart Dental Center', 'Al-Khebra Training Institute',
];
require __DIR__ . '/parts/header.php';
?>
<main>
  <section class="hero">
    <h1>Elevate Your Brand with<br>Royal Media</h1>
    <p>Expert marketing solutions tailored for your business growth.</p>
    <div class="highlights" id="overview">
      <?php foreach ($highlights as $title => $description): ?>
        <article>
          <h2><?= htmlspecialchars($title) ?></h2>
          <p><?= htmlspecialchars($description) ?></p>
        </article>
      <?php endforeach ?>
    </div>
  </section>
  <section class="about">
    <div>
      <h2>About Royal Media</h2>
      <p><strong>Located in Kuwait and serving small to midsize businesses (SMBs) across the Arabian Gulf, Royal is a boutique interactive marketing agency.</strong></p>
      <p>We seamlessly blend digital and traditional marketing with bold, creative design. Our marketing consultation service is powered by advanced AI technology, allowing us to analyze market trends, customer behavior, and performance data with precision and speed. By combining these intelligent insights with personalized human strategies, we craft marketing solutions that are both innovative and highly effective.</p>
    </div>
    <img src="assets/team.webp" alt="Marketing team discussing campaign analytics" loading="lazy">
  </section>
  <section id="services">
    <h2>Marketing Excellence Unleashed</h2>
    <p>Expert services tailored for your business growth and brand visibility in the digital landscape.</p>
    <article>
      <h3>Marketing Consultation</h3>
      <p>We provide strategic marketing consultation to elevate your brand and connect with your audience effectively.</p>
      <img src="assets/consultation.webp" alt="Lounge with a laptop beside a charcoal sofa" loading="lazy">
    </article>
    <a class="button" href="services.php">All Services</a>
  </section>
  <section id="clients">
    <h2>Brands That Trust Us</h2>
    <p>Showcasing part of our esteemed clients and successful partnerships since 2017.</p>
    <div class="brands">
      <?php foreach ([0,1,2,3,4,5,6,7,8,9,10,9,11,12] as $id): ?>
        <img src="assets/brand-<?= $id ?>.webp" alt="<?= htmlspecialchars($clients[$id]) ?>" loading="lazy">
      <?php endforeach ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/parts/footer.php'; ?>

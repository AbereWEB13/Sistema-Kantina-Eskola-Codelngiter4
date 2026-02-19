<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIstema Manajementu Kantina Eskola</title>
    <link rel="stylesheet" href="<?= base_url(); ?>modifika_frontend/styles.css">
    <link rel="shortcut icon" href="<?= base_url(); ?>public/assets/images/logo/kantina.png" type="image/x-icon" />
    <!-- We'll add CSS and JS links later -->
</head>

<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="logo">
                <h1>School Canteen</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#fatin">Fatin</a></li>
                    <li><a href="#properties">Menu</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="contact-button">
                <button id="contact-popup-btn" onclick="window.location.href='<?= base_url('auth/logout'); ?>'">
                    Login
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Bemvidu ba Hau nia Sistema Kantina Eskola</h1>
                <p>Sistema ida nee ajuda jere kantina eskola hodi facilita prosesu faan, sosa, no jestaun produtu.</p>
            </div>
        </div>
    </section>


    <!-- Featured Fatin Kantina -->
    <section id="fatin" class="featured-properties">
        <div class="container">
            <h2 class="section-title">Fatin Kantina</h2>
            <div class="property-slider">
                <?php foreach ($fatin as $row): ?>
                    <div class="property-slide">
                        <!-- IMAGE -->
                        <div class="property-image" style="height:300px; overflow:hidden;">
                            <img src="<?= base_url('uploads/' . $row['image']); ?>"
                                alt="<?= esc($row['naran_fatin']); ?>"
                                style="width:100%; height:100%; object-fit:cover;">

                            <div class="property-price">
                                <?= esc($row['kode_fatin']); ?>
                            </div>
                        </div>
                        <!-- DETAILS -->
                        <div class="property-details">
                            <h3><?= esc($row['naran_fatin']); ?></h3>
                            <p class="property-address">
                                🕒 <?= esc($row['oras_loke']); ?> - <?= esc($row['oras_taka']); ?>
                            </p>
                            <div class="property-features">
                                <span>Loke: <?= esc($row['oras_loke']); ?></span>
                                <span>Taka: <?= esc($row['oras_taka']); ?></span>
                            </div>
                            <a href="#" class="property-link">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="slider-controls">
                <button class="prev-slide">Previous</button>
                <button class="next-slide">Next</button>
            </div>
        </div>
    </section>


    <!-- Property Listings with Filters -->

    <section id="properties" class="property-listings">
        <div class="container">
            <h2 class="section-title">Menu Hahan</h2>

            <div class="property-grid">
                <?php if (!empty($produtu)): ?>
                    <?php foreach ($produtu as $item): ?>
                        <div class="property-card" data-price="<?= esc($item['presu']) ?>">
                            <div class="property-image" style="height:300px; overflow:hidden;">
                                <img src="<?= base_url('uploads/' . $item['image']) ?>"
                                    alt="<?= esc($item['naran_produtu']) ?>"
                                    style="width:100%; height:100%; object-fit:cover;">
                                <div class="property-status">Available</div>
                                <div class="property-price">$ <?= number_format($item['presu'], 2, '.', ',') ?></div>

                            </div>
                            <div class="property-details">
                                <h3><?= esc($item['naran_produtu']) ?></h3>
                                <a href="#" class="property-link">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>La iha produtu ne’ebé disponivel agora.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Location Map Section -->
    <section class="location-map">
        <div class="container">
            <h2 class="section-title">Our Service Areas</h2>
            <div class="map-container">
                <!-- This will be replaced with an actual map in the JS implementation -->
                <div id="property-map">
                    <img src="<?= base_url(); ?>modifika_frontend/images/maps/mapa.jpeg" alt="Service Area Map">
                </div>
                <div class="map-overlay">
                    <h3>Areas We Serve</h3>
                    <ul class="service-areas">
                        <li>Bayu Jaya Motor 2</li>
                        <li>Suku Roupa</li>
                        <li>TBEA Co., LTD</li>
                        <li>Manleuana, Mane Mesac</li>
                        <li>Kios Matenek</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2 class="section-title">Testimonials </h2>
            <div class="testimonial-slider">
                <!-- Testimonial 1 -->
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="quote">"Hau gosta tebes hahan nebee kantina foin prepara! Servisu diak, hahan fresku no nutritivu, no nain kantina siempre simpatiku ho estudante."</div>
                        <div class="client-info">
                            <img src="<?= base_url(); ?>modifika_frontend/images/clients/client-1.png" alt="João" class="client-image">
                            <div class="client-details">
                                <h4>João da Silva</h4>
                                <p>Estudante iha Eskola Primária</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="quote">"Kantina eskola halo servisu liu husi expectativa! Hahan nutritivu no presu diak. Nain kantina halo estudante sente kontente tebes."</div>
                        <div class="client-info">
                            <img src="<?= base_url(); ?>modifika_frontend/images/clients/client-2.png" alt="Maria dos Santos" class="client-image">
                            <div class="client-details">
                                <h4>Maria dos Santos</h4>
                                <p>Estudante Sekundária</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="quote">"Hahan iha kantina eskola sempre foun no diak ba saude. Nain kantina atende estudante ho simpatia no atensaun personalizadu."</div>
                        <div class="client-info">
                            <img src="<?= base_url(); ?>modifika_frontend/images/clients/client-3.png" alt=" Carlos" class="client-image">
                            <div class="client-details">
                                <h4>Carlos das Freitas</h4>
                                <p>Estudante iha Eskola Sekundária</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial-controls">
                <button class="prev-testimonial">Previous</button>
                <button class="next-testimonial">Next</button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Contact</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Informasaun Kontaktu</h3>
                    <ul>
                        <li><i class="icon-phone"></i> +670 74603313</li>
                        <li><i class="icon-email"></i> aberegomes9@gmail..com</li>
                        <li><i class="icon-location"></i>Timor-Leste,Dili,Manleuana</li>
                    </ul>
                    <div class="social-links">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Instagram</a>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Fo Mensajen ba Hau</h3>
                    <form id="contact-form">
                        <div class="form-group">
                            <label for="name">Naran Kompletu</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Telemovel</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="message">Messajen</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="submit-button">Envia Mensajen</button>

                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3>Salvador E.M.Gomes</h3>
                    <p>Your trusted partner in real estate since 2010</p>
                </div>
                <div class="footer-links">

                    <h4>Link Lalais</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#properties">Menu</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <!-- Informasaun / Atualizasaun -->
                <div class="footer-newsletter">
                    <h4>Informasaun Foun</h4>
                    <p>Hatama ita boot nia email atu hetan informasaun foun konaba menu no servisu kantina.</p>
                    <form id="newsletter-form">
                        <input type="email" placeholder="Hatama email ita boot" required>
                        <button type="submit">Subskribe</button>
                    </form>
                </div>

            </div>

            <!-- Parte Kraik -->
            <div class="footer-bottom">
                <p>&copy; 2025 Kantina Eskola. Direitu hotu-hotu rezerva.</p>
                <div class="footer-legal">
                    <a href="#">Polítika Privasidade</a>
                    <a href="#">Termu Servisu</a>
                </div>
            </div>
        </div>
        </div>
    </footer>


    <!-- We'll add JavaScript files later -->
    <script src="<?= base_url(); ?>modifika_frontend/script.js"></script>
</body>

</html>
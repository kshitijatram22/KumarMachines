<?php include 'admin/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumar Machinery | Premium Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container d-flex align-items-center">
            <a class="navbar-brand fw-bold" href="index.php">KUMAR<span class="text-primary">MACHINERY</span></a>

            <div class="search-group d-flex align-items-center bg-light rounded-pill px-3 py-1">
                <input class="form-control border-0 bg-transparent search-input" type="search" placeholder="Search machinery...">
                <div id="search-spinner" class="spinner-border spinner-border-sm text-primary d-none ms-2"></div>
                <i class="bi bi-search ms-2 text-muted"></i>
            </div>

            <a href="admin/index.php" class="btn btn-dark rounded-pill px-3 btn-sm d-none d-md-block">Admin</a>
        </div>
    </nav>

    <div id="hero-wrapper" class="container mt-4">
        <div id="heroCarousel" class="carousel slide shadow-sm overflow-hidden">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/HDR storefront witho.png" class="d-block w-100" alt="Storefront">
                    <div class="carousel-caption text-start pb-md-5">
                        <h2 class="fw-bold">Industrial Grade Tools</h2>
                        <p class="d-none d-md-block">Reliable rental services for every project.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="container">
        <div class="row g-3" id="product-display">
            <?php
            $sql = "SELECT * FROM posts ORDER BY id DESC";
            $res = $conn->query($sql);
            if ($res && $res->num_rows > 0):
                while ($p = $res->fetch_assoc()):
            ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="product-card bg-white h-100 shadow-sm overflow-hidden">
                            <div class="card-img-wrap overflow-hidden" style="height: 200px;">
                                <img src="admin/uploads/<?php echo $p['img']; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo $p['name']; ?>">
                            </div>
                            <div class="card-body p-3">
                                <small class="text-uppercase text-primary fw-semibold" style="font-size: 0.75rem;"><?php echo $p['category']; ?></small>
                                <h6 class="card-title fw-bold text-truncate mt-1 mb-2"><?php echo $p['name']; ?></h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="card-price fw-bold text-dark">₹<?php echo number_format($p['price']); ?></span>
                                    <span class="text-muted small">/ Day</span>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button class="btn btn-light border flex-grow-1 btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#m<?php echo $p['id']; ?>">
                                        Details
                                    </button>
                                    <a href="tel:+919561219984" class="btn btn-primary btn-enquire rounded-3">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="m<?php echo $p['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4 shadow-lg">
                                <img src="admin/uploads/<?php echo $p['img']; ?>" class="w-100" style="height: 280px; object-fit: cover;">
                                <div class="modal-body p-4">
                                    <h4 class="fw-bold mb-1"><?php echo $p['name']; ?></h4>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill mb-3"><?php echo $p['category']; ?></span>
                                    <p class="text-muted mb-4"><?php echo $p['description']; ?></p>
                                    <div class="row g-2 text-center">
                                        <div class="col-6">
                                            <div class="bg-light p-3 rounded-3">
                                                <small class="text-muted d-block">Price</small>
                                                <span class="fw-bold fs-5">₹<?php echo $p['price']; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-light p-3 rounded-3">
                                                <small class="text-muted d-block">Late Fee</small>
                                                <span class="fw-bold text-danger fs-5">₹<?php echo $p['latefee']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 mt-4">
                                        <button class="btn btn-light w-100 rounded-pill py-2" data-bs-dismiss="modal">Close</button>
                                        <a href="tel:+919561219984" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endwhile;
            else: ?>
                <div class="col-12 state-empty text-center">
                    <i class="bi bi-box-seam display-1 text-muted"></i>
                    <h3 class="mt-3">No Machinery Available</h3>
                    <p class="text-muted">Check back later or try a different search.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer-custom bg-dark text-white mt-5 pt-5 pb-3">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5 col-md-6">
                    <h3 class="fw-bold mb-2">KUMAR<span class="text-primary">MACHINERY</span></h3>
                    <p class="text-warning small fw-bold mb-3 letter-spacing-1">|| परमात्मा एक ||</p>
                    <p class="text-light opacity-75 mb-4 pe-lg-4" style="font-size: 0.95rem; line-height: 1.6;">
                        आमच्या इथे सर्व प्रकारचे घर बांधकामाला लागणारे मशिन किरायाने मिळेल.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="tel:+919561219984" class="btn btn-outline-light rounded-circle px-2 py-1" title="Call Us">
                            <i class="bi bi-telephone-fill"></i>
                        </a>
                        <a href="https://wa.me/919561219984" class="btn btn-outline-success rounded-circle px-2 py-1" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-4 text-uppercase" style="font-size: 0.9rem; letter-spacing: 1px;">Visit Us</h5>
                    <ul class="list-unstyled text-light opacity-75">
                        <li class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill text-primary me-3 mt-1 fs-5"></i>
                            <span style="line-height: 1.5;">
                                Laber Road, New Dnyaneshwar Nagar,<br>
                                Near Sherovali Mata Mandir Manewada,<br>
                                Nagpur - 440027
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-12">
                    <h5 class="fw-bold mb-4 text-uppercase" style="font-size: 0.9rem; letter-spacing: 1px;">Contact</h5>
                    <ul class="list-unstyled text-light opacity-75">
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-telephone text-primary me-3 fs-5"></i>
                            <a href="tel:+919561219984" class="text-light text-decoration-none footer-link">+91 9561219984</a>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-telephone text-primary me-3 fs-5"></i>
                            <a href="tel:+919860725732" class="text-light text-decoration-none footer-link">+91 9860725732</a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary opacity-25 mb-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-light opacity-50 small">
                <p class="mb-2 mb-md-0">© <?php echo date('Y'); ?> Kumar Machinery. All Rights Reserved.</p>
                <p class="mb-0">Designed & Developed by You</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Live Search Logic
        document.querySelectorAll('.search-input').forEach(input => {
            input.addEventListener('input', function() {
                const query = this.value;
                const display = document.getElementById('product-display');
                const hero = document.getElementById('hero-wrapper');
                const spinner = document.getElementById('search-spinner');

                if (spinner) spinner.classList.remove('d-none');

                // Hide Hero if searching
                if (query.length > 0) {
                    if (hero) hero.style.display = 'none';
                } else {
                    if (hero) hero.style.display = 'block';
                }

                fetch(`search_api.php?query=${encodeURIComponent(query)}`)
                    .then(r => r.text())
                    .then(data => {
                        display.innerHTML = data;
                        if (spinner) spinner.classList.add('d-none');
                    });
            });
        });
    </script>
</body>

</html>
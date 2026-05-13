<?php
include 'admin/db.php';

$query = $_GET['query'] ?? '';
$cat = $_GET['cat'] ?? '';

$sql = "SELECT * FROM posts WHERE (name LIKE ? OR description LIKE ?)";
$params = ["%$query%", "%$query%"];
$types = "ss";

if (!empty($cat)) {
    $sql .= " AND category = ?";
    $params[] = $cat;
    $types .= "s";
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($p = $result->fetch_assoc()) {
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

        <div class="modal fade" id="m<?php echo $p['id']; ?>" tabindex="-1" aria-hidden="true">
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
<?php
    }
} else {
    echo '
    <div class="col-12 state-empty text-center py-5">
        <i class="bi bi-search display-4 text-muted opacity-50"></i>
        <h4 class="text-muted mt-3">No matching machinery found.</h4>
    </div>';
}
?>
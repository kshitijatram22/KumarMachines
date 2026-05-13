<?php
include 'auth.php';
include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Store Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #0984E3;
            --bg: #f8f9fa;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            overflow-x: hidden;
        }

        /* Layout Structure */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            position: relative;
            /* Added for overlay positioning */
        }

        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: #2d3436;
            color: #fff;
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            /* Smoother transition */
            z-index: 1040;
            /* Ensure it sits above content */
        }

        #content {
            width: 100%;
            padding: 20px;
            /* Slightly increased padding for breathing room */
            transition: all 0.3s;
            min-height: 100vh;
        }

        /* Sidebar Links */
        .sidebar-header {
            padding: 20px;
            background: #222f3e;
            font-weight: 700;
            font-size: 1.2rem;
        }

        #sidebar ul li a {
            padding: 15px 20px;
            display: block;
            color: #dfe6e9;
            text-decoration: none;
            transition: 0.3s;
        }

        #sidebar ul li a:hover {
            background: var(--primary);
            color: #fff;
            padding-left: 25px;
        }

        #sidebar ul li.active a {
            background: var(--primary);
            color: #fff;
        }

        /* Component Styling */
        .stat-card,
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }

        .badge-cat {
            background: #e1f5fe;
            color: #01579b;
            border-radius: 8px;
            font-weight: 600;
            padding: 5px 10px;
            white-space: nowrap;
            /* Prevents badge text from wrapping on small screens */
        }

        /* ========== RESPONSIVE SIDEBAR LOGIC ========== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            z-index: 1030;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        @media (max-width: 992px) {
            #sidebar {
                position: fixed;
                height: 100%;
                margin-left: calc(-1 * var(--sidebar-width));
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.2);
            }

            #sidebar.active {
                margin-left: 0;
            }

            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }

            #content {
                padding: 15px;
                /* Tighter padding for mobile */
            }
        }

        /* Category Modal Improvements */
        .input-group-custom {
            background-color: var(--bg);
            transition: all 0.3s ease;
        }

        .input-group-custom:focus-within {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(9, 132, 227, 0.1) !important;
            background-color: white;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <nav id="sidebar">
            <div class="sidebar-header border-bottom border-secondary mb-3 d-flex justify-content-between align-items-center">
                <div><i class="bi bi-speedometer2 me-2"></i> ADMIN</div>
                <button class="btn btn-sm btn-outline-light d-lg-none border-0" id="closeSidebarBtn">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <ul class="list-unstyled">
                <li class="active"><a href="index.php"><i class="bi bi-house-door me-2"></i> Dashboard</a></li>
                <li><a href="#" data-bs-toggle="modal" data-bs-target="#categoryModal"><i class="bi bi-tags me-2"></i> Categories</a></li>
                <li class="mt-5"><a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a></li>
            </ul>
        </nav>

        <div id="content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Store Management</h2>
                <button class="btn btn-primary d-lg-none" id="openSidebarBtn">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary"><i class="bi bi-box-seam fs-3"></i></div>
                        <div><small class="text-muted d-block">Total Products</small>
                            <span class="fs-4 fw-bold"><?php echo $conn->query("SELECT id FROM posts")->num_rows; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="stat-card d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success"><i class="bi bi-grid fs-3"></i></div>
                        <div><small class="text-muted d-block">Categories</small>
                            <span class="fs-4 fw-bold"><?php echo $conn->query("SELECT id FROM categories")->num_rows; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 order-2 order-lg-1">
                    <div class="form-card sticky-top" style="top: 20px;">
                        <h5 class="fw-bold mb-4">Add New Product</h5>
                        <form method="POST" action="create.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Item Name</label>
                                <input type="text" name="name" class="form-control bg-light border-0" placeholder="e.g. Sony Camera" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Category</label>
                                <select name="category" class="form-select bg-light border-0" required>
                                    <option value="" disabled selected>Select category</option>
                                    <?php
                                    $cat_q = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
                                    while ($c = $cat_q->fetch_assoc()) echo "<option value='{$c['category_name']}'>{$c['category_name']}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">Price</label>
                                    <input type="number" name="price" class="form-control bg-light border-0" placeholder="0.00" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">Late Fee</label>
                                    <input type="number" name="latefee" class="form-control bg-light border-0" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Description</label>
                                <textarea name="description" class="form-control bg-light border-0" rows="3" required></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Upload Image</label>
                                <input type="file" name="img" class="form-control bg-light border-0" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Publish Item</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8 order-1 order-lg-2">
                    <div class="table-card h-100">
                        <h5 class="fw-bold mb-4">Inventory List</h5>
                        <div class="table-responsive">
                            <table class="table align-middle table-hover">
                                <thead class="text-muted small">
                                    <tr>
                                        <th>Item</th>
                                        <th>Category</th>
                                        <th>Price/Day</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = $conn->query("SELECT * FROM posts ORDER BY id DESC");
                                    while ($row = $res->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="uploads/<?php echo $row['img']; ?>" class="rounded-3 me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                                    <div>
                                                        <div class="fw-bold text-truncate" style="max-width: 150px;"><?php echo $row['name']; ?></div>
                                                        <div class="text-muted small" style="font-size: 0.75rem;">ID: #<?php echo $row['id']; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge-cat"><?php echo $row['category']; ?></span></td>
                                            <td class="fw-bold text-nowrap">₹<?php echo $row['price']; ?></td>
                                            <td class="text-nowrap">
                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-light border btn-sm text-primary me-1"><i class="bi bi-pencil"></i></a>
                                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-light border btn-sm text-danger" onclick="return confirm('Delete this item?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-2 align-items-center">
                    <h5 class="fw-bold mb-0">Categories</h5>
                    <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0 px-4 pb-4">
                    <form action="manage_categories.php" method="POST" class="mb-4 mt-3">
                        <div class="input-group input-group-custom shadow-sm rounded-pill overflow-hidden p-1 border">
                            <input type="text" name="new_cat" class="form-control border-0 shadow-none bg-transparent ps-3" placeholder="New category..." required>
                            <button type="submit" name="add_cat" class="btn btn-primary rounded-pill px-4 fw-medium">Add</button>
                        </div>
                    </form>
                    <h6 class="text-muted small text-uppercase fw-bold mb-2 px-1" style="letter-spacing: 0.5px;">Existing</h6>
                    <div class="list-group list-group-flush rounded-3 border custom-scroll" style="max-height: 220px; overflow-y: auto;">
                        <?php
                        $cats = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
                        if ($cats && $cats->num_rows > 0):
                            while ($c = $cats->fetch_assoc()): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 border-bottom px-3 py-2">
                                    <span class="fw-medium text-dark"><?php echo $c['category_name']; ?></span>
                                    <a href="manage_categories.php?delete=<?php echo $c['id']; ?>" class="text-danger opacity-75 p-1"><i class="bi bi-trash3-fill"></i></a>
                                </div>
                            <?php endwhile;
                        else: ?>
                            <div class="p-3 text-center text-muted small bg-light">No categories found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function toggleMenu() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            }

            openBtn.addEventListener('click', toggleMenu);
            closeBtn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);
        });
    </script>
</body>

</html>
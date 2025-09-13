<?php
// All PHP logic must be at the very top of the file.
session_start();

// -----------------------------
// Part 1: Data Structure & Initialization
// -----------------------------
$products = [
    [
        "id" => 1,
        "name" => "Laptop",
        "description" => "High-performance gaming laptop with dedicated GPU.",
        "price" => 1200.00,
        "category" => "Electronics"
    ],
    [
        "id" => 2,
        "name" => "Running Shoes",
        "description" => "Lightweight shoes suitable for daily training.",
        "price" => 79.99,
        "category" => "Sports"
    ]
];

// Categories for the <select> dropdown (can be extended)
$categories = ["Electronics", "Books", "Home", "Sports", "Clothing", "Toys"];

// -----------------------------
// Part 2: Form Handling & Validation
// -----------------------------
$errors = [];                 // Associative array of errors for each field
$submittedData = [];          // Will hold sanitized POST data to repopulate form
$flash_success = null;        // Bootstrap success message

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $submittedData['name']        = isset($_POST['name']) ? trim($_POST['name']) : '';
    $submittedData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
    $submittedData['price']       = isset($_POST['price']) ? trim($_POST['price']) : '';
    $submittedData['category']    = isset($_POST['category']) ? trim($_POST['category']) : '';

    // Name validation
    if ($submittedData['name'] === '') {
        $errors['name'] = "Product name is required.";
    } elseif (mb_strlen($submittedData['name']) > 100) {
        $errors['name'] = "Product name must be 100 characters or fewer.";
    }

    // Description validation
    if ($submittedData['description'] === '') {
        $errors['description'] = "Description is required.";
    } elseif (mb_strlen($submittedData['description']) > 500) {
        $errors['description'] = "Description must be 500 characters or fewer.";
    }

    // Price validation
    if ($submittedData['price'] === '') {
        $errors['price'] = "Price is required.";
    } elseif (!is_numeric($submittedData['price'])) {
        $errors['price'] = "Price must be a numeric value.";
    } elseif (floatval($submittedData['price']) < 0) {
        $errors['price'] = "Price cannot be negative.";
    }

    // Category validation
    if ($submittedData['category'] === '') {
        $errors['category'] = "Please select a category.";
    } elseif (!in_array($submittedData['category'], $categories, true)) {
        $errors['category'] = "Invalid category selection.";
    }

    // Process valid data
    if (empty($errors)) {
        // Generate a new unique id (max current id + 1)
        $maxId = 0;
        foreach ($products as $p) {
            if ($p['id'] > $maxId) $maxId = $p['id'];
        }
        $newId = $maxId + 1;

        // Add new product
        $products[] = [
            "id" => $newId,
            "name" => $submittedData['name'],
            "description" => $submittedData['description'],
            "price" => round(floatval($submittedData['price']), 2),
            "category" => $submittedData['category']
        ];

        // Success message (flash)
        $_SESSION['flash_success'] = "Product \"".htmlspecialchars($submittedData['name'], ENT_QUOTES, 'UTF-8')."\" was added successfully.";
        // Clear form data
        $submittedData = [];
        // Optional: Prevent resubmission on refresh
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }
}

// Retrieve and clear flash message (so it disappears on refresh)
if (isset($_SESSION['flash_success'])) {
    $flash_success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PHP Product Inventory</title>
    <!-- Part 0: Bootstrap via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto">
                <h1 class="mb-4">Product Inventory</h1>

                <!-- Messages Section -->
                <?php if (!empty($flash_success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $flash_success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        Please fix the errors below and try again.
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Product Table -->
                    <div class="col-12 col-lg-7">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <strong>Products</strong>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Category</th>
                                                <th scope="col" class="text-end">Price ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($products as $prod): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($prod['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?php echo htmlspecialchars($prod['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?php echo htmlspecialchars($prod['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?php echo htmlspecialchars($prod['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td class="text-end"><?php echo number_format((float)$prod['price'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Product Form -->
                    <div class="col-12 col-lg-5">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <strong>Add New Product</strong>
                            </div>
                            <div class="card-body">
                                <form method="post" novalidate>
                                    <!-- Name -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input
                                            type="text"
                                            id="name"
                                            name="name"
                                            class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                            value="<?php echo isset($submittedData['name']) ? htmlspecialchars($submittedData['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            maxlength="100"
                                            required
                                        >
                                        <?php if (isset($errors['name'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea
                                            id="description"
                                            name="description"
                                            rows="3"
                                            class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"
                                            maxlength="500"
                                            required
                                        ><?php echo isset($submittedData['description']) ? htmlspecialchars($submittedData['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        <?php if (isset($errors['description'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($errors['description'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Price -->
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price ($)</label>
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            id="price"
                                            name="price"
                                            class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                                            value="<?php echo isset($submittedData['price']) ? htmlspecialchars($submittedData['price'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required
                                        >
                                        <?php if (isset($errors['price'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($errors['price'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Category -->
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <select
                                            id="category"
                                            name="category"
                                            class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>"
                                            required
                                        >
                                            <option value="" disabled <?php echo empty($submittedData['category']) ? 'selected' : ''; ?>>-- Select --</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option
                                                    value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>"
                                                    <?php echo (isset($submittedData['category']) && $submittedData['category'] === $cat) ? 'selected' : ''; ?>
                                                >
                                                    <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errors['category'])): ?>
                                            <div class="invalid-feedback">
                                                <?php echo htmlspecialchars($errors['category'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Add Product</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-muted mt-4">
                    <small>
                        *This demo stores products in a PHP array for the current request only, as required.
                        Use a database if you need persistence across requests.
                    </small>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

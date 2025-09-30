<?php
$apiUrl = "https://fakestoreapi.com/products";
$response = file_get_contents($apiUrl);
$products = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zedpe Assignment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Desktop Navbar -->
<nav class="navbar navbar-expand-lg d-none d-lg-flex">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Logo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#desktopNavbar" aria-controls="desktopNavbar" aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="desktopNavbar">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" aria-current="page" href="#">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Giving</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Proud</a></li>
        <li class="nav-item"><a class="nav-link" href="#" id="underline">Pro Collection</a></li>
      </ul>
      <form class="d-flex" role="search">
        <i class="bi bi-search" style="padding-left: 5px;"></i>
        <input class="form-control me-2" type="search" placeholder="Search here..." aria-label="Search" />
      </form>
      <ul class="cart">
        <li class="nav-item"><a class="nav-link" href="#" id="underline-cart">Cart (2)</a></li>
      </ul>
    </div>
  </div>
</nav>


<!-- Mobile Navbar -->
<nav class="navbar navbar-expand-lg d-flex d-lg-none">
  <div class="container-fluid d-flex align-items-center justify-content-between">

    <!-- Left: Hamburger -->
    <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#mobileNavbar" aria-controls="mobileNavbar" aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="toggler-line"></span>
      <span class="toggler-line short"></span>
      <span class="toggler-line"></span>
    </button>

    <!-- Center: Logo -->
    <a class="navbar-brand mx-auto" href="#">Logo</a>

    <!-- Right: Cart -->
    <ul class="cart mb-0">
      <li class="nav-item"><a class="nav-link" href="#" id="underline-cart">Cart (2)</a></li>
    </ul>

    <!-- Collapse Menu -->
    <div class="collapse navbar-collapse mt-2" id="mobileNavbar">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" aria-current="page" href="#">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Giving</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Proud</a></li>
        <li class="nav-item"><a class="nav-link" href="#" id="underline">Pro Collection</a></li>
      </ul>

      <!-- Search inside collapsible menu -->
      <form class="d-flex mt-3" role="search">
        <i class="bi bi-search" style="padding-left: 5px;"></i>
        <input class="form-control ms-2" type="search" placeholder="Search here..." aria-label="Search" />
      </form>
    </div>
  </div>
</nav>


    <div class="categories">
        <p>Home / Toothbrushes / <span>Humbel Brush Bamboo</span></p>
    </div>

    <div class="banner container-fluid">
        <div class="banner-content">
            <h2>Shop environment <br> friendly quality goods</h2>
        </div>
    </div>

<div class="container product-tabs">
  <!-- Desktop Navigation (tabs + filter) -->
  <div class="wrap d-none d-lg-flex justify-content-between align-items-center mb-3">
    <div class="tabs">
      <ul class="nav nav-pills mb-0" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
            data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
            aria-selected="true">All Products</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
            data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
            aria-selected="false">Electronics</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
            data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
            aria-selected="false">Women's Clothing</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-about-tab" data-bs-toggle="pill"
            data-bs-target="#pills-about" type="button" role="tab" aria-controls="pills-about"
            aria-selected="false">Jewelery</button>
        </li>
      </ul>
    </div>
    <div class="filter">
      <button class="filter-button btn btn-outline-secondary">Filters 
        <i class="bi bi-chevron-down" style="margin-left:5px;"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Navigation (dropdown + filter) -->
  <div class="d-flex d-lg-none justify-content-between align-items-center mb-3 dropdown-css">
    <div class="dropdown">
      <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1"
        data-bs-toggle="dropdown" aria-expanded="false">
        Sort By <i class="bi bi-chevron-down" style="margin-left:5px;"></i>
      </button>
      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
        <li>
          <button class="dropdown-item active" id="pills-home-tab-mobile" data-bs-toggle="pill"
            data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
            aria-selected="true">
            All Products
          </button>
        </li>
        <li>
          <button class="dropdown-item" id="pills-profile-tab-mobile" data-bs-toggle="pill"
            data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
            aria-selected="false">
            Electronics
          </button>
        </li>
        <li>
          <button class="dropdown-item" id="pills-contact-tab-mobile" data-bs-toggle="pill"
            data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
            aria-selected="false">
            Women's Clothing
          </button>
        </li>
        <li>
          <button class="dropdown-item" id="pills-about-tab-mobile" data-bs-toggle="pill"
            data-bs-target="#pills-about" type="button" role="tab" aria-controls="pills-about"
            aria-selected="false">
            Jewelery
          </button>
        </li>
      </ul>
    </div>
    <div class="filter">
      <button class="filter-button btn btn-outline-secondary">Filters 
        <i class="bi bi-chevron-down" style="margin-left:5px;"></i>
      </button>
    </div>
  </div>

  <!-- Shared Tab Content -->
  <div class="tab-content" id="pills-tabContent">
    <!-- All Products -->
    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
      <div class="row">
        <?php foreach ($products as $product): ?>
          <div class="col-md-4 col-sm-6 col-12 mt-5 mb-5">
            <div class="group">
              <div class="product-card">
                <span class="cart-filter"><i class="bi bi-cart-plus"></i> Add to cart</span>
              </div>
              <div class="product-image">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>">
              </div>
            </div>
            <div class="meta">
              <div class="title-desc">
                <h3><?php echo $product['title']; ?></h3>
                <p><?php echo substr($product['description'], 0, 50); ?>...</p>
              </div>
              <div class="price">
                <span>$<?php echo $product['price']; ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Electronics -->
    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
      <div class="row">
        <?php foreach ($products as $product): ?>
          <?php if ($product['category'] === 'electronics'): ?>
            <div class="col-md-4 col-sm-6 col-12 mt-5 mb-5">
              <div class="group">
                <div class="product-card">
                  <span class="cart-filter"><i class="bi bi-cart-plus"></i> Add to cart</span>
                </div>
                <div class="product-image">
                  <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>">
                </div>
              </div>
              <div class="meta">
                <div class="title-desc">
                  <h3><?php echo $product['title']; ?></h3>
                  <p><?php echo substr($product['description'], 0, 50); ?>...</p>
                </div>
                <div class="price">
                  <span>$<?php echo $product['price']; ?></span>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Women's Clothing -->
    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
      <div class="row">
        <?php foreach ($products as $product): ?>
          <?php if ($product['category'] === "women's clothing"): ?>
            <div class="col-md-4 col-sm-6 col-12 mt-5 mb-5">
              <div class="group">
                <div class="product-card">
                  <span class="cart-filter"><i class="bi bi-cart-plus"></i> Add to cart</span>
                </div>
                <div class="product-image">
                  <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>">
                </div>
              </div>
              <div class="meta">
                <div class="title-desc">
                  <h3><?php echo $product['title']; ?></h3>
                  <p><?php echo substr($product['description'], 0, 50); ?>...</p>
                </div>
                <div class="price">
                  <span>$<?php echo $product['price']; ?></span>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Jewelery -->
    <div class="tab-pane fade" id="pills-about" role="tabpanel" aria-labelledby="pills-about-tab">
      <div class="row">
        <?php foreach ($products as $product): ?>
          <?php if ($product['category'] === 'jewelery'): ?>
            <div class="col-md-4 col-sm-6 col-12 mt-5 mb-5">
              <div class="group">
                <div class="product-card">
                  <span class="cart-filter"><i class="bi bi-cart-plus"></i> Add to cart</span>
                </div>
                <div class="product-image">
                  <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>">
                </div>
              </div>
              <div class="meta">
                <div class="title-desc">
                  <h3><?php echo $product['title']; ?></h3>
                  <p><?php echo substr($product['description'], 0, 50); ?>...</p>
                </div>
                <div class="price">
                  <span>$<?php echo $product['price']; ?></span>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

  <!-- Bootstrap Bundle JS (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</html>
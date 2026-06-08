<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card-img-top {
            height: 250px;
            object-fit: contain;
            padding: 15px;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-text {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h2 class="text-center mb-4">Katalog Produk</h2>
    
    <div class="row g-4"> <?php
            $url = "https://fakestoreapi.com/products";
            $response = file_get_contents($url);
            $products = json_decode($response);

            foreach($products as $product)
            {
                ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card shadow-sm">
                        <p class="p-8 btn btn-secondary"><?= $product->category; ?></p>
                        <img class="card-img-top" src="<?= $product->image; ?>" alt="<?= $product->title; ?>">
                        <div class="card-body">
                            <h5 class="card-title fs-6 fw-bold"><?= $product->title; ?></h5>
                            <p class="card-text text-muted small"><?= $product->description; ?></p>
                            <div class="mt-3">
                                <div class="d-flex flex-row">
                                    <p class="fw-bold text-warning mb-2 col-sm">⭐<?= $product->rating->rate; ?>(<?= $product->rating->count; ?>)</p>
                                    <p class="fw-bold text-success mb-2 col-sm text-end">$<?= $product->price; ?></p>
                                </div>
                                <a href="#" class="btn btn-primary w-100">Beli Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        ?>
    </div> </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
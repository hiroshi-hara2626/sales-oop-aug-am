<?php
    session_start();
    require_once "../classes/Product.php";
    $product_obj = new Product;
    $product = $product_obj->getproduct();
    $quantity = new Product;
    $quantity->buyproduct($_POST);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<body>
    <div class="container-fluid mb-3 mt-1">
        <div class="row fs-5">
            <div class="col"><a href="dashboard.php"><i class="fa-solid fa-house fs-2 text-dark"></i></a></div>
            <div class="col text-center text-secondary">Welcom, <?=$_SESSION['username']?></div>
            <div class="col text-end"><a href="../actions/logout.php" class="text-danger"><i class="fa-solid fa-user fs-2"></i><i class="fa-solid fa-xmark fs-6"></i></a></div>
        </div>
    </div>

    <!-- Users List -->
     <main class="row justify-content-center gx-0">
        <div class="col-6">
            <div class="text-center"><h1 class="text-success"><i class="fa-solid fa-hand-holding-dollar"></i>Payment</h1></div>

            <form action="../actions/payment.php?id=<?=$product['id']?>" method="post">
                    
                    <div class="row mb-3">
                        <div class="col">
                            <label for="product-name" class="form-label">Product Name</label>
                            <h2><?=$product['product_name']?></h2>
                        </div>
                        <div class="col"></div>
                    </div>
                
                    <div class="row mb-3">
                        <div class="col">
                            <label for="total-price" class="form-label">Total Price</label>
                            <h2>$ <?=$product['price']*$_SESSION['buy_quantity'] ?></h2>
                        </div>
                        <div class="col">
                            <label for="buy-quantity" class="form-label">Buy Quantity</label>
                            <h2><?=$_SESSION['buy_quantity']?></h2>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col"></div>
                        <div class="col">
                        <label for="buy-quantity" class="form-label text-danger">Maximum of <?= $product['quantity']?></label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="payment" class="form-label">Payment</label>
                            <div class="input-group">
                                <div class="input-group-text">$</div>
                                <input type="text" name="payment" id="price" class="form-control" value=""  min=0 required >
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Pay</button>

                </form>
            
        </div>
     </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>

 
</body>
</html>
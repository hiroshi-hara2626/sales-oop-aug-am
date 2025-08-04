<?php
    session_start();
    require_once "../classes/Product.php";

    $product_obj = new Product;
    $all_products = $product_obj->getAllproducts();
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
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
            <h2>Product List</h2> 

            <div class="text-end"> <!-- Button trigger modal -->
            
                    <button type="button" class="btn text-info" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa-solid fa-plus"></i></button>
            </div>

            <?php   if($all_products->num_rows >= 1 ){?>

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th><!-- for action buttons --></th>
                    </tr>
                </thead>
                <tbody>
                        <?php 
                            while($product = $all_products->fetch_assoc()){
                            ?>
                        <tr>
                            <td><?=$product['id']?></td>
                            <td><?=$product['product_name']?></td>
                            <td><?=$product['price']?></td>
                            <td><?=$product['quantity']?></td>
                            <td>
                                    <a href="edit-product.php?id=<?=$product['id']?>" class="btn btn btn-warning" title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="../actions/deleteproduct.php?id=<?=$product['id']?>" class="btn btn-danger" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>

                                    <?php if($product['quantity'] != 0){?>
                                    <a href="buy-product.php?id=<?=$product['id']?>" class="btn btn-success" title="Buy">
                                        <i class="fa-solid fa-cash-register"></i>
                                    </a>
                                    <?php }else{ }?>

                            </td>
                        </tr>
                        <?php
                            }
                        ?>

                </tbody>
            </table>

            <?php }else{ ?>

            <div class="container bg-black text-center text-danger p-5">
                <h3>No Records Found</h3>
                <i class="fa-regular fa-circle-xmark display-3"></i>
            </div>

            <?php }?>
        </div>
     </main>


    
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <div class="modal-header text-center">
                <h1 class="text-info"><i class="fa-solid fa-box"></i>Add Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="../actions/addproduct.php" method="post">
                    
                    <div class="row mb-3">
                        <div class="col">
                            <label for="product-name" class="form-label">Product Name</label>
                            <input type="text" name="product_name" id="product-name" class="form-control" required autofocus>
                        </div>
                    </div>
                
                    <div class="row mb-3">
                        <div class="col">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <div class="input-group-text">@</div>
                                <input type="text" name="price" id="price" class="form-control" required >
                            </div>
                        </div>

                        <div class="col">
                            <label for="quantity" class="form-label ">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" required >
                        </div>
                        
                    </div>

                    <button type="submit" class="btn btn-info w-100">Add</button>

                </form>
            </div>
        
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>

    
</body>
</html>
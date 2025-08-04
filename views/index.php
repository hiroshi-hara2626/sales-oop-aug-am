

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <div style="height: 100vh;">
        <div class="row h-100 m-0">
        <div class="card w-50 my-auto mx-auto border-0">
                <div class="card-header bg-white border-0 py-3">
                    <h1 class="text-center text-primary">LOGIN<i class="fa-solid fa-right-to-bracket"></i></h1>
                </div>

                <div class="card-body">
                    <form action="../actions/login.php" method="post">
                        
                        <div class="row mb-3">
                            <div class="col-2"><label for="username" class="form-label ">Username</label></div>
                            
                            <div class="col-10"><input type="text" name="username" id="username" class="form-control " placeholder="USERNAME" autofocus required ></div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-2"><label for="password" class="form-label ">Password</label></div>
                            <div class="col-10"><input type="password" name="password" id="password" class="form-control" placeholder="PASSWORD" required></div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-2"></div>
                            <div class="col-10"> <button type="submit" class="btn btn-primary w-100">Log in</button></div>
                        </div>
                       
                    </form>

                    <!-- Button trigger modal -->
                    <div class="row">
                            <div class="col-2"></div>
                            <div class="col-10 text-center"><button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">Create An Account</button> </div>
                        </div>
                        

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content p-3">
                            <div class="modal-header text-center">
                                <h1 class="text-danger"><i class="fa-solid fa-user-plus"></i>Registration</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="../actions/register.php" method="post">
                                    
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label for="first-name" class="form-label">First Name</label>
                                            <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
                                        </div>
                                        <div class="col">
                                            <label for="last-name" class="form-label">Last Name</label>
                                            <input type="text" name="last_name" id="last-name" class="form-control" required >
                                        </div>
                                    </div>
                                
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" name="username" id="username" class="form-control " maxlength="15" required >
                                        </div>
                                        
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col">
                                            <label for="password" class="form-label ">Password</label>
                                            <input type="password" name="password" id="password" class="form-control" minlength="8" aria-describedby="password-info" required >
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-danger w-100">Register</button>

                                </form>
                            </div>
                        
                        </div>
                    </div>
                    
                </div>
            </div>

        </div>  
    </div>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
    
</body>
</html>
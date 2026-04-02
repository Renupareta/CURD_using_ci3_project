<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
        }

        .signup-box {
            margin-top: 80px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-custom {
            background: #667eea;
            color: #fff;
            border-radius: 10px;
        }

        .btn-custom:hover {
            background: #5a67d8;
        }

        .title {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        
        <div class="col-md-5">
            <div class="signup-box">

                <h3 class="title">Create Account</h3>

                <form method="post" action="<?php echo base_url('index.php/Auth/signup_action'); ?>">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>

                    <button type="submit" class="btn btn-custom w-100">Sign Up</button>

                </form>

                <p class="text-center mt-3">
                    Already have an account? <a href="<?php echo base_url('login');  ?>">Login</a>
                </p>

            </div>
        </div>

    </div>
</div>

</body>
</html>
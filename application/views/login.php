<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #36d1dc, #5b86e5);
            height: 100vh;
        }

        .login-box {
            margin-top: 100px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-custom {
            background: #36d1dc;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">

        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row justify-content-center">

            <div class="col-md-4">
                <div class="login-box">

                    <h3 class="text-center">Login</h3>

                    <form method="post" action="<?php echo base_url('login-action'); ?>">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-custom w-100">Login</button>

                    </form>

                    <p class="text-center mt-3">
                        Don't have account? <a href="<?php echo base_url('sign-up'); ?>">Signup</a>
                    </p>

                </div>
            </div>

        </div>
    </div>

</body>

</html>
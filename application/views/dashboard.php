<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: black;
            /* background: linear-gradient(90deg, rgba(16, 24, 235, 1) 0%, rgba(89, 122, 212, 1) 23%, rgba(12, 207, 190, 1) 39%, rgba(55, 237, 191, 1) 51%, rgba(187, 189, 62, 1) 79%, rgba(138, 126, 25, 1) 100%); */
            height: 100vh;
        }

        .card {
            border-radius: 15px;
            background-color: lightblue;
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <h2 class="text-center mb-4 text-light">Dashboard (CRUD)</h2>
        <h2 class="text-light">Welcome <?php echo $this->session->userdata('name'); ?> --
        
            </h2> <!-- ADD USER FORM -->
                <div class="card p-4 mb-4">
                    <h4 class="text-center">Add User</h4>

                    <form method="post" action="<?php echo base_url('add-user'); ?>">

                        <div class="row">
                            <div class="col">
                                <input type="text" name="name" class="form-control" placeholder="User_Name" required
                                    value="<?php echo set_value('name'); ?>">
                            </div>
                            <div>
                                <?php echo form_error('name'); ?>
                            </div>


                            <div class="col">
                                <input type="text" name="city" class="form-control" placeholder="City" required
                                    value="<?php echo set_value('city'); ?>">
                            </div>
                            <div>
                                <?php echo form_error('city'); ?>
                            </div>


                            <div class="col">
                                <input type="number" name="phone" class="form-control" placeholder="Contact_No."
                                    required value="<?php echo set_value('phone'); ?>">
                            </div>
                            <div>
                                <?php echo form_error('phone'); ?>
                            </div>


                            <div class="col">
                                <button type="submit" class="btn btn-primary w-50">Add</button>
                            </div>
                            <div class="col">
                                
                                    <a href="<?php echo base_url('Auth/logout');  ?>">Logout</a>
                                
                            </div>
                        </div>

                    </form>
                </div>

                <!-- USER TABLE -->
                <div class="card p-4">
                    <h4 class="text-center">User List</h4>

                    <table class="table table-bordered mt-3">
                        <tr>
                            <th>ID</th>
                            <th>User_Name</th>
                            <th>City</th>
                            <th>Contact_No.</th>
                            <th>Action</th>
                            <th>Action</th>
                        </tr>

                        <?php
                        foreach ($student as $row) { ?>

                            <tr>
                                <td>
                                    <?php echo $row['id']; ?>
                                </td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['city']; ?></td>
                                <td><?php echo $row['phone']; ?> </td>
                                <td>
                                    <a href="<?php echo base_url('edit-user/' . $row['id']); ?>"
                                        class="btn btn-success btn-sm">Update</a>
                                </td>
                                <td>
                                    <a href="<?php echo base_url('delete-user/' . $row['id']); ?>"
                                        class="btn btn-danger btn-sm">Delete</a>

                                </td>
                            </tr>

                        <?php } ?>

                    </table>
                     <div class="mt-4">
    <?php echo $links; ?>
</div>
                   
                </div>

    </div>

    
</body>

</html>
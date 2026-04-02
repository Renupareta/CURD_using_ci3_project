<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <style>

body{
       background: lightblue ;
}
</style>
  <body>
    <h1 class="text-center mt-5">Update User Data</h1>

    <div class="container border m-auto p-5">
      <form action="<?php  echo base_url('index.php/update-user/'.$student->id ); ?>" method="POST">
  
        <div class="mb-3">
    <label for="text" class="form-label">User_Name</label>
    <input type="text" class="form-control" id="exampleInputname" aria-descr
    ibedby="emailHelp" name="name" value=<?php echo $student->name; ?>>
    
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">User_City</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"  name="city" value=<?php echo $student->city; ?>>
    
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Mobile No.</label>
    <input type="number" class="form-control" id="exampleInputPassword1"  name="phone" value=<?php echo $student->phone; ?>>
  </div>
 
   
  <button type="submit" class="btn btn-primary">Submit</button>

 </form>

 </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
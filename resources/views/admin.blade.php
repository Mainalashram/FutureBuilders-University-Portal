<!DOCTYPE html>
<html>
<head>
  <title>Login page</title>
  <!-- ربط Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

  <div class="mx-3" id="hd" style=" padding: 10px; border-radius: 5px;">
    <select onchange="window.location.href = this.value;" style="background-color: #ecf0f1; border: none; padding: 5px; border-radius: 3px; color: #040070;">
        <option value="/en" style="color: #040070;">English</option>
        <option value="/ar" style="color: #040070;">Türkçe</option>
    </select>
</div>
  
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 mt-10 my-5">
        <div class="card">
          <div class="card-header">
            <h3 class="text-center">Log in to Future Builders </h3>
          </div>
          <div class="card-body">
            
            <form>
              <div class="form-group">
                <label for="username"></label>
                <input type="text" class="form-control" id="username" placeholder="E-mail">
              </div>
              <div class="form-group">
                <label for="password"></label>
                <input type="password" class="form-control" id="password" placeholder="Password">
              </div>
              <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            <div class="text-center mt-3 d-flex justify-content-between">
              <a href="reset_password" class="btn btn-link">Forgot your password ?</a>
              <p><a href="registration" class="btn btn-link">New account</a></p>
            </div>
          </div>
         
        </div>
      </div>
    </div>
  </div>
</body>
</html>

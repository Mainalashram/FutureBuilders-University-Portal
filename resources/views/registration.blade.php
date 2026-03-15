<!DOCTYPE html>
<html>
<head>
  <title>New account page</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 mt-10 my-5">
        <div class="card">
          <div class="card-header">
            <h3 class="text-center">New account</h3>
          </div>
          <div class="card-body">
            <form>
              <div class="form-row">
                <div class="form-group col-md-12">
                  <label for="firstName">First Name</label>
                  <input type="text" class="form-control" id="firstName" placeholder="your name">
                </div>
                <div class="form-group col-md-12">
                  <label for="lastName">Last Name</label>
                  <input type="text" class="form-control" id="lastName" placeholder="your surname">
                </div>
              </div>
              <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email" placeholder="email">
              </div>
              <div class="form-row">
                <div class="form-group col-md-12">
                  <label for="password">Password</label>
                  <input type="password" class="form-control" id="password" placeholder="new password">
                </div>
                <div class="form-group col-md-12">
                  <label for="confirmPassword"></label>
                  <input type="password" class="form-control" id="confirmPassword" placeholder="repeat the password">
                </div>
              </div>
              <div class="form-group">
                <label for="birthdate">Date of birth</label>
                <input type="date" class="form-control" id="birthdate" >
              </div>
              <div class="form-group">
                <label for="nationality">Nationality</label>
                <input type="text" class="form-control" id="nationality" placeholder="Enter Nationality">
              </div>
              <div class="form-group">
                <label for="gender">Gender</label>
                <select class="form-control" id="gender">
                  <option>Male</option>
                  <option>Woman</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Register</button>
              
            </form>
            <div class="card-footer text-center">
              <a href="login" class="btn btn-link">Back to login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

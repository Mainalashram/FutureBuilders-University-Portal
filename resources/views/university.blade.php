<!DOCTYPE html>
<html >

<head>
  <link rel="stylesheet" media="screen" href="https://fontlibrary.org/face/droid-arabic-kufi" type="text/css"/>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
  <link rel="stylesheet" href="css/universities.css">   <!-- طريقة الربط بين الصفحتين -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

  <title>Universities</title>
  <style>   </style>
</head>

<body>
  
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      
        <a class="navbar-brand" href="#">Future Builders</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
              <a class="nav-link" href="home">Home <span class="sr-only">(current)</span></a>
            </li>
        
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                Universities
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="universities"> Universities </a> 
                <a class="dropdown-item" href="private_universities"> Private Universities </a>
            </li>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="articlesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Articles
                  </a>
                  
                  <div class="dropdown-menu" aria-labelledby="articlesDropdown">
                    <a class="dropdown-item dropdown-toggle" href="#" id="yosDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        YOS
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="yos  Dropdown">
                      <li><a class="dropdown-item" href="exams">Exams</a></li>
                      <li><a class="dropdown-item" href="exam_schedule">Exam Schedule</a></li>
                        
                    </ul>
                    <a class="dropdown-item" href="sat">SAT</a>
                    <a class="dropdown-item" href="articles">Articles</a>
                </div>
                </li> 
              </ul>
              <li class="nav-item">
                <a href="aboutUs" class="nav-link">AboutUs</a>
            </li>

            <li class="nav-item">
              <a class="nav-link disabled"></a>
            </li>
          </ul>
          <div class="logo mx-0">
            <img  src="img/botf.png" width="auto" height="50px" />
        </div>
      </div>
    </nav>

      <div class="mx-3" style="display: flex; align-items: center; justify-content: space-between; padding: 10px; border-radius: 5px;">
  <select onchange="location = this.value;" style="background-color: #ecf0f1; border: none; padding: 5px; border-radius: 3px; color: #040070;">
    <option value="/en" style="color: #040070;">English</option>
    <option style="color: #040070;">Türkçe</option>
  </select>

  <a href="{{ route('create') }}" class="btn btn-primary btn-sm" style="background-color: #ecf0f1; border: none; padding: 5px; border-radius: 3px; color: #040070;">
    <i class="bi bi-plus"></i> Add a New university
  </a>
</div>

    
      <br><br><br><br><br>
<center>    <h1 style="color: #040070;"><b> Universities</b></h1>     </center>
      <br><br><br>


      
        <div class="container ">
          <div class="row justify-content-center">
            <div class="col-md-4 mt-4">
              <div class="card uni-card">
                  <img src="img/İÜ.png" alt="Uni.logo" class="uni-image">
                  <div class="card-body text-center">
                      <h2 class="uni-name">İstanbul Üniversitesi</h2>
                      <p class="uni-foundation">City: İstanbul</p>
                      <a href="İstanbulÜniversitesi" class="uni-link">More Information</a>

                      <!-- ضفت الازرار دون تفعيلهن في قواعد البيانات -->
                      <div class="mt-3">
                          <a href="#" class="btn btn-primary btn-sm mr-2"><i class="bi bi-pencil"></i> Edit</a>
                          <a href="#" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</a>
                      </div>
                  </div>
              </div>
            </div>
          </div>
        </div>

        

<br>
<br>
<br>

<div class=" container-fluid mt-5  pt-2 border-top text-center ">
  <div class="row">
    <div class="col-12">
      <h5 style="color: #040070;">&copy; 23-24 Future builders - DPU</h5>
    </div>
 </div>
</div>

<script>
  $(document).ready(function () {
      $('.dropdown-toggle').dropdown();
  });
</script>

      <script  src="img/https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
      <script  src="img/https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.min.js" integrity="sha384-Rx+T1VzGupg4BHQYs2gCW9It+akI2MM/mndMCy36UVfodzcJcF0GGLxZIzObiEfa" crossorigin="anonymous"></script>
  <script  src="img/https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script  src="img/https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
  <script  src="img/https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html >

<head>
  <link rel="stylesheet" media="screen" href="https://fontlibrary.org/face/droid-arabic-kufi" type="text/css"/>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/exam_schedule.css">   <!-- طريقة الربط بين الصفحتين -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>


  <title>futurebuilders-YösTakvımı</title>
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
      
      <div class="mx-3" id="hd" style=" padding: 10px; border-radius: 5px;">
        <select onchange="location = this.value;" style="background-color: #ecf0f1; border: none; padding: 5px; border-radius: 3px; color: #040070;">
            <option value="/en" style="color: #040070;">English</option>
            <option style="color: #040070;">Türkçe</option>
        </select>
    </div>


<br><br><br><br><br>
<center>    <h1 style="color: #040070;"><b> Yös Takvımı </b></h1>     </center>
      <br><br><br><br><br>  

    

      <div class="container ">
        <div class="row justify-content-center">

          <div class="col-md-4 mt-4">
            <div class="card uni-card">
              <img   src="img/İÜ.png" alt="Uni.logo " class="uni-image">
              <div class="card-body text-center">
                <h2 class="uni-name">İstanbul Üniversitesi</h2>
                <p class="uni-foundation">City : İstanbul </p>
                <a href="#" class="uni-link"> More Information </a>
              </div>
            </div>
          </div>
         



</div>
</div>






<br><br><br><br><br>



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

  <script   src="img/img/https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script   src="img/img/https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
  <script   src="img/img/https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
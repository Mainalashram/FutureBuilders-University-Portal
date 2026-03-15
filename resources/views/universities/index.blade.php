<!DOCTYPE html>
<html>

<head dir="ltr" lang="en">
    <link rel="stylesheet" media="screen" href="https://fontlibrary.org/face/droid-arabic-kufi" type="text/css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

    <title>Future Builders</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Future Builders</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item ">
                    <a class="nav-link" href="home"> Home </a>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                        aria-expanded="false">
                        Universities
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="universities"> Universities </a>
                        <a class="dropdown-item" href="private_universities"> Private Universities </a>
                </li>


                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="articlesDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Articles
                        </a>

                        <div class="dropdown-menu" aria-labelledby="articlesDropdown">
                            <a class="dropdown-item dropdown-toggle" href="#" id="yosDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                YOS
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="yosDropdown">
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
                    <a href="login" class="nav-link ">Login</a>
                </li>
            </ul>

            <div class="logo mx-0">
                <img src="img/botf.png" width="auto" height="50px" />

            </div>
        </div>
    </nav>

    <div class="mx-3" id="hd" style=" padding: 10px; border-radius: 5px;">
        <select onchange="window.location.href = this.value;"
            style="background-color: #ecf0f1; border: none; padding: 5px; border-radius: 3px; color: #040070;">
            <option value="/en" style="color: #040070;">English</option>
            <option value="/ar" style="color: #040070;">Türkçe</option>
        </select>
    </div>





    <br>
    <center>
        <marquee class="container bg-warning text-dark shadow w-75">
            <k><strong style="color: #770000;">News : </strong> Registration for the YÖS exam has started at Kütahya
                Dumlupinar University</k>
        </marquee>
    </center>

    <br><br><br><br><br>

    <section class="box">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <center>
                        <h2 style="color: #040070;"><b>Who are we?</b></h2>
                        <p style="font-size: 15px; color: #040070;">
                            Builders Of The Future<br>
                            Our goal: to help you study at the university that is best for you<br>
                            An educational platform launched in the summer of 2017, which means that we have 7 years of
                            experience in ..........<br>
                        </p>
                        <a href="aboutUs" class="btn btn-warning rounded">
                            <m class="text-dark d-flex justify-content-center align-items-center">More Information</m>
                        </a><br>
                </div>
                <div class="col-md-6">
                    <img src="img/Öğrenciler.jpg" alt="foto" class="img-fluid d-block mx-auto">
                </div>
            </div>
        </div>
    </section>

    <br><br><br><br><br>

    <section class="box ">
        <div class="container-fluid">
            <div class="row wu">

                <div class="col-sm-6 ">
                    <form action=".php" method="POST" class="bg-primary p-4 rounded shadow">
                        <center>
                            <div class="form-group">
                                <label for="name" class="text-white">Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="email" class="text-white">G-mail</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="subject" class="text-white">Subject</label>
                                <input type="text" id="subject" name="subject" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="message" class="text-white">Message</label>
                                <textarea id="message" name="message" rows="4" class="form-control" required></textarea>
                            </div>
                            <input type="submit" value="Send" class="btn btn-warning">
                        </center>
                    </form>
                </div>

                <div class="col-sm-6">
                    <iframe
                        class="w-100 h-100"src="https://www.google.com/maps/embed?pb=!3m2!1sar!2str!4v16905782"></iframe>
                </div>

            </div>
        </div>
    </section>

    <br><br><br><br><br>



    <div class=" container-fluid mt-5  pt-2 border-top text-center ">
        <div class="row">
            <div class="col-12">
                <h5 style="color: #040070;">&copy; 23-24 Future builders - DPU</h5>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.dropdown-toggle').dropdown();
        });
    </script>


    <script src="img/https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="img/https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="img/https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<!-- resources/views/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
  <title>New University</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 mt-5">
        <div class="card">
          <div class="card-header">
            <h3 class="text-center">New University</h3>
          </div>
          <div class="card-body">
            <form action="{{ route('universities.store') }}" method="post" enctype="multipart/form-data">
              @csrf
              <div class="form-row">
                <div class="form-group col-md-12">
                  <label for="logo">Logo</label>
                  <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                </div>
                <div class="form-group col-md-12">
                  <label for="university_name">Details about the university</label>
                  <textarea class="form-control" id="university_name" name="university_name" placeholder="Üniversite hakkında detaylı bilgiler" rows="3" required></textarea>
              </div>
              
              </div>
              <div class="form-group">
                <label for="start_of_registration">Registration dates</label>
                <textarea class="form-control" id="start_of_registration" name="start_of_registration" placeholder="Kayıt tarihleri" rows="3" required></textarea>
            </div>
              <div class="form-group">
                <label for="registration_requirements">Registration requirements</label>
                <textarea class="form-control" id="registration_requirements" name="registration_requirements" placeholder="Kayıt gereksinimleri" rows="3"   required></textarea>
              </div>
              <div class="form-group">
                <label for="seat_link">Quota link</label>
                <input type="url" class="form-control" id="seat_link" name="seat_link" placeholder="Kontenjan bağlantısı">
              </div>
              <div class="form-group">
                <label for="tuition_fee_link">Annual fees link</label>
                <input type="url" class="form-control" id="tuition_fee_link" name="tuition_fee_link" placeholder="Yıllık ücretler bağlantısı">
              </div>
              <div class="form-group">
                <label for="required_certificates_link">Link to required certificates</label>
                <input type="url" class="form-control" id="required_certificates_link" name="required_certificates_link" placeholder="Gerekli sertifikalara bağlantı">
              </div>
              <div class="form-group">
                <label for="registration_link">Registration link</label>
                <input type="url" class="form-control" id="registration_link" name="registration_link" placeholder="Kayıt bağlantısı">
              </div>
              <button type="submit" class="btn btn-primary btn-block">SAVE</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

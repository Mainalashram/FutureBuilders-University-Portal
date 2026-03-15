<!DOCTYPE html>
<html>
<head>
  <title>Password Reset</title>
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
      <div class="col-md-6 mt-5">
        <div class="card">
          <div class="card-header">
            <h3 class="text-center">Password Reset</h3>
          </div>
          <div class="card-body">
            
            <form id="resetPasswordForm">
              <div class="form-group">
                <label for="email"></label>
                <input type="email" class="form-control" id="email" placeholder="Enter email address">
              </div>
              <button type="submit" class="btn btn-primary btn-block">Submit a new password</button>
            </form>
          </div>
          <div class="card-footer text-center">
            <a href="login" class="btn btn-link">Back to login</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // احتفظ بمعرّف النموذج
    const resetPasswordForm = document.getElementById('resetPasswordForm');

    // استمع لحدث تقديم النموذج
    resetPasswordForm.addEventListener('submit', (e) => {
      e.preventDefault();

      // احصل على قيمة البريد الإلكتروني من النموذج
      const email = document.getElementById('email').value;

      // هنا يمكنك إضافة رمز لإرسال كلمة المرور الجديدة بشكل تلقائي عبر البريد الإلكتروني.
      // قد تحتاج إلى استخدام لغة البرمجة الخادمة مثل PHP أو Python مع SMTP لإرسال البريد الإلكتروني.

      // بمجرد تنفيذ العملية بنجاح، يمكنك إعادة توجيه المستخدم إلى صفحة أخرى أو عرض رسالة تأكيد.

      // هنا، سنقوم بإظهار رسالة بسيطة لتأكيد أن عملية إرسال كلمة المرور الجديدة تمت بنجاح.
      alert('تم إرسال كلمة المرور الجديدة بنجاح!');
      // يمكنك أيضًا تحويل المستخدم إلى صفحة أخرى بعد التنفيذ الناجح باستخدام window.location.href.
      // مثال: window.location.href = "تم-إرسال-كلمة-المرور.html";
    });
  </script>
</body>
</html>

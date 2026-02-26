<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Pengaduan UIB</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="<?= base_url('assets/img/Logo-UIB.png') ?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.snow.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.bubble.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/remixicon/remixicon.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/simple-datatables/style.css') ?>" rel="stylesheet">

  <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

</head>

<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex  py-4">
                <a href="#" class="logo2 d-flex align-items-center">
                  <img src="assets/img/logo.png" class="logo-img" alt="">
                  <span class="d-none d-lg-block">Pengaduan UIB</span>
                </a>
              </div>

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                    <p class="text-center small">Enter your username & password to login</p>
                  </div>
                  <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                      <?= session()->getFlashdata('error') ?>
                    </div>
                  <?php endif; ?>

                  <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                      <?= session()->getFlashdata('success') ?>
                    </div>
                  <?php endif; ?>

                  <form class="row g-3 needs-validation" id="login-form" action="<?= base_url('aksi_login') ?>"
                    method="post">
                    <input type="hidden" name="is_online" value="0" id="isOnlineStatus">
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="email" class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Please enter your username.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="pswd" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>

                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                      </div>
                    </div>
                    <div class="g-recaptcha" data-sitekey="6LfW-uArAAAAAOswyg4ShQVKXWAVLwu2n2WvpIeN" id="captchaOnline">
                    </div>
                    <div class="mb-3" id="captchaOffline">
                      <label for="captcha_jawaban" class="form-label">Berapakah hasil dari <?= $soal_captcha ?>?</label>
                      <input type="text" name="captcha_jawaban" id="captcha_jawaban" class="form-control">
                    </div>

                    <div class="text-center">
                      <input type="hidden" name="is_online" id="is_online" value="1">

                      <div class="col-12">
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                      </div>
                      <div class="col-12">
                        <a href="<?= base_url('pengaduan') ?>" class="btn btn-secondary btn-sm mt-2">
                          <i class="bi bi-arrow-left"></i> Halaman Mahasiswa
                        </a>
                      </div>
  
                  </form>
                  <script src='https://www.google.com/recaptcha/api.js'></script>
                  <script>
                    function validateCaptcha() {
                      var response = grecaptcha.getResponse();
                      if (response.length === 0) {
                        alert("Please complete the CAPTCHA before submitting.");
                      } else {
                        document.getElementById('login-form').submit();
                      }
                    }
                    document.getElementById('login-form').addEventListener('submit', function (e) {
                      if (isOnline && grecaptcha.getResponse().length === 0) {
                        e.preventDefault();
                        alert("Please complete CAPTCHA");
                      }
                    });

                  </script>
                  <script>
                    const isOnline = navigator.onLine;

                    document.addEventListener("DOMContentLoaded", function () {
                      const captchaOnline = document.getElementById("captchaOnline");
                      const captchaOffline = document.getElementById("captchaOffline");
                      const isOnlineStatusInput = document.getElementById("isOnlineStatus");

                      if (isOnline) {
                        captchaOnline.style.display = "block";
                        captchaOffline.style.display = "none";
                        isOnlineStatusInput.value = "1";
                      } else {
                        captchaOnline.style.display = "none";
                        captchaOffline.style.display = "block";
                        isOnlineStatusInput.value = "0";
                      }
                    });
                  </script>

                </div>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <script src="<?= base_url(
    'assets/vendor/bootstrap/js/bootstrap.bundle.min.js'
  ) ?>"></script>

  <script src="<?= base_url(
    'assets/vendor/tinymce/tinymce.min.js'
  ) ?>"></script>
  <script src="<?= base_url(
    'assets/vendor/php-email-form/validate.js'
  ) ?>"></script>

  <script src="<?= base_url(
    'assets/js/main.js'
  ) ?>"></script>

</body>

</html>
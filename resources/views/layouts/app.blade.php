<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .divider:after,
    .divider:before {
      content: "";
      flex: 1;
      height: 1px;
      background: #eee;
    }

    .h-custom {
      height: calc(100% - 73px);
    }

    @media (max-width: 450px) {
      .h-custom {
        height: 100%;
      }
    }
  </style>
</head>
<body style="background: linear-gradient(rgba(79, 195, 247, 0.85), rgba(25, 118, 210, 0.85)), url('{{ asset('assets/img/illustrations/Logo lab.png') }}') no-repeat center center fixed; background-size: cover; min-height: 100vh;">
  <section class="vh-100">
    <div class="container-fluid h-custom">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-2 pt-3 ps-2 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #fff 0%, #4fc3f7 100%); border-radius: 2rem; min-height: 350px; box-shadow: 0 0 30px #1976d233;">
          <img src="{{ asset('/assets/img/illustrations/Logo uts.png') }}" class="img-fluid rounded-circle shadow" alt="Logo UTS" style="background: #fff; padding: 18px; width: 180px; height: 180px; object-fit: contain;">
        </div>
        <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
          @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div><br />
          @endif
          <form method="POST" action="{{ route('login') }}" class="p-4 rounded shadow" style="background: #fff;">
            @csrf
            <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start mb-3">
              <p class="lead fw-bold text-center mb-0 me-3" style="color: #1976d2; font-size: 1.2rem;">SISTEM PENJADWALAN LABORATURIUM BIO KIMIA</p>
            </div>
            <div class="divider d-flex align-items-center my-4"></div>
            <div class="form-outline mb-4">
              <label class="form-label" for="form3Example3" style="color: #1976d2;">Email address</label>
              <input type="email" id="form3Example3" class="form-control form-control-lg border-primary" placeholder="Enter a valid email address" name="email" style="background: #e3f2fd;"/>
            </div>
            <div class="form-outline mb-3">
              <label class="form-label" for="form3Example4" style="color: #1976d2;">Password</label>
              <input type="password" id="form3Example4" class="form-control form-control-lg border-primary" placeholder="Enter password" name="password" style="background: #e3f2fd;"/>
            </div>
            <div class="text-center text-lg-start mt-4 pt-2">
              <button type="submit" class="btn btn-primary btn-lg w-100" style="background: linear-gradient(90deg, #1976d2 0%, #4fc3f7 100%); border: none;">Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="d-flex flex-column flex-md-row text-center text-md-start justify-content-between py-4 px-4 px-xl-5" style="background: linear-gradient(90deg, #1976d2 0%, #4fc3f7 100%);">
      <div class="text-white mb-3 mb-md-0">
        Obby Rizki (211001077) &copy; 2025.
      </div>
    </div>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

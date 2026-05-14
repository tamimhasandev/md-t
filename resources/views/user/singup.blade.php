<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.1.0/mdb.min.css"
rel="stylesheet"/>
<style>
  @media (max-width: 600px) {
  
.card-body.p-5.text-center {
    padding: 1rem !important;}

.col-12.col-md-8.col-lg-6.col-xl-5 {
    padding: 0;
}
.container.py-5.h-100 {
    padding-top: 0 !important;
}
.shadow-2-strong{
  box-shadow: none !important;
}
}
</style>
</head>
<body>
        <section class="vh-100" >
            
            <div class="container py-5 h-100">
              <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                  <div class="card shadow-2-strong">
                    @if(Session::has('message'))
                    <p style="margin: 10px;
                    padding: 10px 10px;" class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
                    @endif
                    <div class="card-body p-5 text-center">
                      <h3 class="mb-4">Sign Up</h3>
                      <form action="{{ route('singup') }}" method="POST">
                        @csrf
                        <div class="form-outline mb-4">
                            <input name="name" type="text" class="form-control form-control-lg" />
                            <label class="form-label" for="typeEmailX-2">Name</label>
                          </div>
                          <select name="gender" class="form-select mb-4">
                            <option selected>Select Gender</option>
                            <option value="1">Male</option>
                            <option value="2">Female</option>
                            <option value="3">Other</option>
                          </select>
                      <div class="form-outline mb-4">
                        <input name="email" type="email" id="typeEmailX-2" class="form-control form-control-lg" />
                        <label class="form-label" for="typeEmailX-2">Email</label>
                      </div>
          
                      <div class="form-outline mb-4">
                        <input name="password" type="password" id="typePasswordX-2" class="form-control form-control-lg" />
                        <label class="form-label" for="typePasswordX-2">Password</label>
                      </div>          
                      <button class="btn btn-primary btn-lg btn-block" type="submit">Sing Up</button>
                    </form>
                    <a class="center mt-3 d-inline-block" href="{{ url('/user/login') }}">Log In</a>
                    <hr class="mt-1 mb-4">
                      <button onclick="window.location.href='{{ route('google.login') }}';" class="btn btn-lg btn-block btn-primary" style="background-color: #dd4b39;"
                        type="submit"><i class="fab fa-google me-2"></i> Sign in with google</button>
                      <!-- <button class="btn btn-lg btn-block btn-primary mb-2" style="background-color: #3b5998;"
                        type="submit"><i class="fab fa-facebook-f me-2"></i>Sign in with facebook</button> -->
          
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
    <!-- MDB -->
<script
type="text/javascript"
src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.1.0/mdb.min.js"
></script>
</body>
</html>
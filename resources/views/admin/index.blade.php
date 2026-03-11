<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SHI Admin">
    <meta name="keywords" content="SHI Admin" />
    <title>M S D Spring Bells Public School Admin</title>

    <!-- ========== Css Files ========== -->
    <link href="{{ asset('admins/css/root.css') }}" rel="stylesheet">
    <style type="text/css">
        body {
            background: #F5F5F5;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-form">
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="top" style="background:#fff;">
                    <img src="{{ asset('assets/images/logo/logo.png') }}" height="120px" style="margin: 0px;">
                </div>
                <div class="form-area">
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="group">
                        <input type="email" name="username" required class="form-control" placeholder="Username">
                        <i class="fa fa-user"></i>
                    </div>
                    <div class="group">
                        <input type="password" name="password" class="form-control" placeholder="Password">
                        <i class="fa fa-key"></i>
                    </div>
                    <input type="submit" name="login" style="width: 100%;" class="btn btn-default btn-block"
                        value="Login">
                </div>
            </form>
        </div>
    </div>
</body>

</html>

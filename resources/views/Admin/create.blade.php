<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
     <link rel="stylesheet" href="{{ asset("css/admin/login.css") }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>


</head>

<body>

    <section class="main-container">

        <section class="container-fluid box">
            <section class="container-fluid sub-box">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session("error") }}
                    </div>
                @endif
                <div class="text-center heading">
                    <h2>Create User</h2>
                </div>
                <button class="login-button mt-3"><a href="loginAdmin">Login</a></button>
                <form action="/createAdmin" class="form" method="post">
                    @csrf
                    <div>
                        <label for="">Username</label>
                        <input type="text" name="username" id="username" class="form-control"
                            placeholder="Enter your username" required>
                    </div>
                    <div>
                        <label for="">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your Email"
                            required>
                    </div>
                    <div>
                        <label for="">Phone</label>
                        <input type="tel" name="phone" id="phone" class="form-control"
                            placeholder="Enter your Phone No." required>
                    </div>
                    <div>
                        <label for="">Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Enter your password" required>
                    </div>
                    <div class="text-center">
                        <button class="login-button">Create</button>
                    </div>
                </form>
            </section>
        </section>
    </section>



</body>

</html>
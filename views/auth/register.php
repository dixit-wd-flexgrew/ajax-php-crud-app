<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../assets/styles/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>


    <div class="container-fluid register-form-cont d-flex flex-column align-items-center p-0">

        <nav aria-label="breadcrumb" class="login-nav" style="align-self: start !important;">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Register</li>
            </ol>
        </nav>

        <form class="register-form d-flex flex-column">
            <div>
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" autocomplete="additional-name">
                <span class="text-danger name-error d-block" style="width: 100%; height: 30px;"></span>
            </div>
            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" autocomplete="email">
                <span class="text-danger email-error d-block" style="width: 100%; height: 30px;"></span>
            </div>
            <div>
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password">
                <span class="text-danger password-error d-block" style="width: 100%; height: 30px;"></span>
            </div>
            <button type="submit" class="btn btn-primary align-self-start">Submit</button>
        </form>
    </div>

    <script src="../../assets/scripts/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $(".register-form-cont").on('submit', '.register-form', function(e) {
                e.preventDefault();
                $(".name-error").text("");
                $(".email-error").text("");
                $(".password-error").text("");
                const name = e.target.elements.name.value;
                const email = e.target.elements.email.value;
                const password = e.target.elements.password.value;
                $.ajax({
                    url: "../../ajax/registerQuery.php",
                    type: "POST",
                    contentType: "application/json",
                    dataType: "json",
                    data: JSON.stringify({
                        name: name,
                        email: email,
                        password: password
                    }),
                    success: function(data) {
                        console.log(data);
                        if (data.status === "error") {
                            if (data.message) {
                                $(".toast-msg").text(data.message).fadeIn();
                                setTimeout(() => {
                                    $(".toast-msg").fadeOut();
                                }, 3000);
                            }
                            if (data.errors.name) {
                                $(".name-error").text(data.errors.name);
                            }
                            if (data.errors.email) {
                                $(".email-error").text(data.errors.email);
                            }
                            if (data.errors.password) {
                                $(".password-error").text(data.errors.password);
                            }
                            return;
                        }

                        if (data.status === "success") {
                            window.location.href = data.redirect;
                        }
                    }
                })
            })
        })
    </script>
</body>

</html>
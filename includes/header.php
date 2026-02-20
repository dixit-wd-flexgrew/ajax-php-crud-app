<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini E-commerce</title>
    <link rel="stylesheet" href="./assets/styles/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/styles/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="navbar-cont p-0 w-100">
            <a class="navbar-brand p-0 m-0" href="index.php">AjaxApi</a>
            <ul class="navbar-nav gap-2 ms-auto mb-2 mb-lg-0 me-3">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./products.php">Product</a>
                </li>
                <?php
                if (isset($_SESSION["user_type"])) {
                    echo "
                        <li class='nav-item'>
                        <a class='nav-link' href='./addProduct.php'>Add Product</a>
                        </li>";
                }
                ?>
            </ul>

            <div class="cart-icon-cont position-relative d-flex me-5">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" version="1.1" id="Capa_1" width="800px" height="800px" viewBox="0 0 902.86 902.86" xml:space="preserve">
                    <g>
                        <g>
                            <path d="M671.504,577.829l110.485-432.609H902.86v-68H729.174L703.128,179.2L0,178.697l74.753,399.129h596.751V577.829z     M685.766,247.188l-67.077,262.64H131.199L81.928,246.756L685.766,247.188z" />
                            <path d="M578.418,825.641c59.961,0,108.743-48.783,108.743-108.744s-48.782-108.742-108.743-108.742H168.717    c-59.961,0-108.744,48.781-108.744,108.742s48.782,108.744,108.744,108.744c59.962,0,108.743-48.783,108.743-108.744    c0-14.4-2.821-28.152-7.927-40.742h208.069c-5.107,12.59-7.928,26.342-7.928,40.742    C469.675,776.858,518.457,825.641,578.418,825.641z M209.46,716.897c0,22.467-18.277,40.744-40.743,40.744    c-22.466,0-40.744-18.277-40.744-40.744c0-22.465,18.277-40.742,40.744-40.742C191.183,676.155,209.46,694.432,209.46,716.897z     M619.162,716.897c0,22.467-18.277,40.744-40.743,40.744s-40.743-18.277-40.743-40.744c0-22.465,18.277-40.742,40.743-40.742    S619.162,694.432,619.162,716.897z" />
                        </g>
                    </g>
                </svg>
                <span class="cart-icon-count position-absolute">0</span>
            </div>

            <?php
            if (isset($_SESSION['user_name'])) {
                echo "<div class='dropdown'>
                        <button class='user-name btn btn-secondary dropdown-toggle' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                        {$_SESSION['user_name']}
                        </button>
                        <ul class='dropdown-menu dropdown-link-active-bg-black' style='min-width: 100% !important; padding: 8px 12px;'>
                            <li><span class='dropdown-item p-0'><a href='./views/auth/logout.php' class='text-black text-decoration-none'>Logout</a></span></li>
                        </ul>
                    </div>";
            } else {
                echo "<div class='login-btn-cont'><a class='login-btn btn btn-primary text-white text-decoration-none' href='./views/auth/login.php'>login</a>
                    </div>
                    <div class='mx-1'></div>
                    <div class='register-btn-cont'><a class='register-btn btn btn-primary text-white text-decoration-none' href='./views/auth/register.php'>Register</a>
                    </div>";
            }
            ?>
        </div>
    </nav>


    <script src="./assets/scripts/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>

</html>
<?php

function validateLogin($email, $password)
{
    $errors = [];

    // Email validation
    if (empty($email)) {
        $errors['email'] = "Email is required";
    } else {
        $email = test_input($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format";
        }
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = "Password is required";
    } else {
        $password = test_input($password);
        if (strlen($password) < 8) {
            $errors['password'] = "Password must be at least 8 characters.";
        } elseif (!preg_match("/[A-Z]/", $password)) {
            $errors['password'] = "Password must start with a capital letter.";
        } elseif (!preg_match("/[a-z]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Lowercase Letter";
        } elseif (!preg_match("/[@$!%*?&]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Special Character (@$!%*?&)";
        } elseif (!preg_match("/[0-9]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Number";
        } elseif (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[@$!%*?&].*\d)[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
            $errors['password'] = "Password format is invalid";
        }
    }

    // Final response
    if (!empty($errors)) {
        return [
            "status" => false,
            "errors" => $errors
        ];
    }

    return [
        "status" => true
    ];
}

function validateRegister($name, $email, $password)
{
    $errors = [];

    // Name validation
    if (empty($name)) {
        $errors['name'] = "Name is Required";
    } else {
        $name = test_input($name);
        if (!preg_match("/^[A-Z][a-zA-Z]{2,}\s[A-Z][a-zA-Z]{2,}$/", $name)) {
            $errors['name'] = "Name be like that: Emily Johnson or must 3 characters!";
        }
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = "Email is required";
    } else {
        $email = test_input($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format";
        }
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = "Password is required";
    } else {
        $password = test_input($password);
        if (strlen($password) < 8) {
            $errors['password'] = "Password must be at least 8 characters.";
        } elseif (!preg_match("/[A-Z]/", $password)) {
            $errors['password'] = "Password must start with a capital letter.";
        } elseif (!preg_match("/[a-z]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Lowercase Letter";
        } elseif (!preg_match("/[@$!%*?&]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Special Character (@$!%*?&)";
        } elseif (!preg_match("/[0-9]/", $password)) {
            $errors['password'] = "Password must contain at least 1 Number";
        } elseif (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[@$!%*?&].*\d)[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
            $errors['password'] = "Password format is invalid";
        }
    }

    // Final response
    if (!empty($errors)) {
        return [
            "status" => false,
            "errors" => $errors
        ];
    }

    return [
        "status" => true
    ];
}

function validateProductForm($name, $price, $category, $stock, $image, $isEdit = false)
{
    $errors = [];

    // name validation
    if (empty($name)) {
        $errors["name"] = "Name is Required";
    } else {
        $name = test_input($name);
        if (!preg_match("/^(?=.{3,100}$)[A-Za-z0-9]+(?:[ -][A-Za-z0-9]+)*$/", $name)) {
            $errors["name"] = "Name start with a capital letter and include a space between words.";
        }
    }

    if (empty($price)) {
        $errors["price"] = "Price is Required";
    } else {
        $price = test_input($price);
        if (!preg_match("/^(?:[1-9]\d{0,2}|1\d{3})\.\d{2}$/", $price)) {
            $errors["price"] = "Price must be between 1.00 and 1999.99 with 2 decimal digits.";
        }
    }

    if (empty($category)) {
        $errors["category"] = "Please Select any Category";
    } else {
        $category = test_input($category);
        if (!preg_match("/^[1-9]$/", $category)) {
            $errors["category"] = "Please Select Category between 1 to 9";
        }
    }

    if (empty($stock)) {
        $errors["stock"] = "Stock is Required";
    } else {
        $stock = test_input($stock);
        if (!preg_match("/^([5-9]|[1-9]\d|100)$/", $stock)) {
            $errors["stock"] = "Stock must be between 5 and 100";
        }
    }

    // image validation
    $allowedMime = [
        "image/jpg",
        "image/jpeg",
        "image/png",
        "image/webp"
    ];
    if (empty($image) || $image['error'] === 4) {
        if (!$isEdit) {
            $errors["image"] = "Product image is required";
        }
    } else {
        if ($image['error'] !== 0) {
            $errors["image"] = "Image upload failed";
        } elseif ($image['size'] > 5 * 1024 * 1024) {
            $errors["image"] = "Image must be less than 5MB";
        } else if (!in_array($image["type"], $allowedMime)) {
            $errors["image"] = "Only JPG, PNG, JPEG, WEBP images are allowed";
        }
    }



    // Final response
    if (!empty($errors)) {
        return [
            "status" => false,
            "errors" => $errors
        ];
    }

    return [
        "status" => true
    ];
}

function validateSearch($name)
{
    $errors = [];

    // name validation
    if (empty($name)) {
        $errors["name"] = "Name is Required";
    } else {
        $name = test_input($name);
        if (!preg_match("/^(?=.{3,100}$)[A-Za-z0-9]+(?:[ -][A-Za-z0-9]+)*$/", $name)) {
            $errors["name"] = "Search not valid";
        }
    }

    // Final response
    if (!empty($errors)) {
        return [
            "status" => false,
            "errors" => $errors
        ];
    }

    return [
        "status" => true
    ];
}

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

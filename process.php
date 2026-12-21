
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars(trim($_POST["fullname"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
    $dob = htmlspecialchars($_POST["dob"] ?? "");
    $gender = htmlspecialchars($_POST["gender"] ?? "");
    $course = htmlspecialchars($_POST["course"] ?? "");
    $college = htmlspecialchars(trim($_POST["college"] ?? ""));
    $address = htmlspecialchars(trim($_POST["address"] ?? ""));

    if (
        $fullname === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $dob === "" ||
        $gender === "" ||
        $course === "" ||
        $college === "" ||
        $address === ""
    ) {
        exit("Invalid registration details. Please go back and try again.");
    }

    session_start();

    $_SESSION["student"] = [
        "fullname" => $fullname,
        "email" => $email,
        "phone" => $phone,
        "dob" => $dob,
        "gender" => $gender,
        "course" => $course,
        "college" => $college,
        "address" => $address
    ];

    header("Location: success.php");
    exit();

} else {
    header("Location: index.html");
    exit();
}

?>

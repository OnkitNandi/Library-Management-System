<?php
session_start();
include "config/db.php";

if (isset($_POST['verify_user'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=? AND fullname=? AND username=? AND role=?");
    $stmt->bind_param("isss", $_POST['id'], $_POST['fullname'], $_POST['username'], $_POST['role']);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $otp = rand(1000, 9999);

        $_SESSION['otp'] = $otp;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = strtoupper($user['role']);

        echo json_encode(["status" => "success", "otp" => $otp]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit();
}

if (isset($_POST['verify_otp'])) {
    echo ($_POST['otp'] == $_SESSION['otp']) ? "success" : "error";
    exit();
}

if (isset($_POST['check_role'])) {
    $expected = $_SESSION['role'] . $_SESSION['user_id'];
    echo ($_POST['role_input'] == $expected) ? "success" : "error";
    exit();
}

if (isset($_POST['update_password'])) {

    if ($_POST['new_password'] !== $_POST['confirm_password']) {
        echo "pass_error";
        exit();
    }

    $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $hash, $_SESSION['user_id']);
    $stmt->execute();

    session_destroy();
    echo "success";
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        body {
            background: #f1f5f9;
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 320px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        input,
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
        }

        button {
            border: 1px solid #3b82f6;
            background: transparent;
            color: #3b82f6;
        }

        button:hover {
            background: #3b82f6;
            color: #fff;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- STEP 1 + OTP -->
        <div id="step1">

            <h2>Forgot Password</h2>

            <input type="number" id="id" placeholder="User ID">
            <input type="text" id="fullname" placeholder="Full Name">
            <input type="text" id="username" placeholder="Username">
            <input type="text" id="role" placeholder="Role">

            <button onclick="sendOTP()">Send OTP</button>

            <div id="otpForm" class="hidden">
                <input type="text" id="otp" placeholder="Enter OTP">
                <button onclick="verifyOTP()">Verify OTP</button>
            </div>

        </div>

        <!-- STEP 2 PASSWORD -->
        <div id="step2" class="hidden">

            <h2>Set New Password</h2>

            <input type="password" id="new_pass" placeholder="New Password">
            <input type="password" id="confirm_pass" placeholder="Confirm Password">

            <button onclick="updatePassword()">Update Password</button>

        </div>

    </div>

    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true
        };

        function sendOTP() {

            let id = $("#id").val();
            let fullname = $("#fullname").val();
            let username = $("#username").val();
            let role = $("#role").val();

            if (!id || !fullname || !username || !role) {
                toastr.error("Fill all fields");
                return;
            }

            Swal.fire({
                title: "Confirm Details",
                html: `ID:${id}<br>Name:${fullname}<br>Username:${username}<br>Role:${role}`,
                icon: "question",
                showCancelButton: true
            }).then(r => {

                if (r.isConfirmed) {

                    $.post("", {
                        verify_user: 1,
                        id,
                        fullname,
                        username,
                        role
                    }, res => {

                        let data = JSON.parse(res);

                        if (data.status == "success") {

                            toastr.success("OTP sent");

                            setTimeout(() => {
                                toastr.info("OTP: " + data.otp);
                            }, 1000);

                            $("#otpForm").removeClass("hidden");

                        } else {
                            toastr.error("User not found");
                        }

                    });

                }

            });
        }


        function verifyOTP() {

            let otp = $("#otp").val();

            $.post("", {
                verify_otp: 1,
                otp
            }, res => {

                if (res.trim() == "success") {

                    toastr.success("OTP Verified");

                    askRole();

                } else {
                    toastr.error("Wrong OTP");
                }

            });
        }


        function askRole() {

            Swal.fire({
                title: "Enter ROLE+ID",
                input: "text",
                inputPlaceholder: "TEACHER30",
                allowOutsideClick: false,
                preConfirm: (val) => {

                    if (!val) {
                        Swal.showValidationMessage("Required");
                        return false;
                    }

                    if (val !== val.toUpperCase()) {
                        Swal.showValidationMessage("Must be CAPITAL");
                        return false;
                    }

                    return $.post("", {
                            check_role: 1,
                            role_input: val
                        })
                        .then(res => {
                            if (res != "success") {
                                Swal.showValidationMessage("Wrong ROLE+ID");
                                return false;
                            }
                            return true;
                        });

                }

            }).then(r => {

                if (r.isConfirmed) {

                    toastr.success("Verified");

                    $("#step1").hide();
                    $("#step2").removeClass("hidden");

                }

            });

        }


        function updatePassword() {

            let new_pass = $("#new_pass").val();
            let confirm_pass = $("#confirm_pass").val();

            $.post("", {
                update_password: 1,
                new_password: new_pass,
                confirm_password: confirm_pass
            }, res => {

                if (res == "pass_error") {
                    toastr.error("Password mismatch");
                } else if (res == "success") {
                    Swal.fire("Success", "Password Updated", "success")
                        .then(() => location = "login.php");
                }

            });

        }
    </script>

</body>

</html>
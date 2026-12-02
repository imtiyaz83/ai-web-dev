
<!DOCTYPE html>
<html>
<head>
    <title>Registration Page</title>

    <link rel="stylesheet" type="text/css" href="css/style.css">

    <script src="js/validation.js"></script>
</head>

<body>

<table width="100%">

    <?php include_once "header.php"; ?>

    <tr>
        <td height="600" valign="top">

            <table width="100%">

                <tr>
                    <td colspan="2">
                        <h1>Registration Form</h1>
                    </td>
                </tr>
                <?php if (isset($_GET['status']) && $_GET['status'] == 'success') { ?>

                    <tr>
                        <td colspan="2">
                            <p class="success-message">
                                Congrats! You have been successfully registered.
                            </p>
                        </td>
                    </tr>

                <?php } else { ?>

                    <tr>
                        <td colspan="2">
                            <p>Hello <b>Imtiyaz</b>, Please register yourself!</p>
                        </td>
                    </tr>

                <?php } ?>
                <tr>
                    <td colspan="2" align="center">

                        <form name="registration"
                              method="POST"
                              action="register_action.php"
                              id="registration"
                              onsubmit="return validateRegistration()">

                            <!-- Name -->
                            <div>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       placeholder="Your Name">

                                <span id="nameError"
                                      class="error-message"></span>
                            </div>

                            <!-- Email -->
                            <div>
                                <input type="text"
                                       name="email"
                                       id="email"
                                       placeholder="Your Email">

                                <span id="emailError"
                                      class="error-message"></span>
                            </div>

                            <!-- Password -->
                            <div>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       placeholder="Your Password">

                                <span id="passwordError"
                                      class="error-message"></span>
                            </div>

                            <!-- Mobile -->
                            <div>
                                <input type="text"
                                       name="mobile"
                                       id="mobile"
                                       placeholder="Your Mobile">

                                <span id="mobileError"
                                      class="error-message"></span>
                            </div>

                            <!-- Submit -->
                            <div>
                                <button type="submit">
                                    Register
                                </button>
                            </div>

                        </form>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td>
            <p class="footer">
                All rights reserved @ 2026
            </p>
        </td>
    </tr>

</table>

</body>
</html>

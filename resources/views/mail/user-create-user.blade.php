<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to eDST System</title>

    <style>
        body {
            /* font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif;  */
            font-family: 'Poppins', Helvetica,Arial,sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
            -webkit-text-size-adjust: none;
            width: 100% !important;
            min-height: 100vh;
            line-height: 1.6em;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center
        }

        table th, table td {
            padding: 2px 20px;
        }

        p, h1, h2, h3{
            margin: 0.60rem 1rem;
        }


        .email-table{
            border: 1px solid #F0F0F0;
            background-color: #ffffff!important;
            width: 50%;
            border-collapse: collapse;
            border-radius: 4px;
        }

        .button {
            display: inline-block;
            padding: 0.5rem 2rem;
            background-color: #0056b3;
            color: #ffffff!important;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .button:hover {
            background-color: #003b80;
        }

        .email-header {
            color: white;
            padding: 8px;
            background-color: #262524;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .email-footer{
            padding: 2px;    
            background-color: #001523;
            color: white;
            font-size: 10px;
            text-align: center;
        }

        .email-footer a{
            color: white;
        }

        .footer-details {
            display:flex;
            text-align:left;
            gap:2rem;
            /* border: 1px solid red; */
        }

        .footer-table{
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .footer-table td {
            background-color: #001523;
        }

        .footer-description{
            width: 50%;
        }

        .img{
            height: 1rem;
            width: 1rem;
            object-fit: contain;
        }

        .email-img-cover{
            height: 10rem;
            width: 100%;
            padding: 0;
            object-fit: cover;
            background-image: url('https://images.pexels.com/photos/38519/macbook-laptop-ipad-apple-38519.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            text-align: center;
            background-size: cover;
            background-position: center;
        }

        .email-cover{
            /* height: 10rem;
            width: 100%; */
            padding: 0px;
            /* background-color: #f1f1f1; */
            text-align: center;
        }

        .email-cover img{
            object-fit: cover;
            height: 10rem;
            width: 100%;
        }
        
        .email-img{
            height: 50px;
            width: auto;
            /* object-fit: cover; */
            float: left;
            /* border: 1px solid red; */
        }

        .email-details{
            font-size: 0.75rem;
            color: black;
            font-weight: slightly lighter;
        }

        @media (max-width: 1200px) {

            .email-table{
                width: 60%;

            }
        }

        @media (max-width: 992px) {
            body{
                font-size: 80%;
            }
            .email-table{
                width: 70%;
            }
        }

        @media (max-width: 768px) {
            body{
                font-size: 70%;
            }
            .email-table{
                width: 80%;
            }

            .footer-details{
                display: block;
            }

            .footer-row td {
                display: block;
                width: auto;
            }
        }

        @media (max-width: 576px) {
            body{
                font-size: 60%;
            }
            .email-table{
                width: 100%;
            }
        }
    </style>

</head>

<body>

<table class="email-table">
    <tr>
        <th colspan="2" class="email-header">
            <img class="email-img" src="https://www.bir.gov.ph/images/bir_images/edst.png">
            <p>Enrollment Account Activation</p>
        </th>
    </tr>
    <tr>
        <td colspan="2" class="email-img-cover">
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <p style="font-weight: normal">Hello <b>Juan Dela Cruz</b>!</p>
            <p>Thank you for joining us. We're glad to have you on board.</p>
            <p> Your user account has been successfully created. Below, you'll find your temporary password to access your account:</p>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <table style="text-align: left;">
                <tr>
                    <th colspan="2">Account Details:</th>
                </tr>
                <tr>
                    <td>Email Address:</td>
                    <td>juandelacruz@gmail.com</td>
                </tr>
                <tr>
                    <td>Temporary Password:</td>
                    <td>password123</td>
                </tr>
            </table>
        </th>
    </tr>
    <tr>
        <td colspan="2">
                <p>
                    <b>NOTE:</b> Please change you password upon login and  <b>DO NOT SHARE</b> your credentials.
                </p>
                <p>
                    To access eDST platform, you may click the button below.
                </p>
        </th>
    </tr>
    <tr>
        <td colspan="2" style="display: flex; justify-content:center;">
            <a href="#" class="button">Login</a>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <p>Regards, <br />Support Team</p>
        </td>
    </tr>
    <tr>
        <td class="email-footer" colspan="2">
            <table class="footer-table" >
                <tr class="footer-row">
                    <td class="footer-description">
                        <b style="color: #ffdd00;">Please do not reply to this email.</b> <br>
                        To update your information, log in to <a href="#">EDST System</a>. <br>
                        If you do not have an account, please disregard this message.
                    </td>
                    <td class="footer-description">
                        <b style="color: #ffdd00;">Contact Us:</b> <br>
                        0999-999-9999 <br>
                        BIR eDST System Inc.<br>
                        555 Lorem Blvd, Ipsum City, Dolor, Philippines <br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;">
                        <span><a href="#" style="color: white;">Privacy</a></span> |
                        <span><a href="#" style="color: white;">Terms and Conditions</a></span> |
                        <span><a href="#" style="color: white;">FAQ</a></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center; border: 1px solid #001d30;">
                        Copyright ⓒ eDST. All rights reserved.
                    </td>
                </tr>
            </table>
        </td>
        </td>
    </tr>

</table>

</body>
</html>


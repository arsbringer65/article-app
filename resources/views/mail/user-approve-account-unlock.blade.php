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
            font-family: 'Poppins', Helvetica, Arial, sans-serif;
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

        table th,
        table td {
            padding: 2px 20px;
        }

        p,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            margin: 0.60rem 1rem;
        }


        .email-table {
            border: 1px solid #F0F0F0;
            background-color: #ffffff !important;
            width: 50%;
            border-collapse: collapse;
            border-radius: 4px;
            text-align: justify;
        }

        .button {
            display: inline-block;
            padding: 0.5rem 2rem;
            background-color: #0056b3;
            color: #ffffff !important;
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

        .email-footer {
            padding: 2px;
            background-color: #001523;
            color: white;
            font-size: 10px;
            text-align: center;
        }

        .email-footer a {
            color: white;
        }

        .footer-details {
            display: flex;
            text-align: left;
            gap: 2rem;
            /* border: 1px solid red; */
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .footer-table td {
            background-color: #001523;
            padding: 2px 20px !important;
        }

        .footer-description {
            width: 50%;
        }

        .img {
            height: 1rem;
            width: 1rem;
            object-fit: contain;
        }

        .email-img-cover {
            height: 10rem;
            width: 100%;
            padding: 0px;
            object-fit: cover;
            background-image: url('https://img.freepik.com/free-photo/finance-money-transaction-technology_31965-1134.jpg?size=626&ext=jpg');
            text-align: center;
            background-size: cover;
            background-position: center;
        }


        .email-cover {
            /* height: 10rem;
            width: 100%; */
            padding: 0px;
            /* background-color: #f1f1f1; */
            text-align: center;
        }

        .email-cover img {
            object-fit: cover;
            height: 10rem;
            width: 100%;
        }

        .email-img {
            height: 50px;
            width: auto;
            /* object-fit: cover; */
            float: left;
            /* border: 1px solid red; */
        }

        .email-details {
            font-size: 0.75rem;
            color: black;
            font-weight: slightly lighter;
        }

        @media (max-width: 1200px) {

            .email-table {
                width: 60%;

            }
        }

        @media (max-width: 992px) {
            body {
                font-size: 80%;
            }

            .email-table {
                width: 70%;
            }
        }

        @media (max-width: 768px) {
            body {
                font-size: 70%;
            }

            .email-table {
                width: 80%;
            }

            .footer-details {
                display: block;
            }

            .footer-row td {
                display: block;
                width: auto;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 60%;
            }

            .email-table {
                width: 100%;
            }

            p,
            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
                margin: 0.60rem 0;
            }
        }
    </style>

</head>

<body>

    <table class="email-table">
        <tr>
            <th colspan="2" class="email-header">
                <img class="email-img" src="https://www.bir.gov.ph/images/bir_images/edst.png">
                <p>Account Unlock Approve</p>
            </th>
        </tr>
        <tr>
            <td colspan="2" class="email-cover">
                <img src="https://media.istockphoto.com/id/1952345014/photo/human-resources-hr-management-recruitment-employment-concept-businesswomen-use-laptop-search.jpg?s=612x612&w=0&k=20&c=nVcX1GJmYd7-xTDEqRoC_i1PRBeH9S51iPs39IkasaM="
                    alt="">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p style="font-weight: normal">Hello <b>Juan Dela Cruz</b>!</p>
                <p>We're pleased to inform you that your request to unlock your account has been:</p>
                <h2 style="color:#198754;"> <b>APPROVED</b></h2>

            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p>You may now access your account with the following account details below.</p>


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
                        <td>Password:</td>
                        <td>password123</td>
                    </tr>
                </table>
                </th>
        </tr>
        <tr>
            <td colspan="2">
                <p>If you have any questions or need further assistance regarding your merged account, please contact
                    our support team immediately at <b>eDSTCustomerSupport@gmail.com</b>. We're here to assist you every
                    step of the way.</p>
                <p>Thank you for your continued trust in eDST. We look forward to serving you again in the future.</p>
                <p>To access eDST platform, you may click the button below.</p>
            </td>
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
                <table class="footer-table">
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

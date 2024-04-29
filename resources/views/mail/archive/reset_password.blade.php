<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .card {
            width: 50%;
            /* padding: 10px; */
            margin: 10px;
            margin: auto;
            margin-top: 10px;
        }

        .bg-gradient {
            padding: 10px;
            /* background-image: url("https://res.cloudinary.com/dbulfrlrz/images/f_auto,q_auto/v1707561053/wp-pme/what-is-email-security/what-is-email-security.png?_i=AA"); */
            background: rgb(128, 188, 189);
            background: linear-gradient(72deg, rgba(128, 188, 189, 1) 40%, rgba(170, 217, 187, 1) 67%);
        }
        .bg-color-primary{
            background-color: #80BCBD;
            color: white;
        }
        .bg-color-secondary{
            background-color: #AAD9BB;
            color: white;
        }

        .button {
            background-color: #80BCBD;
            border: none;
            text-decoration: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }

        .button:hover {
            background-color: #AAD9BB;
        }

        @media only screen and (max-width: 320px) {
            .card {
                width: 100%;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <table style="padding: 15px;" class="card">
        <tr>
            <td class="bg-color-primary" style="display: flex; justify-content:space-between; align-items:center; padding: 10px;">
                <img src="https://www.bir.gov.ph/images/bir_images/edst.png" alt="edst logo">
                <p><b>Password Reset</b></p>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 25px; padding-bottom: 10px;">Hi <u>[Email]</u>,</td>
        </tr>
        <tr>
            <td>
                <br />
                We received a request to reset your password.<br />
                <br />
            </td>
        </tr>
        <tr>
            <td>If you did not make this request, please ignore this email or contact us. <br /><br /></td>
        </tr>
        <tr>
            <td>Otherwise, click the link below to complete the process.</td>
        </tr>

        <tr>
            <td style="letter-spacing: 2px; text-align: center; padding: 25px;"><a href="#" class="button"
                    target="_blank"><strong>Reset Password</strong></a></td>
        </tr>

        <tr>
            <td style="padding-top: 25px; padding-bottom:25px;">
                Regards,<br />
                Support Team
            </td>
        </tr>
        <tr>
            <td class="bg-color-primary" style="padding: 10px;">
            </td>
        </tr>
    </table>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Login</title>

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
                /* border: 1px solid red; */
        }

        table th,
        table td {
            /* border-collapse: collapse; */
            padding-left: 20px;
            padding-right: 20px;
            /* border: 1px solid #000; */
            /* text-align: center !important; */
            /* padding: 0; */
        }

        p,
        h1,
        h2,
        h3 {
            margin: 0.60rem 1rem;
        }


        table {
            /* margin-left: auto;
            margin-right: auto; */
            border: 1px solid #F0F0F0;
            /* border: 1px solid red; */
            background-color: #ffffff !important;
            width: 50%;
            border-collapse: collapse;
            border-radius: 4px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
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
            background-color: #074173;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .email-footer {
            color: wheat;
            padding: 8px;
            background-color: #074173;
            text-align: center;
        }
        .email-footer a{
            color: white;
        }


        .footer-details {
            display: flex;
            text-align: left;
            gap: 2rem;
            /* border: 1px solid red; */
        }

        .footer-description {
            width: 50%;
        }

        .email-img-cover {
            height: 10rem;
            width: 10rem;
            object-fit: cover;
            /* background-image: url({{ asset('images/system-photos/system-banner.jpg') }}); */
            background-image: url('https://images.squarespace-cdn.com/content/v1/5eb9aa498e6ba97a3b6b2271/1591883770094-I9R0HG3LZ2R9L3XYACAF/img_pattern_black.png');
            text-align: center;
        }

        .email-cover {
            height: 10rem;
            width: 100%;
            background-color: #f1f1f1;
            text-align: center;
        }

        .email-img {
            height: 50px;
            width: auto;
            /* object-fit: cover; */
            float: left;
            /* border: 1px solid red; */
        }

        @media (max-width: 1200px) {

            table {
                width: 60%;

            }
        }

        @media (max-width: 992px) {
            body {
                font-size: 80%;
            }

            table {
                width: 70%;
            }
        }

        @media (max-width: 768px) {
            body {
                font-size: 70%;
            }

            table {
                width: 80%;
            }

            .footer-details {
                display: block;
            }

            .footer-description {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 60%;
            }

            table {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <table>
        <tr>
            <th colspan="2" class="email-header">
                {{-- <p>Hello! {{$info->taxpayer_name}}</p> --}}
                <img class="email-img" src="https://www.bir.gov.ph/images/bir_images/edst.png">
                <p>Verify Login</p>
            </th>
        </tr>
        <tr>
            <td colspan="2" class="email-img-cover">
                {{-- <p>Thank you for joining us. We're glad to have you on board. <br> Below are your email and temporary password.</p> --}}
                {{-- <img class="email-img" src="https://cdn-icons-png.flaticon.com/512/8515/8515501.png"> --}}
                {{-- <p>Email Account Activation</p> --}}
                <h1 style="font-weight: normal"><span>Hello!</span> <b>Juan Dela Cruz</b></h1>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p>Below is Your One-Time-Password</p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="display: flex; justify-content: center; font-size: 50px;">
                <p style="display: inline-block; padding: 10px; letter-spacing: 4px;">
                    <b
                        style="text-decoration: underline;
                    text-decoration-skip-ink: none;">4FF56H</b>
                </p>
                </th>
        </tr>
        <tr>
            <td colspan="2">
                <p style="color: #cc1d0a">
                    <b>DO SHARE SHARE YOUR OTP.</b>
                </p>
                </th>
        </tr>
        <tr>
            <td colspan="2">
                <p>
                <p>If you did not make this request, please contact us.</p>
                </p>
                </th>
        </tr>
        <tr>
            <td>
                <p>Regards, <br />Support Team</p>
            </td>
        </tr>
        {{-- <tr>
            <td class="email-footer">
                <p style="color: #F0F0F0; text-align:center">Copyright ⓒ eDST. All rights reserved.</p>
            </td>
        </tr> --}}
        <tr>
            <td class="email-footer">
                <div class="footer-details">
                    <div class="footer-description">
                        <p>
                            <b>Please do not reply to this email.</b> <br>
                            To update your information, log in to <a href="#">BIR Electronic Documentary Stamp
                                (eDST) Portal</a>. <br>
                            If you do not have a eDST account, disregard this message.
                        </p>
                    </div>
                    <div class="footer-description">
                        <p>
                            <b>Contact Us:</b> <br>
                            0999-999-9999 <br>
                            BIR eDST System Inc.<br>
                            555 Lorem Blvd, Ipsum City, Dolor, Philippines <br>
                        </p>
                    </div>
                </div>
                <div style="border: 1px solid rgb(50, 50, 50);">
                    Copyright ⓒ eDST. All rights reserved.
                </div>
            </td>
        </tr>

    </table>

</body>

</html>

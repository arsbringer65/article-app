<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">  --}}
    <title>Email</title>
</head>
<style>
    body{
        font-family: 'Poppins', sans-serif;
        margin: 0;
    }

    .email-container{
        padding: 4px;
    }

    .email-card{
        border: 1px solid #dee2e6 ;
        border-radius: 4px;
        width: 50%;
        margin: auto;
    }

    .email-header {
        color: white;
        padding: 8px;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
        background-image: url("https://images.pexels.com/photos/2847648/pexels-photo-2847648.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1");
    }

    .email-body{
        padding: 8px;
    }

    .email-footer{
        padding: 8px;    
        background-color: #dee2e6;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
    }

    .button{
        padding: 0.375rem 0.75rem;
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
        display: inline-block;
        font-weight: 400;
        line-height: 1.5;
        text-align: center;
        text-decoration: none;
        vertical-align: middle;
        cursor: pointer;
        border-radius: 0.25rem;
    }

    .button-container{
        display: flex;
        justify-content: center;
    }

    @media (max-width: 576px) {
        .email-card{
            width: 95%;
        }
        body{
            font-size: 80%;
        }
    }

    @media (max-width: 768px) {
        .email-card{
            width: 80%;
        }
    }



</style>
<body>

    <div class="email-container">
        <div class="email-card">
            <div class="email-header">
                <p>Hello! <strong>Juan Dela Cruz </strong> </p>
            </div>

            <div class="email-body">
                <p style="text-align: justify;">Thank you for joining us. We're glad to have you on board.</p>
                <p style="text-align: justify;">Below are your email and temporary password.</p>
                <p  style="">Email Address:  <b>juandelacruz@gmail.com</b> </p>
                <p style="">Password: <b>password123</b></p>
                <p style="text-align: justify;">Please change you password upon login and DO NOT SHARE your credentials.  </p>
                <p style="text-align: justify;">To access eDST platform, you may click the button below.   </p>
                <div class="button-container">
                    <a href="#" class="button">Login</a>
                </div>
                <p>Regards, <br />Support Team</p>
            </div>

            <div class="email-footer">

            </div>
        </div>

    </div>

</body>
</html>
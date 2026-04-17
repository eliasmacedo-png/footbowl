<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=PT+Mono&display=swap" rel="stylesheet">

    <!-- App css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />

    <title>Suporte</title>

    <style>
        html, body {
            width: 100%;
            height: 100%;
            background-color: #FAFAFA;
            overflow: hidden;
        }
        img {
            max-width: 100%;
        }
        .center {
            height: 100%;
            display: grid;
            place-items: center;
        }
        .column {
            display: flex;
            flex-direction: column;
        }
        .spacer {
            height: 20px;
        }
    </style>
</head>
<body>
    <div class="center">
        <div class="column">
            <img  src="{{ asset('assets/images/logoFootbowl2.svg') }}" alt="Logo" height="42">
            <div class="spacer"></div>
            <a href="https://wa.me/+5531988071502" class="btn btn-primary"><i class="mdi mdi-reply"></i>Contato</a>
        </div>
    </div>
</body>
</html>

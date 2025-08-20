<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="content-language" content="pt-br">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            biblioteca-TDS04
        </title>
        <style>
            .header{float: right;}
        </style>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    </head>
    <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <h2><b>biblioteca-TDS04</b></h2>
        <hr/>
        <br/>
        <br/>
        <div class="row justify-content-center row-cols-1 row-cols-md-3 mb-3 text-center">
            <div class="col">
            </div>
            <div class="card mb-4 rounded-3 shadow-sw">
                <div class="card-header py-3">
                    <h3 class="my-0fw-normal"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#DC143C" class="bi bi-person" viewBox="0 0 16 16">
                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                    </svg>&nbsp;&nbsp;<b>LOGIN_FILHO_DE_DEUS</b></h3>
                </div>
                <div class="card-body">
                    <form action="login.php" method="post">
                        <label class="form-label">Matricula</label>
                        <input class="form-control" type="text" name="Matricula" required placeholder="Digite a sua matricula!!"/>
                        <br/>
                        <label class="form-label">Senha</label>
                        <input class="form-control" type="password" name="senha" required placeholder="Digite a senha Cabeção"/>
                        <br/>
                        <input type="submit" class="btn btn-danger" values="LOGIN"/>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
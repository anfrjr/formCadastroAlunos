<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            background-image: url('./fundo.jpg');
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #f7e6fd;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }
        .login-card h3 {
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #333;
            text-align: center;
        }
        .btn-login {
            background: #2575fc;
            border: none;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #0e3b8f;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3>LOGIN IBCN KIDS</h3>
    <form method="POST" action="../user/login">
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required>
        </div>
        <button type="submit" class="btn btn-login w-100 text-white">Entrar</button>
    </form>
    <div class="text-center mt-3">
        <small><a href="#" class="text-decoration-none">Esqueceu sua senha?</a></small>
    </div>
</div>

</body>
</html>

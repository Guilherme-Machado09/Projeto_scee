<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>SCEE - Login</title>
    <style>
        body { background-color: #000; color: #0f0; font-family: monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { border: 2px solid #0f0; padding: 30px; border-radius: 8px; width: 300px; box-shadow: 0 0 15px rgba(0, 255, 0, 0.2); }
        h2 { text-align: center; margin-top: 0; }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #000; color: #0f0; border: 1px solid #0f0; box-sizing: border-box; font-family: monospace; }
        input:focus { outline: none; box-shadow: 0 0 5px #0f0; }
        button { width: 100%; padding: 10px; background: #0f0; color: #000; border: none; font-weight: bold; cursor: pointer; margin-top: 10px; font-family: monospace; font-size: 16px; }
        button:hover { background: #000; color: #0f0; border: 1px solid #0f0; }
        .error { color: #ff3333; font-size: 14px; text-align: center; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>>_ SCEE_LOGIN</h2>
        
        @if($errors->any())
            <p class="error">Acesso Negado: Login/Senha inválidos.</p>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <label>Usuario (Login):</label>
            <input type="text" name="login" required autocomplete="off" autofocus>
            
            <label>Senha:</label>
            <input type="password" name="senha" required>
            
            <button type="submit">ENTRAR</button>
        </form>
    </div>
</body>
</html>
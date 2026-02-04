<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #121212; --card: #1a1a1a; --accent: #800000; --accent-light: #a52a2a; --border: #2d2d2d; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg); height: 100vh; display: flex; justify-content: center; align-items: center; }
        
        .login-card { 
            background: var(--card); padding: 35px 30px; border-radius: 12px; 
            width: 90%; max-width: 350px; border-top: 4px solid var(--accent);
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
        }
        
        .header { text-align: center; margin-bottom: 25px; }
        .header h2 { color: white; font-size: 22px; letter-spacing: 1px; }
        .header p { color: #666; font-size: 12px; margin-top: 5px; }
        
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 11px; color: #888; margin-bottom: 6px; text-transform: uppercase; font-weight: 600; }
        
        .input-box { position: relative; }
        .input-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #444; font-size: 14px; }
        
        input { 
            width: 100%; padding: 12px 12px 12px 38px; background: #222; 
            border: 1px solid var(--border); border-radius: 6px; color: white; transition: 0.3s;
        }
        input:focus { outline: none; border-color: var(--accent); background: #282828; }
        
        button { 
            width: 100%; padding: 12px; background: var(--accent); border: none; 
            border-radius: 6px; color: white; font-weight: 600; cursor: pointer; 
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        button:hover { background: var(--accent-light); box-shadow: 0 5px 15px rgba(128,0,0,0.3); }
        
        .alert { 
            background: rgba(128,0,0,0.1); color: #ff6b6b; padding: 10px; 
            border-radius: 6px; font-size: 12px; margin-bottom: 15px; border: 1px solid rgba(128,0,0,0.2);
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <h2>LOGIN</h2>
            <p>Inventory System</p>
        </div>

        @if(session('error') || $errors->any())
            <div class="alert text-center">Akses Ditolak!</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="User ID" required>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit">Sign In</button>
        </form>
    </div>
</body>
</html>
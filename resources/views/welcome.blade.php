<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EG SPACE ZONE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #032a21; /* dark green */
            color: #e5fff5; /* light mint white */
            transition: background 0.3s, color 0.3s;
        }

        .center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 20px;
        }

        h1 {
            font-size: 50px;
            margin-bottom: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #a7f3d0; /* soft green */
        }

        p {
            font-size: 18px;
            margin-bottom: 40px;
            color: #d1fae5;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 12px 28px;
            border-radius: 8px;
            border: none;
            background: #10b981; /* emerald green */
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #059669;
            transform: scale(1.05);
        }

        .card {
            padding: 40px 50px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid #0f5132;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
        }
    </style>

</head>

<body>

    <div class="center">
        <div class="card">
            <h1>EG SPACE ZONE</h1>
            <p>Welcome to the ultimate green-themed productivity and social zone.</p>

            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

</body>

</html>

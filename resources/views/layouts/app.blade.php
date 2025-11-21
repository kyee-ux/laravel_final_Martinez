<!DOCTYPE html>
<html>
<head>
    <title>ComplimentBot Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
           
    background: linear-gradient(135deg, #d4a5ff 0%, #ffa5d8 100%);

            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            padding: 20px;
        }
        .container {
            background: white;  /* Gi-preserve ang white background */
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        .nav-btn {
            border-radius: 20px;
            padding: 12px 30px;
            margin: 8px;
            font-weight: 600;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .btn-home {
            background: #FFD1DC;
            color: #8A4F7D;
            border-color: #FFA8C2;
        }
        .btn-compliments {
            background: #C4F0FF;
            color: #2A6F97;
            border-color: #90E0EF;
        }
        .btn-mood {
            background: #D0F0C0;
            color: #2D6A4F;
            border-color: #9EE6A0;
        }
        .nav-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <nav class="mb-4 text-center">
        <a href="{{ route('home') }}" class="btn nav-btn btn-home">🏠 Home</a>
        <a href="{{ route('compliments.index') }}" class="btn nav-btn btn-compliments">💖 Compliments</a>
        <a href="{{ route('moods.index') }}" class="btn nav-btn btn-mood">😊 Mood Tracker</a>
    </nav>
    @yield('content')
</div>
</body>
</html>
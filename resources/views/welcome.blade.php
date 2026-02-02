<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mister-Quizz</title>
</head>
<body>
    <div class="menu">
     <a href="{{ route('leaderboard') }}" class="btn">Leaderboard</a>
        @auth
            <a href="{{ route('profile') }}">Profile</a>
            <a href="{{ route('quizz.start') }}">Start Quizz</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">Logout</button>
            </form>

        @endauth

            @guest
                <a href="{{ route('login') }}">Login</a>
            @endguest


    </div>


</body>
</html>
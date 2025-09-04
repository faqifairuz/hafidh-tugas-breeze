<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen bg-indigo-700">
    <div class="w-full max-w-xs m-auto bg-indigo-100 rounded p-5">
        <header>
            <img class="w-20 mx-auto mb-5" src="https://img.icons8.com/fluent/344/year-of-tiger.png" />
        </header>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label class="block mb-2 text-indigo-500" for="email" :value="__('Email')">Username</label>
                <input
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300"
                    id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                    autofocus autocomplete="username" placeholder="write your username?">
            </div>
            <div>
                <label class="block mb-2 text-indigo-500" for="password" :value="__('Password')">Password</label>
                <input
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300"
                    ttype="password" name="password" required autocomplete="current-password"
                    placeholder="write your Password?">
            </div>
            <div>
                <input class="w-full bg-indigo-700 hover:bg-pink-700 text-white font-bold py-2 px-4 mb-6 rounded"
                    type="submit">
            </div>
        </form>
        <footer>
            @if (Route::has('password.request'))
              
             <a class="text-indigo-700 hover:text-pink-700 mr-1  text-sm float-left" href="#"> {{ __('Forgot your password?') }}</a>

            @endif
           
            <a class="text-indigo-700 hover:text-pink-700 text-sm float-right" href="/register">Create Account</a>
        </footer>
    </div>
</div>

</body>
</html>

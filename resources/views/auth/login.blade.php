<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh">
<form method="post" action="{{ route('login.store')  }}" class="bg-white rounded-lg shadow-xl text-sm text-gray-500 border border-gray-200 p-8 py-12 w-80 sm:w-[352px]">
    @csrf
    <p class="text-2xl font-medium text-center">
        <span class="text-indigo-500">User</span> Login
    </p>

    <div class="mt-4">
        <label class="block">Email</label>
        <input placeholder="type here" required
               name="email"
               class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
    </div>

    <div class="mt-4">
        <label class="block">Password</label>
        <input type="password" placeholder="type here" required
               name="password"
               class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
    </div>

    <p class="mt-4">
        Create an account?
        <a href="{{ route('registration') }}" class="text-indigo-500">Click here</a>
    </p>

    <button type="submit"
            class="bg-indigo-500 hover:bg-indigo-600 transition-all text-white w-full py-2 rounded-md mt-4 cursor-pointer">
        Login
    </button>
</form>
</body>
</html>

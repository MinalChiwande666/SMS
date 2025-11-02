<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-tr from-indigo-100 via-blue-100 to-purple-100 
            flex items-center justify-center min-h-screen">
    <div
    class="bg-white shadow p-8 w-full max-w-md rounded-xl"
    >
    <h1 class="mb-4 text-2xl text-indigo-800 font-bold text-center">Login</h1>
    <form class="space-y-4">
       <input
       placeholder="Email..."
       type="email"
       required
       class="
        w-full 
        p-3
        border
        border-gray-200
        rounded
        focus:border-0
        focus:outline-none 
        focus:ring-2 
        focus:ring-indigo-400"
       />
     <input
       placeholder="Password"
       type="password"
       required
       class="
        w-full 
        p-3
        border
        border-gray-200
        rounded
        focus:border-0
        focus:outline-none 
        focus:ring-2 
        focus:ring-indigo-400"
       />
       <button type="submit" 
       class="w-full rounded-md bg-indigo-400 p-3 text-white font-semibold hover:bg-indigo-600">Login</button>
     </form>
     <p class="text-center mt-4 text-sm">Don't have an account?<a class="text-indigo-400 hover:text-indigo-800 font-semibold" href="#"> Register</a></p>
     <p class="mt-4 text-indigo-400 underline text-sm text-right"><a href="#" class='hover:text-indigo-800 '>Forgot Password</a></p>
   </div>
</body>
</html>
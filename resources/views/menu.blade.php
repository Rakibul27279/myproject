<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Menu</title>
  @vite('resources/css/app.css')
</head>
<body class="flex flex-col items-center mt-10 space-y-4">
  <a href="{{ route('menu') }}" class="border px-6 py-2 bg-gray-100">Menu</a>
  <a href="{{ route('search.page') }}" class="border px-6 py-2 bg-blue-100">Search</a>
  <a href="{{ route('add.page') }}" class="border px-6 py-2 bg-green-100">Add Customer</a>
</body>
</html>

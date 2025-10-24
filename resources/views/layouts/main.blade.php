<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $data['name'] }} - CV</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #f3f4f6;
      height: 100vh;
      overflow: hidden;
    }
  </style>
</head>
<body class="text-gray-800 font-sans">
  @yield('content')
</body>
</html>

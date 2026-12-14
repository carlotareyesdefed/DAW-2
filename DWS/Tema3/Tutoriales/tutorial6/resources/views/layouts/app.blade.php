<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo') · Centro</title>
    <style>
        body {font-family:Arial,sans-serif;max-width:850px;margin:35px auto;padding:0 16px;line-height:1.55}
        nav {padding:12px;background:#ecf1ff;margin-bottom:20px}
        a {color:#234fa5} label {display:block;margin:12px 0}
        input,select {padding:7px} button {padding:9px 13px;background:#243f83;color:white;border:0}
        .error {color:#a11}
    </style>
</head>
<body>
<nav><a href="/">Inicio</a></nav>
<main>@yield('contenido')</main>
</body>
</html>
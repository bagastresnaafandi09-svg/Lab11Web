<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web - PHP OOP Modular</title>
    <style>
        *{box-sizing:border-box} body{margin:0;font-family:Arial,sans-serif;background:#f3f4f6;color:#222}
        header{background:#26364a;color:white;padding:20px 28px}
        .layout{display:flex;min-height:calc(100vh - 120px)}
        nav{width:220px;background:#fff;padding:22px;border-right:1px solid #ddd}
        nav a{display:block;padding:12px;margin-bottom:8px;color:#26364a;text-decoration:none;border-radius:6px}
        nav a:hover{background:#e8eef5} main{flex:1;padding:28px}
        .content{background:white;padding:24px;border-radius:10px;box-shadow:0 2px 8px #0000000d}
        footer{padding:16px;text-align:center;background:#26364a;color:white}
        table{width:100%;border-collapse:collapse;margin-top:16px;background:white}
        th,td{border:1px solid #ddd;padding:11px;text-align:left;vertical-align:top}
        th{background:#e9eff6}.btn{display:inline-block;background:#2563eb;color:white;padding:10px 15px;border:0;border-radius:6px;text-decoration:none;cursor:pointer}
        .btn-danger{background:#dc2626}.btn-secondary{background:#64748b}
        .form-group{margin-bottom:16px}.form-group label{display:block;font-weight:bold;margin-bottom:7px}
        input[type=text],input[type=email],input[type=date],input[type=password],input[type=number],select,textarea{width:100%;padding:10px;border:1px solid #bbb;border-radius:5px}
        textarea{min-height:110px}.inline{display:inline-block!important;margin-right:15px}
        .alert{padding:12px;background:#e0f2fe;border-left:4px solid #0284c7;margin-bottom:15px}
        .actions a{margin-right:6px}
        @media(max-width:700px){.layout{display:block}nav{width:100%}main{padding:14px}table{font-size:13px}}
    </style>
</head>
<body>
<header>
    <h1>Lab10Web - Aplikasi Manajemen Artikel</h1>
    <p>Praktikum 10 | PHP OOP dan Framework Modular</p>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<div class="content">

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    *{box-sizing:border-box}
    body{font-family:Arial,sans-serif;margin:0;background:#f8fafc;color:#1e293b}
    header{background:#1e3a8a;color:#fff;padding:14px 24px}
    header h1{margin:0;font-size:20px}
    .layout{display:flex;min-height:70vh}
    nav{width:200px;background:#e2e8f0;padding:16px}
    nav a{display:block;padding:8px 0;color:#1e3a8a;text-decoration:none}
    nav a:hover{text-decoration:underline}
    main{flex:1;padding:24px}
    footer{text-align:center;padding:12px;background:#e2e8f0;font-size:13px}
    table{border-collapse:collapse}
    table.data{width:100%;background:#fff}
    table.data th,table.data td{border:1px solid #cbd5e1;padding:8px;text-align:left}
    table.data th{background:#1e3a8a;color:#fff}
    td{vertical-align:top;padding:6px 10px}
   input[type=text],
input[type=email],
input[type=password],
textarea,
select {
    width:100%;
    max-width:450px;
    padding:10px;
    border:1px solid #cbd5e1;
    border-radius:5px;
    margin-top:5px;
}

button {
    padding:9px 18px;
    background:#1e3a8a;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover {
    background:#2563eb;
}

main {
    flex:1;
    padding:24px;
}

nav a {
    display:block;
    padding:10px;
    color:#1e3a8a;
    text-decoration:none;
}

nav a:hover {
    background:#cbd5e1;
}

table.data {
    width:100%;
    background:white;
    border-collapse:collapse;
}

table.data th,
table.data td {
    border:1px solid #cbd5e1;
    padding:10px;
    text-align:left;
}

table.data th {
    background:#1e3a8a;
    color:white;
}
    button{padding:6px 14px;cursor:pointer}
    .error{color:#b91c1c}
    .ok{background:#dcfce7;border:1px solid #16a34a;padding:8px 12px;margin-bottom:12px}
    .gagal{background:#fee2e2;border:1px solid #dc2626;padding:8px 12px;margin-bottom:12px}
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
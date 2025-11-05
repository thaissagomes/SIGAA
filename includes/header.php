<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIGAA</title>

  <!-- puxar o favicon -->
<link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- pra puxar o css -->
  <link rel="stylesheet" href="css/style.css">

  <style>
    body {
      background: #f5f7fb;
      margin: 0;
      font-family: 'Roboto', sans-serif;
    }

    .sidebar {
      width: 240px;
      min-height: 100vh;
      background: rgba(0, 0, 47, 0.85);
      backdrop-filter: blur(6px);
    }

    .sidebar a {
      display: block;
      padding: 14px 18px;
      color: white;
      text-decoration: none;
      transition: .2s;
      border-left: 4px solid transparent;
    }

    .sidebar a:hover {
      background: rgba(255,255,255,0.15);
      border-left: 4px solid #69a6ff;
    }

    .header {
      background: gray;
      color: white;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .content {
      padding: 30px;
    }
  </style>

</head>
<body>

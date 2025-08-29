<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? $title : 'e-Absensi PKL' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        header {
            background-color: #003366;
             color: white;
            padding: 15px 30px;
        }
        header h1 {
            font-size: 24px;
            margin: 0;
        }
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        body {
            background-color: #f9f9f9;
        }
         .form-container {
        max-width: 400px;
        margin: 0 auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    </style>
</head>
<body>
<header class="d-flex justify-content-between align-items-center">
    <h1>e-Absensi PKL Pemerintah Kabupaten Bandung</h1>
    <img src="<?= base_url('assets/images/logo-pemkab.png') ?>" alt="Logo Pemkab" height="50">
</header>
<div class="container mt-4"></div>

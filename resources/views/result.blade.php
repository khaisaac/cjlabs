<!DOCTYPE html>
<html>

<head>
    <title>Hasil Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h3>Profil Anda</h3>

    <ul class="list-group">
        <li class="list-group-item">
            <strong>Nama:</strong> <?= $nama ?>
        </li>
        <li class="list-group-item">
            <strong>Email:</strong> <?= $email ?>
        </li>
    </ul>

    <a href="/" class="btn btn-secondary mt-3">
        Kembali
    </a>

</body>

</html>

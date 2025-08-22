<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title> 🧑‍💼Pagina principal</title>
</head>
<body>

    <h1 class="text-center"> Dashboard</h1>
    <div class="card" style="width: 18rem;"  >
    <div class="card-body" style="background-color: #f8f9fa;">
        <h5 class="card-title"> 🗃️ Gestion de Equipos</h5>
        <p class="card-text">Administra la información de los equipos, incluyendo nombre, ciudad, país, fecha de fundación y liga a la que pertenecen.</p>
        <a href="{{ route('Equipos.index') }}" class="btn btn-secondary"> 👉 Ir a equipos</a>
    </div>
    </div>


    <div class="card" style="width: 18rem;"  >
    <div class="card-body" style="background-color: #f8f9fa;">
        <h5 class="card-title"> 🗃️ Gestion de jugadores</h5>
        <p class="card-text">Administra la información de los jugadores, incluyendo nombre, ciudad, país, fecha de fundación y liga a la que pertenecen.</p>
        <a href="{{ route('Jugadores.index') }}" class="btn btn-secondary"> 👉 Ir a jugadores</a>
    </div>
    </div>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
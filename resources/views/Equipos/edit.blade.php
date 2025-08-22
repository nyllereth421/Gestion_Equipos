<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title> crear equipo</title>
</head>
<body>

<div class="col-md-12" ><br>
                <h1 class="text-center"> Crear equipo</h1>
            </div>
            <p>

            </p>
    <div class="container">
        <div class="row">
            
        </div>
            <form action="{{ route('Equipos.update' , $equipo->id)}}" method="post">
                @csrf
                <div class="form-group">
                    <label for="nombre_equipo">Nombre</label>
                    <input type="text" class="form-control" id="nombre_equipo" name="nombre_equipo" value="{{ $equipo->nombre_equipo }}">
                </div>
                <div class="form-group">
                   <label for="ciudad_equipo">ciudad</label>
                    <input type="text" class="form-control" id="ciudad_equipo" name="ciudad_equipo" value="{{ $equipo->ciudad_equipo }}"> 

                </div>
                <div class="form-group">
                   <label for="pais_equipo">pais</label>
                    <input type="text" class="form-control" id="pais_equipo" name="pais_equipo" value="{{ $equipo->pais_equipo }}"> 

                </div>
                <div class="form-group">
                   <label for="fundacion_equipo">fundacion</label>
                    <input type="date" class="form-control" id="fundacion_equipo" name="fundacion_equipo" value="{{ $equipo->fundacion_equipo }}"> 

                </div>
                <div class="form-group">
                   <label for="liga">liga</label>
                    <input type="text" class="form-control" id="liga_equipo" name="liga_equipo" value="{{ $equipo->liga_equipo }}"> 

                </div>

                <br>
                <div class="mb-3">
                    <button type="submit" class="btn btn-secondary"> Guardar</button>

                </div>
            </form>
            <a href="{{ route('Equipos.index') }}" class="btn btn-secondary"> ↩️ Regresar</a>


    </div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
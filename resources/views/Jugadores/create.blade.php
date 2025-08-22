<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title> 🏗️Crear Jugador</title>
</head>
<body>

<div class="col-md-12" ><br>
                <h1 class="text-center"> ✍️Crear Jugador</h1>

            </div>
            <p>

            </p>
    <div class="container">
        <div class="row">
            
        </div>
            <form action=" {{ route('Jugadores.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese el nombre del jugador">
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Ingrese el apellido del jugador">
                </div>

                <div class="form-group">
                    <label for="fechanacimiento">Fecha de nacimiento</label>
                    <input type="date" class="form-control" id="fechanacimiento" name="fechanacimiento" placeholder="">

                
                
                <div class="form-group">
                    <label for="nacionalidad">Nacionalidad</label>
                    <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" placeholder="Ingrese la nacionalidad del jugador">
                </div>
                <div class="form-group">
                    <label for="Equipo">Equipo</label>
                    <select class="form-control" id="equipo_id" name="equipo_id">
                        @foreach ($equipos as $equipo)
                            <option value="{{ $equipo->id }}">{{ $equipo->nombre_equipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="numerocamiseta">Número de camiseta</label>
                    <input type="number" class="form-control" id="numerocamiseta" name="numerocamiseta" min="1" max="99" placeholder="Ingrese el numero de camiseta del jugador">

                </div>
                <div>
                    <label for="posicion">posicion</label>
                    <select class="form-control" id="posicion" name="posicion">
                        <option value="">Seleccione una posicion</option>
                        <option value="delantero">Delantero</option>
                        <option value="medio">Medio</option>
                        <option value="defensa">Defensa</option>
                        <option value="arquero">Arquero</option>

                    </select>
                <div class="form-group">
                    <label for="salario">Salario</label>
                    <input type="number" class="form-control" id="salario" name="salario" min="1" max="9999999999999999999" placeholder="Ingrese el salario del jugador">
                </div>


                <div class="form-group">
                    <label for="fechacontratacion">Fecha de contratación</label>
                    <input type="date" class="form-control" id="fechacontratacion" name="fechacontratacion" >
                </div>

                <br>
                <div class="mb-3">
                    <button type="submit" class="btn btn-secondary"> Guardar</button>

                </div>
                </div>
            </form>
            <a href="{{ route('Jugadores.index') }}" class="btn btn-secondary"> ↩️ Regresar</a>


    </div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>lista de jugadores</title>
</head>
<body>

        <h1 class="text-center"> 🎮 Jugadores</h1> <br>

    
    <div class="container">
    <div class="text-center"> 
        <a href= "{{ route('Jugadores.create') }}" class="btn btn-secondary" class="text-center"> ✚ crear jugador</a> <br>
        <br>
    <table class="table table-striped table-hover">
        <tr>
            <th>id</th>
            <th>nombre</th>
            <th>apellido</th>
            <th>fecha_nacimiento</th>
            <th>nacionalidad</th>
            <th>posicion</th>
            <th>numero_camiseta</th>
            <th>fecha_contratacion</th>
            <th>salario</th>
            <th>equipo</th>
            <th>acciones</th>

        </tr>
        @foreach ($jugadores as $jugador)
            <tr>
                <td>{{$jugador->id}}</td>
                <td>{{$jugador->nombre}}</td>
                <td>{{$jugador->apellido}}</td>
                <td>{{$jugador->fechanacimiento}}</td>
                <td>{{$jugador->nacionalidad}}</td>
                <td>{{$jugador->posicion}}</td>
                <td>{{$jugador->numerocamiseta}}</td>
                <td>{{$jugador->fechacontratacion}}</td>
                <td>{{$jugador->salario}}</td>
                <td>{{$jugador->equipo->nombre_equipo}}</td>
                <td>
                    
                    <form action="{{ route('Jugadores.destroy', $jugador->id) }}" method="POST" >
                         @csrf
                         <a href="{{ route('Jugadores.edit',$jugador->id)}}" class="btn btn-dark">📝Editar</a>
                        <button type="submit" class="btn btn-info">🗑️Eliminar</button>
                        
                    </form>
                

                </td> 

            </tr>
        @endforeach

    </table>


         <a href="{{ route('welcome') }}" class=" btn btn-secondary" class="text-center"> ↩️ regresar</a>

    </div>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
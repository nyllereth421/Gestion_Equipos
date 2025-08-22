<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title> 📋Lista de equipos</title>
</head>
<body>
    <h1 class="text-center"> 🧑‍🤝‍🧑 Equipos</h1> 
    
    <br>
    <div class="container">
    <div class="text-center"> 
        <a  href="{{ route('Equipos.create') }}"  class="btn btn-secondary "> ✚ Crear Equipo </a>
    </div>
    <p></p>
    <div >
    <table class="table table-striped-columns">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Nombre</th>
            <th scope="col">Ciudad</th>
            <th scope="col">País</th>
            <th scope="col">Fecha_Fundación</th>
            <th scope="col">Liga</th>
            <th scope="col">Acciones</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($equipos as $equipo)
        <tr>
            <td>{{ $equipo->id }}</td>
            <td>{{ $equipo->nombre_equipo }}</td>
            <td>{{ $equipo->ciudad_equipo }}</td>
            <td>{{ $equipo->pais_equipo }}</td>
            <td>{{ $equipo->fundacion_equipo }}</td>
            <td>{{ $equipo->liga_equipo }}</td>
            
            <td>
            
          
                
            <form action="{{ route('Equipos.destroy', $equipo->id) }}" method="POST" >
                @csrf
                <a href="{{ route('Equipos.edit', $equipo->id)}}" class="btn btn-dark">📝Editar</a>
                <button type="submit" class="btn btn-info">🗑️Eliminar</button>
            </form>

            </td> 

        </tr>
        @endforeach
    </tbody>

</table>

    </table> 
    <a href="{{ route('welcome') }}" class=" btn btn-secondary" class="text-center"> ↩️ regresar</a>

    </div>
   

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
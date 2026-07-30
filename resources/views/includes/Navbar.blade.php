<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
    <a class="navbar-brand" href="#">Servientrega</a>
    <div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto">
    <li class="nav-item dropdown">
       <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Registrar</a>
         <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('client.create') }}">Cliente</a></li>
            <li><a class="dropdown-item" href="{{ route('truker.create') }}">Conductor</a></li>
            <li><a class="dropdown-item" href="{{ route('truck.create') }}">Camión</a></li>
            <li><a class="dropdown-item" href="{{ route('province.create') }}">Provincia</a></li>
            <li><a class="dropdown-item" href="{{ route('warehouse.create') }}">Bodega</a></li>
            <li><a class="dropdown-item" href="{{ route('pakage.create') }}">Paquete</a></li>
            <li><a class="dropdown-item" href="{{ route('tracking.create') }}">Seguimiento</a></li>
            </ul>
    </li>
        <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Ver</a>
        <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="{{ route('client.index') }}">Clientes</a></li>
        <li><a class="dropdown-item" href="{{ route('truker.index') }}">Conductores</a></li>
        <li><a class="dropdown-item" href="{{ route('truck.index') }}">Camiones</a></li>
        <li><a class="dropdown-item" href="{{ route('province.index') }}">Provincias</a></li>
        <li><a class="dropdown-item" href="{{ route('warehouse.index') }}">Bodegas</a></li>
        <li><a class="dropdown-item" href="{{ route('pakage.index') }}">Paquetes</a></li>
        <li><a class="dropdown-item" href="{{ route('tracking.index') }}">Seguimientos</a></li>
        </ul>
        </li>
        </ul>
        </div>
    </div>
</nav>
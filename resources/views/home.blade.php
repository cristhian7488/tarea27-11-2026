@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card card-outline card-primary h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people me-2"></i>Usuarios</h5>
                    <p class="card-text">Administrar usuarios y asignar roles.</p>
                    <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">Ir a Usuarios</a>
                </div>
            </div>
        </div>
        @canany(['role-list', 'role-create', 'role-edit', 'role-delete'])
        <div class="col-md-4 mb-3">
            <div class="card card-outline card-success h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-shield-lock me-2"></i>Roles y Permisos</h5>
                    <p class="card-text">Gestionar roles y permisos del sistema.</p>
                    <a href="{{ route('roles.index') }}" class="btn btn-success btn-sm">Ir a Roles</a>
                </div>
            </div>
        </div>
        @endcanany
        @canany(['product-list', 'product-create', 'product-edit', 'product-delete'])
        <div class="col-md-4 mb-3">
            <div class="card card-outline card-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-box-seam me-2"></i>Productos</h5>
                    <p class="card-text">Crear, editar y listar productos.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-info btn-sm text-white">Ir a Productos</a>
                </div>
            </div>
        </div>
        @endcanany
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
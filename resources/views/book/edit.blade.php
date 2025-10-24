<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Editar Formulario</h2>
    <form action="{{ route('book.update') }}" method="POST">
        @csrf
        <input type="hidden" hidden="id" name="id" value="{{ $book->id }}">
        <div>
            <label> Nombre del autor</label>
            <input type="text" name="name" required value="{{ $book->name }}">
        </div>
        <br>
        <div>
            <label>Titulo del libro</label>
            <input type="text" name="title" required value="{{ $book->title }}">
        </div>
        <br>
        <div>
            <label>Año de creacion del libro</label>
            <input type="number" name="age" required min="0" value="{{ $book->age }}">
        </div>
        <br>
        <div>
            <label>Cantidad disponible</label>
            <input type="number" name="count" required min="0" value="{{ $book->count }}">
        </div>
        <br>
        <div>
            <label>Genero del libro</label>
            <select name="gender" required>
                <option value="">Seleccionar</option>
                <option value="ficcion" {{ $book -> gender == 'ficcion' ? 'selected' : '' }}>Ficcion</option>
                <option value="accion" {{ $book -> gender == 'accion' ? 'selected' : '' }}>Accion</option>
                <option value="comedia" {{ $book -> gender == 'comedia' ? 'selected' : '' }}>Comedia</option>
            </select>
        </div>
        <br>
        <a href="{{ route('book.index') }}">Regresar</a>
        <button type="submit">Enviar</button>
    </form>
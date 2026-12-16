@extends('layouts.master')
@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header text-center">
                    Modificar película
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Título</label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="year" class="form-label">Año</label>
                            <input type="text" name="year" id="year" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="director" class="form-label">Director</label>
                            <input type="text" name="director" id="director" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="poster" class="form-label">Poster</label>
                            <input type="text" name="poster" id="poster" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="synopsis" class="form-label">Resumen</label>
                            <textarea name="synopsis" id="synopsis" rows="3" class="form-control"></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                Modificar película
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
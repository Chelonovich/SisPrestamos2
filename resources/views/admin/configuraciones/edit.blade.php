@extends('adminlte::page')



@section('content_header')
    <h1><b>Configuraciones/ Modificacion de la configuración</b></h1>
    <br>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">Modifique los datos del formulario</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{url('Admin/configuraciones',$configuracion->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Nombre de la Institucion</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre', $configuracion->nombre ?? '') }}" name="nombre" placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('nombre')
                                            <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Descripción de la Institucion</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('descripcion', $configuracion->descripcion ?? '') }}" name="descripcion" placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('descripcion')
                                            <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Dirección de la Institucion</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <input class="form-control" value="{{ old('direccion', $configuracion->direccion ?? '') }}" name="direccion" placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('direccion')
                                            <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Teléfono</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('telefono', $configuracion->telefono ?? '') }}" name="telefono" placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('telefono')
                                            <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Email</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" class="form-control" value="{{ old('email', $configuracion->email ?? '') }}" name="email" placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('email')
                                            <small style="color: red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Sitio Web</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('web', $configuracion->web ?? '') }}" name="web" placeholder="Escriba aquí...">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Moneda</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-coins"></i></span>
                                                </div>
                                                <select name="moneda" id="" class="form-control" >
                                                    <option value="usd" {{$configuracion->moneda=='usd' ? 'selected':''}}>Dólar Estadounidense (USD)</option>
                                                    <option value="eur" {{$configuracion->moneda=='eur' ? 'selected':''}}>Euro (EUR)</option>
                                                    <option value="jpy" {{$configuracion->moneda=='jpy' ? 'selected':''}}>Yen Japonés (JPY)</option>
                                                    <option value="gbp" {{$configuracion->moneda=='gbp' ? 'selected':''}}>Libra Esterlina (GBP)</option>
                                                    <option value="btc" {{$configuracion->moneda=='btc' ? 'selected':''}}>Bitcoin (BTC)</option>
                                                    <option value="inr" {{$configuracion->moneda=='inr' ? 'selected':''}}>Rupia India (INR)</option>
                                                    <option value="mxn" {{$configuracion->moneda=='mxn' ? 'selected':''}}>Peso Mexicano (MXN)</option>
                                                    <option value="cad" {{$configuracion->moneda=='cad' ? 'selected':''}}>Dólar Canadiense (CAD)</option>
                                                    <option value="chf" {{$configuracion->moneda=='chf' ? 'selected':''}}>Franco Suizo (CHF)</option>
                                                    <option value="ars" {{$configuracion->moneda=='ars' ? 'selected':''}}>Peso Argentino (ARS)</option>
                                                    <option value="clp" {{$configuracion->moneda=='clp' ? 'selected':''}}>Peso Chileno (CLP)</option>
                                                    <option value="pen" {{$configuracion->moneda=='pen' ? 'selected':''}}>Sol Peruano (PEN)</option>
                                                    <option value="brl" {{$configuracion->moneda=='brl' ? 'selected':''}}>Real Brasileño (BRL)</option>
                                                    <option value="Bs" {{$configuracion->moneda=='Bs' ? 'selected':''}}>Bolivianos (BOB)</option>
                                                    <option value="aud" {{$configuracion->moneda=='aud' ? 'selected':''}}>Dólar Australiano (AUD)</option>
                                                    <option value="cny" {{$configuracion->moneda=='cny' ? 'selected':''}}>Yuan Chino (CNY)</option>
                                                    <option value="sek" {{$configuracion->moneda=='sek' ? 'selected':''}}>Corona Sueca (SEK)</option>
                                                    <option value="nok" {{$configuracion->moneda=='nok' ? 'selected':''}}>Corona Noruega (NOK)</option>
                                                    <option value="rub" {{$configuracion->moneda=='rub' ? 'selected':''}}>Rublo Ruso (RUB)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="logo">Logo</label> <b> (*)</b>
                                    <input type="file" id="file" name="logo" accept=".jpg, .jpeg, .png" class="form-control" >
                                    @error('logo')
                                    <small style="color: red;">{{$message}}</small>
                                    @enderror
                                    <br>
                                    <center>
                                        <output id="list">
                                            @if(isset($configuracion->logo))
                                                <img src="{{ asset('storage/' . $configuracion->logo) }}" alt="Logo"  height="300px">
                                            @endif
                                        </output>
                                    </center>
                                    <script>
                                        function archivo(evt) {
                                            var files = evt.target.files; // FileList object
                                            // Obtenemos la imagen del campo "file".
                                            for (var i = 0, f; f = files[i]; i++) {
                                                //Solo admitimos imágenes.
                                                if (!f.type.match('image.*')) {
                                                    continue;
                                                }
                                                var reader = new FileReader();
                                                reader.onload = (function (theFile) {
                                                    return function (e) {
                                                        // Insertamos la imagen
                                                        document.getElementById("list").innerHTML = ['<img class="thumb thumbnail" src="',e.target.result, '" width="70%" title="', escape(theFile.name), '"/>'].join('');
                                                    };
                                                })(f);
                                                reader.readAsDataURL(f);
                                            }
                                        }
                                        document.getElementById('file').addEventListener('change', archivo, false);
                                    </script>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">Modificar</button>
                                <a href="{{url('Admin/configuraciones')}}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.card-body -->
              </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')

@stop

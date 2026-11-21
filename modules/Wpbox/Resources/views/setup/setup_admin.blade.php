@extends('layouts.app', ['title' => 'Configuración Embedded SignUp de WhatsApp'])
@section('content')
<div class="header pb-8 pt-2 pt-md-7">
    <div class="container-fluid">
        <div class="header-body">
            <h1 class="mb-3 mt--3">💬 Configuración Embedded SignUp de WhatsApp</h1>
            <div class="row align-items-center pt-2">
            </div>
        </div>
    </div>
</div>
<div class="container-fluid mt--8">
    <div class="row">
        <div class="col-12">
            @include('partials.flash')
        </div>
        <form>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden">
                        <div class="card-header shadow-lg">
                            <b>Paso 1: Crea una cuenta de desarrollador y una nueva app en Facebook</b>
                        </div>
                        <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
                            Primero, configura el producto Webhooks para tu aplicación:
                            <br /><br />

                            1. Abre tu aplicación en el <a target="_blank" href="https://developers.facebook.com/apps">Panel de Aplicaciones</a> y agrega el producto Webhooks si aún no lo has añadido.
                            <br /><br />
                            2. Haz clic en el producto Webhooks en el menú de la izquierda.
                            <br /><br />
                            3. Selecciona WhatsApp Business Account en el menú desplegable y haz clic en Suscribirse a este objeto.
                            <br /><br />
                            4. Agrega tu URL de devolución de llamada (Callback URL) y tu token de verificación, verifica y guarda los cambios.
                            <br /><br />

                            <b style="font-weight:bold">URL de devolución de llamada (Callback URL)</b><br />
                            <code style="color:green; font-weight:bold">
                                {{ rtrim(config('app.url'),'/')}}/webhook/wpbox/receive/{{$token}}
                            </code>
                            <br /><br />
                            <b style="font-weight:bold">Token de verificación (Verify token)</b><br />
                            <code style="color:green; font-weight:bold">
                                {{$token}}
                            </code>

                            <br /><br />
                            5. Haz clic en Campos de webhook (Webhook fields) -> Administrar y selecciona Messages.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
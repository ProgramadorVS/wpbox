<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden">
    <div class="card-header shadow-lg">
        <b>Paso 1: Crea una cuenta de desarrollador y una nueva app en Facebook</b>
    </div>
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
        @if ($company->getConfig('whatsapp_webhook_verified','no')=='yes')
            <div class="alert alert-success fade show" role="alert">
                ¡Felicidades! El Webhook se ha verificado correctamente.
            </div>
        @endif

        <p>
            1. Crea una cuenta de desarrollador y una nueva app en Facebook como se describe aquí
            <a target="_blank" href="https://developers.facebook.com/docs/whatsapp/cloud-api/get-started#set-up-developer-assets"><img style="height: 16px" src="{{ asset('uploads/default/wpbox/open.png')}}" /></a>
            <br />
            2. Una vez que tengas creada tu app en Facebook, en el panel de la aplicación ubica el producto WhatsApp -> Configuración.
            <br />
            3. Después ve a WhatsApp > Configuración e ingresa la siguiente información:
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
            4. Haz clic en Campos de webhook (Webhook fields) -> Administrar y selecciona Messages.
        </p>
    </div>
</div>
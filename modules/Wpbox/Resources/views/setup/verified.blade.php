<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden">
    <div class="card-header shadow-lg">
        <b>WhatsApp Cloud API - Estado de conexión</b>
    </div>
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div">
        @if ($company->getConfig('whatsapp_webhook_verified','no')!='yes' || $company->getConfig('whatsapp_settings_done','no')!='yes')
            <div class="alert alert-danger" role="alert">
                <strong>¡No conectado!</strong> Completa todos los pasos para conectar con WhatsApp Cloud API.
            </div>
            <button onclick="location.reload()" class="btn btn-outline-success" type="button">Actualizar estado</button>
        @else
            <div class="alert alert-success" role="alert">
                <strong>¡Conectado con éxito!</strong> Ya estás conectado a WhatsApp Cloud API y puedes comenzar a usar el sistema.
            </div>
        @endif
    </div>
</div>
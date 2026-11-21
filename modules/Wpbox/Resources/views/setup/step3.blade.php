<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden mt-4">
    <div class="card-header shadow-lg">
        <b>Paso 3: Obtén el ID de cuenta y el ID de número de teléfono</b>
    </div>
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
        <p>
            1. En la app de Facebook, dentro de WhatsApp -> Configuración de API, encontrarás el ID de número de teléfono (Phone number ID) y el ID de cuenta de WhatsApp Business (WhatsApp Business Account ID).
            <br />
            2. Cópialos y escríbelos aquí:
            @include('partials.input',['value'=>$company->getConfig('whatsapp_phone_number_id',''),'class'=>'col-md-6','required'=>false,'id'=>'phone','name'=>"ID de número de teléfono (Phone number ID)",'placeholder'=>"ID de número de teléfono"])
            @include('partials.input',['value'=>$company->getConfig('whatsapp_business_account_id',''),'class'=>'col-md-6','required'=>false,'id'=>'account','name'=>"ID de cuenta de WhatsApp Business (WABA ID)",'placeholder'=>"ID de cuenta de WhatsApp Business"])

            <button class="btn btn-secondary" type="submit">Guardar</button>
        </p>
    </div>
</div>
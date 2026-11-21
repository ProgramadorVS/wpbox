<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden mt-4">
    <div class="card-header shadow-lg">
        <b>Paso 2: Obtén tu token de acceso permanente</b>
    </div>
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
        <p>
            1. El proceso para crear un token de acceso permanente se explica a detalle en la documentación de Facebook
            <a target="_blank" href="https://developers.facebook.com/docs/whatsapp/business-management-api/get-started#1--acquire-an-access-token-using-a-system-user-or-facebook-login"><img style="height: 16px" src="{{ asset('uploads/default/wpbox/open.png')}}" /></a>
            <br />
            2. Una vez que tengas el token de acceso permanente, escríbelo aquí:
            @include('partials.input',['value'=>$company->getConfig('whatsapp_permanent_access_token',''),'class'=>'col-md-6','required'=>false,'id'=>'token','name'=>"Token de acceso permanente",'placeholder'=>"Token de acceso permanente"])

            <button class="btn btn-secondary" type="submit">Guardar token de acceso</button>
        </p>
    </div>
</div>
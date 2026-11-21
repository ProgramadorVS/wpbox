@extends('general.index', $setup)

@section('cardbody')
<form action="{{ $setup['action'] }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($setup['isupdate'])
        @method('PUT')
    @endisset

    <div class="row">
        @include('partials.fields', ['fields' => $fields])
    </div>

    @php
        $checkedMenus = $errors->any()
            ? old('allowed_menus', [])
            : old('allowed_menus', $selected_menus ?? []);
    @endphp

    <div class="mt-3 mb-4">
        <label class="form-control-label d-block mb-2">Menús Permitidos</label>
        <div class="row">
            @foreach ($available_menus as $menuKey => $menuLabel)
                <div class="col-md-3 col-6 mb-2">
                    <div class="custom-control custom-checkbox">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            name="allowed_menus[]"
                            id="menu_{{ $menuKey }}"
                            value="{{ $menuKey }}"
                            @checked(in_array($menuKey, $checkedMenus, true))
                        >
                        <label class="custom-control-label" for="menu_{{ $menuKey }}">
                            {{ $menuLabel }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        @error('allowed_menus')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        @error('allowed_menus.*')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    @if (isset($setup['isupdate']))
        <button type="submit" class="btn btn-primary">{{ __('Actualizar') }}</button>
    @else
        <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
    @endif
</form>
@endsection
@if ($errors->any())
<div class="alert alert-danger" role="alert" aria-live="polite">
    <div><strong>Periksa kembali data yang kamu masukkan.</strong>
        <ul style="margin:6px 0 0 18px;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
</div>
@endif

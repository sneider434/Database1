@if ($errors->any())
<div class="alert alert-danger">
    <button type="button" aria-hidden="true" class="close" onclick="this.parentElement.style.display='none'">×</button>
    <b>Warning -</b>
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@foreach (['success', 'successMsg'] as $key)
@if (session($key))
<div class="alert alert-success">
    <button type="button" aria-hidden="true" class="close" onclick="this.parentElement.style.display='none'">×</button>
    <span><b>Success -</b> {{ session($key) }}</span>
</div>
@endif
@endforeach

@if (session('error'))
<div class="alert alert-danger">
    <button type="button" aria-hidden="true" class="close" onclick="this.parentElement.style.display='none'">×</button>
    <span><b>Error -</b> {{ session('error') }}</span>
</div>
@endif

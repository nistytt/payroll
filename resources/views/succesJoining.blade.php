@extends('layouts.app_login')

@section('content')
<div class="container">
    <div class="_userForm-div">
        <div class="_user-form-head">
            <div class="text-center"> 
                <img src="{{ asset('images/check.png') }}" alt =''>
            </div>
            <p class="text-success"> Success!!</p>
        </div>
        <div class="form-group">
            <p class="text-center">Joining form save successfully</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    // swal("User Joining Form  Save successfully!");
    // @if (session('status'))
    //     swal({
    //         title: "Joining Form!",
    //         text: "Joining Form Save successfully!",
    //         icon: "success",
    //         button: "Go Main Page!",
    //         closeOnClickOutside: false,
    //     })
    //     .then((value) => {
    //         window.location.href='{{ url('/') }}';
    //     });
    // @else
    //     // setTimeout(30000);
    //     window.location.href='{{ url('/') }}';
    // @endif
</script>
@endpush
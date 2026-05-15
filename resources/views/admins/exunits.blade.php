@extends('layouts.adminlayout')

@section('content')
     <main class="app-main"  style="background: url('{{ asset('bgimage.png') }}') no-repeat center center;
             background-size: cover;
             min-height: 100vh;">
        <!--begin::App Content Header-->
        <div class="app-content-header">
        
            <livewire:admins.expaireunits></livewire:admins.expaireunits>
    
            </div>
            </div>
            <!--end::Row-->
          
@endsection

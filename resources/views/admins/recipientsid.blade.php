@extends('layouts.adminlayout')

@section('content')
     <main class="app-main"  style="background: url('{{ asset('bgimage.png') }}') no-repeat center center;
             background-size: cover;
             min-height: 100vh;">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
           <div class="container py-5 d-block justify-content-center align-item-center">
            
            
       
            <livewire:admins.recipientsid :recipient="$recipient"></livewire:admins.recipientsid>
    
            </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
@endsection

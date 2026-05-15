@extends('layouts.adminlayout')

@section('content')
     <main class="app-main"  >
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->

 
       
            <livewire:admins.inventory></livewire:admins.inventory>
    
           
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
@endsection

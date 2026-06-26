@extends('layouts.adminlayout')

@section('content')
     <main class="app-main"  >
        <!--begin::App Content Header-->
        <div class="app-content-header">
        
            <livewire:admins.edithospitals :hospital="$hospital"></livewire:admins.edithospitals>
    
            </div>
            </div>
            <!--end::Row-->
          
@endsection

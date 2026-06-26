@extends('layouts.adminlayout')

@section('content')
    <main class="app-main"
        >
        <!--begin::App Content Header-->
        <div class="app-content-header">
         
                    <livewire:admins.isradyusersfordashbord></livewire:admins.isradyusersfordashbord>
                    <livewire:admins.bloodcont></livewire:admins.bloodcont>
                    <livewire:admins.bloodchart></livewire:admins.bloodchart>
                    
                    
                </div>
            
        <!--end::Container-->
       


    </main>
@endsection

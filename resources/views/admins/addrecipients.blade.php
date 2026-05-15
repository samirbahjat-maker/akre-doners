@extends('layouts.adminlayout')

@section('content')
     <main class="app-main"  >
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
           <div class="container py-5 d-block justify-content-center align-item-center">
 
            <livewire:admins.showunitsforrequist></livewire:admins.showunitsforrequist>
            <livewire:admins.addrecipients></livewire:admins.addrecipients>
    
            </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        </main>
@endsection

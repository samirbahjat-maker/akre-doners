@extends('layouts.adminlayout')

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->

            <livewire:admins.allposts></livewire:admins.allposts>


        </div>
        <!--end::Row-->

        <!--end::Container-->
        </div>
    @endsection

@extends('layouts.adminlayout')

@section('content')
    <main class="app-main">
      

        <div class="container py-5 d-block justify-content-center align-item-center">
            <livewire:admins.showunitsforrequist></livewire:admins.showunitsforrequist>
            <livewire:admins.addrecipients></livewire:admins.addrecipients>

        </div>
    </main>
@endsection

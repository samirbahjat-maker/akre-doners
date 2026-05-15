@extends('layouts.app')

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        
                @auth
                <livewire:users.showposts></livewire:users.showposts>
                    
                @endauth    
                
            
        <!--end::Row-->
        </div>
        <!--end::Container-->
        </div>


    </main>
@endsection

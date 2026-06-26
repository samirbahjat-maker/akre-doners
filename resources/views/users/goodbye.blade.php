
@extends('layouts.app')
@section('content')
  <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container text-center mt-5">
    <h1>@lang('word.goodbye')</h1>
    <p>@lang('word.account_deleted_goodbye')</p>
    <a href="/" class="btn btn-primary mb-2">@lang('word.return_home')</a>
</div>
          </div>
          <!--end::Container-->
        </div>
        
      
</main>
@endsection
@isset($pageConfigs)
{!! Helper::updatePageConfig($pageConfigs) !!}
@endisset

@extends('layouts/commonMaster')

@section('page-style')
  {{-- CSS (en <head>) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3/dist/css/uikit.min.css" />
  @vite(['resources/css/web.css'])
@endsection

@section('layoutContent')
  @include('layouts/sections/public-navbar')

  <div class="landing-content">
    @yield('content')
  </div>

  @include('layouts/sections/footer/web-footer')
@endsection

@section('scripts')
  {{-- JS (antes de </body>) --}}
  <script src="https://cdn.jsdelivr.net/npm/uikit@3/dist/js/uikit.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/uikit@3/dist/js/uikit-icons.min.js"></script>
@endsection

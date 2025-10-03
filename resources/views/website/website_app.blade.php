<!DOCTYPE html>
<html lang="en">
<head>
   @include('website.layouts.header_link')
</head>
<body>
  <!--Header -->
    @include('website.layouts.header')
  <!--Header -->

    <!--content-->
        @yield('content')
    <!--content-->


  <!-- Footer -->
    @include('website.layouts.footer')


    @include('website.layouts.footer_link')
</body>
</html>
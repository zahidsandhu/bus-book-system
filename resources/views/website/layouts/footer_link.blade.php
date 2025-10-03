  <script src="{{ asset('website_assets/assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('website_assets/assets/js/script.js') }}"></script>
  <script src="{{ asset('website_assets/assets/js/sweetalert2.min.js') }}"></script>
  
  <script>

    @if(Session::has('message'))
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });

        var type = "{{ Session::get('alert-type','info') }}";
        switch (type) {
            case 'info':
                Toast.fire({
                    icon: 'info',
                    title: "{{ Session::get('message') }}"
                });
                break;

            case 'success':
                Toast.fire({
                    icon: 'success',
                    title: "{{ Session::get('message') }}"
                });
                break;

            case 'warning':
                Toast.fire({
                    icon: 'warning',
                    title: "{{ Session::get('message') }}"
                });
                break;

            case 'error':
                Toast.fire({
                    icon: 'error',
                    title: "{{ Session::get('message') }}"
                });
                break;
        }
    @endif
</script>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{asset('img/logo.png')}}" type="image/x-icon">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="author" content="Jesus Celis - celisweb" />
    <meta name="copyright" content="Tiendas Ciro S.A" />
    @include('layouts.head-css')

    <script
        src="https://code.jquery.com/jquery-3.7.0.min.js"
        integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unpkg.com/element-ui@2.5.4/lib/theme-chalk/index.css">

    @if(!isset($data->id))

        <title>Tiendas Ciro S.A. - mercadeo@tiendasciro.com</title>
        <meta name="description" content="Venta de productos para el hogar, electrodom&eacute;sticos en general. Email:mercadeo@tiendasciro.com">
        <link rel="canonical" href="https://www.tiendasciro.com">
        <meta property="og:title" content="Tiendas Ciro S.A. - mercadeo@tiendasciro.com">
        <meta property="og:description" content="Venta de productos para el hogar, electrodom&eacute;sticos en general. Email:mercadeo@tiendasciro.com">
        <meta property="og:type" content="WebPage">
        <meta property="og:image" content="http://tiendasciro.com/img/logo.png">
        <meta property="og:url" content="http://tiendasciro.com">

        <meta name="twitter:title" content="Tiendas Ciro S.A. - mercadeo@tiendasciro.com">
        <meta name="twitter:description" content="Venta de productos para el hogar, electrodom&eacute;sticos en general. Email:mercadeo@tiendasciro.com">
        <meta name="twitter:site" content="@ciroenlinea">
        <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"Tiendas Ciro S.A.","description":"Venta de productos para el hogar, electrodom&eacute;sticos en general. Email:mercadeo@tiendasciro.com"}</script>


    @endif



    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MCHXSJ78SG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-MCHXSJ78SG');
    </script>

    @yield('css-section')
    @yield('og-section')

</head>

<body >
<!--  @ include('home.layouts.partials.contentlista')-->


<div class="body_wrapper">

    @yield('content')

    <!--@ include('home.layouts.footer')-->
</div>

<div class="modal fade text-left" id="verproducto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="width: 40px; right: 0; position: absolute; padding: 10px;">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-container" >
                <div id="content_modal-producto" class="p-4">

                </div>
            </div>
        </div>
    </div>
</div>

@if(!Auth::user())
    <div class="modal fade text-left" id="user_iframe" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document"  >
            <div class="modal-content" >
                <button type="button" class="close actaualizar_token"  style="width: 40px; right: 0; position: absolute; padding: 10px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-container" style="background: #fafafa;">
                    <iframe class="user_iframe" width="100%" height="100%" src="{{route('login')}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
@endif


@include('layouts.vendor-scripts')
@yield('js-section')

</body>

</html>

 <!-- /header -->
 <section class="wrapper ">
     <div class="container pt-12 ">
         <div class="row">
             <div class="col-lg-9 col-xl-8 mx-auto">
                 <figure class="mb-10"><img class="img-fluid"
                         src="{{ asset('frontend/assets/img/illustrations/404.png') }}"
                         srcset="{{ asset('frontend/assets/img/illustrations/404@2x.png') }} 2x"
                         alt="{{ $title }}"></figure>
             </div>
             <!-- /column -->
             <div class="col-lg-8 col-xl-7 col-xxl-8 mx-auto text-center">
                 <h1 class="mb-3">{{ $type }}</h1>
                 <p class="">{{ $msg }}</p>
                 <a href="{{ route('admin.dashboard') }}" class="btn btn-primary rounded-pill">Go to Homepage</a>
             </div>
             <!-- /column -->
         </div>
         <!-- /.row -->
     </div>
     <!-- /.container -->
 </section>
 <!-- /section -->

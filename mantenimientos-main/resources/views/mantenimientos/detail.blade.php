@extends('layouts.app')

@section('content')

<style type="text/css">
   body { background: #f8f7f2 !important; } /* Adding !important forces the browser to overwrite the default style applied by Bootstrap */
</style>


<div class="container">
  <div class="row justify-content-left">
      <div class="col-md-3">
        <img src="{{ url('storage/images/media/logo.png') }}" class="card-img-top">
      </div>
      <div class="col-md-5" style="color: #5f4d4d;">
          <img src="{{ url('storage/images/media/slogan.png') }}" class="card-img-top">
      </div>
        <div class="col-md-4" style="color: #5f4d4d;">
            @include('layouts.contact')
        </div>
  </div>    
  <br> 

  <div class="row justify-content-center">
      <div class="col-md-3">
        <ul class="list-group">
            <li class="list-group-item list-group-item-dark" style="background-color: #5f4d4d;">
                <a href="{{ route('home') }}" style="color: red;">
                    <h5 style="color: #f8f7f2;">
                        <i class="far fa-laugh-beam"></i>&nbsp;&nbsp;&nbsp;Todos los productos
                    </h5>
                </a>
            </li>
            @foreach($categories as $category)
                <li class="list-group-item list-group-item-dark" style="background-color: #5f4d4d;">
                    <a href="{{ route('productsByCategory', $category->id) }}" style="color: red;">
                        <h5 style="color: #f8f7f2;">
                            <?php echo $category->category_icon ;?>&nbsp;&nbsp;&nbsp;{{ $category->category_name }}
                        </h5>
                    </a>
                </li>
            @endforeach
        </ul>
      </div>

      <div class="col-md-9">
        <h1><span class="badge bg-success" style="color:#f2f2f2;">{{ $product->name }}</span></h1>
        <div class="row">
          <div class="col-md-6">
            
            <div id="carouselExampleControls" class="carousel slide carousel-fade" data-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="{{ url('storage/images/products/'.$product->main_img_path) }}" class="d-block w-100">
                </div>

                @foreach ($product->images as $image)
                  <div class="carousel-item">
                    <img src="{{ url('storage/images/products/'.$image->img_path) }}" class="d-block w-100">
                  </div>
                @endforeach

              </div>
              <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
              </a>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card border-info" style="max-width: 20rem;">          
              <div class="card-body" style="padding: 10px;">
                <h1>
                  <span class="badge bg-light" style="color:#f2f2f2;">
                    $ {{ number_format($product->sell_price, 0, '.', '.') }}
                  </span>
               </h1>
              </div>
              <div class="card-body" style="background-color: #f8f7f2; padding: 10px;">
                <h5>{{ $product->short_description }}</h5>
              </div>
            </div>
            <br>
            <div>
              <?php
                if (!empty($product->more_description)) {
                  $keyArray = json_decode($product->more_description, true);
                }
              ?>

              @if (!empty($keyArray))
                <p><b>Características clave:</b></p>
                @foreach ($keyArray as $key)
                  <p>
                    <i class="fas fa-check" style="color:#2fbec9;"></i>&nbsp; {{ $key }}
                  </p>
                @endforeach
              @endif     

            </div>
          </div>
        </div>
        <br>
        @if( $product->youtube_link != "")
          <div class="card">
            <div class="card-body">
              <h5>Un breve review</h5>
              <iframe width="730" height="380" src="{{ $product->youtube_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
          </div>
        @endif

      </div>



  </div>
</div>
@endsection

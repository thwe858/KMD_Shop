@extends('layouts.front')
 @section('content')
 {{-- @php 
    var_dump($item);
 @endphp --}}
<!-- Product section-->
        <section class="py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="row gx-4 gx-lg-5 align-items-center">
                    <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0" src="{{$item->image}}" alt="..." /></div>
                    <div class="col-md-6">
                        <div class="small mb-1">Code No:{{$item->code_no}}</div>
                        <h1 class="display-5 fw-bolder">{{$item->name}}</h1>
                        <div class="fs-5 mb-5">
                             @if($item->discount > 0)
                                <span class="text-muted text-decoration-line-through">{{ $item->price }}</span>
                                {{ $item->price - ($item->price * ($item->discount / 100)) }} MMK
                            @else
                                {{ $item->price }} MMK
                            @endif
                        </div>
                        <p class="lead">{{$item->description}}</p>
                        <div class="d-flex">
                            <input class="form-control text-center me-3 qty" id="inputQuantity" type="num" value="1" style="max-width: 3rem" />
                            <button class="btn btn-outline-dark flex-shrink-0 addToCart" type="button" 
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}"
                                data-discount="{{ $item->discount }}"
                                data-image="{{ $item->image }}">
                                <i class="bi-cart-fill me-1"></i>
                                Add to cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Related items section-->
        
        <!-- Footer-->
@endsection
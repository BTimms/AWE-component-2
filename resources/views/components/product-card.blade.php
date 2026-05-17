<div class ="p-2 m-2 rounded -lg shadow-lg bg-gray-50 border-2 border-blue-900 max-w-md">
    <p>{{$product->productType->type}}</p>
    <p class="text-lg font-bold">{{$product->artist}}</p>
    <p class="text-md">{{$product->title}}</p>
    <p class="text-sm text-gray-600">£{{ number_format($product->price / 100, 2, '.', ',') }}</p>
    <img src="{{asset('storage/images/'.$product->imagename)}}" alt="product" class="m-5 w-40 max-w-xs">


    @if(Route::currentRouteName()=='home'||Route::currentRouteName()=='product')
        <button value="{{$product->id}}" class="bg-blue-400 hover:bg-blue-700 text-white font-bold py-2 px-2  rounded-full select-product">Select</button>
    @else
        @can('purchase-product')
            <button value="{{$product->id}}" class="bg-blue-400 hover:bg-blue-700 text-white font-bold py-2 px-2  rounded-full buy-product">Buy</button>
        @endcan
        @can('edit-product')
            <button value="{{$product->id}}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full update-product">Edit</button>
        @endcan
    @endif

</div>

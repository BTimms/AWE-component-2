<x-app-layout>
    <div class = "grid grid-cols-3">
    @foreach($products as $product)
        <div>
            <x-product-card :product="$product"/>
        </div>

 @endforeach
    </div>
    {{-- Display pagination links --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</x-app-layout>

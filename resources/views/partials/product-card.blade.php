<div class="group bg-surface rounded-2xl overflow-hidden border border-border shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-1">
    <a href="{{ route('products.show', $product->slug) }}" class="block relative overflow-hidden aspect-[3/4] bg-gray-100">
        @php
            $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
            $imagePath = $primaryImage ? asset('storage/' . $primaryImage->image_path) : asset('images/placeholder.jpg');
        @endphp
        <img 
            src="{{ $imagePath }}" 
            alt="{{ $product->name }}" 
            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
            onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

        @if($product->discount_percent > 0)
            <span class="absolute top-3 left-3 bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                -{{ $product->discount_percent }}%
            </span>
        @endif

        @if($product->is_new)
            <span class="absolute top-3 right-3 bg-white text-primary text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                New
            </span>
        @endif

        <!-- Quick Add Overlay -->
        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-500">
            <button onclick="event.preventDefault(); document.getElementById('quick-add-{{ $product->id }}').submit();" class="w-full bg-white/95 backdrop-blur-sm text-primary py-2.5 rounded-lg text-sm font-semibold hover:bg-accent hover:text-white transition-colors duration-300 shadow-lg">
                Tambah ke Keranjang
            </button>
        </div>
    </a>

    <form id="quick-add-{{ $product->id }}" action="{{ route('cart.add') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="color" value="{{ $product->variants->firstWhere('color')?->color ?? '' }}">
        <input type="hidden" name="size" value="{{ $product->variants->firstWhere('size')?->size ?? '' }}">
        <input type="hidden" name="quantity" value="1">
    </form>

    <div class="p-5">
        <p class="text-[11px] text-text-secondary uppercase tracking-wider mb-1.5 font-medium">{{ $product->category->name ?? 'Fashion' }}</p>
        <h3 class="text-sm font-medium text-text-primary mb-3 line-clamp-2 leading-snug group-hover:text-accent transition-colors duration-200">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-accent">
                {{ $product->name }}
            </a>
        </h3>
        <div class="flex items-center justify-between">
            <div class="flex items-baseline space-x-2">
                <span class="text-base font-bold text-text-primary">
                    Rp{{ number_format($product->final_price, 0, ',', '.') }}
                </span>
                @if($product->discount_price)
                    <span class="text-xs text-gray-400 line-through">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

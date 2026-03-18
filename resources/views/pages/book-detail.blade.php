@extends('layouts.app')
@section('content')

<section class="flex-row justify-between bg-gray-50 p-4 px-7 md:px-16 py-4">
    <!-- Mini Nav -->
    <div class="flex justify-between items-center pb-4">
        <p class="font-montserrat text-gray-900 font-medium text-xs">Home > Buku</p>
    </div>
    <!-- End Nav -->

    <!-- Content -->
    <div class="flex gap-4 mt-4">
        <div class="w-2/5">
        @php $fallback = asset('images/special-sale-1.jpg') @endphp
            <img src="{{ $detail['cover_image'] }}" class="mb-4 block mx-auto max-h-56"
            alt="{{ $detail['title'] }}" onerror="this.onerror=null;this.src='{{ $fallback }}'">
        </div>
        <div class="w-3/5">
            <p class="text-gray-500 uppercase font-normal text-sm font-montserrat">{{ $detail['author']['name'] }}</p>
            <h6 class="text-gray-900 capitalize font-medium text-lg font-montserrat">{{ $detail['title'] }}</h6>
            <h5 class="text-gray-900 font-medium text-xl font-montserrat mt-3">{{ $detail['details']['price'] }}</h5>
            <span class="text-[#C1121F] font-light text-sm font-montserrat mt-2">10%</span>
            <span class="text-[#669BBC] font-light text-sm font-montserrat line-through ms-2">{{ $detail['details']['price'] }}</span>
            <div class="flex gap-4 mt-4 max-w-sm">
                <button class="border border-gray-400 p-2 w-full">
                    <a href="" class="font-montserrat text-gray-900 font-medium text-sm">
                        <i class="fa-regular fa-heart me-1"></i>
                        Favorit
                    </a>
                </button>
                <button class="border border-gray-400 p-2 w-full">
                    <a href="" class="font-montserrat text-gray-900 font-medium text-sm">
                        <i class="fa-solid fa-share-nodes me-1"></i>
                        Bagikan
                    </a>
                </button>
            </div>
            <div class="max-w-sm">
                <button class="p-2 block bg-[#C1121F] mt-4 w-full">
                    <a href="" class="font-montserrat text-gray-200 font-medium text-sm">
                        <i class="fa-solid fa-cart-shopping me-1 text-gray-200"></i>
                        Keranjang
                    </a>
                </button>
            </div>
            <!-- Discount -->
            <div class="w-full bg-gray-200 p-4 mt-14">
                <div class="flex justify-between">
                    <h6 class="font-montserrat font-semibold text-lg text-gray-900">Voucher</h6>
                    <a href="" class="font-montserrat text-gray-900 font-medium text-sm underline">Lihat Semua</a>
                </div>
                <div class="flex gap-3 mt-4 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 [&::-webkit-scrollbar]:hidden">
                    <div class="flex gap-3 p-2 px-4 bg-gray-50 rounded-lg shadow-xl snap-start shrink-0 w-72">
                        <div class="w-2/3">
                            <h6 class="font-montserrat font-semibold text-sm text-gray-900">Diskon Rp. 10.000</h6>
                            <p class="font-montserrat text-xs text-gray-500 font-normal">Voucher potongan 10.000</p>
                            <ul class="list-disc pl-6 mt-2 mb-4">
                                <li class="font-montserrat text-gray-500 text-xs font-normal">Diskon belanja</li>
                                <li class="font-montserrat text-gray-500 text-xs font-normal">Berlaku s/d 31 Maret 2026</li>
                                <li class="font-montserrat text-gray-500 text-xs font-normal">Min. Belanja Rp. 100.000</li>
                            </ul>
                            <span class="font-montserrat text-gray-500 text-xs font-normal">Kode:</span>
                            <span class="uppercase font-montserrat text-[#003049] font-semibold text-xs">DISKON10K</span>
                            <i class="fa-regular fa-copy"></i>
                        </div>
                        <div class="grid w-1/3 justify-end content-between">
                            <img src="{{ asset('svgs/percent_discount.svg') }}" alt="percent illustration">
                            <a href="" class="font-montserrat font-normal text-sm text-gray-900 underline text-right">Info</a>
                        </div>
                    </div>
                    <div class="flex gap-3 p-2 bg-gray-50 rounded-lg shadow-xl">
                        <div class="w-2/3">
                            <h6 class="font-montserrat">Diskon 10.000</h6>
                        </div>
                        <div class="w-1/3">
                            jjjjj
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Discount -->
        </div>
    </div>
    <!-- End Content -->
    <!-- Detail Content -->
    <div class="my-4">
        <!-- Description -->
        <div class="my-4">
            <h6 class="font-montserrat text-gray-900 font-semibold text-lg mb-2">Deskripsi</h6>
            <p class="font-montserrat text-gray-900 font-normal line-clamp-3">{{ $detail['summary'] }}</p>
            <div class="flex justify-end">
                <button onclick="openModal()" class="font-montserrat text-gray-900 font-medium text-sm underline">
                    Baca Selengkapnya
                    <i class="fa-solid fa-angle-down text-gray-900 ms-1"></i>
                </button>
            </div>
        </div>
        <!-- End Desc -->
        <div class="flex gap-4 py-4">
            <!-- Book Detail -->
            <div class="w-2/5">
                <h6 class="font-montserrat text-gray-900 font-semibold text-lg mb-2">Detail Buku</h6>
                <div class="flex gap-4">
                    <div class="w-1/2">
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Penerbit</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">{{ $detail['publisher'] }}</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">ISBN</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">{{ $detail['details']['isbn'] }}</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Panjang</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Lebar</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
                        </div>
                    </div>
                    <div class="w-1/2">
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Tanggal Terbit</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">{{ $detail['details']['published_date'] }}</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Bahasa</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Indonesia</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Halaman</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Berat</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Book Detail -->
            <!-- Review -->
            <div class="w-3/5">
                <div class="flex justify-between">
                    <h6 class="font-montserrat font-semibold text-lg text-gray-900">Ulasan</h6>
                    <a href="" class="font-montserrat text-gray-900 font-medium text-sm underline">Ulasan Lainnya</a>
                </div>
            </div>
            <!-- End Review -->
        </div>
    </div>
    <!-- End Detail -->

    <!-- Description's Modal -->
    <div id="desc-modal" class="fixed inset-0 bg-gray-900/20 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded p-6 max-w-2xl w-full mx max-h-[80vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-montserrat font-semibold text-lg">Deskripsi</h3>
                <button onclick="closeModal()" class="text-gray-500 text-xl">&times;</button>
            </div>
            <p class="font-montserrat text-sm text-gray-700 leading-relaxed">{{ $detail['summary'] }}</p>
        </div>
    </div>
    <!-- End Modal -->
</section>

@endsection
@push('scripts')
<script>
    function openModal(){
        document.getElementById('desc-modal').classList.remove('hidden');
    }
    function closeModal(){
        document.getElementById('desc-modal').classList.add('hidden');
    }
    document.getElementById('desc-modal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();        
    })
</script>
@endpush
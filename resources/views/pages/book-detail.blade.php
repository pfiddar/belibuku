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
            <img src="{{ asset('images/special-sale-1.jpg') }}" alt="cover buku" class="mb-4 block mx-auto max-h-56">
        </div>
        <div class="w-3/5">
            <p class="text-gray-500 uppercase font-normal text-sm font-montserrat">Tiga Setia Gara</p>
            <h6 class="text-gray-900 capitalize font-semi text-lg font-montserrat">Kasih tubi</h6>
            <h5 class="text-gray-900 font-medium text-xl font-montserrat mt-3">Rp. 87.300</h5>
            <span class="text-[#C1121F] font-light text-sm font-montserrat mt-2">10%</span>
            <span class="text-[#669BBC] font-light text-sm font-montserrat line-through ms-2">Rp. 97.000</span>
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
            <p class="font-montserrat text-gray-900 font-normal line-clamp-3">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Animi debitis saepe nemo, maxime non provident ullam at iste odit eius eum repellat, incidunt perspiciatis delectus quisquam alias laboriosam natus molestias eveniet architecto totam dolor aperiam. Odit a unde aperiam, quisquam reiciendis officiis porro officia nihil fugiat voluptate adipisci nesciunt qui? Excepturi nemo nostrum recusandae mollitia enim praesentium iste consequatur aperiam voluptatum, libero, corrupti accusantium impedit repellat ut iusto! Necessitatibus nostrum voluptatibus quae odio quisquam illo cumque tempora quasi, ipsum odit consectetur dolorem deleniti beatae et iure repellat numquam assumenda, ducimus quas labore quibusdam exercitationem? Placeat, minima unde. Dolorum, officia nesciunt.</p>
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
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">ISBN</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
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
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">15 Juni 2020</h6>
                        </div>
                        <div class="mb-3">
                            <p class="font-montserrat text-gray-400 text-sm font-normal">Bahasa</p>
                            <h6 class="font-montserrat text-gray-900 font-normal text-sm">Gramedia</h6>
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
            <p class="font-montserrat text-sm text-gray-700 leading-relaxed">
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Labore in quasi dolor, esse debitis sint voluptas sit sed aliquid quod, minima porro nisi qui reiciendis quo doloremque corrupti! Nihil, est aut? Aliquid ipsa deleniti ad suscipit eos! A, sequi officia? Odit id explicabo, necessitatibus dolorem reprehenderit commodi, quisquam porro ea perferendis dignissimos sapiente iusto fugit dolores quasi in cumque dolorum eaque amet similique hic! Aliquid in veritatis quae accusamus commodi tenetur corporis magnam eos. Pariatur non ab, sed cumque dolores placeat, animi harum accusamus ipsum magnam ullam quas illo illum consequuntur repudiandae laboriosam esse sapiente? Cumque blanditiis delectus corporis eius?
            </p>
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
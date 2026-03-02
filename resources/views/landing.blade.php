@extends('layouts.app')
@section('content')

<section class="flex-row justify-between bg-gray-50">
    <!-- Hero Banner -->
    <div class="">
            <img src="{{ asset('svgs/banner.svg') }}" alt="" srcset="">
        </div>
        <!-- End Banner -->

        <!-- Show Cards -->
        <div
            class="grid grid-cols-1 max-w-full sm:grid-cols-2 md:grid-cols-4 gap-6 md:gap-6 justify-center mx-10 my-4 pt-7">
            <div class="p-5 bg-[#FDF0D5] content-center">
                <div class="h-32 my-4 justify-items-center content-center">
                    <img class="w-[150px] md:w-3/4" src="{{ asset('svgs/ec-gift-card.svg') }}" alt="" srcset="">
                </div>
                <div class="mt-5 lg:mt-14 mb-4">
                    <p class="font-bold text-center text-lg md:text-2xl font-montserrat my-4 text-gray-900">100%
                        Original</p>
                </div>
            </div>
            <div class="p-5 bg-[#FDF0D5] content-center">
                <div class="h-32 my-4 justify-items-center content-center">
                    <img class="w-[150px] md:w-3/4" src="{{ asset('svgs/ec-air-delivery.svg') }}" alt="" srcset="">
                </div>
                <div class="mt-5 lg:mt-14 mb-4">
                    <p class="font-bold text-center text-lg md:text-2xl font-montserrat my-4 text-gray-900">Packaging
                        <br> Rapi
                    </p>
                </div>
            </div>
            <div class="p-5 bg-[#FDF0D5] content-center">
                <div class="h-32 my-4 justify-items-center content-center">
                    <img class="w-[150px] md:w-3/4" src="{{ asset('svgs/ec-marketing.svg') }}" alt="" srcset="">
                </div>
                <div class="mt-5 lg:mt-14 mb-4">
                    <p class="font-bold text-center text-lg md:text-2xl font-montserrat my-4 text-gray-900">Koleksi <br>
                        Lengkap
                    </p>
                </div>
            </div>
            <div class="p-5 bg-[#FDF0D5] content-center">
                <div class="h-32 mt-4 justify-items-center content-center max-w-sm">
                    <img class="w-[150px] md:w-3/4" src="{{ asset('svgs/ec-secured-payment.svg') }}" alt="" srcset="">
                </div>
                <div class="mt-5 lg:mt-14 mb-4">
                    <p class="font-bold text-center text-lg md:text-2xl font-montserrat my-4 text-gray-900">Banyak <br>
                        Diskon</p>
                </div>
            </div>
        </div>
        <!-- End Cards -->

        <!-- Special Sale Cards -->
        <!-- Title -->
        <div class="grid grid-cols-2 justify-between mx-10 my-4 pt-7">
            <h3 class="font-bold text-2xl font-montserrat">Special Sale</h3>
            <a href="" class="text-end font-montserrat underline text-[#669BBC] hover:text-[#C1121F] ">Lihat Lainnya</a>
        </div>
        <!-- End Title -->

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-6 mx-10 my-4">
            <div
                class="bg-[#FDF0D5] w-full max-w-sm mx-auto bg-neutral-primary-soft p-6 border border-red-200 shadow-xs">
                <a href="#">
                    <img class="mb-6 block mx-auto max-h-60" src="{{ asset('images/special-sale-1.jpg') }}"
                        alt="product image" />
                </a>
                <div class="h-16">
                    <p class="font-normal font-montserrat uppercase text-xs sm:text-sm md:text-xs lg:text-sm">a. helwa
                    </p>
                    <a href="#">
                        <h5 class="text-lg lg:text-xl font-medium tracking-tight font-montserrat">Secrets Of Divine Love
                        </h5>
                    </a>
                </div>
                <div class="flex flex-row justify-between mt-2 items-center md:items-end relative">
                    <div class="">
                        <p class="text-lg lg:text-xl font-bold font-montserrat">Rp. 64.000</p>
                        <p class="text-sm lg:text-lg font-montserrat line-through text-[#669BBC]">Rp. 160.000</p>
                    </div>
                    <div
                        class="px-2 py-9 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                        <p class="font-bold text-gray-200 font-montserrat text-xs text-center">9%</p>
                    </div>
                </div>
            </div>
            <div
                class="bg-[#FDF0D5] w-full max-w-sm mx-auto bg-neutral-primary-soft p-6 border border-red-200 shadow-xs">
                <a href="#">
                    <img class="mb-6 block mx-auto max-h-60" src="{{ asset('images/special-sale-1.jpg') }}"
                        alt="product image" />
                </a>
                <div class="h-16">
                    <p class="font-normal font-montserrat uppercase text-xs sm:text-sm md:text-xs lg:text-sm">ahmad rifai rifan
                    </p>
                    <a href="#">
                        <h5 class="text-lg lg:text-xl font-medium tracking-tight font-montserrat">Bacalah Saat Hatimu Sedih
                        </h5>
                    </a>
                </div>
                <div class="flex flex-row justify-between mt-2 items-center md:items-end relative">
                    <div class="">
                        <p class="text-lg lg:text-xl font-bold font-montserrat">Rp. 46.750</p>
                        <p class="text-sm lg:text-lg font-montserrat line-through text-[#669BBC]">Rp. 85.000</p>
                    </div>
                    <div
                        class="px-2 py-9 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                        <p class="font-bold text-gray-200 font-montserrat text-xs text-center">55%</p>
                    </div>
                </div>
            </div>
            <div
                class="bg-[#FDF0D5] w-full max-w-sm mx-auto bg-neutral-primary-soft p-6 border border-red-200 shadow-xs">
                <a href="#">
                    <img class="mb-6 block mx-auto max-h-60" src="{{ asset('images/special-sale-1.jpg') }}"
                        alt="product image" />
                </a>
                <div class="h-16">
                    <p class="font-normal font-montserrat uppercase text-xs sm:text-sm md:text-xs lg:text-sm">alfia ramadhani
                    </p>
                    <a href="#">
                        <h5 class="text-lg lg:text-xl font-medium tracking-tight font-montserrat">Laut Memanggil
                        </h5>
                    </a>
                </div>
                <div class="flex flex-row justify-between mt-2 items-center md:items-end relative">
                    <div class="">
                        <p class="text-lg lg:text-xl font-bold font-montserrat">Rp. 69.300</p>
                        <p class="text-sm lg:text-lg font-montserrat line-through text-[#669BBC]">Rp. 99.000</p>
                    </div>
                    <div
                        class="px-2 py-9 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                        <p class="font-bold text-gray-200 font-montserrat text-xs text-center">70%</p>
                    </div>
                </div>
            </div>
            <div
                class="bg-[#FDF0D5] w-full max-w-sm mx-auto bg-neutral-primary-soft p-6 border border-red-200 shadow-xs">
                <a href="#">
                    <img class="mb-6 block mx-auto max-h-60" src="{{ asset('images/special-sale-1.jpg') }}"
                        alt="product image" />
                </a>
                <div class="h-16">
                    <p class="font-normal font-montserrat uppercase text-xs sm:text-sm md:text-xs lg:text-sm">dan brown
                    </p>
                    <a href="#">
                        <h5 class="text-lg lg:text-xl font-medium tracking-tight font-montserrat">The Da Vinci Code (Edisi Ke-3..
                        </h5>
                    </a>
                </div>
                <div class="flex flex-row justify-between mt-2 items-center md:items-end relative">
                    <div class="">
                        <p class="text-lg lg:text-xl font-bold font-montserrat">Rp. 139.300</p>
                        <p class="text-sm lg:text-lg font-montserrat line-through text-[#669BBC]">Rp. 199.000</p>
                    </div>
                    <div
                        class="px-2 py-9 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                        <p class="font-bold text-gray-200 font-montserrat text-xs text-center">70%</p>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <!-- End Cards -->
</section>

@endsection
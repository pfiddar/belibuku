@extends('layouts.app')
@section('content')

<section class="flex-row justify-between bg-gray-50 p-4 px-7 md:px-16 py-4">
    <!-- Mini Nav & Sorting -->
    <div class="flex justify-between items-center">
        <p class="font-montserrat text-gray-900 font-medium text-xs">Home > Buku</p>
        <div class="flex gap-3 items-center">
            <p class="font-montserrat text-sm text-gray-900 font-medium">Urutkan: </p>
            <form action="" class="max-w-sm mx-auto">
                <select name="sorting" id="sorting" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                    <option value="semua">Semua</option>
                    <option value="terbaru">Terbaru</option>
                    <option value="terlaris">Terlaris</option>
                </select>
            </form>
        </div>
    </div>
    <!-- End Nav & Sort -->

    <!-- Content -->
    <div class="flex gap-4 mt-4">
        <div class="w-1/4">
            <!-- Category -->
            <div class="p-2 border border-gray-400">
                <h5 class="mb-2 font-montserrat font-semibold text-gray-900">Kategori</h5>
                <ul>
                    @foreach($top_genre as $genre)
                    <li class="font-montserrat mb-1 text-sm">{{ $genre['genre'] }}</li>
                    @endforeach
                </ul>
            </div>
            <!-- End Category -->

            <!-- Writer -->
            <div class="mt-4">
                <h5 class="mb-2 font-montserrat font-semibold text-gray-900">Penulis</h5>
                <form action="" class="max-w-sm mx-auto">
                    <select name="penulis" id="penulis" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        <option value="semua">Semua Penulis</option>
                        <option value="tereliye">Tere Liye</option>
                        <option value="dewilestari">Dewi Lestari</option>
                    </select>
                </form>
            </div>
            <!-- End Writer -->

            <!-- Price -->
            <div class="mt-4">
                <h5 class="font-montserrat font-semibold text-gray-900">Harga</h5>
                <form action="" class="max-w-sm mx-auto">
                    <div class="flex">
                        <div>
                            <label for="min" class="font-montserrat text-gray-900 text-xs font-light">Minimum</label>
                            <input type="number" name="min" id="min" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        </div>
                        <div class="mx-2 align-bottom">-</div>
                        <div>
                            <label for="max" class="font-montserrat text-gray-900 text-xs font-light">Maximum</label>
                            <input type="number" name="max" id="max" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 w-full text-gray-200 box-border bg-[#669BBC] border border-transparent hover:bg-[#96bfd8] focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 text-sm px-4 py-2 focus:outline-none">Filter</button>
                </form>
            </div>
            <!-- End Price -->

        </div>
        <div class="w-3/4">
            <!-- Book Card -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($books['books'] as $book)
                <div
                    class="bg-[#FDF0D5] w-full p-6 border border-red-200 shadow-xs mb-4">
                    <a href="#">
                        @php $fallback = asset('images/special-sale-1.jpg') @endphp
                        <img class="mb-4 block mx-auto max-h-40" src="{{ $book['cover_image'] }}"
                            alt="{{ $book['title'] }}" onerror="this.onerror=null;this.src='{{ $fallback }}'"/>
                    </a>
                    <div class="h-10 sm:h-16">
                        <p class="font-normal font-montserrat uppercase text-xs">{{ $book['author']['name'] }}
                        </p>
                        <a href="#">
                            <h5 class="line-clamp-2 text-sm lg:text-base font-medium tracking-tight font-montserrat">{{ $book['title'] }}
                            </h5>
                        </a>
                    </div>
                    <div class="flex flex-row justify-between mt-2 items-center md:items-end relative">
                        <div class="">
                            <p class="text-sm lg:text-base font-bold font-montserrat">{{ $book['details']['price'] }}</p>
                            <p class="text-sm lg:text-base font-montserrat line-through text-[#669BBC]">{{ $book['details']['price'] }}</p>
                        </div>
                        <div
                            class="px-2 py-6 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                            <p class="font-bold text-gray-200 font-montserrat text-xs text-center">9%</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- End Card -->
        </div>
    </div>
    <!-- End Content -->
</section>

@endsection
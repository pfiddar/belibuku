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
                    <li class="font-montserrat mb-1 text-sm">
                        <a href="{{ route('book', ['genre' => $genre['genre']]) }}"
                            class="{{ request('genre') == $genre['genre'] ? 'font-bold text-[#C1121F]' : '' }}">{{ $genre['genre'] }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <!-- End Category -->

            <!-- Filter -->
            <div class="mt-4">
                <!-- Writer -->
                <h5 class="mb-2 font-montserrat font-semibold text-gray-900">Penulis</h5>
                <form action="{{ route('book') }}" method="GET" class="max-w-sm mx-auto">
                    <select name="author" id="author" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        <option value="">Semua Penulis</option>
                        @foreach($authors as $author)
                        <option value="{{ $author }}" {{ request('author') == $author ? 'selected' : '' }}>
                            {{ $author }}
                        </option>
                        @endforeach
                    </select>
                    <!-- End Writer -->
                    <!-- Price -->
                    <h5 class="font-montserrat font-semibold text-gray-900 mt-4">Harga</h5>
                    <div class="flex">
                        <div>
                            <label for="min" class="font-montserrat text-gray-900 text-xs font-light">Minimum</label>
                            <input type="number" name="min_price" id="min_price" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        </div>
                        <div class="mx-2 align-bottom">-</div>
                        <div>
                            <label for="max" class="font-montserrat text-gray-900 text-xs font-light">Maximum</label>
                            <input type="number" name="max_price" id="max_price" class="block w-full px-3 py-2 border border-gray-400 text-sm shadow-xs placeholder:text-body">
                        </div>
                    </div>
                    <!-- End Price -->
                    <button type="submit" class="mt-4 w-full text-gray-200 box-border bg-[#669BBC] border border-transparent hover:bg-[#96bfd8] focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 text-sm px-4 py-2 focus:outline-none">Filter</button>
                </form>
            </div>
            <!-- End Filter -->

        </div>
        <div class="w-3/4">
            <!-- Book Card -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($paginatedBooks as $book)
                <div
                    class="bg-[#FDF0D5] w-full p-6 border border-red-200 shadow-xs mb-4">
                    <a href="#">
                        @php $fallback = asset('images/special-sale-1.jpg') @endphp
                        <img class="mb-4 block mx-auto max-h-40" src="{{ $book['cover_image'] }}"
                            alt="{{ $book['title'] }}" onerror="this.onerror=null;this.src='{{ $fallback }}'" />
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
                        @if($book['discount'])
                        @php
                        $discountedPrice = $book['details']['price'] - ($book['details']['price'] * $book['discount']->discount / 100);
                        @endphp
                        <div class="">
                            <p class="text-sm lg:text-base font-bold font-montserrat">Rp {{ number_format($discountedPrice, 0, ',', '.') }}</p>
                            <p class="text-sm lg:text-base font-montserrat line-through text-[#669BBC]">Rp {{ number_format($book['details']['price'], 0, ',', '.') }}</p>
                        </div>
                        <div
                            class="px-2 py-6 bg-[#C1121F] flex relative md:absolute bottom-0 md:-bottom-6 right-0 size-10 justify-center items-center">
                            <p class="font-bold text-gray-200 font-montserrat text-xs text-center">{{ $book['discount']->discount }}%</p>
                        </div>
                        @else
                        <div>
                            <p class="text-sm lg:text-base font-bold font-montserrat">Rp {{ number_format($book['details']['price'], 0, ',', '.') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <!-- End Card -->

            <!-- Pagination -->
            <nav class="" aria-label="">
                <ul class="flex -space-x-px text-sm justify-center mt-7">
                    <li>
                        @if($pagination['hasPrevPage'])
                        <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['currentPage'] - 1]) }}" class="flex items-center justify-center text-gray-900 box-border border border-gray-600 hover:bg-[#96bfd8] hover:text-gray-200 font-medium text-sm w-9 h-9 focus:outline-none rounded-s-lg">
                            <span class="sr-only">Previous</span>
                            <svg class="w-4 h-4 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" />
                            </svg>
                        </a>
                        @endif
                    </li>

                    @for($i = max(1, $pagination['currentPage'] - 2); $i <= min($pagination['totalPages'], $pagination['currentPage'] + 2); $i++)
                        <li>
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="flex items-center justify-center box-border border border-gray-600 text-sm w-9 h-9 focus:outline-none
                        {{ $pagination['currentPage'] == $i ? 'bg-[#96bfd8] text-gray-200 font-semibold' : 'text-gray-900 font-medium hover:bg-[#96bfd8] hover:text-gray-200' }}">{{ $i }}</a>
                        </li>
                        @endfor

                        <li>
                            @if($pagination['hasNextPage'])
                            <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['currentPage'] + 1]) }}" class="flex items-center justify-center text-gray-900 box-border border border-gray-600 hover:bg-[#96bfd8] hover:text-gray-200 font-medium text-sm w-9 h-9 focus:outline-none rounded-e-lg">
                                <span class="sr-only">Next</span>
                                <svg class="w-4 h-4 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" />
                                </svg>
                            </a>
                            @endif
                        </li>
                </ul>
            </nav>
            <!-- End Pagination -->
        </div>
    </div>
    <!-- End Content -->
</section>

@endsection
@extends('layouts.app')
@section('content')

<section class="flex-row justify-between bg-gray-50 p-4">
    <!-- Mini Nav & Sorting -->
    <div class="flex justify-between items-center">
        <p class="font-montserrat text-gray-900 font-medium text-xs">Home > Buku</p>
        <div class="flex gap-3 items-center">
            <p class="font-montserrat text-sm text-gray-900 font-medium ">Urutkan: </p>
            <select name="sorting" id="sorting">
                <option value="semua">Semua</option>
                <option value="terbaru">Terbaru</option>
                <option value="terlaris">Terlaris</option>
            </select>
        </div>
        
        
    </div>
    <!-- End Nav & Sort -->
</section>

@endsection
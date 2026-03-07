<!-- Mini Navbar Contacts -->
<nav class="py-2 px-2 w-full z-10 content-center bg-[#669BBC]">
    <ul class="flex font-montserrat justify-start text-sm font-thin">
        <li class="mx-3 text-gray-100 "><i class="fa-solid fa-envelope me-1"></i><a class="hidden md:inline-block"
                href="#">belibukustore@gmail.com</a></li>
        <li class="mx-3 text-gray-100"><i class="fa-brands fa-facebook me-1"></i><a class="hidden md:inline-block"
                href="">@belibuku</a></li>
        <li class="mx-3 text-gray-100"><i class="fa-brands fa-x-twitter me-1"></i><a class="hidden md:inline-block"
                href="">@belibuku_store</a></li>
        <li class="mx-3 text-gray-100"><i class="fa-brands fa-instagram me-1"></i><a class="hidden md:inline-block"
                href="">@beli_buku</a></li>
    </ul>
</nav>
<!-- End Nav -->

<!-- Header -->
<header class="flex flex-wrap py-7 px-7 md:px-7 w-full justify-between bg-gray-100 z-10 top-0 start-0">
    <div class="flex items-center max-w-7xl">
        <a class="text-[#669BBC] font-extrabold font-comfortaa text-xl md:text-2xl whitespace-nowrap"
            href="#">BeliBuku.</a>
    </div>
    <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
        <button type="button" class="mx-2">
            <a href=""><i class="fa-brands fa-sistrix text-lg text-gray-900"></i></a>
        </button>
        <button type="button" class="">
            <a href=""><i class="fa-solid fa-user text-lg text-gray-900"></i></a>
        </button>
        <button type="button" onclick="navbar()"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm md:hidden hover:bg-neutral-400 focus:ring-2 focus:outline-none focus:ring-neutral-500" 
            aria-controls="navbar-default" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
    <div class="item-center justify-between hidden w-full md:flex md:w-auto md:order-1 basis-full md:basis-auto" id="navbar-sticky">
        <ul
            class="flex flex-col font-montserrat font-medium md:p-0 border md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 ">
            <li class="mx-3 text-gray-900 block"><a href="">Kategori</a></li>
            <li class="mx-3 text-gray-900 block"><a href="{{ route('book') }}">Buku</a></li>
            <li class="mx-3 text-gray-900 block"><a href="">E-Book</a></li>
            <li class="mx-3 text-gray-900 block"><a href="">Sale</a></li>
            <li class="mx-3 text-gray-900 block"><a href=""></a>Bantuan</li>
        </ul>
    </div>
</header>

@push('scripts')
<script>
    function navbar() {
            const nav = document.getElementById('navbar-sticky');
            nav.classList.toggle('hidden');
        }
</script>
@endpush
<!-- End Header -->
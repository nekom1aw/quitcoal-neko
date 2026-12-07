{{-- Isi footer memakai lebar yang sama dengan header (lg:max-w-6xl, tanpa jarak tepi di md ke atas) supaya logonya
     sejajar dengan logo header; di ponsel rata tengah seperti logo header ponsel --}}
<footer class="border-t mt-auto bg-black poppins-regular">
    <div class="mx-auto flex w-full flex-col items-center gap-6 px-4 py-8 text-center md:flex-row md:items-start md:gap-8 md:px-0 md:text-left lg:max-w-6xl">
        <div class="flex items-center h-full">
            {{-- Latar footer hitam, jadi logo ditampilkan putih --}}
            <img src="{{ asset('img/logos/logo.png') }}" alt="Logo Auriga" class="h-16 w-auto brightness-0 invert" />
        </div>

        <div class="text-[13px] sm:text-[14px] text-white lg:w-lg">
            <p>
                Menghadirkan energi bersih, terbarukan, dan berkeadilan di Indonesia
            </p>
        </div> 
    </div>
</footer>

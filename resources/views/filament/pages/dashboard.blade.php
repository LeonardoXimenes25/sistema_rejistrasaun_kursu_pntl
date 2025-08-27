<x-filament-panels::page>
    <div class="flex gap-4">
        <!-- Card 1 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/kursus">
             <p class="mt-2 text-gray-500">Total Kursu</p>
            <h2 class="text-xl font-semibold">{{ \App\Models\Kursu::count() }}</h2>
            </a>
        </div>

        <!-- Card 2 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/kategorias">
             <p class="mt-2 text-gray-500">Total Kategoria</p>
            <h2 class="text-lg font-semibold">{{ \App\Models\Kategoria::count() }}</h2>
            </a>
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/materias">
            <p class="mt-2 text-gray-500">Total Naran Kursu</p>
            <h2 class="text-lg font-semibold">{{ \App\Models\Materia::count() }}</h2>
            </a>
        </div>
    </div>

    <div class="flex gap-4">

         <!-- Card 4 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <p class="mt-2 text-gray-500">Kursu Ativa</p>
            <h2 class="text-lg font-semibold"> {{ \App\Models\Kursu::whereDate('data_hahu', '<=', now())
            ->whereDate('data_remata', '>=', now())
            ->count() }}</h2>
        </div>

        <!-- Card 2 -->
        
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/polisias?tableFilters[sexu][value]=M">
                 <p class="mt-2 text-gray-500">Total Mane</p>
            <h2 class="text-lg font-semibold">{{ \App\Models\Polisia::where('sexu', 'M')->count() }}</h2>
            </a>
           
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/polisias?tableFilters[sexu][value]=F">
            <p class="mt-2 text-gray-500">Total Feto</p>
            <h2 class="text-lg font-semibold">{{ \App\Models\Polisia::where('sexu', 'F')->count() }}</h2>
            </a>
        </div>

        <!-- Card 4 -->
        <div class="bg-white shadow rounded-lg p-4 flex-1 flex flex-col justify-between h-64">
            <a href="/admin/unidades">
            <p class="mt-2 text-gray-500">Total Unidade</p>
            <h2 class="text-lg font-semibold">{{ \App\Models\Unidade::count() }}</h2>
            </a>
        </div>
    </div>
</x-filament-panels::page>

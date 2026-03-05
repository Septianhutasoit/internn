<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-3 rounded-xl shadow-lg inline-block">
                    <i class="fas fa-truck-monster mr-2"></i>{{ __('Logistik & Armada') }}
                </h2>
                <p class="text-sm text-gray-500 mt-2 font-medium">Monitoring reservasi unit operasional tambang</p>
            </div>

            @if(auth()->user()->role == 'user' || auth()->user()->role == 'admin')
            <a href="{{ route('bookings.create') }}"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold rounded-xl hover:from-orange-600 hover:to-orange-700 transition-all duration-300 shadow-lg shadow-orange-200 group">
                <i class="fas fa-plus-circle mr-2 group-hover:rotate-90 transition-transform"></i>
                Request Unit Baru
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @if(auth()->user()->role == 'user')
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center text-orange-600 shadow-inner">
                        <i class="fas fa-clipboard-list text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Request Saya</p>
                        <p class="text-2xl font-black text-gray-900">{{ $myBookingsCount ?? 0 }}</p>
                    </div>
                </div>
                @endif

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center text-yellow-600 shadow-inner">
                        <i class="fas fa-hourglass-half text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pending</p>
                        <p class="text-2xl font-black text-yellow-600">{{ $pendingCount }}</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600 shadow-inner">
                        <i class="fas fa-check-double text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Approved</p>
                        <p class="text-2xl font-black text-green-600">{{ $approvedCount }}</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center text-red-600 shadow-inner">
                        <i class="fas fa-ban text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Rejected</p>
                        <p class="text-2xl font-black text-red-600">{{ $rejectedCount }}</p>
                    </div>
                </div>
            </div>

            <!-- SEARCH & FILTER -->
            <div class="bg-white mb-8 p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-wrap gap-4 items-center">
                <div class="relative flex-1 min-w-[300px]">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="searchInput" onkeyup="applyFilters()" placeholder="Cari unit atau peminjam..." class="w-full pl-12 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 transition-all">
                </div>
                <select id="statusFilter" onchange="applyFilters()" class="bg-gray-50 border-none rounded-xl py-3 px-6 text-sm font-bold focus:ring-2 focus:ring-orange-500">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">Peminjam</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">Unit Armada</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">Durasi</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold shadow-md">
                                            {{ substr($booking->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900">{{ $booking->user->name }}</div>
                                            <div class="text-[10px] uppercase font-bold text-gray-400">{{ $booking->user->role }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-16 flex-shrink-0">
                                            @if($booking->vehicle->image)
                                            <img class="h-12 w-16 rounded-lg object-cover shadow-sm border border-gray-100"
                                                src="{{ asset('storage/' . $booking->vehicle->image) }}" alt="unit">
                                            @else
                                            <div class="h-12 w-16 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                                                <i class="fas fa-truck-pickup"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900">{{ $booking->vehicle->name }}</div>
                                            <div class="text-[11px] font-mono text-orange-600 font-bold px-1.5 py-0.5 bg-orange-50 rounded border border-orange-100 inline-block">
                                                {{ $booking->vehicle->plate_number }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs font-bold text-gray-700">{{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}</div>
                                    <div class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Sampai {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                    $colors = ['pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200', 'approved' => 'bg-green-100 text-green-700 border-green-200', 'rejected' => 'bg-red-100 text-red-700 border-red-200'];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $colors[$booking->status] }}">
                                        {{ $booking->status }}
                                    </span>
                                    @if($booking->status == 'pending')
                                    <div class="text-[9px] text-gray-400 mt-1 font-bold italic">Menunggu Level {{ $booking->current_approval_level }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if(auth()->user()->role == 'approver' && $booking->status == 'pending' && auth()->user()->approval_level == $booking->current_approval_level)
                                    <div class="flex gap-2">
                                        <form action="{{ route('bookings.approve', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-lg shadow-sm transition">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg shadow-sm transition">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @else
                                    <span class="text-gray-300"><i class="fas fa-ellipsis-h"></i></span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3 opacity-20 font-black text-slate-400">
                                        <i class="fas fa-folder-open text-6xl"></i>
                                        <p class="uppercase tracking-widest">Data Kosong</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($bookings->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $bookings->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function applyFilters() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let status = document.getElementById('statusFilter').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                let show = text.includes(search) && text.includes(status);
                row.style.display = show ? '' : 'none';
            });
        }
    </script>
</x-app-layout>
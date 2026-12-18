<x-admin-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Keuangan Platform</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Data Transaksi</h1>
        </div>
    </div>

    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-5">
        <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-3">
            <select name="status" class="rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
                <option value="">Semua Status Pembayaran</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-colors cursor-pointer">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                    <tr>
                        <th class="p-3 rounded-l-lg">Invoice</th>
                        <th class="p-3">Kode Registration</th>
                        <th class="p-3">Nama Pembayar</th>
                        <th class="p-3">Metode Pembayaran</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 rounded-r-lg">Waktu Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $trx->invoice }}</td>
                            <td class="p-3 font-mono text-[#3f5249] whitespace-nowrap">{{ $trx->registration->kode_pendaftaran ?? '-' }}</td>
                            <td class="p-3 font-bold text-[#10241c]">{{ $trx->registration->user->name ?? 'N/A' }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $trx->metode_pembayaran ?? 'Midtrans' }}</td>
                            <td class="p-3 font-bold text-[#164a3a] whitespace-nowrap">Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $trx->status == 'paid' ? 'bg-[#003325] text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ $trx->status }}
                                </span>
                            </td>
                            <td class="p-3 text-xs text-[#3f5249] whitespace-nowrap">{{ $trx->paid_at ? \Carbon\Carbon::parse($trx->paid_at)->format('d M Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-[#3f5249]">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</x-admin-layout>

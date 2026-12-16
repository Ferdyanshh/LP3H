@extends('layouts.app')

@section('title', $label . ' - Pelatihan Pendamping Proses Produk Halal (PPH)')

@push('styles')
<style>
    .question-container {
        display: none;
    }
    .fade-in {
        animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="container mx-auto px-8 py-20">

    <div class="text-center mb-10">
        <h1 class="text-4xl font-semibold text-gray-900 mb-4">Selamat Datang di Pelatihan</h1>
        <p class="text-lg text-gray-700">
            Sekarang waktunya untuk mengerjakan {{ $label }} sebagai evaluasi {{ $jenis === 'pre' ? 'awal' : 'akhir' }} Anda.
        </p>
        <div class="max-w-2xl mx-auto mt-6 rounded-xl bg-white p-5 text-left shadow-md">
            <p class="font-semibold text-gray-900">Batas percobaan: {{ $maxAttempts }} kali</p>
            <p class="mt-1 text-gray-700">Percobaan terpakai: {{ $attemptCount }} dari {{ $maxAttempts }}. Sisa: {{ $remainingAttempts }}.</p>
            <p class="mt-1 text-gray-700">Nilai terbaik yang dicatat: {{ $bestScore === null ? 'Belum ada' : $bestScore . ' / ' . $skorMaks . ' poin' }}.</p>
            <p class="mt-2 text-sm text-gray-500">Nilai terbaik digunakan sebagai nilai {{ $label }}. Urutan soal diacak pada setiap percobaan.</p>
        </div>
        @if ($remainingAttempts > 0)
        <button type="button" id="startTestBtn"
                class="inline-block mt-4 px-8 py-3 bg-purple-700 text-white text-lg rounded-full hover:bg-purple-800 transition-all">
            Mulai {{ $label }}
        </button>
        @else
        <p class="max-w-2xl mx-auto mt-5 rounded-lg bg-amber-50 p-4 text-amber-900">Batas percobaan sudah tercapai. Hubungi Admin Pelatihan jika perlu membuka ulang tes.</p>
        @endif
    </div>

    @if ($remainingAttempts > 0)
    <div id="questions-container" class="question-container bg-white p-8 rounded-xl shadow-lg mt-10">
        <h2 class="text-3xl font-semibold text-center text-gray-900 mb-6">{{ $label }} Pelatihan</h2>

        <form id="testForm">
            @csrf

            @foreach ($soal as $no => $item)
                <div class="mt-4">
                    <label class="block text-sm text-gray-600 mb-2">{{ $no }}. {{ $item['pertanyaan'] }} ({{ $item['poin'] }} poin)</label>
                    @foreach ($item['opsi'] as $huruf => $teks)
                        <input type="radio" id="q{{ $no }}_{{ $huruf }}" name="q{{ $no }}" value="{{ $huruf }}">
                        <label for="q{{ $no }}_{{ $huruf }}">{{ $teks }}</label>@if (! $loop->last)<br>@endif
                    @endforeach
                </div>
            @endforeach

            <button type="button" id="submitBtn"
                    class="mt-6 px-6 py-3 bg-purple-700 text-white rounded-full hover:bg-purple-800 transition-all">
                Kirim Jawaban
            </button>
        </form>

        <div id="resultContainer" class="mt-10 text-center" style="display: none;">
            <h3 class="text-xl font-semibold text-gray-900">Skor Anda:</h3>
            <p id="score" class="text-2xl font-bold text-purple-700"></p>
        </div>
    </div>
    @endif

    @if ($attempts->isNotEmpty())
        <section class="mt-8 rounded-xl bg-white p-6 shadow-lg">
            <h2 class="text-xl font-semibold text-gray-900">Riwayat {{ $label }}</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-sm">
                    <thead><tr class="border-b text-gray-600"><th class="p-3">Percobaan</th><th class="p-3">Skor</th><th class="p-3">Waktu</th></tr></thead>
                    <tbody>
                        @foreach ($attempts->sortBy('attempt_number') as $attempt)
                            <tr class="border-b"><td class="p-3">{{ $attempt->attempt_number }}</td><td class="p-3">{{ $attempt->score }} / {{ $attempt->max_score }}</td><td class="p-3">{{ $attempt->created_at->format('d M Y H:i') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const totalSoal = {{ count($soal) }};
    const submitUrl = @json(route('submit_' . $jenis . '_test'));
    const startBtn = document.getElementById('startTestBtn');
    const questionsContainer = document.getElementById('questions-container');
    const submitBtn = document.getElementById('submitBtn');

    if (startBtn && questionsContainer && submitBtn) {
    startBtn.addEventListener('click', function () {
        questionsContainer.classList.remove('question-container');
        questionsContainer.classList.add('fade-in');
        startBtn.style.display = 'none';
    });

    submitBtn.addEventListener('click', function () {
        const form = document.getElementById('testForm');

        const terjawab = form.querySelectorAll('input[type="radio"]:checked').length;
        if (terjawab < totalSoal) {
            alert('Mohon jawab semua ' + totalSoal + ' pertanyaan sebelum mengirim!');
            return;
        }

        submitBtn.disabled = true;

        fetch(submitUrl, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        })
        .then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) throw new Error(data.message || 'Jawaban belum dapat disimpan.');
                return data;
            });
        })
        .then(function (data) {
            document.getElementById('score').textContent = data.score + ' / ' + data.max + ' Poin';
            document.getElementById('resultContainer').insertAdjacentHTML('beforeend', '<p class="mt-2 text-gray-600">Percobaan ke-' + data.attempt + '. Nilai terbaik: ' + data.best + ' poin. Sisa percobaan: ' + data.remaining + '.</p>');
            document.getElementById('resultContainer').style.display = 'block';
            form.style.display = 'none';
            window.scrollTo(0, 0);
        })
        .catch(function (error) {
            console.error('Error:', error);
            submitBtn.disabled = false;
            alert(error.message || 'Terjadi kesalahan saat mengirim jawaban.');
        });
    });
    }
</script>
@endpush

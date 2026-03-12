<!DOCTYPE html>
<html>
<head>
    <title>Komentar Pelanggan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .form-label {
            font-weight: 600;
        }
        .star {
            color: gold;
            font-size: 1.5rem;
        }
        .star-empty {
            color: #d3d3d3;
            font-size: 1.5rem;
        }
        .comment-section {
            margin-top: 40px;
        }
        .alert-success {
            font-size: 0.9rem;
            font-weight: 600;
        }
        .reply-positive {
            color: #198754; /* Hijau untuk respon positif */
            font-weight: 600;
        }
        .reply-negative {
            color: #dc3545; /* Merah untuk respon negatif */
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Komentar Pelanggan</h2>
            <p class="text-muted">Bagikan pengalaman Anda dengan kami</p>
        </div>

        {{-- Tampilkan Pesan Sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        {{-- Formulir Komentar --}}
        <div class="card p-4 mb-5">
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama:</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama Anda" required>
                </div>

                <div class="mb-3">
                    <label for="comment" class="form-label">Komentar:</label>
                    <textarea name="comment" class="form-control" rows="4" placeholder="Tulis komentar Anda di sini" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="rating" class="form-label">Bintang:</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
                        <option value="4">⭐⭐⭐⭐ - Puas</option>
                        <option value="3">⭐⭐⭐ - Cukup</option>
                        <option value="2">⭐⭐ - Kurang</option>
                        <option value="1">⭐ - Sangat Kurang</option>
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary w-100">Kirim Komentar</button>
                </div>
            </form>
        </div>

        {{-- Tampilkan Semua Komentar --}}
        <div class="comment-section">
            <h3 class="mb-4">Semua Komentar:</h3>
            @foreach($comments as $comment)
                <div class="card p-3 mb-3">
                    <h5 class="mb-1">{{ $comment->name }}</h5>
                    <div class="mb-2">
                        {{-- Tampilkan Bintang --}}
                        @for ($i = 1; $i <= $comment->rating; $i++)
                            <span class="star">★</span>
                        @endfor
                        @for ($i = $comment->rating + 1; $i <= 5; $i++)
                            <span class="star-empty">★</span>
                        @endfor
                    </div>
                    <p class="mb-1">{{ $comment->comment }}</p>
                    <p class="small">
                        <strong>Balasan:</strong> 
                        <span class="{{ $comment->rating > 3 ? 'reply-positive' : 'reply-negative' }}">
                            {{ $comment->rating > 3 ? 'Terimakasih atas ulasan Anda.' : 'Maaf atas ketidaknyamanan Anda, kami akan berusaha lebih baik lagi.' }}
                        </span>
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>

@extends('pelanggan.layout.index')

@section('content')
    <div class="row mt-4 align-items-center">
        <div class="col-md-6">
            <div class="content-text">
                Toko Baju EMU adalah destinasi fashion terpercaya yang menyediakan berbagai koleksi pakaian pria, wanita, dan anak-anak.
                Kami menghadirkan tren fashion terbaru dengan kualitas bahan terbaik dan harga yang terjangkau.
                Mulai dari pakaian kasual sehari-hari, busana kerja, hingga outfit untuk acara spesial, semua tersedia di sini.
                Kami berkomitmen untuk memberikan pengalaman belanja yang nyaman dengan layanan pelanggan yang responsif dan pengiriman yang cepat ke seluruh Indonesia.
            </div>
        </div>
        <div class="col-md-6">
            <img src="https://placehold.co/600x400?text=Toko+Baju+Sukas" style="width:100%; border-radius: 10px;" alt="Toko Baju EMU">
        </div>
    </div>

    <div class="d-flex justify-content-lg-between mt-5">
        <div class="d-flex align-items-center gap-4">
            <i class="fa fa-users fa-2x"></i>
            <p class="m-0 fs-5">+300 Pelanggan</p>
        </div>
        <div class="d-flex align-items-center gap-4">
            <i class="fas fa-home fa-2x"> </i>
            <p class="m-0 fs-5">+500 Seller</p>
        </div>
        <div class="d-flex align-items-center gap-4">
            <i class="fa-solid fa-sun fa-2x"> </i>
            <p class="m-0 fs-5">+300 Product</p>
        </div>
    </div>
        <!-- Section untuk Peta dan Teks -->
        <h1 class="text-center my-4">Contact Us</h1>
        <div class="row mt-5">
            <div class="col-md-4 text-left animated-text">
                <h3>Toko Baju EMU</h3>

                <p>
                    <strong class="gold-text">
                        <i class="fas fa-phone"></i> Phone:
                    </strong>
                    <a href="tel:+6289682613751" style="color: #b8860b;">+6289682613751</a><br>
                    <strong class="gold-text">
                        <i class="fab fa-whatsapp"></i> WhatsApp:
                    </strong>
                    <a href="" target="_blank" style="color: #b8860b;">+6289682613751</a><br>
                    <strong class="gold-text">
                        <i class="fas fa-envelope"></i> Email:
                    </strong>
                    <a href="emu@gmail.com" style="color: #b8860b;">ifahanifa977@gmail.com</a>
                </p>
            </div>

            <div class="col-md-6 text-right">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126870.06572348511!2d106.62234156811039!3d-6.433908190441133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e9b1d847913d%3A0x3e98846d7ea5734d!2sSekolah%20Menengah%20Kejuruan%20An-Nur!5e0!3m2!1sid!2sid!4v1772519687676!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    width="140%" height="300" frameborder="0" style="border:0;" allowfullscreen=""
                    aria-hidden="false" tabindex="0">
                </iframe>
            </div>
        </div>
    </div>
@endsection

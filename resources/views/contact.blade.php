@include('header')

<main>
    <div class="background-ocean"></div>

    <a href="{{ url('projects') }}" class="nav-arrow left-arrow fixed-arrow"><i class="fas fa-arrow-left"></i></a>
    <a href="{{ url('/') }}" class="nav-arrow right-arrow fixed-arrow" title="Kembali ke Home"><i class="fas fa-home"></i></a>

    <div class="container contact-container d-flex flex-column align-items-center justify-content-center">
        
        <h1 class="thank-you-text slide-up-anim">Thank You!</h1>
        
        <div class="contact-list">
            
            <a href="https://wa.me/6282264647742" target="_blank" class="contact-item fade-in-anim" style="animation-delay: 0.3s;">
                <i class="fab fa-whatsapp contact-icon"></i>
                <span class="contact-link">0822-6464-7742</span>
            </a>
            
            <div class="contact-item fade-in-anim" style="animation-delay: 0.6s;">
                <i class="far fa-envelope contact-icon"></i>
                <div class="contact-emails">
                    <a href="mailto:nabiladina57@gmail.com" class="contact-link">nabiladina57@gmail.com</a>
                    <a href="mailto:2036221078@student.its.ac.id" class="contact-link">2036221078@student.its.ac.id</a>
                </div>
            </div>
            
            <a href="https://www.instagram.com/d_bell1712?igsh=MW82N29tMDF4a3lseQ==" target="_blank" class="contact-item fade-in-anim" style="animation-delay: 0.9s;">
                <i class="fab fa-instagram contact-icon"></i>
                <span class="contact-link">Instagram</span>
            </a>

        </div>
    </div>
</main>

@include('footer')
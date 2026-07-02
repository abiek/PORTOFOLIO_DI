@include('header')

<main>
    <div class="background-ocean"></div>

    <a href="{{ url('introduction') }}" class="nav-arrow left-arrow fixed-arrow"><i class="fas fa-arrow-left"></i></a>
    <a href="{{ url('projects') }}" class="nav-arrow right-arrow fixed-arrow"><i class="fas fa-arrow-right"></i></a>

    <div class="container skills-wrapper-anim">
        
        <div class="skill-row">
            <div class="skill-text-box glass-card fade-in-left">
                <h1 class="skill-headline">Hard <span class="year-badge-inline">2025</span><br>Skills</h1>
                <hr class="skill-divider">
                <ul class="skill-list-clean">
                    <li>Sertifikat General English Course Program level B1</li>
                </ul>
            </div>
            <div class="skill-img-box slide-in-right">
                <img src="{{ asset('assets/img/TS_2.png') }}" alt="Total Station" class="floating-tool">
            </div>
        </div>

        <div class="skill-row">
            <div class="skill-img-box slide-in-left">
                <img src="{{ asset('assets/img/TS_1.png') }}" alt="Total Station" class="floating-tool-delayed">
            </div>
            <div class="skill-text-box glass-card fade-in-right">
                <h1 class="skill-headline">Soft <span class="year-badge-inline">2025</span><br>Skills</h1>
                <hr class="skill-divider"> <ul class="skill-list-clean">
                    <li>Sertifikat Volunteer pada Volunteerkuy #4: One Step For a Thousand Meaning</li>
                </ul>
            </div>
        </div>

    </div>
</main>

@include('footer')
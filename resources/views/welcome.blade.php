<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyPortofolio</title>
    <link rel="stylesheet" href="css/styles.css" />
    <!-- Font Awesome untuk icon -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
  </head>
  <body>
    <!-- Layout Utama -->
    <div class="container">
      <!-- Navbar -->
      <header class="navbar">
        <div class="browser-bar">
          <div class="browser-controls">
            <div class="control yellow"></div>
            <div class="control green"></div>
            <div class="control red"></div>
          </div>

          <div class="address-bar">
            <span></span>
          </div>

          <div class="window-controls">
            <button class="window-btn">_</button>
            <button class="window-btn">□</button>
            <button class="window-btn">×</button>
          </div>
        </div>

        <nav class="nav-menu">
          <ul>
            <li class="active">
              <a href="{{ route('home')}}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
              </a>
            </li>
            <li>
              <a href={{ route('about')}} >
                <i class="fas fa-user"></i>
                <span>About</span>
              </a>
            </li>
            <li>
              <a href="{{ route('projek')}}">
                <i class="fas fa-folder"></i>
                <span>Projects</span>
              </a>
            </li>

          </ul>
        </nav>
      </header>

      <!-- Konten Utama -->
      <main class="content">
        <div class="profile-card-container">
          <!-- Profile Card Kiri -->
          <div class="profile-card">
            <div class="card-inner">
              <!-- Bagian Depan Kartu -->
              <div class="card-front teal">
                <div class="card-header">
                  <div class="browser-controls">
                    <div class="control yellow"></div>
                    <div class="control green"></div>
                    <div class="control red"></div>
                  </div>
                  <div class="card-title">Profile</div>
                  <div class="window-controls">
                    <button class="window-btn">×</button>
                  </div>
                </div>
                <div class="card-content">
                  <img
                    class="profile-image"
                    src="assets/fotoprofil.png"
                    alt="profile"
                  />
                  <h3>Indah Cahyani</h3>
                  <p>Fullstack Developer</p>
                  <p>Bachelor of Computer Science</p>
                  <div class="flip-hint">(Click to flip)</div>
                </div>
              </div>

              <!-- Bagian Belakang Kartu -->
              <div class="card-back teal">
                <div class="card-header">
                  <div class="browser-controls">
                    <div class="control yellow"></div>
                    <div class="control green"></div>
                    <div class="control red"></div>
                  </div>
                  <div class="card-title">Skills</div>
                  <div class="window-controls">
                    <button class="window-btn">×</button>
                  </div>
                </div>
                <div class="card-content">
                  <h3>Tech Stacks</h3>
                  <ul class="skill-list">
                    <li>
                      <div class="bullet"></div>
                      Tailwind CSS
                    </li>
                    <li>
                      <div class="bullet"></div>
                      PHP
                    </li>
                    <li>
                      <div class="bullet"></div>
                      Laravel
                    </li>
                    <li>
                      <div class="bullet"></div>
                      JavaScript
                    </li>
                    <li>
                      <div class="bullet"></div>
                      Dart & Flutter
                    </li>
                    <li>
                      <div class="bullet"></div>
                      Python
                    </li>
                    <li>
                      <div class="bullet"></div>
                      Sql
                    </li>
                  </ul>
                  <div class="flip-hint">(Click to flip back)</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Konten Tengah -->
          <div class="main-content">
            <div class="window">
              <div class="card-header">
                <div class="browser-controls">
                  <div class="control yellow"></div>
                  <div class="control green"></div>
                  <div class="control red"></div>
                </div>
                <div class="card-title">Welcome</div>
                <div class="window-controls">
                  <button class="window-btn">×</button>
                </div>
              </div>

              <div class="window-content">
                <div class="text-center">
                  <h1>My Portofolio</h1>
                </div>

                <section class="content-section">
                  <h2 class="section-title yellow-bg">About Me</h2>
                  <p>
                    As a recent graduate with a Bachelor's degree in Computer Science,
                    I have passionately developed a diverse technical expertise spanning web development,
                    mobile development, and data analysis. Throughout my academic journey and internships,
                    I gained hands-on experience building robust web solutions with Laravel, PHP, and JavaScript,
                    while also creating intuitive mobile applications with Dart and Flutter. Furthermore,
                    I have cultivated strong data processing skills using Python. I am enthusiastic about
                    launching my professional career and am actively seeking an opportunity whereI can contribute my skills,
                    learn from experienced professionals, and tackle new challenges in a dynamic environment.
                  </p>
                </section>

                <section class="content-section">
                    <h2 class="section-title teal-bg">Projects</h2>
                    <a href="{{ route('projek')}}" class="see-more-link">see more</a>
                  <div class="projects-grid">
                    <div class="project-card">
                      <img
                        src="/assets/radarbogor.png"
                        alt="E-arsipRB"
                        class="project-image"
                      />
                      <h3>E-Arsip Radar Bogor</h3>
                      <p>
                        A web-based correspondence management system developed for Radar Bogor.
                      </p>
                    </div>
                    <div class="project-card">
                      <img
                        class="project-image"
                        src="/assets/leafs.png"
                        alt="LeafsIndonesia"
                      />
                      <h3>LeafsIndonesia</h3>
                      <p>
                        A web-based marketplace for plant enthusiasts to buy and sell plants,
                        developed for Leafs Indonesia.
                      </p>
                    </div>
                                        <div class="project-card">
                      <img
                        class="project-image"
                        src="/assets/sehatin.png"
                        alt="LeafsIndonesia"
                      />
                      <h3>SehatIn</h3>
                      <p>
                        UI/UX design for a mobile healthcare platform,
                        featuring live doctor consultations,
                        a pharmacy, and lab check services.
                      </p>
                    </div>
                    </div>

                </section>


              </div>
            </div>
          </div>


          </div>
        </div>
      </main>
    </div>

    <script>
      // JavaScript sederhana untuk flip card
      document.querySelectorAll(".profile-card").forEach((card) => {
        card.addEventListener("click", function () {
          this.querySelector(".card-inner").classList.toggle("is-flipped");
        });
      });

      // JavaScript untuk navigasi
      document.querySelectorAll(".nav-menu li").forEach((item) => {
        item.addEventListener("click", function () {
          document.querySelectorAll(".nav-menu li").forEach((i) => {
            i.classList.remove("active");
          });
          this.classList.add("active");
        });
      });
    </script>
  </body>
</html>

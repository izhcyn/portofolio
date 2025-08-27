<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyPortofolio</title>
    <link rel="stylesheet" href="/css/styles.css" />
    <script src="https://kit.fontawesome.com/482cad9f16.js" crossorigin="anonymous"></script>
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
            <li>
              <a href="{{ route('home')}}">
                <i class="fas fa-home"></i>
                <span>Home</span>
              </a>
            </li>
            <li  class="active">
              <a href="{{ route('about')}}">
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
                    src="/assets/fotoprofil.png"
                    alt=""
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
          <div class="main-content-about">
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
                  <h1>About Me</h1>
                </div>

               <section class="content-section">
                <h2 class="section-title yellow-bg">Education</h2>
                <ul class="edulist">
                    <li>
                    <div class="bulletedu"></div>
                    <div class="education-entry">
                        <div class="education-details">
                        <h3>Pakuan University - Bogor</h3>
                        <p>Bachelor of Computer Science, GPA : 3.82/4.00</p>
                        </div>
                        <h5 class="education-date">September 2021 - July 2025</h5>
                    </div>
                    </li>
                    <li>
                    <div class="bulletedu"></div>
                    <div class="education-entry">
                        <div class="education-details">
                        <h3>SMAN 16 Bandung</h3>
                        <p>Mathematics and Natural Sciences, GPA : 82/100</p>
                        </div>
                        <h5 class="education-date">2018 - 2021</h5>
                    </div>
                    </li>
                </ul>
                </section>

                <section class="content-section">
                <h2 class="section-title teal-bg">Work Experience</h2>
                <ul class="worklist">
                    <li>
                    <div class="bulletwork"></div>
                    <div class="work-entry">
                        <div class="work-details">
                        <h3>Fullstack Developer Intern - RadarBogor</h3>
                        <ul>
                            <li >Analyzed user requirements to define key website features.</li>
                            <li>Designed intuitive and functional UI/UX.</li>
                            <li>Implemented responsive frontend designs using HTML, JavaScript, and CSS.</li>
                            <li>Built the backend system using Laravel 9 and MySQL to manage data.</li>
                        </ul>
                        </div>
                        <h5 class="work-date">August 2024 – October 2024</h5>
                    </div>
                    </li>
                    <li>
                    <div class="bulletwork"></div>
                    <div class="work-entry">
                        <div class="work-details">
                        <h3>UI/UX Designer Intern - PNM IM</h3>
                        <ul>
                            <li>Conducted user research and analysis as the primary
                                foundation for the product design process.</li>
                            <li>Designed wireframes and mockups for the application using Figma.</li>
                        </ul>
                        </div>
                        <h5 class="work-date">February 2024 – March 2024</h5>
                    </div>
                    </li>
                    <li>
                    <div class="bulletwork"></div>
                    <div class="work-entry">
                        <div class="work-details">
                        <h3>Freelance Backend Developer - LeafsIndonesia</h3>
                        <ul>
                            <li>Designed the database architecture and schema from scratch to ensure scalability and data integrity.</li>
                            <li>Implemented and managed the product and user database using MySQL</li>
                            <li>Developed backend features, including product management, using Laravel 11</li>
                            <li>Developed a user authentication system supporting manual registration and login via Google (OAuth 2.0) using Laravel Socialite.</li>
                        </ul>
                        </div>
                        <h5 class="work-date">February 2024 – March 2024</h5>
                    </div>
                    </li>
                </ul>
                </section>

                <section class="content-section">
                  <h2 class="section-title pink-bg">Additional Information</h2>
                  <ul class="addlist">
                    <li>
                        <div class="bulletadd"></div>
                        <div class="add-entry">
                            <div class="add-details">
                                <h3>Language:</h3>
                                <p>Indonesia (Fluent), English (Intermediate)</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="bulletadd"></div>
                        <div class="add-entry">
                            <div class="add-details">
                                <h3>SoftSkill:</h3>
                                <p>Teamwork, Leadership, Problem Solving</p>
                            </div>
                        </div>
                    </li>
                  </ul>
                </section>
              </div>
            </div>
          </div>

          <div class="profile-card">
        <div class="card-front yellow">
            <div class="card-header">
                <div class="browser-controls">
                    <div class="control yellow"></div>
                    <div class="control green"></div>
                    <div class="control red"></div>
                </div>
                <div class="card-title">Sosmed</div>
                <div class="window-controls">
                    <button class="window-btn">×</button>
                </div>
            </div>
            <div class="social-card-content">
                <ul class="social-list">
                    <li>
                        <a href="https://github.com/izhcyn" class="social-link github-link" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-github"></i>
                            <span>izhcyn</span>
                        </a>
                    </li>
                    <li>
                        <a href="www.linkedin.com/in/indahcahyani1713" class="social-link linkedin-link" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-linkedin"></i>
                            <span>Indah Cahyani</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:indahcahyani178@gmail.com" class="social-link email-link">
                            <img src="https://cdn.simpleicons.org/gmail/ea4335" alt="Logo Email">
                            <span>indahcahyani178@gmail.com</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/_indahcyn/" class="social-link insta-link">
                            <i class="fa-brands fa-instagram"></i>
                            <span>_indahcyn</span>
                        </a>
                    </li>
                    </ul>
            </div>
        </div>
    </div>

              <!-- Bagian Belakang Kartu -->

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

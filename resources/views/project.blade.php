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
            <li>
              <a href="{{ route('home')}}">
                <i class="fas fa-home"></i>
                <span>Home</span>
              </a>
            </li>
            <li>
              <a href={{ route('about')}} >
                <i class="fas fa-user"></i>
                <span>About</span>
              </a>
            </li>
            <li  class="active">
              <a href="{{ route('projek')}}">
                <i class="fas fa-folder"></i>
                <span>Projects</span>
              </a>
            </li>

          </ul>
        </nav>
      </header>
      <main class="content">

          <div class="projects-main-content">
            <div class="window">
              <div class="card-header">
                <div class="browser-controls">
                  <div class="control yellow"></div>
                  <div class="control green"></div>
                  <div class="control red"></div>
                </div>
                <div class="card-title">Projects</div>
                <div class="window-controls">
                  <button class="window-btn">×</button>
                </div>
              </div>

              <div class="window-content">
                <div class="text-center">
                  <h1>PROJECTS</h1>
                </div>

                <section class="content-section">
                  <div class="projects-grid">
                    @foreach($projects as $project)
                      <div class="project-card">
                        <img
                          src="{{ asset('storage/' . $project->image) }}"
                          alt="{{ $project->title }}"
                          class="project-image"
                        />
                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->description }}</p>
                        <div class="project-links">
                          @if($project->figma_link)
                            <a href="{{ $project->figma_link }}" target="_blank">Figma</a>
                          @endif
                          @if($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank">Github</a>
                          @endif
                          @if($project->web_link)
                            <a href="{{ $project->web_link }}" target="_blank">Web</a>
                          @endif
                        </div>
                      </div>
                    @endforeach
                  </div>

                </section>


              </div>
            </div>
          </div>


          </div>
        </div>
      </main>
    </div>

              </div>
            </div>
          </div>

              <!-- Masthead-->
              <header class="masthead" style="--bg-image: url('{{ $main && $main->bc_img ? asset($main->bc_img) : asset('img/header-bg.jpg') }}')">
                  <div class="container">
                      <div class="masthead-subheading fade-in">{{ $main ? $main->title : 'Welcome to My Portfolio' }}</div>
                      <div class="masthead-heading text-uppercase fade-in">{{ $main ? $main->sub_title : 'I am a Web Developer' }}</div>
                      <div class="masthead-buttons fade-in">
                          <a class="btn btn-primary btn-xl text-uppercase me-3" href="{{ $main && $main->resume ? asset($main->resume) : '#' }}" download>
                              <i class="fas fa-download me-2"></i>Download Resume
                          </a>
                          <a class="btn btn-outline-light btn-xl text-uppercase" href="#portfolio">
                              <i class="fas fa-eye me-2"></i>View My Work
                          </a>
                      </div>
                  </div>
                  <div class="scroll-indicator">
                      <div class="scroll-arrow">
                          <i class="fas fa-chevron-down"></i>
                      </div>
                  </div>
              </header>

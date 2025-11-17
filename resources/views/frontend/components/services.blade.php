        <!-- Services-->
        <section class="page-section" id="services">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Services</h2>
                    <h3 class="section-subheading text-muted">What I can do for you</h3>
                </div>
                <div class="row">
                    @if ($services->isNotEmpty())
                        @foreach ($services as $index => $service)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="service-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                                    <span class="fa-stack fa-4x">
                                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                                        <i class="{{ $service->icon }} fa-stack-1x fa-inverse"></i>
                                    </span>
                                    <h4 class="my-3">{{ $service->title }}</h4>
                                    <p class="text-muted">{{ $service->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center">
                            <div class="service-item">
                                <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                                <h4>No Services Available</h4>
                                <p class="text-muted">Services will be added soon.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

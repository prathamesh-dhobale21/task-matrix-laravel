<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Task Matrix - Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
      .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; }
      .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
      .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
      .btn-primary:hover { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
      .form-label { font-weight: 600; color: #333; }
      .footer { background: #222; color: #fff; padding: 40px 0; margin-top: 60px; }
    </style>
  </head>
  <body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="/">📋 Task Matrix</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
            <p class="lead mb-4">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            <div class="d-flex gap-3">
              <div>
                <strong>📧 Email:</strong><br>
                <span>contact@taskmatrix.com</span>
              </div>
              <div>
                <strong>📞 Phone:</strong><br>
                <span>+91 9988776655</span>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <!-- Form Card -->
            <div class="card">
              <div class="card-body p-4">
                <!-- Success/Error Messages -->
                @if(session('success'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>✓ Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>
                @endif
                @if(session('error'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>✗ Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>
                @endif

                <h5 class="card-title mb-4">Contact Form</h5>
                <form method="POST" action="{{ route('leads.store') }}" novalidate enctype="multipart/form-data">
                  @csrf

                  <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                           placeholder="ABC" value="{{ old('name') }}" required>
                    @error('name')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Email Address *</label>
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="abc@gmail.com" value="{{ old('email') }}" required>
                    @error('email')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Phone Number *</label>
                    <input name="phone" type="tel" pattern="[0-9]{10}" maxlength="10" class="form-control @error('phone') is-invalid @enderror" 
                           placeholder="Enter 10 digit number" value="{{ old('phone') }}" required>
                    @error('phone')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Attachment (optional) — .pdf, .csv, .doc, .docx</label>
                    <input name="attachment" type="file" accept=".pdf,.csv,.doc,.docx" class="form-control @error('attachment') is-invalid @enderror">
                    @error('attachment')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                              rows="4" placeholder="Your message here...">{{ old('message') }}</textarea>
                    @error('message')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>

                  <button class="btn btn-primary w-100 fw-semibold py-2" type="submit">Send Message</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
      <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose Us?</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title">⚡ Fast Response</h5>
                <p class="card-text">We respond to all inquiries within 24 hours.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title">🔒 Secure</h5>
                <p class="card-text">Your data is encrypted and secure with us.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title">✓ Reliable</h5>
                <p class="card-text">99.9% uptime and continuous support.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-3">
            <h6>Task Matrix</h6>
            <p class="text-muted">Building amazing solutions for your business.</p>
          </div>
          <div class="col-md-4 mb-3">
            <h6>Quick Links</h6>
            <ul class="list-unstyled">
              <li><a href="/" class="text-muted text-decoration-none">Home</a></li>
              <li><a href="/dashboard" class="text-muted text-decoration-none">Dashboard</a></li>
            </ul>
          </div>
          <div class="col-md-4 mb-3">
            <h6>Contact</h6>
            <p class="text-muted">Email: contact@taskmatrix.com<br>Phone: +91 9988776655</p>
          </div>
        </div>
        <hr class="text-muted">
        <p class="text-center text-muted mb-0">&copy; {{ date('Y') }} Task Matrix. All rights reserved.</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

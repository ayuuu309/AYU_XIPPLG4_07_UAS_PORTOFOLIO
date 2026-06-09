<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Memaksa background biru memenuhi tinggi layar monitor */
        body {
            min-height: 100vh;
        }
        /* Mengatur ukuran lingkaran foto agar rapi dan proporsional */
        .profile-img-container {
            width: 280px;
            height: 280px;
        }
    </style>
</head>
<body class="bg-primary d-flex align-items-center justify-content-center p-4">

    <div class="container bg-white rounded-4 shadow-lg p-4 p-md-5" style="max-width: 950px;">
        
        <h1 class="fw-bold mb-4 text-dark">Profiles</h1>

        @if(session('success'))
            <div class="alert alert-success mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/profile" enctype="multipart/form-data">
            @csrf

            <div class="row g-4 align-items-center">
                
                <div class="col-md-5 text-center d-flex flex-column align-items-center">
                    <div class="profile-img-container mb-3">

                      <div class="profile-img-container mb-3">
                          @if($profile && $profile->photo_profile)
                            <img src="{{ asset('storage/'.$profile->photo_profile) }}" alt="Profile" class="w-100 h-100 rounded-circle object-fit-cover border border-4 border-light shadow">>
                        @else
                            <img src="{{ asset('images/muslim.jpeg') }}" alt="Profile">
                        @endif
               </div>  
                    </div>
                    
                    <div class="mt-2">
                        <input type="file" name="photo_profile" class="d-none" id="photo">
                        <label for="photo" class="btn btn-primary px-4 py-2 shadow-sm">
                            📷 Ganti Foto
                        </label>
                    </div>
                    <small class="text-muted d-block mt-2">Format: JPG, PNG. Maks: 2MB</small>
                </div>

                <div class="col-md-7">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Ayu Nurul Huda</label>
                        <input type="text" name="username" class="form-control form-control-lg fs-6">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Short Bio</label>
                        <textarea name="short_bio" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Location</label>
                        <input type="text" name="location" class="form-control form-control-lg fs-6">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Professional Vision</label>
                        <textarea name="professional_vision" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Mission</label>
                        <textarea name="mission" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control form-control-lg fs-6">
                    </div>

                    <div class="d-grid d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary btn-lg fs-6 px-5 py-2.5 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
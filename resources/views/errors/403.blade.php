<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 Access Denied</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
  <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5" style="max-width: 480px; width: 92%;">
    <div class="mx-auto mb-3 rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 78px; height: 78px; font-size: 2.3rem;">
      <i class="ri-shield-cross-line"></i>
    </div>
    <h1 class="display-5 fw-bold text-dark mb-1">403</h1>
    <h5 class="fw-semibold text-danger mb-2">Access Denied</h5>
    <p class="text-muted small mb-4">
      {{ $exception->getMessage() ?: 'You do not have permission to view this page. Please contact the Super Admin.' }}
    </p>
    <div class="d-flex justify-content-center gap-2">
      <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm px-3">
        <i class="ri-arrow-left-line me-1"></i> Go Back
      </a>
      <a href="{{ url('/backoffice/profile') }}" class="btn btn-primary btn-sm px-3">
        <i class="ri-user-line me-1"></i> My Profile
      </a>
    </div>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <link rel="icon" href="{{asset('images/heart.png')}}" sizes="32x32" />
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <style>
      body {
          font-family: "Google Sans", sans-serif;
          min-height: 100vh;
          overflow-x: hidden;
      }
      .sidebar {
          background-color: #343a40;
          color: #fff;
          height: 100vh;
          padding-top: 20px;
      }
      .sidebar a {
          color: #fff;
          text-decoration: none;
          border-bottom: 1px solid #535353;
      }
      .sidebar a:hover {
          background-color: #495057;
          color: #ffffff;
          border-radius: 5px;
      }
      .content {
          padding: 20px;
      }
      @media (min-width: 992px) {
          .sidebar-lg {
              position: fixed;
              width: 250px;
              top: 0;
              left: 0;
              height: 100%;
          }
          .content {
              margin-left: 250px;
          }
      }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <!-- Sidebar toggle button for mobile -->
    <button class="btn btn-primary d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
      ☰
    </button>
    <a class="navbar-brand" href="{{ route('admin_doctor') }}">Admin Panel</a>

    <div class="collapse navbar-collapse" id="navbarTop">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('admin_logout') }}">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Sidebar for large screens -->
<div class="sidebar sidebar-lg d-none d-lg-block">
    <div class="p-3">
      <div class="text-center mb-3"><img src="{{asset('images/heart.png')}}" width="84"></div>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_doctor') }}"><i class="fa-solid fa-user-doctor me-2"></i>Doctors</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_hospital') }}"><i class="fa-solid fa-hospital me-2"></i>Hospital</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_speciality') }}"><i class="fa-solid fa-stethoscope me-2"></i>Speciality</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_doctor_hospital') }}"><i class="fa-solid fa-hospital-user me-2"></i>Doctor Hospital</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_doctor_speciality') }}"><i class="fa-solid fa-notes-medical me-2"></i>Doctor Speciality</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="{{ route('admin_doctor_chamber') }}"><i class="fa-solid fa-house-medical me-2"></i>Doctor Chamber</a></li>
        </ul>
    </div>
</div>

<!-- Offcanvas Sidebar for mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
  <div class="offcanvas-header bg-dark text-white">
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body bg-dark p-0">
      <ul class="nav flex-column p-3">
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_doctor') }}"><i class="fa-solid fa-user-doctor me-2"></i> Doctors</a></li>
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_hospital') }}"><i class="fa-solid fa-hospital me-2"></i> Hospital</a></li>
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_speciality') }}"><i class="fa-solid fa-stethoscope me-2"></i> Speciality</a></li>
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_doctor_hospital') }}"><i class="fa-solid fa-hospital-user me-2"></i> Doctor Hospital</a></li>
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_doctor_speciality') }}"><i class="fa-solid fa-notes-medical me-2"></i>Doctor Speciality</a></li>
          <li class="nav-item mb-2"><a class="nav-link text-white" href="{{ route('admin_doctor_chamber') }}"><i class="fa-solid fa-house-medical me-2"></i> Doctor Chamber</a></li>
      </ul>
  </div>
</div>

<div class="content">
    <div class="container-fluid">
        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
</div>

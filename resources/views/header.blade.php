<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" href="{{asset('images/heart.png')}}" sizes="32x32" />
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    
    <style>
        /* Essential custom styles for matching non-standard Bootstrap colors/structure */
        body { 
            font-family: "Google Sans", sans-serif;
            background-color: #F7F5FC;
        }
        .container{
            max-width: 800px;
        }
    </style>
</head>
<body>

    <div class="container px-8">
        <header class="bg-white text-center py-3 border-bottom">
            <a class="text-primary text-decoration-none" href="{{route('home')}}">
                <div><img src="{{asset('images/heart.png')}}" height="34"></div>
                <h1 class="fs-4 mb-0 d-inline">{{env('APP_NAME')}}</h1>
            </a>
        </header>

        <div class="bg-white text-dark fw-bold text-center py-2 fs-6">
            Specialist Doctors List in Bangladesh
        </div>

        <style>
            .purple-tabs {
                background: #6f42c1; /* purple */
            }

            /* default tab */
            .purple-tabs .nav-link {
                color: #ffffff;
                background: transparent;
                border: none;
                transition: all 0.3s ease;
            }

            /* hover effect */
            .purple-tabs .nav-link:hover {
                background: rgba(255, 255, 255, 0.2);
                color: #fff;
            }

            /* active / selected tab */
            .purple-tabs .nav-link.active {
                background: #ffffff;
                color: #6f42c1;
                box-shadow: inset 0 -3px 0 #4e2a8e; /* bottom indicator */
            }

            /* click feel */
            .purple-tabs .nav-link:active {
                transform: scale(0.97);
            }

        </style>

        <div class="d-flex purple-tabs">
            <ul class="nav nav-pills w-100" id="myTab" role="tablist">
                <li class="nav-item flex-grow-1 text-center" role="presentation">
                    <button class="nav-link active fw-bold rounded-0 w-100"
                            id="speciality-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#speciality-content"
                            type="button" role="tab">
                        <i class="fas fa-user-md me-1"></i> Specialty Wise
                    </button>
                </li>
                <li class="nav-item flex-grow-1 text-center" role="presentation">
                    <button class="nav-link fw-bold rounded-0 w-100"
                            id="hospital-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#hospital-content"
                            type="button" role="tab">
                        <i class="fas fa-hospital me-1"></i> Hospital Wise
                    </button>
                </li>
            </ul>
        </div>


        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active bg-white p-3" id="speciality-content" role="tabpanel" aria-labelledby="speciality-tab">
                <div class="city-buttons text-center">
                    @foreach($doctors_division as $item)
                    <a href="{{route('speciality_list',$item->id)}}" class="btn btn-primary btn-sm m-1">{{$item->name}}</a>
                    @endforeach
                </div>
            </div>

            <div class="tab-pane fade bg-white p-3" id="hospital-content" role="tabpanel" aria-labelledby="hospital-tab">
                <div class="city-buttons text-center">
                    @foreach($hospitals_division as $item)
                    <a href="{{route('hospital_list',$item->id)}}" class="btn btn-primary btn-sm m-1">{{$item->name}}</a>
                    @endforeach
                </div>
            </div>
        </div>
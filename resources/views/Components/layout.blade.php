<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <style>
        /* Default link color (inactive) */
        .nav-link {
            color: white !important;
        }

        /* Active link color */
        .nav-link.active {
            color: #343a40 !important;
            font-weight: bold;
        }

        /* Hover effect */
        .nav-link:hover {
            color: #adb5bd !important;
        }

        /* Adjust button spacing and link look */
        .navbar .btn {
            margin-left: 10px;
        }

        .navbar .btn a {
            color: white;
            text-decoration: none;
        }

        .navbar .btn a:hover {
            text-decoration: none;
            color: #e2e6ea;
        }

        /* Make buttons more aesthetic */
        .btn-info {
            background-color: #17a2b8;
            border: none;
            border-radius: 20px;
            padding: 6px 16px;
            transition: 0.3s;
        }

        .btn-info:hover {
            background-color: #138496;
        }
    </style>

    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    
    <ul class="navbar-nav mr-auto">
      <li class="nav-item {{ request()->is('/') ? 'active':''}}">
        <a class="nav-link" href="/">Home </a>
      </li>
      
      <li class="nav-item {{ request()->is('jobs') ? 'active':''}}">
        <a class="nav-link" href="/jobs">Jobs</a>
      </li>

      <li class="nav-item {{ request()->is('contact') ? 'active':''}}">
        <a class="nav-link" href="/contact">Contact</a>
      </li>
    </ul>
  
  </div>

  
  <button type="button" class="btn btn-info {{ request()->is('jobs/create')?'active':"" }}  "><a href="/jobs/create">Create Job</a></button>

  @guest
  <button type="button" class="btn btn-info {{ request()->is('login') ? 'active':"" }}"><a href="/login">Login</a></button>
  <button type="button" class="btn btn-info {{ request()->is('register')?'active':"" }}"><a href="/register">Register</a></button>
  @endguest

  @auth
    <form method="POST" action="/logout">
      @csrf
    <button type="submit" class="btn btn-info {{ request()->is('logout') ? 'active':"" }}">Logout

    </button>
    </form>
  @endauth
</nav>

  <h1>{{ $heading ?? '' }}</h1>
  {{ $slot }}

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  
</body>
</html>

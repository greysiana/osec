<!DOCTYPE html>
<html lang="en"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <title>OSEC - Information System</title>
        <link rel="icon" type="image/png" href="{{asset('logo_osec.png')}}">
        @vite(['resources/css/app.css', 'resources/js/admin/navigation.js'])
    </head>
    <body>
        <div class="container">
            <aside class="sidebar">
                <div class="navbar-admin-toggle" id="navbarAdminToggle">
                    <span></span>
                    <span></span>  
                    <span></span>
                </div> 
                <div class="menu-popup" id="menuPopup">
                    <div>
                        <a href="{{route('admin.data-pegawai')}}" class="menu">
                            <i class="fa-solid fa-users"></i>
                            <span class="keterangan">Data Pegawai</span>
                        </a>
                    </div>
                    <div>
                        <a href="{{route('data-siswa')}}" class="menu">
                            <i class="fa-solid fa-users"></i>
                            <span class="keterangan">Data Siswa</span>
                        </a>
                    </div>
                    <div>
                        <form action="{{route('logout')}}" method="POST">
                            @csrf
                            <button type="submit" class="menu">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="keterangan">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
            <header class="header">
                <div class="user-login">
                    <i class="fa-solid fa-user"></i>
                    <h2>{{session('nama')}}</h2> 
                </div>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </body>
</html>
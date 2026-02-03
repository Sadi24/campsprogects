<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">نظام المخيمات</a>

        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav align-items-center">
                <!-- اسم المستخدم -->
                <li class="nav-item me-3">
                    <span class="text-white">
                        <i class="fa-solid fa-user"></i>
                        {{ auth()->user()->name }}
                    </span>
                </li>

                <!-- زر تسجيل الخروج -->
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm">تسجيل خروج</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

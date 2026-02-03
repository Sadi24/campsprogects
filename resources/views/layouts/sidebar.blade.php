<div class="sidebar">

    <h5 class="sidebar-title">نظام ادارة المخيمات والمشاريع</h5>

    <a href="/" class="sidebar-link">
        <i class="fa-solid fa-house"></i>
        <span>الرئيسية</span>
    </a>

    <a href="{{ route('beneficiaries.index') }}" class="sidebar-link">
        <i class="fa-solid fa-users"></i>
        <span>المستفيدين</span>
    </a>

    <a href="{{ route('projects.index') }}" class="sidebar-link">
        <i class="fa-solid fa-box"></i>
        <span>المشاريع</span>
    </a>

    <a href="{{ route('camps.index') }}" class="sidebar-link">
        <i class="fa-solid fa-database"></i>
        <span>المخيمات</span>
    </a>
    @if (auth()->user()->role === 'admin')
       <a href="{{ route('filter.index') }}" class="sidebar-link">
        <i class="fa-solid fa-database"></i>
        <span>فلترة المستغيدين</span>
    </a>
       <a href="{{ route('filter.filterfile') }}" class="sidebar-link">
        <i class="fa-solid fa-database"></i>
        <span>فلترة  ملف المستفيدين</span>
    </a>
        <a href="" class="sidebar-link">
            <i class="fa-solid fa-chart-column"></i>
            <span>التقارير</span>
        </a>

        <hr>

        <a href="{{ route('users.index') }}" class="sidebar-link">
            <i class="fa-solid fa-user"></i>
            <span>المستخدمين</span>
        </a>

        <a href="" class="sidebar-link">
            <i class="fa-solid fa-gear"></i>
            <span>الإعدادات</span>
        </a>
    @endif
</div>

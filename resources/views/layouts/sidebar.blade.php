<div class="sidebar">
    <h4 class="text-center py-3">📚 Research System</h4>
    <a href="{{ route('dashboard') }}"><i class="bi bi-house"></i> Dashboard</a>
    <a href="{{ route('research.index') }}"><i class="bi bi-journal-text"></i> Penelitian</a>
    <a href="#"><i class="bi bi-file-earmark-pdf"></i> Publikasi</a>
    <a href="#"><i class="bi bi-person-gear"></i> Profil</a>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
</div>

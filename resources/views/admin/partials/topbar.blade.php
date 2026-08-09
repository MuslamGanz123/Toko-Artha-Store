<div class="bg-white shadow-sm h-16 flex items-center justify-between px-6 border-b border-border">
    <div class="flex items-center">
        <button type="button" id="mobile-menu-button" class="md:hidden mr-4 text-text-secondary hover:text-text-primary focus:outline-none">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <h1 class="text-xl font-serif font-semibold text-text-primary">@yield('page_title', 'Dashboard')</h1>
    </div>
    <div class="flex items-center space-x-4">
        <span class="text-sm text-text-secondary hidden sm:inline">{{ Auth::user()->name }}</span>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium transition-colors duration-200">Logout</button>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const sidebar = document.querySelector('.md\\:flex.md\\:flex-shrink-0');
    if (sidebar) {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-0');
        sidebar.classList.toggle('z-50');
    }
});
</script>
@endpush

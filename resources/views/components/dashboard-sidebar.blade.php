@props(['title', 'items'])

<aside class="dashboard-sidebar" aria-label="{{ $title }} navigation">
    <span class="dashboard-user-mark">BE</span>
    <strong>{{ $title }}</strong>
    <small>Role-scoped navigation preview</small>
    <nav aria-label="Workspace sections">
        @foreach ($items as $item)
            <button type="button" @click="active = @js($item)" :class="{ 'active': active === @js($item) }">{{ $item }}</button>
        @endforeach
    </nav>
    <a href="{{ route('site.settings') }}">Account settings ↗</a>
    <button class="sidebar-logout" type="button" disabled aria-describedby="logout-status">Log out</button>
    <small id="logout-status">Sign-out is not connected.</small>
    <p class="sidebar-access-note">Actual role permissions are enforced by the backend service.</p>
</aside>

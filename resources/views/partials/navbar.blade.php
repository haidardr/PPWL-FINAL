<nav class="navbar">
  <div class="container nav-container">

    <a href="{{ route('home') }}" class="logo">
      PORTOFOLIO
    </a>

    <ul class="nav-menu">

      <li>
        <a href="{{ route('home') }}"
          class="{{ request()->routeIs('home') ? 'active' : '' }}">
          Home
        </a>
      </li>

      <li>
        <a href="{{ route('about') }}"
          class="{{ request()->routeIs('about') ? 'active' : '' }}">
          About
        </a>
      </li>

      <li>
        <a href="{{ route('education') }}"
          class="{{ request()->routeIs('education') ? 'active' : '' }}">
          Education
        </a>
      </li>

      <li>
        <a href="{{ route('projects.index') }}"
          class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
          Projects
        </a>
      </li>

      <li>
        <a href="{{ route('contact') }}"
          class="{{ request()->routeIs('contact') ? 'active' : '' }}">
          Contact
        </a>
      </li>

      <li class="nav-divider" aria-hidden="true"></li>

      @auth
        <li>
          <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
          </a>
        </li>
        @if (Auth::user()->role === 'admin')
          <li>
            <a href="{{ route('contacts.index') }}"
              class="{{ request()->routeIs('contacts.*') ? 'active' : '' }}">
              Messages
            </a>
          </li>
        @endif
        <li>
          <a href="{{ route('profile.show') }}"
            class="{{ request()->routeIs('profile.show') ? 'active' : '' }}">
            {{ Auth::user()->name }}
          </a>
        </li>
        <li>
          <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
            @csrf
            <button type="submit" class="btn btn-sm btn-secondary">Logout</button>
          </form>
        </li>
      @else
        <li>
          <a href="{{ route('login') }}"
            class="{{ request()->routeIs('login') ? 'active' : '' }}">
            Login
          </a>
        </li>
      @endauth

    </ul>

  </div>
</nav>

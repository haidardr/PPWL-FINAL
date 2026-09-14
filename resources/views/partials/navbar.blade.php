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

    </ul>

  </div>
</nav>
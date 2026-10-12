<aside class="navbar navbar-vertical navbar-expand-lg navbar-folded-hover">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-folded" aria-controls="sidebar-folded" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <h1 class="navbar-brand navbar-brand-autodark">
        <a href="#">
          <img src="/static/logo-small.svg" width="32" height="32" alt="Tabler" class="navbar-brand-image" />
        </a>
      </h1>
      <div class="collapse navbar-collapse" id="sidebar-folded">
        <ul class="navbar-nav pt-lg-3">
          <li class="nav-item active">
            <a class="nav-link" href="#" aria-current="page">
              <span class="nav-link-icon">
                <!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" class="icon">
                  <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                  <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                  <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                </svg>
              </span>
              <span class="nav-link-title">Home</span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-haspopup="true" aria-expanded="false">
              <span class="nav-link-icon">
                <!-- Download SVG icon from http://tabler.io/icons/icon/chart-bar -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" class="icon">
                  <path d="M3 13a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -6" />
                  <path d="M15 9a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -10" />
                  <path d="M9 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -14" />
                  <path d="M4 20h14" />
                </svg>
              </span>
              <span class="nav-link-title">Reports</span>
            </a>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="#">Overview</a>
              <a class="dropdown-item" href="#">Sales</a>
              <a class="dropdown-item" href="#">Traffic</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span class="nav-link-icon">
                <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" class="icon">
                  <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065" />
                  <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                </svg>
              </span>
              <span class="nav-link-title">Settings</span>
            </a>
          </li>
        </ul>
      </div>
    <div class="navbar-footer">
      <ul class="navbar-nav">
        <li class="nav-item dropup">
          <a href="#" class="nav-link" data-bs-toggle="dropdown" aria-label="Open user menu">
            <span class="avatar avatar-sm" style="background-image: url(...)"></span>
            <span class="nav-link-title">
              Paweł Kuna
              <div class="small text-secondary">UI Designer</div>
            </span>
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="#">Profile</a>
            <form action="{{ route('logout') }}" method="POST" novalidate>
                @csrf
                <button type="submit" class="dropdown-item" >Sign out</button>
            </form>
          </div>
        </li>
      </ul>
    </div>
    </div>
  </aside>

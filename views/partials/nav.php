<header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom"><a href="/"
                                                                                   class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
        <span class="fs-4">Simple portfolio</span> </a>
    <ul class="nav nav-pills">
        <li class="nav-item"><a href="/"
                                class="nav-link <?= isUrl('/') ? "active" : "" ?>" <?= isUrl('/') ? "aria-current=\"page\"" : "" ?>>Home</a>
        </li>
        <li class="nav-item"><a href="/about"
                                class="nav-link <?= isUrl('/about') ? "active" : "" ?>" <?= isUrl('/about') ? "aria-current=\"page\"" : "" ?>>About</a>
        </li>
        <li class="nav-item"><a href="/portfolio"
                                class="nav-link <?= isUrl('/portfolio') ? "active" : "" ?>" <?= isUrl('/portfolio') ? "aria-current=\"page\"" : "" ?>>Portfolio</a>
        </li>
        <li class="nav-item"><a href="https://github.com/janikjczcz" target="_blank" class="nav-link">GitHub</a></li>
    </ul>
</header>
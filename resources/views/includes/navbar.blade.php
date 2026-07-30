  <header>
      <div class="mx-auto sm:px-7 px-4 max-w-screen-xl py-10">
          <nav class="flex px-4 xl:px-0" aria-label="Global">
              <a class="text-2xl font-semibold" href="#">Resume Analyzer</a>
              <div class="flex flex-row items-center gap-5 ml-auto">
                  <a href="{{ route('home') }}" class="font-medium" href="#" aria-current="page">Home</a>
                  <a href="{{ route('plans') }}" class="font-medium" href="#prices" aria-current="page">Prices</a>
                  @if (Auth::check())
                      <div class="dropdown d-inline-block">
                          <span class="text-white me-3 dropdown-toggle" role="button" data-bs-toggle="dropdown"
                              aria-expanded="false">
                              {{ Auth::user()->name }}
                          </span>

                          <ul class="dropdown-menu dropdown-menu-end">
                              <li>
                                  <a class="dropdown-item" href="{{ route('dashboard') }}">
                                      <i class="bi bi-speedometer2 me-2"></i>
                                      Dashboard
                                  </a>
                              </li>

                          </ul>
                      </div>

                      <form action="{{ route('logout') }}" method="POST">

                          @csrf

                          <button class="btn btn-outline-light">
                              Logout
                          </button>

                      </form>
                  @else
                      <a href="{{ route('login') }}" class="btn btn-light">

                          Login
                      </a>
                  @endif
              </div>
          </nav>
      </div>
  </header>

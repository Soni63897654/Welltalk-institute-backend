 <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-image">
                 <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile">
                  <span class="login-status online"></span>
                  <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">
                        {{ Auth::user()->name ?? '' }}
                    </span>
                    <span class="text-secondary text-small">
                        {{ Auth::user()->role->role_name ?? 'No Role' }}
                    </span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
              </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <span class="menu-title">Dashboard</span>
                    <i class="mdi mdi-home menu-icon"></i>
                </a>
            </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <span class="menu-title">Courses</span>
              <i class="menu-arrow"></i>
              <!-- Yahan par course ka mdi icon change kiya hai -->
              <i class="mdi mdi-book-open-page-variant menu-icon"></i>
            </a>
          <div class="collapse" id="ui-basic">
            <ul class="nav flex-column sub-menu">
              
              {{-- 1. CATEGORIES MANAGEMENT --}}
              <li class="nav-item">
                <a class="nav-link" href="{{ route('categories.index') }}">
                  Categories
                </a>
              </li>

              {{-- 2. COURSES MANAGEMENT --}}
              <li class="nav-item">
                <a class="nav-link" href="{{ route('courses.index') }}">
                  Courses
                </a>
              </li>

              {{-- 3. CORE MODULES (SPECIALIZATIONS) MANAGEMENT --}}
              <li class="nav-item">
                <a class="nav-link" href="{{ route('specializations.index') }}">
                  Core Modules
                </a>
              </li>
              <li class="nav-item">
                  <a class="nav-link {{ request()->routeIs('transformationStages.*') ? 'active' : '' }}"
                    href="{{ route('transformationStages.index') }}">
                      Transformation 
                  </a>
              </li>
              
            </ul>
          </div>
          </li>
           <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#usersMenu" aria-expanded="false" aria-controls="usersMenu">
              <span class="menu-title">Users</span>
              <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>

            <div class="collapse" id="usersMenu">
              <ul class="nav flex-column sub-menu">

                <!-- USER LIST -->
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('users.index') }}">
                    Users
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="{{ route('teachers.index') }}">
                    Teachers
                  </a>
                </li>

                <!-- ADD TEACHER -->
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('students.index') }}">
                    Students
                  </a>
                </li>

              </ul>
            </div>
          </li>
          <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#enrollmentMenu">
                  <span class="menu-title">Enrollment</span>
                  <i class="mdi mdi-book-open-page-variant menu-icon"></i>
              </a>

              <div class="collapse" id="enrollmentMenu">
                  <ul class="nav flex-column sub-menu">

                      <li class="nav-item">
                          <a class="nav-link" href="{{ route('enrollments.index') }}">
                              Enrollment List
                          </a>
                      </li>

                  </ul>
              </div>
          </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#forms" aria-expanded="false" aria-controls="forms">
                <span class="menu-title">Forms</span>
                <i class="mdi mdi-format-list-bulleted menu-icon"></i>
              </a>
              <div class="collapse" id="forms">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="pages/forms/basic_elements.html">Form Elements</a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
                <span class="menu-title">Charts</span>
                <i class="mdi mdi-chart-bar menu-icon"></i>
              </a>
              <div class="collapse" id="charts">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="pages/charts/chartjs.html">ChartJs</a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
                <span class="menu-title">Tables</span>
                <i class="mdi mdi-table-large menu-icon"></i>
              </a>
              <div class="collapse" id="tables">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="pages/tables/basic-table.html">Basic table</a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <span class="menu-title">User Pages</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-lock menu-icon"></i>
              </a>
              <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="pages/samples/blank-page.html"> Blank Page </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="pages/samples/login.html"> Login </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="pages/samples/register.html"> Register </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="pages/samples/error-404.html"> 404 </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="pages/samples/error-500.html"> 500 </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="docs/documentation.html" target="_blank">
                <span class="menu-title">Documentation</span>
                <i class="mdi mdi-file-document-box menu-icon"></i>
              </a>
            </li>
          </ul>
        </nav>
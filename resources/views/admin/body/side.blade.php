 <div class="sidebar-wrapper sidebar-theme">

     <nav id="sidebar">

         <div class="navbar-nav theme-brand flex-row  text-center">
             <div class="nav-logo">

                 <div class="nav-item theme-text">
                     <a href="{{ route('admin.dashboard') }}" class="nav-link"> Admin Panel</a>
                 </div>
             </div>
             <div class="nav-item sidebar-toggle">
                 <div class="btn-toggle sidebarCollapse">
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" class="feather feather-chevrons-left">
                         <polyline points="11 17 6 12 11 7"></polyline>
                         <polyline points="18 17 13 12 18 7"></polyline>
                     </svg>
                 </div>
             </div>
         </div>
         <div class="shadow-bottom"></div>
         <ul class="list-unstyled menu-categories" id="accordionExample">
             <li class="menu active">
                 <a href="{{ route('admin.dashboard') }}" aria-expanded="{{ is_active_route('admin/dashboard') }}"
                     class="dropdown-toggle">
                     <div class="">
                         <i data-feather="home"></i>
                         <span>Dashboard  </span>
                     </div>
                     {{-- <div>
                         <i data-feather="chevron-right"></i>
                     </div> --}}
                 </a>

             </li>


             <li class="menu menu-heading">
                 <div class="heading">

                     <i data-feather="minus"></i>
                     <span>APPLICATIONS</span>
                 </div>
             </li>
             <x-backend.backend_component.side-menu-item permission="image_preset.menu" routeId="image" icon="menu"
                 label="Image Preset" :submenu="[
                     [
                         'route' => 'image_preset.create',
                         'label' => 'Add Image Preset',
                         'permission' => 'image_preset.create',
                     ],
                     [
                         'route' => 'image_preset.index',
                         'label' => 'Show Image Preset',
                         'permission' => 'image_preset.index',
                     ],
                 ]" :activeRoutes="['admin/image_preset']" />


             <x-backend.backend_component.side-menu-item permission="role.menu" routeId="roles" icon="menu"
                 label="Role & Permission" :submenu="[
                     ['route' => 'permission.index', 'label' => 'All Permission', 'permission' => 'permission.index'],
                     ['route' => 'roles.index', 'label' => 'All Roles', 'permission' => 'role.index'],
                     [
                         'route' => 'add.roles.permission',
                         'label' => 'Role in Permission',
                         'permission' => 'add.roles.permission',
                     ],
                     [
                         'route' => 'all.roles.permission',
                         'label' => 'All Role in Permission',
                         'permission' => 'all.roles.permission',
                     ],
                 ]" :activeRoutes="['admin/roles', 'admin/permission', 'admin/add/roles/permission','admin/all/roles/permission']" :expandedRoutes="['admin/roles', 'admin/permission', 'admin/add/roles/permission']" />

             <x-backend.backend_component.side-menu-item permission="admin.menu" routeId="admin" icon="menu"
                 label="Manage Users" :submenu="[
                     ['route' => 'admin.create', 'label' => 'Add User', 'permission' => 'admin.create'],
                      ['route' => 'all.admin', 'label' => 'Show Users', 'permission' => 'all.admin'],
                 ]" :activeRoutes="['admin/add/admin', 'admin/all/admin']" :expandedRoutes="['admin/add/admin']" />

             <x-backend.backend_component.side-menu-item permission="language.index" routeId="language" icon="globe"
                 label="Languages" :submenu="[
                     ['route' => 'languages.create', 'label' => 'Add Language', 'permission' => 'language.create'],
                     ['route' => 'languages.index', 'label' => 'Show Languages', 'permission' => 'language.index'],
                 ]" :activeRoutes="['admin/languages']" :expandedRoutes="['admin/languages']" />

             <x-backend.backend_component.side-menu-item permission="category.index" routeId="category" icon="layers"
                 label="Categories" :submenu="[
                     ['route' => 'categories.create', 'label' => 'Add Category', 'permission' => 'category.create'],
                     ['route' => 'categories.index', 'label' => 'Show Categories', 'permission' => 'category.index'],
                 ]" :activeRoutes="['admin/categories']" :expandedRoutes="['admin/categories']" />

             <x-backend.backend_component.side-menu-item permission="course.index" routeId="courses" icon="book"
                 label="Courses" :submenu="[
                     ['route' => 'courses.create', 'label' => 'Add Course', 'permission' => 'course.create'],
                     ['route' => 'courses.index', 'label' => 'Show Courses', 'permission' => 'course.index'],
                 ]" :activeRoutes="['admin/courses']" :expandedRoutes="['admin/courses']" />

             <x-backend.backend_component.side-menu-item permission="series.index" routeId="series" icon="layers"
                 label="Series" :submenu="[
                     ['route' => 'series.create', 'label' => 'Add Series', 'permission' => 'series.create'],
                     ['route' => 'series.index', 'label' => 'Show Series', 'permission' => 'series.index'],
                 ]" :activeRoutes="['admin/series']" :expandedRoutes="['admin/series']" />

             <x-backend.backend_component.side-menu-item permission="topic.index" routeId="topics" icon="clock"
                 label="Topics" :submenu="[
                     ['route' => 'topics.create', 'label' => 'Add Topic', 'permission' => 'topic.create'],
                     ['route' => 'topics.index', 'label' => 'Show Topics', 'permission' => 'topic.index'],
                 ]" :activeRoutes="['admin/topics']" :expandedRoutes="['admin/topics']" />

             <x-backend.backend_component.side-menu-item permission="question.index" routeId="questions" icon="help-circle"
                 label="Questions" :submenu="[
                     ['route' => 'questions.create', 'label' => 'Add Question', 'permission' => 'question.create'],
                     ['route' => 'questions.index', 'label' => 'Show Questions', 'permission' => 'question.index'],
                 ]" :activeRoutes="['admin/questions']" :expandedRoutes="['admin/questions']" />

             <x-backend.backend_component.side-menu-item permission="enrollment.index" routeId="enrollments" icon="user-check"
                 label="Enrollments" :submenu="[
                     ['route' => 'enrollments.index', 'label' => 'Show Enrollments', 'permission' => 'enrollment.index'],
                 ]" :activeRoutes="['admin/enrollments']" :expandedRoutes="['admin/enrollments']" />

             <x-backend.backend_component.side-menu-item permission="question_import_log.index" routeId="question_import_logs" icon="file-text"
                 label="Question Imports" :submenu="[
                     ['route' => 'question_import_logs.index', 'label' => 'Import Logs', 'permission' => 'question_import_log.index'],
                 ]" :activeRoutes="['admin/question_import_logs']" :expandedRoutes="['admin/question_import_logs']" />

             <x-backend.backend_component.side-menu-item permission="smtp.menu" routeId="smtp.setting" icon="send"
                 label="SMTP Settings" :submenu="[]" :activeRoutes="[]" :expandedRoutes="[]" />
             <x-backend.backend_component.side-menu-item permission="site.menu" routeId="site.setting"
                 icon="settings" label="Settings" :submenu="[]" :activeRoutes="[]" :expandedRoutes="[]" />


         </ul>

     </nav>

 </div>

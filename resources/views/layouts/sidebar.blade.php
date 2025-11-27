 <!-- Sidebar Menu -->
 <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Menu Utama
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('pelanggan.index')}}" class="nav-link">
                  <i class="fas fa-user"></i>
                  <p>- -Pelanggan- -</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('penjualan.index') }}" class="nav-link">
                  <i class="fas fa-shopping-cart"></i>
                  <p>- -Penjualan- -</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('produk.index') }}" class="nav-link">
                  <i class="fas fa-box"></i>
                  <p>- -Produk- -</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('detailpenjualan.index') }}" class="nav-link">
                  <i class="fas fa-warehouse"></i>
                  <p>- -Detail Penjualan- -</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->

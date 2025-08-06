<li>
   <a href="javascript:;">
       <i class="sidebar-item-icon fa fa-shopping-cart"></i>
       <span class="nav-label">HRM</span>
       <i class="arrow la la-angle-right"></i>
   </a>
   <ul class="nav-2-level">
       <li><a href="{{ route('designation.index') }}">Designation</a></li>
       <li><a href="{{ route('staff.index') }}">Staff</a></li>
       <li><a href="{{ route('salary.create') }}">Give Salary</a></li>
       <li><a href="{{ route('salary.index') }}">Salary List</a></li>
   </ul>
</li>

<li>
   <a href="javascript:;">
       <i class="sidebar-item-icon fa fa-shopping-cart"></i>
       <span class="nav-label">Area</span>
       <i class="arrow la la-angle-right"></i>
   </a>
   <ul class="nav-2-level">
       <li><a href="{{ route('area.index') }}">All Area</a></li>
       <li><a href="{{ route('area.create') }}">Add New Area</a></li>
   </ul>
</li>




            <li>
                <a href="javascript:;">
                    <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                    <span class="nav-label">Damage</span>
                    <i class="arrow la la-angle-right"></i>
                </a>
                <ul class="nav-2-level">
                    <li><a href="{{ route('damage.index') }}">Damage List</a></li>
                    <li><a href="{{ route('damage.create') }}">Create Damage</a></li>
                     <li><a href="{{ route('DamageStock') }}">Damage Stock</a></li>
                </ul>
            </li>

            <li>
                <a href="javascript:;">
                    <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                    <span class="nav-label">Damage Return</span>
                    <i class="arrow la la-angle-right"></i>
                </a>
                <ul class="nav-2-level">
                    <li><a href="{{ route('damage-return.index') }}"> Damage Return List</a></li>
                    <li><a href="{{ route('damage-return.create') }}"> Damage Return</a></li>
                </ul>
            </li>

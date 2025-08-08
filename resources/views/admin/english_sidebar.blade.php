<li class="mm-active"><a href="{{ URL::to('/dashboard') }}">
        <i class="sidebar-item-icon ft-home"></i><span class="nav-label">Dashboard</span></a>
</li>

<li class="d-none"><a href="{{ URL::to('/balancesheet') }}">
        <i class="sidebar-item-icon fa fa-balance-scale"></i><span class="nav-label">Balance Sheet</span></a>
</li>

<li class="heading"><span>Main Menu</span></li>

@php
    $user = Auth::user();
@endphp
{{-- <li>
    <a href="javascript:;">
        <i class="sidebar-item-icon fa fa-language"></i>
        <span class="nav-label">Language</span>
        <i class="arrow la la-angle-right"></i>
    </a>
    <ul class="nav-2-level">
        <li><a href="{{ url('/change-language/en') }}" class="">English</a></li>
        <li><a href="{{ url('/change-language/bn') }}" class="">বাংলা</a></li>
    </ul>

</li> --}}

@canany(['create user', 'view user', 'create role', 'view role'])
    <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">User</span><i
                class="arrow la la-angle-right"></i></a>
        <ul class="nav-2-level">
            @canany(['view user', 'create user'])
                <li><a href="{{ route('user') }}">User Management</a></li>
            @endcanany
            @canany(['view role', 'create role'])
                <li><a href="{{ route('user_role_list') }}">User Role</a></li>
            @endcanany
        </ul>
    </li>
@endcanany


@canany(['create area', 'view area'])
    <li class="{{ request()->routeIs('area.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-map"></i>
            <span class="nav-label">Area</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('area.*') ? 'mm-show' : '' }}">
            @can('view area')
                <li class="{{ request()->routeIs('area.index') ? 'active' : '' }}"><a href="{{ route('area.index') }}">All
                        Area</a></li>
            @endcan
            @can('create area')
                <li class="{{ request()->routeIs('area.create') ? 'active' : '' }}"><a href="{{ route('area.create') }}">Add
                        New Area</a></li>
            @endcan
        </ul>
    </li>
@endcanany


@if ($user->hasAnyPermission(['view customer', 'edit customer', 'create customer', 'delete customer']))
    <li class="{{ request()->routeIs('customer.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-users"></i>
            <span class="nav-label">Customer</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('customer.*') ? 'mm-show' : '' }}">

            @if ($user->can('create customer'))
                <li>
                    <a href="{{ route('customer.create') }}"
                        class="{{ request()->routeIs('customer.create') ? 'active' : '' }}">
                        Create Customer
                    </a>
                </li>
            @endif

            @if ($user->can('view customer'))
                <li>
                    <a href="{{ route('customer.index') }}"
                        class="{{ request()->routeIs('customer.index') ? 'active' : '' }}">
                        Customer List
                    </a>
                </li>
            @endif

        </ul>
    </li>
@endif


@if ($user->hasAnyPermission(['view sale', 'create sale', 'delete sale', 'edit-sale']))
    <li class="{{ request()->routeIs('sale.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-shopping-cart"></i>
            <span class="nav-label">Sale</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('sale.*') ? 'mm-show' : '' }}">

            @if ($user->can('create sale'))
                <li>
                    <a href="{{ route('sale.create') }}"
                        class="{{ request()->routeIs('sale.create') ? 'active' : '' }}">
                        Create Sale
                    </a>
                </li>
            @endif

            @if ($user->can('view sale'))
                <li>
                    <a href="{{ route('sale.index') }}"
                        class="{{ request()->routeIs('sale.index') ? 'active' : '' }}">
                        Sale List
                    </a>
                </li>
            @endif

        </ul>
    </li>
@endif

{{-- @if ($user->hasAnyPermission(['create retail sale', 'view retail sale']))
    <li class="{{ request()->routeIs('local-sale.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
            <span class="nav-label">Retail Sale</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('local-sale.*') ? 'mm-show' : '' }}">

            @can('create retail sale')
                <li>
                    <a href="{{ route('local-sale.create') }}"
                        class="{{ request()->routeIs('local-sale.create') ? 'active' : '' }}">
                        Retail Sale Create
                    </a>
                </li>
            @endcan

            @can('view retail sale')
                <li>
                    <a href="{{ route('local-sale.index') }}"
                        class="{{ request()->routeIs('local-sale.index') ? 'active' : '' }}">
                        Retail Sale List
                    </a>
                </li>
            @endcan

        </ul>
    </li>
@endif --}}

{{-- 
@if ($user->hasAnyPermission(['view damage', 'create damage', 'view damage stock']))
    <li class="{{ request()->routeIs('damage.*') || request()->routeIs('DamageStock') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-steam-square"></i>
            <span class="nav-label">Damage</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('damage.*') || request()->routeIs('DamageStock') ? 'mm-show' : '' }}">

            @can('view damage')
                <li>
                    <a href="{{ route('damage.index') }}"
                        class="{{ request()->routeIs('damage.index') ? 'active' : '' }}">
                        Damage List
                    </a>
                </li>
            @endcan

            @can('create damage')
                <li>
                    <a href="{{ route('damage.create') }}"
                        class="{{ request()->routeIs('damage.create') ? 'active' : '' }}">
                        Create Damage
                    </a>
                </li>
            @endcan

            @can('view damage stock')
                <li>
                    <a href="{{ route('DamageStock') }}" class="{{ request()->routeIs('DamageStock') ? 'active' : '' }}">
                        Damage Stock
                    </a>
                </li>
            @endcan

        </ul>
    </li>
@endif


@if ($user->hasAnyPermission(['view damage return', 'create damage return']))
    <li class="{{ request()->routeIs('damage-return.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-chain-broken"></i>
            <span class="nav-label">Damage Return</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('damage-return.*') ? 'mm-show' : '' }}">
            @can('view damage return')
                <li>
                    <a href="{{ route('damage-return.index') }}"
                        class="{{ request()->routeIs('damage-return.index') ? 'active' : '' }}">
                        Damage Return List
                    </a>
                </li>
            @endcan

            @can('create damage return')
                <li>
                    <a href="{{ route('damage-return.create') }}"
                        class="{{ request()->routeIs('damage-return.create') ? 'active' : '' }}">
                        Damage Return
                    </a>
                </li>
            @endcan
        </ul>
    </li>
@endif --}}


@canany(['create collection', 'view collection', 'create staff collection', 'view staff collection'])
    <li class="{{ request()->routeIs('collection.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-money"></i>
            <span class="nav-label">Collection</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('collection.*') ? 'mm-show' : '' }}">
            @can('create collection')
                <li class="{{ request()->routeIs('collection.create') ? 'active' : '' }}"><a
                        href="{{ route('collection.create') }}">Customer Collection</a></li>
            @endcan
            @can('view collection')
                <li class="{{ request()->routeIs('collection.index') ? 'active' : '' }}"><a
                        href="{{ route('collection.index') }}">Customer Collection List</a></li>
            @endcan
            @can('create staff collection')
                <li class="{{ request()->routeIs('staffcollection.create') ? 'active' : '' }}"><a
                        href="{{ route('staffcollection.create') }}">Staff Collection</a></li>
            @endcan
            @can('view staff collection')
                <li class="{{ request()->routeIs('staffcollection.index') ? 'active' : '' }}"><a
                        href="{{ route('staffcollection.index') }}">Staff Collection List</a></li>
            @endcan
        </ul>
    </li>
@endcanany





{{-- @if ($user->hasAnyPermission(['create opening stock', 'view opening stock']))
    <li class="{{ request()->routeIs('opstock.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-stack-exchange"></i>
            <span class="nav-label">Opening Stock</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('opstock.*') ? 'mm-show' : '' }}">

            @can('create opening stock')
                <li class="{{ request()->routeIs('opstock.create') ? 'active' : '' }}">
                    <a href="{{ route('opstock.create') }}">Add Opening Stock</a>
                </li>
            @endcan

            @can('view opening stock')
                <li class="{{ request()->routeIs('opstock.index') ? 'active' : '' }}">
                    <a href="{{ route('opstock.index') }}">Manage Opening Stock</a>
                </li>
            @endcan

        </ul>
    </li>
@endif --}}



@if ($user->hasAnyPermission(['view supplier', 'create purchase', 'view purchase']))
    <li class="{{ request()->routeIs('supplier.*') || request()->routeIs('purchase.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
            <span class="nav-label">Purchase</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('supplier.*') || request()->routeIs('purchase.*') ? 'mm-show' : '' }}">

            @can('view supplier')
                <li class="{{ request()->routeIs('supplier.index') ? 'active' : '' }}">
                    <a href="{{ route('supplier.index') }}">Supplier List</a>
                </li>
            @endcan

            @can('create purchase')
                <li class="{{ request()->routeIs('purchase.create') ? 'active' : '' }}">
                    <a href="{{ route('purchase.create') }}">Make Purchase</a>
                </li>
            @endcan

            @can('view purchase')
                <li class="{{ request()->routeIs('purchase.index') ? 'active' : '' }}">
                    <a href="{{ route('purchase.index') }}">Purchase List</a>
                </li>
            @endcan

        </ul>
    </li>
@endif


@if ($user->hasAnyPermission(['create purchase return', 'view purchase return']))
    <li class="{{ request()->routeIs('purchasereturn.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-registered"></i>
            <span class="nav-label">Purchase Return</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('purchasereturn.*') ? 'mm-show' : '' }}">

            {{-- @can('create purchase return')
                <li class="{{ request()->routeIs('purchasereturn.create') ? 'active' : '' }}">
                    <a href="{{ route('purchasereturn.create') }}">Return Create</a>
                </li>
            @endcan

            @can('view purchase return')
                <li class="{{ request()->routeIs('purchasereturn.index') ? 'active' : '' }}">
                    <a href="{{ route('purchasereturn.index') }}">Return List</a>
                </li>
            @endcan --}}

        </ul>
    </li>
@endif
@if ($user->hasAnyPermission(['create payment', 'view payment']))
    <li class="{{ request()->routeIs('payment.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-credit-card-alt"></i>
            <span class="nav-label">Payment</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('payment.*') ? 'mm-show' : '' }}">

            @can('create payment')
                <li class="{{ request()->routeIs('payment.create') ? 'active' : '' }}">
                    <a href="{{ route('payment.create') }}">Payment</a>
                </li>
            @endcan

            @can('view payment')
                <li class="{{ request()->routeIs('payment.index') ? 'active' : '' }}">
                    <a href="{{ route('payment.index') }}">Payment List</a>
                </li>
            @endcan

        </ul>
    </li>
@endif

@if ($user->hasAnyPermission(['view expense category', 'create expense', 'view expense']))
    <li
        class="{{ request()->routeIs('expensecategory.*') || request()->routeIs('expense.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-etsy"></i>
            <span class="nav-label">Expense</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('expensecategory.*') || request()->routeIs('expense.*') ? 'mm-show' : '' }}">

            @can('view expense category')
                <li class="{{ request()->routeIs('expensecategory.index') ? 'active' : '' }}">
                    <a href="{{ route('refundexpense.index') }}">Refund Expense</a>
                </li>
            @endcan
            @can('view expense category')
                <li class="{{ request()->routeIs('expensecategory.index') ? 'active' : '' }}">
                    <a href="{{ route('expensecategory.index') }}">Expense Category</a>
                </li>
            @endcan

            @can('create expense')
                <li class="{{ request()->routeIs('expense.create') ? 'active' : '' }}">
                    <a href="{{ route('expense.create') }}">Make Expense</a>
                </li>
            @endcan

            @can('view expense')
                <li class="{{ request()->routeIs('expense.index') ? 'active' : '' }}">
                    <a href="{{ route('expense.index') }}">Expense List</a>
                </li>
            @endcan

        </ul>
    </li>
@endif

@canany([
    'create designation',
    'view designation',
    'create staff',
    'view staff',
    'create salary payment',
    'view salary
    payment',
    ])
    <li
        class="{{ request()->routeIs('designation.*') || request()->routeIs('staff.*') || request()->routeIs('salary.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-header"></i>
            <span class="nav-label">HRM</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('designation.*') || request()->routeIs('staff.*') || request()->routeIs('salary.*') ? 'mm-show' : '' }}">
            @canany(['create designation', 'view designation'])
                <li class="{{ request()->routeIs('designation.index') ? 'active' : '' }}"><a
                        href="{{ route('designation.index') }}">Designation</a></li>
            @endcanany
            @canany(['create staff', 'view staff'])
                <li class="{{ request()->routeIs('staff.index') ? 'active' : '' }}"><a
                        href="{{ route('staff.index') }}">Staff</a></li>
            @endcanany
            @can('create salary payment')
                <li class="{{ request()->routeIs('salary.create') ? 'active' : '' }}"><a
                        href="{{ route('salary.create') }}">Give Salary</a></li>
            @endcan
            @can('view salary payment')
                <li class="{{ request()->routeIs('salary.index') ? 'active' : '' }}"><a
                        href="{{ route('salary.index') }}">Salary List</a></li>
            @endcan
        </ul>
    </li>
@endcanany

@canany('create staff due add', 'view staff due add')
    <li class="{{ request()->routeIs('staff-due.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-map"></i>
            <span class="nav-label">Add Staff Due</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('staff-due.*') ? 'mm-show' : '' }}">
            @can('view staff due add')
                <li class="{{ request()->routeIs('staff-due.index') ? 'active' : '' }}"><a
                        href="{{ route('staff-due.index') }}">All
                        Staff Due</a></li>
            @endcan
            @can('view staff due add')
                <li class="{{ request()->routeIs('staff-due.create') ? 'active' : '' }}"><a
                        href="{{ route('staff-due.create') }}">Add New Staff Due</a></li>
            @endcan
        </ul>
    </li>
@endcanany



{{-- ======= Invest Section ======= --}}
@if ($user->hasAnyPermission(['view investor', 'view receive invest', 'view return invest']))
    <li class="{{ request()->routeIs('investors.*') || request()->routeIs('invest.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-info"></i>
            <span class="nav-label">Invest</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('investors.*') || request()->routeIs('invest.*') ? 'mm-show' : '' }}">

            @canany('view investor', 'create investor')
                <li class="{{ request()->routeIs('investors.index') ? 'active' : '' }}">
                    <a href="{{ route('investors.index') }}">Investor List</a>
                </li>
            @endcanany

            @canany('view receive invest', 'create receive invest')
                <li class="{{ request()->routeIs('invest.receivelist') ? 'active' : '' }}">
                    <a href="{{ route('invest.receivelist') }}">Receive Invest</a>
                </li>
            @endcanany

            @canany('view return invest', 'create return invest')
                <li class="{{ request()->routeIs('invest.returnlist') ? 'active' : '' }}">
                    <a href="{{ route('invest.returnlist') }}">Return Invest</a>
                </li>
            @endcanany

        </ul>
    </li>
@endif

@canany(['create campaign', 'view campaign', 'view campaign report'])
    <li class="{{ request()->routeIs('campaign.*') || request()->routeIs('cam_dis_report') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-handshake-o"></i>
            <span class="nav-label">Campaign</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('campaign.*') ? 'mm-show' : '' }}">
            @can('view campaign')
                <li class="{{ request()->routeIs('campaign.index') ? 'active' : '' }}">
                    <a href="{{ route('campaign.index') }}">Campaign</a>
                </li>
            @endcan
            @can('view campaign report')
                <li class="{{ request()->routeIs('cam_dis_report') ? 'active' : '' }}">
                    <a href="{{ route('cam_dis_report') }}">D.S Campaign Discount Report</a>
                </li>
            @endcan
        </ul>
    </li>
@endcanany

{{-- ======= Borrow Section ======= --}}
@if ($user->hasAnyPermission(['view borrow', 'view send borrow', 'view receive borrow']))
    <li class="{{ request()->routeIs('borrow.*') || request()->routeIs('receive.history') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-bold" aria-hidden="true"></i>
            <span class="nav-label">Borrow</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('borrow.*') || request()->routeIs('receive.history') ? 'mm-show' : '' }}">

            @can('view borrow', 'create borrow')
                <li class="{{ request()->routeIs('borrow.index') ? 'active' : '' }}">
                    <a href="{{ route('borrow.index') }}">Borrow Person List</a>
                </li>
            @endcan

            @can('view send borrow', 'create send borrow')
                <li class="{{ request()->routeIs('borrowhistory.index') ? 'active' : '' }}">
                    <a href="{{ route('borrowhistory.index') }}">Send Money</a>
                </li>
            @endcan

            @can('view receive borrow', 'create receive borrow')
                <li class="{{ request()->routeIs('receive.history') ? 'active' : '' }}">
                    <a href="{{ route('receive.history') }}">Receive Money</a>
                </li>
            @endcan

        </ul>
    </li>
@endif

{{-- ======= Claim Section ======= --}}
@if ($user->hasAnyPermission(['view claim', 'create claim']))
    <li class="{{ request()->routeIs('claim.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-contao"></i>
            <span class="nav-label">Claim</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('claim.*') ? 'mm-show' : '' }}">

            @can('view claim')
                <li class="{{ request()->routeIs('claim.index') ? 'active' : '' }}">
                    <a href="{{ route('claim.index') }}">Claim List</a>
                </li>
            @endcan

            @can('create claim')
                <li class="{{ request()->routeIs('claim.create') ? 'active' : '' }}">
                    <a href="{{ route('claim.create') }}">Create Claim</a>
                </li>
            @endcan

        </ul>
    </li>
@endif

@if ($user->hasAnyPermission(['create commission', 'view commission']))
    <li class="{{ request()->routeIs('commission.*') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-handshake-o"></i>
            <span class="nav-label">Commission</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('commission.*') ? 'mm-show' : '' }}">

            @can('create commission')
                <li class="{{ request()->routeIs('commission.create') ? 'active' : '' }}">
                    <a href="{{ route('commission.create') }}">Add Commission</a>
                </li>
            @endcan

            @can('view commission')
                <li class="{{ request()->routeIs('commission.index') ? 'active' : '' }}">
                    <a href="{{ route('commission.index') }}">Commission List</a>
                </li>
            @endcan

        </ul>
    </li>
@endif

@if ($user->hasAnyPermission(['view bank', 'view bank transaction', 'create bank transaction']))
    <li class="{{ request()->routeIs('bank.index') || Request::is('bankdeposit') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-university"></i>
            <span class="nav-label">Bank Transaction</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level {{ request()->routeIs('bank.index') || Request::is('bankdeposit') ? 'mm-show' : '' }}">

            @can('view bank')
                <li><a href="{{ route('bank.index') }}"
                        class="{{ request()->routeIs('bank.index') ? 'active' : '' }}">Bank List</a></li>
            @endcan

            @can('view bank transaction')
                <li><a href="{{ url('bankdeposit') }}" class="{{ Request::is('bankdeposit') ? 'active' : '' }}">
                        Bank Transaction</a></li>
            @endcan

        </ul>
    </li>
@endif

@php
    $user = auth()->user();
@endphp

@if (
    $user->hasAnyPermission([
        'view current stock',
        'view damage stock',
        'view product summery',
        'view daily summery',
        'view daily sale report',
        'view daily product sale report',
        'view retail sale report',
        'view retail products sale report',
        'view opening stock report',
        'view sale return report',
        'view collection report',
        'view staff collection report',
        'view purchase report',
        'view purchase product report',
        'view purchase return report',
        'view purchase product return report',
        'view claim report',
        'view damage report',
        'view damage return report',
        'view payment report',
        'view commission report',
        'view expense report',
        'view salary report',
        'view borrow report',
        'view profit report',
        'view customer due ledger report',
        'view staff due ledger report',
        'view company setting',
        'view database backup',
        'view daily sales data',
        'view monthly sale report',
        'view last 8 days sale',
        'view purchase history',
        'view sale history',
        'view best sellers',
        'view market info',
        'view low stock',
        'view main dashboard',
        'view bank balance',
        'view daily sale',
        'view retail sale',
        'view whole sale',
    ]))
    <li class="{{ Request::is('*report*') || Request::is('current-stock') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-bug"></i>
            <span class="nav-label">Reports</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ Request::is('*report*') || Request::is('current-stock') ? 'mm-show' : '' }}">

            @can('view current stock')
                <li><a href="{{ url('current-stock') }}"
                        class="{{ Request::is('current-stock') ? 'active' : '' }}">Current Stock</a></li>
            @endcan

            @can('view damage stock')
                <li><a href="{{ url('damage-stock-report') }}"
                        class="{{ Request::is('damage-stock-report') ? 'active' : '' }}">Damage Stock</a></li>
            @endcan

            @can('view product summary')
                <li><a href="{{ url('product-summery') }}"
                        class="{{ Request::is('product-summery') ? 'active' : '' }}">Product Summary</a></li>
            @endcan

            @can('view daily summary')
                <li><a href="{{ url('daily-summery') }}"
                        class="{{ Request::is('daily-summery') ? 'active' : '' }}">Daily Summary</a></li>
            @endcan

            @can('view daily sale report')
                <li><a href="{{ url('daily-sale-report') }}"
                        class="{{ Request::is('daily-sale-report') ? 'active' : '' }}">Daily Sale Report</a></li>
            @endcan
            @can('view daily product sale report')
                <li><a href="{{ url('daily-sale_product-report') }}"
                        class="{{ Request::is('daily-sale_product-report') ? 'active' : '' }}">Daily Sale Product
                        Report</a></li>
            @endcan

            @can('view retail sale report')
                <li><a href="{{ url('local-sale-report') }}"
                        class="{{ Request::is('local-sale-report') ? 'active' : '' }}">Retail Sale Report</a></li>
            @endcan

            @can('view retail products sale report')
                <li><a href="{{ url('local-sale_product-report') }}"
                        class="{{ Request::is('local-sale_product-report') ? 'active' : '' }}">Retail Sale Product
                        Report</a></li>
            @endcan

            @can('view opening stock report')
                <li><a href="{{ url('opening-stock-report') }}"
                        class="{{ Request::is('opening-stock-report') ? 'active' : '' }}">Opening Stock Report</a></li>
            @endcan

            @can('view sale return report')
                <li><a href="{{ url('sale-return-report') }}"
                        class="{{ Request::is('sale-return-report') ? 'active' : '' }}">Sale Return Report</a></li>
            @endcan

            @can('view collection report')
                <li><a href="{{ url('collection-report') }}"
                        class="{{ Request::is('collection-report') ? 'active' : '' }}">Collection Report</a></li>
            @endcan

            @can('view staff collection report')
                <li><a href="{{ url('staff-collection-report') }}"
                        class="{{ Request::is('staff-collection-report') ? 'active' : '' }}">Staff Collection Report</a>
                </li>
            @endcan

            @can('view purchase report')
                <li><a href="{{ url('purchase-report') }}"
                        class="{{ Request::is('purchase-report') ? 'active' : '' }}">Purchase Report</a></li>
            @endcan
            @can('view purchase product report ')
                <li><a href="{{ url('purchaseproductreport') }}"
                        class="{{ Request::is('purchaseproductreport') ? 'active' : '' }}">Purchase Product Report</a>
                </li>
            @endcan

            @can('view purchase return report')
                <li><a href="{{ url('purchase-return-report') }}"
                        class="{{ Request::is('purchase-return-report') ? 'active' : '' }}">Purchase Return Report</a>
                </li>
            @endcan

            @can('view purchase product return report')
                <li><a href="{{ url('purchase-return-product-report') }}"
                        class="{{ Request::is('purchase-return-product-report') ? 'active' : '' }}">Purchase Return
                        Product Report</a></li>
            @endcan

            @can('view claim report')
                <li><a href="{{ url('claim-report') }}"
                        class="{{ Request::is('claim-report') ? 'active' : '' }}">Claim Report</a></li>
            @endcan

            @can('view damage report')
                <li><a href="{{ url('damage-report') }}"
                        class="{{ Request::is('damage-report') ? 'active' : '' }}">Damage Report</a></li>
            @endcan
            @can('view damage return report')
                <li><a href="{{ url('damage-return-report') }}"
                        class="{{ Request::is('damage-return-report') ? 'active' : '' }}">Damage Return Report</a></li>
            @endcan

            @can('view payment report')
                <li><a href="{{ url('payment-report') }}"
                        class="{{ Request::is('payment-report') ? 'active' : '' }}">Payment Report</a></li>
            @endcan

            @can('view commission report')
                <li><a href="{{ url('commission-report') }}"
                        class="{{ Request::is('commission-report') ? 'active' : '' }}">Commission Report</a></li>
            @endcan

            @can('view expense report')
                <li><a href="{{ url('expense-report') }}"
                        class="{{ Request::is('expense-report') ? 'active' : '' }}">Expense Report</a></li>
            @endcan

            @can('view salary report')
                <li><a href="{{ url('salary-report') }}"
                        class="{{ Request::is('salary-report') ? 'active' : '' }}">Salary Report</a></li>
            @endcan

            @can('view borrow report')
                <li><a href="{{ url('borrow-report') }}"
                        class="{{ Request::is('borrow-report') ? 'active' : '' }}">Borrow Report</a></li>
            @endcan

            @can('view profit report')
                <li><a href="{{ url('profit-report') }}"
                        class="{{ Request::is('profit-report') ? 'active' : '' }}">Profit Report</a></li>
            @endcan

            @can('view customer ledger report')
                <li><a href="{{ url('customer-ledger-report') }}"
                        class="{{ Request::is('customer-ledger-report') ? 'active' : '' }}">Customer Due/Ledger
                        Report</a></li>
            @endcan

            @can('view staff ledger report')
                <li><a href="{{ url('staff-ledger-report') }}"
                        class="{{ Request::is('staff-ledger-report') ? 'active' : '' }}">Staff Due/Ledger Report</a></li>
            @endcan

        </ul>
    </li>
@endif

@canany(['view company setting', 'view database backup'])
    <li class="{{ request()->routeIs('setting') || Request::is('databasebackup') ? 'active open' : '' }}">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cog"></i>
            <span class="nav-label">Settings</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level {{ request()->routeIs('setting') || Request::is('databasebackup') ? 'mm-show' : '' }}">
            @can('view company setting')
                <li><a href="{{ route('setting') }}" class="{{ request()->routeIs('setting') ? 'active' : '' }}">Company
                        Settings</a></li>
            @endcan
            @can('view database backup')
                <li><a href="{{ url('databasebackup') }}"
                        class="{{ Request::is('databasebackup') ? 'active' : '' }}">Database Backup</a></li>
            @endcan
        </ul>
    </li>
@endcanany

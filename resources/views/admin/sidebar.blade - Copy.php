<!-- BEGIN: Sidebar-->
<div class="page-sidebar custom-scroll" id="sidebar">
    <div class="sidebar-header"><a class="sidebar-brand" href="{{ URL::to('dashboard') }}">IT Plan BD</a><a
            class="sidebar-brand-mini" href="index.html">Rd</a><span class="sidebar-points"><span
                class="badge badge-success badge-point mr-2"></span><span
                class="badge badge-danger badge-point mr-2"></span><span
                class="badge badge-warning badge-point"></span></span></div>
    <ul class="sidebar-menu metismenu">

        <li class="heading"><span>DASHBOARDS</span></li>

        <li class="mm-active"><a href="{{ URL::to('/dashboard') }}">
                <i class="sidebar-item-icon ft-home"></i><span class="nav-label">Dashboard</span></a>
        </li>

        <li class="d-none"><a href="{{ URL::to('/balancesheet') }}">
                <i class="sidebar-item-icon fa fa-balance-scale"></i><span class="nav-label">Balance Sheet</span></a>
        </li>

        <li class="heading"><span>Main Menu</span></li>

        <li class="d-none"><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span
                    class="nav-label">User</span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('user') }}">User Management</a></li>
                <li><a href="{{ route('user_role_list') }}">User Role</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                <span class="nav-label">Sale</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('sale.create') }}">Create Sale</a></li>
                <li><a href="{{ route('sale.index') }}">Sale List</a></li>
            </ul>
        </li>


        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                <span class="nav-label">Retail Sale</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('customer.index') }}">Customer List</a></li>
                <li><a href="{{ route('local-sale.create') }}">Retail Sale Create </a></li>
                <li><a href="{{ route('local-sale.index') }}">Retail Sale List</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                <span class="nav-label">Claim</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('claim.index') }}">Claim List</a></li>
                <li><a href="{{ route('claim.create') }}">Create Claim</a></li>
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

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                <span class="nav-label">Collection</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('collection.create') }}">Customer Collection</a></li>
                <li><a href="{{ route('collection.index') }}">Customer Collection List</a></li>
                <li><a href="{{ route('staffcollection.create') }}">Staff Collection</a></li>
                <li><a href="{{ route('staffcollection.index') }}">Staff Collection List</a></li>
            </ul>
        </li>

        <li class="d-none">
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-shopping-cart"></i>
                <span class="nav-label">Courier Payment</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('courier.create') }}">Courier Payment</a></li>
                <li><a href="{{ route('courier.index') }}">Payment List</a></li>
            </ul>
        </li>


        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-product-hunt"></i>
                <span class="nav-label">Product</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('company.index') }}">Company List</a></li>
                {{-- <li><a href="{{ route('color.index') }}">Variant List</a></li> --}}
                <li><a href="{{ route('category.index') }}">Category List</a></li>
                <li><a href="{{ route('warranty.index') }}" class="d-none">Warranty List</a></li>
                <li><a href="{{ route('unit.index') }}">Unit List</a></li>
                <li><a href="{{ route('product.index') }}">Product List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
                <span class="nav-label">Opening Stock</span>
                <i class="arrow la la-angle-right"></i>
            </a>

            <ul class="nav-2-level">
                <li><a href="{{ route('opstock.create') }}">Add Opening Stock</a></li>
                <li><a href="{{ route('opstock.index') }}">Manage Opening Stock</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
                <span class="nav-label">Purhcase</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('supplier.index') }}">Supplier List</a></li>
                <li><a href="{{ route('purchase.create') }}">Make Purhcase</a></li>
                <li><a href="{{ route('purchase.index') }}">Purchase List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-registered"></i>
                <span class="nav-label">Purhcase Return</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('purchasereturn.create') }}">Return Create</a></li>
                <li><a href="{{ route('purchasereturn.index') }}">Return List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
                <span class="nav-label">Payment</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('payment.create') }}">Payment</a></li>
                <li><a href="{{ route('payment.index') }}">Payment List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-etsy"></i>
                <span class="nav-label">Expense</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('expensecategory.index') }}">Expense Category</a></li>
                <li><a href="{{ route('expense.create') }}">Make Expense</a></li>
                <li><a href="{{ route('expense.index') }}">Expense List</a></li>
            </ul>
        </li>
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
                <i class="sidebar-item-icon fa fa-info"></i>
                <span class="nav-label">Invest</span>
                <i class="arrow la la-angle-right"></i>
            </a>

            <ul class="nav-2-level">
                <li><a href="{{ route('investors.index') }}">Investor List</a></li>
                <li><a href="{{ route('invest.receivelist') }}">Receive Invest</a></li>
                <li><a href="{{ route('invest.returnlist') }}">Return Invest</a></li>
            </ul>

        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-bold" aria-hidden="true"></i>
                <span class="nav-label">Borrow</span>
                <i class="arrow la la-angle-right"></i>
            </a>

            <ul class="nav-2-level">
                <li><a href="{{ route('borrow.index') }}">Borrow Person List</a></li>
                <li><a href="{{ route('borrowhistory.index') }}">Send Money</a></li>
                <li><a href="{{ route('receive.history') }}">Receive Money</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-handshake-o"></i>
                <span class="nav-label">Commission</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('commission.create') }}">Add Commission</a></li>
                <li><a href="{{ route('commission.index') }}">Commission List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-university"></i>
                <span class="nav-label">Bank Transaction</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('bank.index') }}">Bank List</a></li>
                <li><a href="{{ URL::to('bankdeposit') }}">Bank Transaction</a></li>
            </ul>
        </li>

        <li class="d-none">
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-sticky-note-o"></i>
                <span class="nav-label">Cashbook</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ URL::to('datewisecashbook') }}">Cashbook</a></li>
            </ul>
        </li>

        <li class="d-none">
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-retweet"></i>
                <span class="nav-label">Warranty</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('warrantysender.index') }}">Sender Info</a></li>
                <li><a href="{{ route('warrantyreceive.create') }}">Receive Product</a></li>
                <li><a href="{{ URL::to('datewisecashbook') }}">Pending Product</a></li>
                <li><a href="{{ URL::to('datewisecashbook') }}">Complete Product</a></li>
            </ul>
        </li>


        <li class="d-none">
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-retweet"></i>
                <span class="nav-label">Marketing</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('sms.single') }}">Single Customer</a></li>
                <li><a href="{{ route('sms.bulk') }}">All Customer's SMS</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-bug"></i>
                <span class="nav-label">Reports</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                {{-- <li><a href="{{ URL::to('serial-check') }}">Serial Check</a></li> --}}
                <li><a href="{{ URL::to('current-stock') }}">Current Stock</a></li>
                <li><a href="{{ URL::to('damage-stock-report') }}"> Damage Stock</a></li>
                <li><a href="{{ URL::to('product-summery') }}">Product Summery</a></li>
                <li><a href="{{ URL::to('daily-summery') }}">Daily Summery</a></li>
                {{-- <li><a href="{{ URL::to('due-report') }}">Due Report</a></li> --}}
                <li><a href="{{ URL::to('daily-sale-report') }}">Daily Sale Report</a></li>
                <li><a href="{{ URL::to('daily-sale_product-report') }}">Daily Sale Product Report</a></li>
                <li><a href="{{ URL::to('local-sale-report') }}">Retail Sale Report</a></li>
                <li><a href="{{ URL::to('local-sale_product-report') }}">Retail Sale Product Report</a></li>
                <li><a href="{{ URL::to('opening-stock-report') }}">Opening Stock Report</a></li>
                <li><a href="{{ URL::to('sale-return-report') }}">Sale Return Report</a></li>
                <li><a href="{{ URL::to('collection-report') }}">Collection Report</a></li>
                <li><a href="{{ URL::to('staff-collection-report') }}">Staff Collection Report</a></li>
                <li><a href="{{ URL::to('purchase-report') }}">Purhcase Report</a></li>
                <li><a href="{{ URL::to('purchase-product-report') }}">Purhcase Product Report</a></li>
                <li><a href="{{ URL::to('purchase-return-report') }}">Purhcase Return Report</a></li>
                <li><a href="{{ URL::to('purchase-return-product-report') }}">Purhcase Return Product Report</a></li>
                <li><a href="{{ URL::to('claim-report') }}">Claim Report</a></li>
                <li><a href="{{ URL::to('damage-report') }}">Damage Report</a></li>
                <li><a href="{{ URL::to('damage-return-report') }}">Damage Return Report</a></li>
                <li><a href="{{ URL::to('payment-report') }}">Payment Report</a></li>
                <li><a href="{{ URL::to('commission-report') }}">Commission Report</a></li>
                <li><a href="{{ URL::to('expense-report') }}">Expense Report</a></li>
                <li><a href="{{ URL::to('salary-report') }}">Salary Report</a></li>
                <li><a href="{{ URL::to('borrow-report') }}">Borrow Report</a></li>
                <li><a href="{{ URL::to('profit-report') }}">Profit Report</a></li>
                <li><a href="{{ URL::to('customer-ledger-report') }}">Customer Ledger</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:;">
                <i class="sidebar-item-icon fa fa-cog"></i>
                <span class="nav-label">Settings</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level">
                <li><a href="{{ route('setting') }}">Company Settings</a></li>
                <li><a href="{{ URL::to('databasebackup') }}">Database Backup</a></li>
            </ul>
        </li>
    </ul>
</div><!-- END: Sidebar-->

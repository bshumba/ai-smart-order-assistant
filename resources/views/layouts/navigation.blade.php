<nav class="workspace-nav" aria-label="Main navigation">
    <p class="nav-heading">WORKSPACE</p>
    <x-nav-item label="Overview" icon="overview" :href="url('/')" :active="request()->is('/')" />
    <x-nav-item label="Create Quotation" icon="spark" :href="route('orders.create')" :active="request()->routeIs('orders.*')" />
    <x-nav-item label="Quotations" icon="document" :href="route('quotations.index')" :active="request()->routeIs('quotations.*')" />
    <x-nav-item label="Products" icon="box" :href="route('products.index')" :active="request()->routeIs('products.*')" />

    <div class="nav-divider"></div>
    <p class="nav-heading">UPCOMING</p>
    <x-nav-item label="Product Aliases" icon="tag" />
    <x-nav-item label="AI Settings" icon="settings" />
    <x-nav-item label="Extraction Activity" icon="activity" />
</nav>

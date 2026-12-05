{{-- only visible for guests --}}
@guest
    <flux:button.group id="auth-buttons">
        <flux:button icon="user" href="{{ route('login') }}">Login</flux:button>
        <flux:button icon="user-plus" href="{{ route('register') }}">Register</flux:button>
    </flux:button.group>
@endguest

{{-- visible for all --}}
<flux:sidebar.nav variant="outline">
    <flux:sidebar.item icon="disc-3" href="{{ route('shop') }}">Shop</flux:sidebar.item>
    <flux:sidebar.item icon="musical-note" href="{{ route('itunes') }}">iTunes</flux:sidebar.item>
    <flux:sidebar.item icon="envelope" href="{{ route('contact') }}">Contact</flux:sidebar.item>
    <flux:sidebar.item icon="shopping-cart" href="#">Basket</flux:sidebar.item>
</flux:sidebar.nav>

{{-- only visible for authenticated users --}}
@auth
    <flux:sidebar.nav variant="outline">
        <flux:sidebar.item icon="list-bullet" href="#">Order history</flux:sidebar.item>
    </flux:sidebar.nav>
    {{-- only visible for site administrators --}}
    @if (auth()->user()->admin)
        <flux:separator variant="subtle"/>
        <flux:sidebar.group expandable heading="Admin">
            <flux:sidebar.item href="#">Genres</flux:sidebar.item>
            <flux:sidebar.item href="{{ route('admin.records') }}">Records</flux:sidebar.item>
            <flux:sidebar.item href="#">Covers</flux:sidebar.item>
            <flux:sidebar.group expandable expanded="false" heading="Users">
                <flux:sidebar.item href="#">Basic</flux:sidebar.item>
                <flux:sidebar.item href="#">Advanced</flux:sidebar.item>
                <flux:sidebar.item href="#">Expert</flux:sidebar.item>
            </flux:sidebar.group>
            <flux:sidebar.item href="#">Orders</flux:sidebar.item>
        </flux:sidebar.group>
    @endif
@endauth

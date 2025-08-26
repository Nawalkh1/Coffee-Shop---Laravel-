@extends('layouts.app')

@section('title', 'Menu - Brew & Bean')

@section('content')

    <!-- Menu Header -->
    <section class="menu-header">
        <div class="container">
            <h1>Our Menu</h1>
            <p>Discover our carefully crafted selection of coffee and treats</p>
        </div>
    </section>

    <!-- Menu Categories -->
    <section class="menu-categories">
        <div class="container">
            <div class="category-tabs">
                <button class="category-tab active" data-category="coffee">Coffee</button>
                <button class="category-tab" data-category="tea">Tea</button>
                <button class="category-tab" data-category="snacks">Snacks</button>
                <button class="category-tab" data-category="desserts">Desserts</button>
            </div>
        </div>
    </section>

    <!-- Menu Items -->
    <section class="menu-items">
        <div class="container">

            <!-- Coffee Category -->
            <div class="menu-category active" id="coffee">
                <div class="menu-grid">

                    <div class="menu-item" data-id="1" data-name="Espresso" data-price="3.50">
                        <div class="item-image"><i class="fas fa-coffee"></i></div>
                        <div class="item-content">
                            <h3>Espresso</h3>
                            <p>Rich, bold single shot of our premium blend</p>
                            <div class="item-footer">
                                <span class="price">$3.50</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="2" data-name="Cappuccino" data-price="4.25">
                        <div class="item-image"><i class="fas fa-mug-hot"></i></div>
                        <div class="item-content">
                            <h3>Cappuccino</h3>
                            <p>Perfect balance of espresso, steamed milk, and foam</p>
                            <div class="item-footer">
                                <span class="price">$4.25</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="3" data-name="Signature Latte" data-price="4.50">
                        <div class="item-image"><i class="fas fa-mug-hot"></i></div>
                        <div class="item-content">
                            <h3>Signature Latte</h3>
                            <p>Our house blend with velvety steamed milk</p>
                            <div class="item-footer">
                                <span class="price">$4.50</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="4" data-name="Pour Over" data-price="3.75">
                        <div class="item-image"><i class="fas fa-filter"></i></div>
                        <div class="item-content">
                            <h3>Pour Over</h3>
                            <p>Single-origin beans, hand-brewed to perfection</p>
                            <div class="item-footer">
                                <span class="price">$3.75</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="5" data-name="Cold Brew" data-price="4.25">
                        <div class="item-image"><i class="fas fa-glass-whiskey"></i></div>
                        <div class="item-content">
                            <h3>Cold Brew</h3>
                            <p>Smooth, rich, and refreshing 18-hour brew</p>
                            <div class="item-footer">
                                <span class="price">$4.25</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="6" data-name="Mocha" data-price="5.00">
                        <div class="item-image"><i class="fas fa-mug-hot"></i></div>
                        <div class="item-content">
                            <h3>Mocha</h3>
                            <p>Espresso with rich chocolate and steamed milk</p>
                            <div class="item-footer">
                                <span class="price">$5.00</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tea Category -->
            <div class="menu-category" id="tea">
                <div class="menu-grid">
                    <div class="menu-item" data-id="7" data-name="Green Tea" data-price="3.00">
                        <div class="item-image"><i class="fas fa-leaf"></i></div>
                        <div class="item-content">
                            <h3>Green Tea</h3>
                            <p>Organic Japanese green tea, light and refreshing</p>
                            <div class="item-footer">
                                <span class="price">$3.00</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="8" data-name="Chai Latte" data-price="4.75">
                        <div class="item-image"><i class="fas fa-mug-hot"></i></div>
                        <div class="item-content">
                            <h3>Chai Latte</h3>
                            <p>Spiced black tea with steamed milk and honey</p>
                            <div class="item-footer">
                                <span class="price">$4.75</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Snacks Category -->
            <div class="menu-category" id="snacks">
                <div class="menu-grid">
                    <div class="menu-item" data-id="9" data-name="Butter Croissant" data-price="3.50">
                        <div class="item-image"><i class="fas fa-bread-slice"></i></div>
                        <div class="item-content">
                            <h3>Butter Croissant</h3>
                            <p>Flaky, buttery French pastry, baked fresh daily</p>
                            <div class="item-footer">
                                <span class="price">$3.50</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="10" data-name="Everything Bagel" data-price="3.00">
                        <div class="item-image"><i class="fas fa-circle"></i></div>
                        <div class="item-content">
                            <h3>Everything Bagel</h3>
                            <p>Classic bagel with sesame, poppy, and onion seeds</p>
                            <div class="item-footer">
                                <span class="price">$3.00</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desserts Category -->
            <div class="menu-category" id="desserts">
                <div class="menu-grid">
                    <div class="menu-item" data-id="11" data-name="Tiramisu" data-price="6.50">
                        <div class="item-image"><i class="fas fa-cake"></i></div>
                        <div class="item-content">
                            <h3>Tiramisu</h3>
                            <p>Classic Italian dessert with coffee-soaked ladyfingers</p>
                            <div class="item-footer">
                                <span class="price">$6.50</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item" data-id="12" data-name="Chocolate Cake" data-price="5.50">
                        <div class="item-image"><i class="fas fa-birthday-cake"></i></div>
                        <div class="item-content">
                            <h3>Chocolate Cake</h3>
                            <p>Rich chocolate layer cake with ganache frosting</p>
                            <div class="item-footer">
                                <span class="price">$5.50</span>
                                <button class="add-to-cart" onclick="addToCart(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Shopping Cart -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Shopping Cart</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be dynamically added here -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">$0.00</span>
            </div>
            <button class="btn btn-primary checkout-btn" onclick="checkout()">
                Checkout
            </button>
        </div>
    </div>

    <!-- Cart Toggle Button -->
    <div class="cart-toggle" onclick="toggleCart()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count" id="cartCount">0</span>
    </div>
@push('scripts')
<script src="{{ asset('js/menu.js') }}"></script>
@endpush

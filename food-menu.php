<?php
require_once 'config/config.php';
require_once 'includes/header.php';
?>

<style>
    
    .food-categories-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0;
        justify-content: center;
        margin-bottom: 4rem;
        border-bottom: 2px solid #e5e7eb;
        background: white;
        padding: 0;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 2rem;
    }

    .food-category-link {
        display: inline-block;
        padding: 1rem 2rem;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        text-decoration: none;
        color: var(--dark-gray);
        transition: all 0.3s ease;
        font-size: 1rem;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        position: relative;
    }

    .food-category-link:hover {
        color: var(--primary-blue);
        border-bottom-color: var(--primary-blue);
        background: rgba(255, 122, 61, 0.05);
    }

    .food-category-link.active {
        color: var(--accent-orange);
        border-bottom-color: var(--accent-orange);
        background: rgba(255, 122, 61, 0.1);
        font-weight: 600;
    }

    .food-items-section {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: none;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 4rem;
        padding: 0 2rem 4rem;
    }

    .food-items-section.active {
        display: block;
    }

    .food-items-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .food-items-header i {
        font-size: 2rem;
        color: var(--primary-blue);
    }

    .food-items-header h2 {
        color: var(--primary-blue);
        font-size: 2rem;
        font-weight: 700;
    }

    .food-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .food-item {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0;
        transition: all 0.3s ease;
        display: flex;
        align-items: stretch;
        overflow: hidden;
    }

    .food-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .food-item-content {
        flex: 1;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .food-item-image {
        width: 150px;
        height: 150px;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.9rem;
        text-align: center;
        padding: 1rem;
        flex-shrink: 0;
    }

    .food-item-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
    }

    .food-item-description {
        color: #64748b;
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    .food-item-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--accent-orange);
        margin-top: auto;
    }

    .back-to-categories {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-blue);
        color: white;
        padding: 0.8rem 1.5rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
    }

    .back-to-categories:hover {
        background: var(--accent-orange);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .food-menu-hero h1 {
            font-size: 2rem;
        }

        .food-categories-nav {
            gap: 1rem;
        }

        .food-category-link {
            padding: 1rem 1.5rem;
            min-width: 100px;
        }

        .food-category-link i {
            font-size: 2rem;
        }

        .food-category-link span {
            font-size: 0.8rem;
        }

        .food-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
</style>

<!-- Categories Navigation -->
<div class="food-categories-nav" id="categoriesNav">
    <a href="#" class="food-category-link active" onclick="showCategory('starters')">Starters</a>
    <a href="#" class="food-category-link" onclick="showCategory('main-course')">Main Course</a>
    <a href="#" class="food-category-link" onclick="showCategory('soups')">Soups</a>
    <a href="#" class="food-category-link" onclick="showCategory('breakfast')">All Day Breakfast</a>
    <a href="#" class="food-category-link" onclick="showCategory('hot-beverages')">Hot Beverages</a>
    <a href="#" class="food-category-link" onclick="showCategory('non-alcoholic')">Non-Alcoholic</a>
    <a href="#" class="food-category-link" onclick="showCategory('sides')">Sides</a>
    <a href="#" class="food-category-link" onclick="showCategory('vegetables')">Vegetables</a>
    <a href="#" class="food-category-link" onclick="showCategory('rice-meals')">Rice Meals</a>
    <a href="#" class="food-category-link" onclick="showCategory('dessert')">Dessert</a>
    <a href="#" class="food-category-link" onclick="showCategory('cocktails')">Cocktails</a>
</div>

<!-- Food Items Sections -->
    <div id="foodItemsContainer">
        <!-- Starters Section -->
        <div class="food-items-section" id="starters">
            <div class="food-items-header">
                <i class="fas fa-seedling"></i>
                <h2>Starters</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Crispy Pata</div>
                        <div class="food-item-description">Crispy fried pork knuckle with special dipping sauce</div>
                        <div class="food-item-price">₱350</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/crispy pata.jpg" alt="Crispy Pata" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sizzling Sisig</div>
                        <div class="food-item-description">Sizzling chopped pork face with onions and chili</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/sizzling sisig.jpg" alt="Sizzling Sisig" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicharon Bulaklak</div>
                        <div class="food-item-description">Crispy deep-fried pork intestines with vinegar dip</div>
                        <div class="food-item-price">₱220</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/chicharon bulaklak.jpg" alt="Chicharon Bulaklak" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Lumpia Shanghai</div>
                        <div class="food-item-description">Filipino-style spring rolls filled with ground pork</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/lumpiang shanghai.avif" alt="Lumpia Shanghai" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Kinilaw</div>
                        <div class="food-item-description">Fresh raw fish marinated in vinegar and spices</div>
                        <div class="food-item-price">₱250</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/kinilaw.jpg" alt="Kinilaw" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cheese Sticks</div>
                        <div class="food-item-description">Breaded mozzarella sticks with marinara sauce</div>
                        <div class="food-item-price">₱150</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/cheese sticks.jpg" alt="Cheese Sticks" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Course Section -->
        <div class="food-items-section" id="main-course">
            <div class="food-items-header">
                <i class="fas fa-drumstick-bite"></i>
                <h2>Main Course</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Creamy Beef</div>
                        <div class="food-item-description">Beef cooked in a rich, creamy sauce.</div>
                        <div class="food-item-price">₱410</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/creamy beef.jpg" alt="Creamy Beef" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Beef Salpicao</div>
                        <div class="food-item-description">Garlic sautéed beef, typically savory and slightly oily with a strong garlic flavor.</div>
                        <div class="food-item-price">₱395</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Beef Salpicao.jpg" alt="Beef Salpicao" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Whole Fried Chicken</div>
                        <div class="food-item-description">Deep-fried whole chicken, crispy on the outside and juicy inside.</div>
                        <div class="food-item-price">₱480</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Whole Fried Chicken.jpg" alt="Whole Fried Chicken" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sweet & Sour Fish</div>
                        <div class="food-item-description">Fried fish served with a tangy sweet and sour sauce.</div>
                        <div class="food-item-price">₱355</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Sweet & Sour Fish.jpg" alt="Sweet & Sour Fish" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Bicol Express</div>
                        <div class="food-item-description">Pork cooked in coconut milk with chili—rich, creamy, and spicy.</div>
                        <div class="food-item-price">₱365</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Bicol Express.jpg" alt="Bicol Express" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicken Sisig</div>
                        <div class="food-item-description">Chopped chicken mixed with onions and seasonings, served sizzling.</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Chicken Sisig.jpg" alt="Chicken Sisig" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Sisig</div>
                        <div class="food-item-description">Classic sisig made with chopped pork, onions, and spices.</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Pork Sisig.webp" alt="Pork Sisig" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Crispy Pork Kare-Kare</div>
                        <div class="food-item-description">Crispy pork served with thick peanut sauce and vegetables.</div>
                        <div class="food-item-price">₱395</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Crispy Pork Kare-Kare.jpg" alt="Crispy Pork Kare-Kare" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Binagoongan</div>
                        <div class="food-item-description">Pork cooked with shrimp paste (bagoong), savory and slightly salty.</div>
                        <div class="food-item-price">₱365</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Pork Binagoongan.webp" alt="Pork Binagoongan" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Mix Pansit Guisado</div>
                        <div class="food-item-description">Stir-fried mixed noodles with vegetables and meat.</div>
                        <div class="food-item-price">₱290</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Mix Pansit Guisado.jpg" alt="Mix Pansit Guisado" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Soups Section -->
        <div class="food-items-section" id="soups">
            <div class="food-items-header">
                <i class="fas fa-bowl-food"></i>
                <h2>Soups</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Nilagang Baka</div>
                        <div class="food-item-description">Beef soup with vegetables, light and comforting broth.</div>
                        <div class="food-item-price">₱420</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Nilagang Baka.jpg" alt="Nilagang Baka" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Beef Sinigang</div>
                        <div class="food-item-description">Sour tamarind-based soup with beef and vegetables.</div>
                        <div class="food-item-price">₱420</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Beef Sinigang.webp" alt="Beef Sinigang" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Sinigang</div>
                        <div class="food-item-description">Tangy tamarind soup with pork and vegetables.</div>
                        <div class="food-item-price">₱395</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Pork Sinigang.jpg" alt="Pork Sinigang" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicken Tinola</div>
                        <div class="food-item-description">Chicken soup with ginger, green papaya, and leafy greens.</div>
                        <div class="food-item-price">₱385</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Chicken Tinola.jpg" alt="Chicken Tinola" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- All Day Breakfast Section -->
        <div class="food-items-section" id="breakfast">
            <div class="food-items-header">
                <i class="fas fa-egg"></i>
                <h2>All Day Breakfast</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Beef Tapsilog</div>
                        <div class="food-item-description">Beef tapa with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱190</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Beef Tapsilog.jpg" alt="Beef Tapsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Tapsilog</div>
                        <div class="food-item-description">Pork tapa with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱175</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Pork Tapsilog.jpg" alt="Pork Tapsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Corned Beef Silog</div>
                        <div class="food-item-description">Corned beef with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱195</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Corned Beef Silog.webp" alt="Corned Beef Silog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Bangsilog</div>
                        <div class="food-item-description">Bangus (milkfish) with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱195</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Bangsilog.jpg" alt="Bangsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Spamsilog</div>
                        <div class="food-item-description">Spam with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱175</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Spamsilog.jpg" alt="Spamsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Longsilog</div>
                        <div class="food-item-description">Filipino sausage (longganisa) with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱170</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Longsilog.jpg" alt="Longsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Hotsilog</div>
                        <div class="food-item-description">Hotdog with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱175</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Hotsilog.jpeg" alt="Hotsilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Tocilog</div>
                        <div class="food-item-description">Sweet cured pork (tocino) with garlic rice and fried egg.</div>
                        <div class="food-item-price">₱175</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Tocilog.jpg" alt="Tocilog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Hot Beverages Section -->
        <div class="food-items-section" id="hot-beverages">
            <div class="food-items-header">
                <i class="fas fa-coffee"></i>
                <h2>Hot Beverages</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Latte Macchiato</div>
                        <div class="food-item-description">Espresso with steamed milk, creamy and smooth.</div>
                        <div class="food-item-price">₱120</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Latte Macchiato.avif" alt="Latte Macchiato" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Hot Chocolate</div>
                        <div class="food-item-description">Warm chocolate drink, rich and sweet.</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Hot Chocolate.webp" alt="Hot Chocolate" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cappuccino</div>
                        <div class="food-item-description">Espresso with steamed milk and foam.</div>
                        <div class="food-item-price">₱120</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Cappuccino.webp" alt="Cappuccino" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Americano</div>
                        <div class="food-item-description">Espresso diluted with hot water, mild and smooth.</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Espresso.webp" alt="Americano" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Espresso</div>
                        <div class="food-item-description">Strong, concentrated coffee shot.</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Espresso.webp" alt="Espresso" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">English Breakfast Tea</div>
                        <div class="food-item-description">Classic black tea, bold and full-bodied.</div>
                        <div class="food-item-price">₱60</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/English Breakfast Tea.jpeg" alt="English Breakfast Tea" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Green Tea & Lemon</div>
                        <div class="food-item-description">Light green tea with a citrus twist.</div>
                        <div class="food-item-price">₱60</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Green Tea & Lemon.jpg" alt="Green Tea & Lemon" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Earl Grey Tea</div>
                        <div class="food-item-description">Black tea infused with bergamot flavor.</div>
                        <div class="food-item-price">₱60</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Earl Grey Tea.jpg" alt="Earl Grey Tea" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Non-Alcoholic Section -->
        <div class="food-items-section" id="non-alcoholic">
            <div class="food-items-header">
                <i class="fas fa-glass-martini-alt"></i>
                <h2>Non-Alcoholic</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Bottled Water</div>
                        <div class="food-item-description">Purified drinking water.</div>
                        <div class="food-item-price">₱30</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Bottled Water.jpg" alt="Bottled Water" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Minute Maid</div>
                        <div class="food-item-description">Packaged fruit juice drink.</div>
                        <div class="food-item-price">₱20</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Minute Maid.webp" alt="Minute Maid" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Zesto Big</div>
                        <div class="food-item-description">Juice drink in a larger serving.</div>
                        <div class="food-item-price">₱15</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Zesto Big.jpg" alt="Zesto Big" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coke Mismo</div>
                        <div class="food-item-description">Small bottle of Coca-Cola.</div>
                        <div class="food-item-price">₱25</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Coke Mismo.webp" alt="Coke Mismo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sprite</div>
                        <div class="food-item-description">Lemon-lime soda.</div>
                        <div class="food-item-price">₱25</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Sprite.webp" alt="Sprite" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Royal</div>
                        <div class="food-item-description">Orange-flavored soda.</div>
                        <div class="food-item-price">₱25</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Royal.webp" alt="Royal" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">C2</div>
                        <div class="food-item-description">Bottled iced tea.</div>
                        <div class="food-item-price">₱20</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/C2.webp" alt="C2" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sides Section -->
        <div class="food-items-section" id="sides">
            <div class="food-items-header">
                <i class="fas fa-french-fries"></i>
                <h2>Sides</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Plain Rice</div>
                        <div class="food-item-description">Steamed white rice.</div>
                        <div class="food-item-price">₱35 (single) / ₱165 (sharing)</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Plain Rice.jpg" alt="Plain Rice" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Garlic Rice</div>
                        <div class="food-item-description">Fried rice infused with garlic.</div>
                        <div class="food-item-price">₱40 (single) / ₱175 (sharing)</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Garlic Rice.jpeg" alt="Garlic Rice" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fried Rice</div>
                        <div class="food-item-description">Classic stir-fried rice with seasoning.</div>
                        <div class="food-item-price">₱50 (single) / ₱232 (sharing)</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Fried Rice.jpg" alt="Fried Rice" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">French Fries</div>
                        <div class="food-item-description">Deep-fried potato strips, crispy and lightly salted.</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/french Fries.webp" alt="French Fries" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Vegetables Section -->
        <div class="food-items-section" id="vegetables">
            <div class="food-items-header">
                <i class="fas fa-carrot"></i>
                <h2>Vegetables</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Buttered Vegetables</div>
                        <div class="food-item-description">Mixed vegetables sautéed in butter.</div>
                        <div class="food-item-price">₱250</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Buttered Vegetables.jpg" alt="Buttered Vegetables" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Steamed Vegetables</div>
                        <div class="food-item-description">Lightly steamed mixed vegetables.</div>
                        <div class="food-item-price">₱200</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Steamed Vegetables.jpg" alt="Steamed Vegetables" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Tortang Talong</div>
                        <div class="food-item-description">Eggplant omelette, savory and soft.</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Tortang Talong.jpg" alt="Tortang Talong" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pinakbet</div>
                        <div class="food-item-description">Mixed vegetables cooked with shrimp paste, traditional Filipino style.</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Pinakbet.jpg" alt="Pinakbet" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chopsuey</div>
                        <div class="food-item-description">Stir-fried mixed vegetables with meat and sauce.</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Chopsuey.jpg" alt="Chopsuey" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Rice Meals Section -->
        <div class="food-items-section" id="rice-meals">
            <div class="food-items-header">
                <i class="fas fa-bowl-rice"></i>
                <h2>Rice Meals</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Grilled Liempo</div>
                        <div class="food-item-description">Grilled pork belly, smoky and flavorful.</div>
                        <div class="food-item-price">₱225</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Grilled Liempo.jpg" alt="Grilled Liempo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicken BBQ</div>
                        <div class="food-item-description">Grilled marinated chicken with a sweet-savory glaze.</div>
                        <div class="food-item-price">₱225</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Chicken BBQ.webp" alt="Chicken BBQ" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicken Tenders</div>
                        <div class="food-item-description">Breaded and fried chicken strips, crispy outside and juicy inside.</div>
                        <div class="food-item-price">₱220</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Chicken Tenders.jpg" alt="Chicken Tenders" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Baked Fish</div>
                        <div class="food-item-description">Oven-baked fish, tender and lightly seasoned.</div>
                        <div class="food-item-price">₱225</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Baked Fish.jpg" alt="Baked Fish" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fried Tilapia</div>
                        <div class="food-item-description">Deep-fried whole tilapia, crispy skin and soft meat.</div>
                        <div class="food-item-price">₱200</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Fried Tilapia.webp" alt="Fried Tilapia" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">OMG! Chicken</div>
                        <div class="food-item-description">House-style fried chicken, flavorful and crispy.</div>
                        <div class="food-item-price">₱225</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/OMG! Chicken.jpg" alt="OMG! Chicken" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Dessert Section -->
        <div class="food-items-section" id="dessert">
            <div class="food-items-header">
                <i class="fas fa-ice-cream"></i>
                <h2>Dessert</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coffee Jelly</div>
                        <div class="food-item-description">Sweet gelatin dessert flavored with coffee.</div>
                        <div class="food-item-price">₱65</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Coffee Jelly.jpg" alt="Coffee Jelly" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Buko Pandan</div>
                        <div class="food-item-description">Coconut and pandan-flavored dessert with cream and jelly.</div>
                        <div class="food-item-price">₱65</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Buko Pandan.jpg" alt="Buko Pandan" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Mango Sago</div>
                        <div class="food-item-description">Mango dessert with sago pearls and creamy milk base.</div>
                        <div class="food-item-price">₱65</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Mango Sago.jpg" alt="Mango Sago" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fruit Salad</div>
                        <div class="food-item-description">Mixed fruits in cream</div>
                        <div class="food-item-price">₱95</div>
                    </div>
                    <div class="food-item-image">
                       <img src="images/Fruit Salad.webp" alt="Fruit Salad" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Cocktails Section -->
        <div class="food-items-section" id="cocktails">
            <div class="food-items-header">
                <i class="fas fa-cocktail"></i>
                <h2>Cocktails</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cuba Libre</div>
                        <div class="food-item-description">Rum, Coke, fresh calamansi. A twist on the classic—smooth, citrusy, and refreshing.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Cuba Libre.jpg" alt="Cuba Libre" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Beer Citruz Fizz</div>
                        <div class="food-item-description">Red Horse, Sprite, calamansi. A light, fizzy mix with the strength of beer and a citrus punch.</div>
                        <div class="food-item-price">₱159</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Beer Citruz Fizz.png" alt="Beer Citruz Fizz" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Golden Hour</div>
                        <div class="food-item-description">Tequila & pineapple. Tropical, sweet, and smooth—like sunset in a glass.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Golden Hour.jpg" alt="Golden Hour" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Island Mix</div>
                        <div class="food-item-description">Vodka, tequila, gin, rum, calamansi, Coke. A Long Island-style drink—strong, bold, and balanced.</div>
                        <div class="food-item-price">₱159</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Island Mix.jpg" alt="Island Mix" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Gin Citrus Cooler</div>
                        <div class="food-item-description">Gin, calamansi, soda. Light, crisp, and smooth with a Filipino twist.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Gin Citrus Cooler.jpg" alt="Gin Citrus Cooler" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Screw Driver</div>
                        <div class="food-item-description">Orange juice, water, gin, lime juice, and triple sec.</div>
                        <div class="food-item-price">₱399</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Screw Driver.jpg" alt="Screw Driver" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Red Alert</div>
                        <div class="food-item-description">Strawberry, pineapple, water, brandy.</div>
                        <div class="food-item-price">₱399</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Red Alert.jpg" alt="Red Alert" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Blue Lagoon</div>
                        <div class="food-item-description">Pineapple, water, gin, Sprite, blue curaçao.</div>
                        <div class="food-item-price">₱499</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Blue Lagoon.jpg" alt="Blue Lagoon" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Weng Weng</div>
                        <div class="food-item-description">Orange, pineapple, water, gin, brandy, tequila gold, grenadine.</div>
                        <div class="food-item-price">₱599</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/Weng Weng.jpg" alt="Weng Weng" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>

<script>
    function showCategory(categoryId) {
        event.preventDefault();
        
        // Hide all sections
        const allSections = document.querySelectorAll('.food-items-section');
        allSections.forEach(section => {
            section.classList.remove('active');
        });
        
        // Show selected section
        const selectedSection = document.getElementById(categoryId);
        if (selectedSection) {
            selectedSection.classList.add('active');
        }
        
        // Update active category link
        const allLinks = document.querySelectorAll('.food-category-link');
        allLinks.forEach(link => {
            link.classList.remove('active');
        });
        
        event.currentTarget.classList.add('active');
    }

    // Show starters by default
    document.addEventListener('DOMContentLoaded', function() {
        const startersSection = document.getElementById('starters');
        if (startersSection) {
            startersSection.classList.add('active');
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>

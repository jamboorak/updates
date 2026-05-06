<?php
require_once 'includes/header.php';
?>

<main>
    <?php if (isset($showHero) && $showHero): ?>
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="hero-content">
                <h1>Pool Resort</h1>
                <p>great for families, barkada hangouts and reunions.</p>
                <button class="btn-primary" onclick="scrollToBooking()">Start Booking</button>
            </div>
        </section>
    <?php endif; ?>

    <!-- Welcome Section -->
    <section id="welcome" class="section">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h2>Welcome to Villa Soledad Resort</h2>
                <p>Your perfect destination for relaxation and unforgettable memories. Whether you're planning a family vacation, a romantic getaway, or a group celebration, our resort offers the ideal setting for your special moments.</p>
                <p>Enjoy our world-class amenities, comfortable accommodations, and exceptional service that will make your stay truly memorable.</p>
            </div>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="facilities" style="background: var(--white); padding: 3rem 0 2rem; display: none;">
        <div class="container">
            <h2 style="text-align: center; color: var(--accent-orange); margin-bottom: 2rem; font-size: 2.2rem; font-weight: 700;">Rooms we offer</h2>
            <div class="room-slider-wrapper" style="perspective: 1400px;">
                <div class="room-slider" id="roomSlider" style="display: flex; align-items: center; justify-content: center; gap: 3rem; position: relative;">
                    <button onclick="rotateRooms(-1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-right: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="slider-stage" style="width: 100%; max-width: 760px; height: 420px; position: relative; transform-style: preserve-3d; transition: transform 0.8s ease;">
                        <div class="room-card room-card-0" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/standard.jpg" alt="Standard Room" style="width: 100%; height: 220px; object-fit: cover; display: block;">
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Standard Room</h3>
                                    <p style="color: #475569; line-height: 1.6; margin-bottom: 1.5rem;">Good for 2 pax • Resort Access for 2 • Aircon Room</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱2,500</span>
                                        <button onclick="openModalRoom('Standard Room', 'Good for 2 pax • Resort Access for 2 • Aircon Room • Free Breakfast for 2 • Full Sized Bed • Shower w/heater •', '₱2,500')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="room-card room-card-1" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/deluxe.jpg" alt="Deluxe Room" style="width: 100%; height: 220px; object-fit: cover; display: block;">
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Deluxe Room</h3>
                                    <p style="color: #475569; line-height: 1.6; margin-bottom: 1.5rem;">Good for 2 pax (maximum of 4 pax) • Resort Access for 2 • Aircon Room</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱2,800</span>
                                        <button onclick="openModalRoom('Deluxe Room', 'Good for 2 pax (maximum of 4 pax) • Resort Access for 2 • Aircon Room • Free Breakfast for 2 • 2 Full Sized Beds • Shower w/heater •', '₱2,800')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="room-card room-card-2" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/suite.jpg" alt="Family Room" style="width: 100%; height: 220px; object-fit: cover; display: block;">
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Family Room</h3>
                                    <p style="color: #475569; line-height: 1.6; margin-bottom: 1.5rem;">Good for 4 pax (maximum of 6 pax) • Resort Access for 4 • Aircon Room</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱3,500</span>
                                        <button onclick="openModalRoom('Family Room', 'Good for 4 pax (maximum of 6 pax) • Resort Access for 4 • Aircon Room • Free Breakfast for 4 • 1 Full Sized Bed • 1 Double Deck • Shower w/heater •', '₱3,500')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="room-card room-card-3" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/family-deluxe-room.svg" alt="Family Deluxe Room" style="width: 100%; height: 220px; object-fit: cover; display: block;">
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Family Deluxe Room</h3>
                                    <p style="color: #475569; line-height: 1.6; margin-bottom: 1.5rem;">Good for 6 pax (maximum of 8 pax) • Resort Access for 6 • Aircon Room</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱5,500</span>
                                        <button onclick="openModalRoom('Family Deluxe Room', 'Good for 6 pax (maximum of 8 pax) • Resort Access for 6 • Aircon Room • Free Breakfast for 6 • 4 Full Sized Beds • 2 Toilet & Bath • Shower w/heater •', '₱5,500')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button onclick="rotateRooms(1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-left: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div id="descriptionModalRoom" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 10px; max-width: 400px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 id="modalTitleRoom" style="color: var(--primary-blue); margin: 0;"></h2>
                <button onclick="closeModalRoom()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-light);">&times;</button>
            </div>
            <p id="modalDescriptionRoom" style="color: var(--text-dark); margin-bottom: 1rem; line-height: 1.6;"></p>
            <div id="modalPriceRoom" style="font-size: 1.5rem; color: var(--accent-orange); font-weight: 700; margin-bottom: 1.5rem;"></div>
            <button onclick="closeModalRoom()" style="width: 100%; padding: 0.8rem; background: var(--primary-blue); color: white; border: none; border-radius: 5px; font-weight: 600; cursor: pointer;">Close</button>
        </div>
    </div>

    <!-- Cottages Section -->
    <section id="cottages" style="background: var(--white); padding: 3rem 0 2rem; display: none;">
        <div class="container">
            <h2 style="text-align: center; color: var(--accent-orange); margin-bottom: 2rem; font-size: 2.2rem; font-weight: 700;">Cottages we offer</h2>
            <div class="cottage-slider-wrapper" style="perspective: 1400px;">
                <div class="cottage-slider" id="cottageSlider" style="display: flex; align-items: center; justify-content: center; gap: 3rem; position: relative;">
                    <button onclick="rotateCottages(-1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-right: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="slider-stage" style="width: 100%; max-width: 760px; height: 420px; position: relative; transform-style: preserve-3d; transition: transform 0.8s ease;">
                        <div class="cottage-card cottage-card-0" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <div style="width: 100%; height: 220px; background: url('images/kubo cottage.jpg') center/cover no-repeat; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 0;"></div>
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Kubo Cottage</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">20-25 people • ₱1,500</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱1,500</span>
                                        <button onclick="openModal('Kubo Cottage', 'this cottage offers a refreshing, airy atmosphere that blends perfectly with nature. It’s an ideal space for families and groups who want to unwind, bond, and enjoy a peaceful escape from the city.', '₱1,500')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cottage-card cottage-card-1" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <div style="width: 100%; height: 220px; background: url('images/kubo with room cottage.jpg') center/cover no-repeat; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 0;"></div>
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Cottage B</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">12-18 people • ₱1,000</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱1,800</span>
                                        <button onclick="openModal('Cottage B', 'Quaint cottage surrounded by beautiful gardens', '₱7,500')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cottage-card cottage-card-2" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <div style="width: 100%; height: 220px; background: url('images/cottage a.png') center/cover no-repeat; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 0;"></div>
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Cottage A</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">8-12 people • ₱700</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">₱700</span>
                                        <button onclick="openModal('Cottage A', 'This Cottage is Good For 8-12 People making it perfect for families, friends, or small gatherings', '₱700')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button onclick="rotateCottages(1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-left: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div id="descriptionModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 10px; max-width: 400px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 id="modalTitle" style="color: var(--primary-blue); margin: 0;"></h2>
                <button onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-light);">&times;</button>
            </div>
            <p id="modalDescription" style="color: var(--text-dark); margin-bottom: 1rem; line-height: 1.6;"></p>
            <div id="modalPrice" style="font-size: 1.5rem; color: var(--accent-orange); font-weight: 700; margin-bottom: 1.5rem;"></div>
            <button onclick="closeModal()" style="width: 100%; padding: 0.8rem; background: var(--primary-blue); color: white; border: none; border-radius: 5px; font-weight: 600; cursor: pointer;">Close</button>
        </div>
    </div>

    <!-- Pools Section -->
    <section id="pools" style="background: var(--white); padding: 3rem 0 2rem; display: none;">
        <div class="container">
            <h2 style="text-align: center; color: var(--accent-orange); margin-bottom: 2rem; font-size: 2.2rem; font-weight: 700;">Pools we offer</h2>
            <div class="pool-slider-wrapper" style="perspective: 1400px;">
                <div class="pool-slider" id="poolSlider" style="display: flex; align-items: center; justify-content: center; gap: 3rem; position: relative;">
                    <button onclick="rotatePools(-1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-right: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="slider-stage" style="width: 100%; max-width: 760px; height: 420px; position: relative; transform-style: preserve-3d; transition: transform 0.8s ease;">
                        <div class="pool-card pool-card-0" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/guest%20pool.png" alt="Guest Pool" style="width: 100%; height: 220px; object-fit: cover; display: block;" />
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Main Pool</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">A spacious guest pool ideal for relaxing swims and social time with family.</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">FREE for guests</span>
                                        <button onclick="openModalPool('Guest Pool', 'A spacious guest pool ideal for relaxing swims and social time with family.', 'FREE for guests')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pool-card pool-card-1" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/kids%20pool.png" alt="Kids Pool" style="width: 100%; height: 220px; object-fit: cover; display: block;" />
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Kiddie Pool</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">A safe, shallow pool designed for children and family fun.</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">FREE for guests</span>
                                        <button onclick="openModalPool('Kids Pool', 'A safe, shallow pool designed for children and family fun.', 'FREE for guests')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pool-card pool-card-2" style="position: absolute; top: 0; left: 50%; width: 360px; height: 420px; transform-style: preserve-3d; transform-origin: center center; transition: transform 0.8s ease, opacity 0.8s ease;">
                            <div style="width: 100%; height: 100%; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14); background: #fff;">
                                <img src="images/private%20pool.png" alt="Private Pool" style="width: 100%; height: 220px; object-fit: cover; display: block;" />
                                <div style="padding: 1.5rem;">
                                    <h3 style="color: var(--primary-blue); font-size: 1.6rem; margin-bottom: 0.75rem;">Private Pool</h3>
                                    <p style="color: #475569; line-height: 1.8; margin-bottom: 1rem;">An exclusive private pool for guests seeking privacy and tranquility.</p>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                        <span style="color: var(--accent-orange); font-weight: 700;">Available for hotel guests</span>
                                        <button onclick="openModalPool('Private Pool', 'An exclusive private pool for guests seeking privacy and tranquility.', 'FREE for guests')" style="background: var(--accent-orange); color: white; border: none; padding: 0.8rem 1.2rem; border-radius: 999px; cursor: pointer; font-weight: 700;">Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button onclick="rotatePools(1)" style="background: none; border: none; font-size: 2rem; color: var(--primary-blue); cursor: pointer; padding: 0; width: 50px; height: 50px; margin-left: 2.5rem; border-radius: 50%; background: var(--bg-light); transition: all 0.3s ease;" onmouseover="this.style.background='var(--accent-orange)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary-blue)';">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div id="descriptionModalPool" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 10px; max-width: 400px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 id="modalTitlePool" style="color: var(--primary-blue); margin: 0;"></h2>
                <button onclick="closeModalPool()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-light);">&times;</button>
            </div>
            <p id="modalDescriptionPool" style="color: var(--text-dark); margin-bottom: 1rem; line-height: 1.6;"></p>
            <div id="modalPricePool" style="font-size: 1.5rem; color: var(--accent-orange); font-weight: 700; margin-bottom: 1.5rem;"></div>
            <button onclick="closeModalPool()" style="width: 100%; padding: 0.8rem; background: var(--primary-blue); color: white; border: none; border-radius: 5px; font-weight: 600; cursor: pointer;">Close</button>
        </div>
    </div>

    <script>
        let roomIndex = 0;
        const roomCards = document.querySelectorAll('.room-card');

        function updateRoomRotation() {
            const total = roomCards.length;
            const prevIndex = (roomIndex - 1 + total) % total;
            const nextIndex = (roomIndex + 1) % total;

            roomCards.forEach((card, index) => {
                let transform = 'translateX(-50%) rotateY(0deg) translateZ(120px) scale(1)';
                let opacity = 1;
                let zIndex = 3;

                if (index === prevIndex) {
                    transform = 'translateX(calc(-50% - 320px)) rotateY(30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index === nextIndex) {
                    transform = 'translateX(calc(-50% + 320px)) rotateY(-30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index !== roomIndex) {
                    transform = 'translateX(-50%) rotateY(0deg) translateZ(-140px) scale(0.72)';
                    opacity = 0.45;
                    zIndex = 1;
                }

                card.style.transform = transform;
                card.style.opacity = opacity;
                card.style.zIndex = zIndex;
            });
        }

        function rotateRooms(direction) {
            roomIndex = (roomIndex + direction + roomCards.length) % roomCards.length;
            updateRoomRotation();
        }

        function openModalRoom(title, description, price) {
            document.getElementById('modalTitleRoom').textContent = title;
            document.getElementById('modalDescriptionRoom').textContent = description;
            document.getElementById('modalPriceRoom').textContent = price;
            document.getElementById('descriptionModalRoom').style.display = 'flex';
        }

        function closeModalRoom() {
            document.getElementById('descriptionModalRoom').style.display = 'none';
        }

        let cottageIndex = 0;
        const cottageCards = document.querySelectorAll('.cottage-card');

        function updateCottageRotation() {
            const total = cottageCards.length;
            const prevIndex = (cottageIndex - 1 + total) % total;
            const nextIndex = (cottageIndex + 1) % total;

            cottageCards.forEach((card, index) => {
                let transform = 'translateX(-50%) rotateY(0deg) translateZ(120px) scale(1)';
                let opacity = 1;
                let zIndex = 3;

                if (index === prevIndex) {
                    transform = 'translateX(calc(-50% - 320px)) rotateY(30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index === nextIndex) {
                    transform = 'translateX(calc(-50% + 320px)) rotateY(-30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index !== cottageIndex) {
                    transform = 'translateX(-50%) rotateY(0deg) translateZ(-140px) scale(0.72)';
                    opacity = 0.45;
                    zIndex = 1;
                }

                card.style.transform = transform;
                card.style.opacity = opacity;
                card.style.zIndex = zIndex;
            });
        }

        function rotateCottages(direction) {
            cottageIndex = (cottageIndex + direction + cottageCards.length) % cottageCards.length;
            updateCottageRotation();
        }

        function openModal(title, description, price) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('modalPrice').textContent = price;
            document.getElementById('descriptionModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('descriptionModal').style.display = 'none';
        }

        let poolIndex = 0;
        const poolCards = document.querySelectorAll('.pool-card');

        function updatePoolRotation() {
            const total = poolCards.length;
            const prevIndex = (poolIndex - 1 + total) % total;
            const nextIndex = (poolIndex + 1) % total;

            poolCards.forEach((card, index) => {
                let transform = 'translateX(-50%) rotateY(0deg) translateZ(120px) scale(1)';
                let opacity = 1;
                let zIndex = 3;

                if (index === prevIndex) {
                    transform = 'translateX(calc(-50% - 320px)) rotateY(30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index === nextIndex) {
                    transform = 'translateX(calc(-50% + 320px)) rotateY(-30deg) translateZ(-20px) scale(0.78)';
                    opacity = 0.7;
                    zIndex = 2;
                } else if (index !== poolIndex) {
                    transform = 'translateX(-50%) rotateY(0deg) translateZ(-140px) scale(0.72)';
                    opacity = 0.45;
                    zIndex = 1;
                }

                card.style.transform = transform;
                card.style.opacity = opacity;
                card.style.zIndex = zIndex;
            });
        }

        function rotatePools(direction) {
            poolIndex = (poolIndex + direction + poolCards.length) % poolCards.length;
            updatePoolRotation();
        }

        function openModalPool(title, description, price) {
            document.getElementById('modalTitlePool').textContent = title;
            document.getElementById('modalDescriptionPool').textContent = description;
            document.getElementById('modalPricePool').textContent = price;
            document.getElementById('descriptionModalPool').style.display = 'flex';
        }

        function closeModalPool() {
            document.getElementById('descriptionModalPool').style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (roomCards.length) updateRoomRotation();
            if (cottageCards.length) updateCottageRotation();
            if (poolCards.length) updatePoolRotation();
        });

        window.addEventListener('click', function(event) {
            const roomModal = document.getElementById('descriptionModalRoom');
            const cottageModal = document.getElementById('descriptionModal');
            const poolModal = document.getElementById('descriptionModalPool');
            if (event.target === roomModal) closeModalRoom();
            if (event.target === cottageModal) closeModal();
            if (event.target === poolModal) closeModalPool();
        });

        function showSection(sectionId) {
            window.location.hash = sectionId;
        }

        function updatePageSections() {
            const homeSections = ['home', 'welcome', 'contact', 'location', 'reviews'];
            const sectionIds = [...homeSections, 'rooms', 'cottages', 'pools', 'facade'];
            const target = window.location.hash.replace('#', '') || 'home';

            sectionIds.forEach(id => {
                const section = document.getElementById(id);
                if (!section) return;
                const isHomeTarget = homeSections.includes(target) && homeSections.includes(id);
                const isSpecialTarget = target === id;
                const isFacade = id === 'facade';
                const shouldShowFacade = isFacade && homeSections.includes(target);
                section.style.display = (isHomeTarget || isSpecialTarget || shouldShowFacade) ? 'block' : 'none';
            });
        }

        window.addEventListener('hashchange', updatePageSections);
        document.addEventListener('DOMContentLoaded', function() {
            if (roomCards.length) updateRoomRotation();
            if (cottageCards.length) updateCottageRotation();
            if (poolCards.length) updatePoolRotation();
            updatePageSections();
        });
    </script>

    <!-- Contact Section -->
    <section id="contact" class="section" style="background: var(--bg-light);">
        <div class="container">
            <div style="text-align: center;">
                <h2>Get in Touch</h2>
                <p>Ready to book your stay? Contact us today!</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-phone" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Contact Us</h3>
                        <p> Phone No. :09690204045</p>
                        <p>Email:Villasoledadgardenresort@gmail.com</p>
                        <p>Facebook: Villa Soledad Garden Resort</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-clock" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Day Tour Hours</h3>
                        <p>8:00 AM - 5:00 PM</p>
                         <h3>Night Tour Hours</h3>
                         <p>8:00 PM- 5:00 AM</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-peso-sign" style="font-size: 2rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                        <h3>Entrance Fees</h3>
                         <p style="font-size: 0.85rem; color: #475569; margin: 0.25rem 0;"><strong>Day Rate:</strong> ₱150/Adult, ₱80/Child</p>
                            <p style="font-size: 0.85rem; color: #475569; margin: 0.25rem 0;"><strong>Night Rate:</strong> ₱180/Adult, ₱100/Child</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="location" class="location">
        <div class="container">
            <div class="location-header">
                <h2>IT'S LOCATED AT</h2>
                <p class="location-text"><i class="fas fa-map-marker-alt"></i> Brgy. Soledad, San Pablo City, Laguna</p>
            </div>
            <div class="map-container">
                <div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3870.6601965650625!2d121.3124313108307!3d14.038145390542423!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd4301035b4ef3%3A0xd22111becbb8a4!2sVilla%20Soledad%20Garden%20Resort!5e0!3m2!1sen!2sph!4v1777265586353!5m2!1sen!2sph" width="100%" height="100%" style="border:none; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Facade Section -->
    <section id="facade" class="section" style="background: var(--bg-light); padding: 4rem 0;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2 style="color: var(--primary-blue); font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; position: relative; display: inline-block;">
                    FACADE
                    <span style="position: absolute; bottom: -10px; left: 0; right: 0; height: 4px; background: var(--accent-orange); border-radius: 2px;"></span>
                </h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 800px; margin: 0 auto;">
                <div style="background: var(--primary-blue); border-radius: 20px; height: 400px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                    <img src="image1.png" alt="Facade 1" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div style="background: var(--primary-blue); border-radius: 20px; height: 400px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                    <img src="image2.png" alt="Facade 2" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            </div>
        </div>
    </section>

    
    <!-- Reviews Section -->
    <section id="reviews" class="section reviews">
        <div class="container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2>Reviews</h2>
                <p>Share your experience or read what other guests loved about Villa Soledad.</p>
            </div>

            <!-- Review Form - First -->
            <div class="review-form" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <?php if (isset($user) && $user->isLoggedIn()): ?>
                    <form action="<?php echo SITE_URL; ?>controllers/ReviewController.php?action=create" method="POST" id="reviewForm">
                        <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Write a Review</h3>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.75rem;">Select a rating: <span style="color: red;">*</span></p>
                        <div class="star-rating" style="margin-bottom: 1rem;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star" data-rating="<?php echo $i; ?>" style="font-size: 1.5rem; cursor: pointer; color: #d1d5db;"></i>
                            <?php endfor; ?>
                        </div>
                        <textarea name="review_text" id="reviewText" placeholder="Tell us about your stay at Villa Soledad" required style="width: 100%; min-height: 100px; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 8px; font-family: inherit; resize: vertical;"></textarea>
                        <div class="review-note" style="margin:0.75rem 0 1rem; color:#475569; font-size:0.95rem;">Maximum 30 words. <span id="wordCount">0</span>/30 words used.</div>
                        <input type="hidden" name="rating" id="ratingInput" value="0">
                        <button type="submit" class="btn-primary">Submit Review</button>
                    </form>
                <?php else: ?>
                    <div class="review-form-box" style="text-align: center; padding: 2rem;">
                        <p><strong><a href="#" onclick="event.preventDefault(); openLoginModal()">Login</a></strong> to share your experience with the resort.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Submitted Reviews - Below the form -->
            <div style="text-align: center; margin-bottom: 1rem;">
                <h3 style="color: var(--primary-blue);">Guest Reviews</h3>
            </div>
            <div class="reviews-list" id="reviewsList">
                <?php if (!empty($recentReviews)): ?>
                    <?php foreach ($recentReviews as $review): ?>
                        <div class="review-item" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 1rem; border-left: 4px solid var(--accent-orange);">
                            <div class="review-header">
                                <span class="review-author" style="font-weight: 600; color: var(--primary-blue);"><?php echo htmlspecialchars($review['fullname'] ?? 'Guest'); ?></span>
                                <span class="review-rating" style="color: var(--accent-orange); margin-left: 0.5rem;"><?php echo $review['stars_html'] ?? ''; ?></span>
                            </div>
                            <p style="margin: 0.75rem 0; color: #374151; line-height: 1.6;"><?php echo htmlspecialchars($review['review_text']); ?></p>
                            <div class="review-date" style="font-size: 0.85rem; color: #6b7280;"><?php echo htmlspecialchars($review['created_date'] ?? ''); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="review-item" style="text-align: center; padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <p>No reviews have been submitted yet. Be the first to share your stay!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        (function() {
            const reviewText = document.getElementById('reviewText');
            const wordCount = document.getElementById('wordCount');
            const reviewForm = document.getElementById('reviewForm');

            function countWords(value) {
                return value.trim().split(/\s+/).filter(word => word.length > 0).length;
            }

            if (reviewText && wordCount) {
                reviewText.addEventListener('input', function() {
                    const words = countWords(this.value);
                    wordCount.textContent = words;
                    if (words > 30) {
                        this.setCustomValidity('Please limit your review to 30 words.');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }

            if (reviewForm && reviewText) {
                reviewForm.addEventListener('submit', function(event) {
                    const words = countWords(reviewText.value);
                    const rating = parseInt(document.getElementById('ratingInput').value) || 0;
                    
                    if (words > 30) {
                        event.preventDefault();
                        alert('Please limit your review to 30 words.');
                        return;
                    }
                    
                    if (rating === 0) {
                        event.preventDefault();
                        alert('Please select a star rating before submitting your review.');
                        return;
                    }
                });
            }

            // Handle star rating clicks
            const stars = document.querySelectorAll('.star-rating i');
            const ratingInput = document.getElementById('ratingInput');

            if (stars.length > 0) {
                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = this.getAttribute('data-rating');
                        ratingInput.value = rating;

                        // Update visual state
                        stars.forEach(s => {
                            s.style.color = '#d1d5db';
                        });
                        for (let i = 0; i < rating; i++) {
                            stars[i].style.color = '#ff7a3d';
                        }
                    });

                    star.addEventListener('mouseenter', function() {
                        const rating = this.getAttribute('data-rating');
                        stars.forEach(s => {
                            s.style.color = '#d1d5db';
                        });
                        for (let i = 0; i < rating; i++) {
                            stars[i].style.color = '#ff7a3d';
                        }
                    });
                });

                // Reset on mouse leave
                const starRatingDiv = document.querySelector('.star-rating');
                if (starRatingDiv) {
                    starRatingDiv.addEventListener('mouseleave', function() {
                        const rating = ratingInput.value || 0;
                        stars.forEach(s => {
                            s.style.color = '#d1d5db';
                        });
                        for (let i = 0; i < rating; i++) {
                            stars[i].style.color = '#ff7a3d';
                        }
                    });
                }
            }
        })();
    </script>

<?php
require_once 'includes/footer.php';
?>

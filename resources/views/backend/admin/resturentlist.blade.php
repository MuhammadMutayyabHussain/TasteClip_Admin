@extends('backend.layout')

@section('content')
<style>
    /* Modern Restaurant List Styles */
    .restaurant-management-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 1.5rem;
    }

    .page-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: #64748b;
        margin-top: 0.5rem;
        font-size: 1.1rem;
    }

    /* Enhanced Main Card */
    .main-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: none;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #135D66 0%, #77B0AA 100%);
        color: white;
        padding: 2rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .card-header-modern::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .card-header-modern::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        transform: translate(-50px, 50px);
    }

    .card-title-modern {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        position: relative;
        z-index: 2;
    }

    .card-subtitle-modern {
        color: rgba(255, 255, 255, 0.8);
        margin-top: 0.5rem;
        font-size: 1rem;
        position: relative;
        z-index: 2;
    }

    .stats-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1rem;
        position: relative;
        z-index: 2;
    }

    .restaurant-count-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    .refresh-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.75rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .refresh-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
    }

    /* Enhanced Loading Spinner */
    .loading-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4rem 2rem;
    }

    .modern-spinner {
        width: 60px;
        height: 60px;
        border: 4px solid #e2e8f0;
        border-top: 4px solid #135D66;
        border-radius: 50%;
        animation: modernSpin 1s linear infinite;
        margin-bottom: 1rem;
    }

    @keyframes modernSpin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-text {
        color: #64748b;
        font-size: 1.1rem;
        font-weight: 500;
    }

    .loading-subtext {
        color: #94a3b8;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    /* Modern Restaurant Cards Grid */
    .restaurants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 2rem;
        padding: 2rem;
    }

    .restaurant-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }

    .restaurant-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .restaurant-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(135deg, #135D66, #77B0AA);
    }

    .restaurant-card-content {
        padding: 2rem;
    }

    .restaurant-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(19, 93, 102, 0.3);
    }

    .restaurant-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 1rem 0;
        line-height: 1.3;
    }

    .restaurant-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-item {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 0.75rem;
        text-align: center;
        border: 1px solid #e2e8f0;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #135D66;
        margin: 0;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0.25rem 0 0 0;
        font-weight: 500;
    }

    .rating-display {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        padding: 0.75rem;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-radius: 0.75rem;
        border: 1px solid #f59e0b;
    }

    .rating-stars {
        color: #f59e0b;
        font-size: 1.1rem;
    }

    .rating-value {
        font-weight: 700;
        color: #92400e;
        font-size: 1.1rem;
    }

    .view-branches-btn {
        width: 100%;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        color: white;
        border: none;
        padding: 1rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .view-branches-btn:hover {
        background: linear-gradient(135deg, rgba(19, 93, 102, 0.9), rgba(119, 176, 170, 0.9));
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(19, 93, 102, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Search and Filter Bar */
    .filter-bar {
        padding: 1.5rem 2rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.75rem;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #135D66;
        box-shadow: 0 0 0 3px rgba(19, 93, 102, 0.1);
    }

    .filter-select {
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.75rem;
        font-size: 0.9rem;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        outline: none;
        border-color: #135D66;
        box-shadow: 0 0 0 3px rgba(19, 93, 102, 0.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }

    .empty-state-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 1rem 0;
    }

    .empty-state-text {
        color: #64748b;
        font-size: 1rem;
        line-height: 1.6;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .restaurant-management-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .restaurants-grid {
            grid-template-columns: 1fr;
            padding: 1rem;
        }

        .card-header-modern {
            padding: 1.5rem;
        }

        .stats-row {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input {
            min-width: auto;
        }

        .restaurant-stats {
            grid-template-columns: 1fr;
        }
    }

    /* Animation for cards appearing */
    .restaurant-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .restaurant-card:nth-child(1) { animation-delay: 0.1s; }
    .restaurant-card:nth-child(2) { animation-delay: 0.2s; }
    .restaurant-card:nth-child(3) { animation-delay: 0.3s; }
    .restaurant-card:nth-child(4) { animation-delay: 0.4s; }
    .restaurant-card:nth-child(5) { animation-delay: 0.5s; }
    .restaurant-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Status indicators */
    .status-indicator {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .status-indicator.inactive {
        background: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
    }
</style>

<div class="restaurant-management-container">
    <!-- Enhanced Page Header -->
    <div class="page-header">
        <h1 class="page-title">Restaurant Management</h1>
    
    </div>

    <!-- Main Card -->
    <div class="main-card">
        <!-- Enhanced Card Header -->
        <div class="card-header-modern">
            <div class="stats-row">
                <div>
                    <h2 class="card-title-modern">All Restaurants</h2>
                    <p class="card-subtitle-modern">View detailed information about each restaurant and their performance</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="restaurant-count-badge" id="restaurantCountBadge">
                        <i class="fas fa-utensils" style="margin-right: 0.5rem;"></i>
                        <span id="totalRestaurantsCount">0</span> Restaurants
                    </div>
                    <button class="refresh-btn" onclick="refreshRestaurants()">
                        <i class="fas fa-sync-alt" style="margin-right: 0.5rem;"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <input type="text" class="search-input" id="searchInput" placeholder="Search restaurants by name...">
            <select class="filter-select" id="sortSelect">
                <option value="name">Sort by Name</option>
                <option value="branches">Sort by Branches</option>
                <option value="rating">Sort by Rating</option>
            </select>
        </div>

        <!-- Loading State -->
        <div id="loadingSpinner" class="loading-container">
            <div class="modern-spinner"></div>
            <p class="loading-text">Loading restaurants...</p>
            <p class="loading-subtext">Please wait while we fetch the latest data</p>
        </div>

        <!-- Restaurants Grid -->
        <div class="restaurants-grid" id="restaurantsContainer" style="display: none;">
            <!-- Dynamic restaurant cards will be inserted here -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-utensils" style="color: #94a3b8; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">No Restaurants Found</h3>
            <p class="empty-state-text">
                There are no restaurants matching your current search criteria. 
                Try adjusting your filters or add new restaurants to get started.
            </p>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import { getFirestore, collection, getDocs } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyDyE6sKNwaBfcd9IstXgpoODv5hZIxFh0o",
        authDomain: "tasteclip-21160.firebaseapp.com",
        projectId: "tasteclip-21160",
        storageBucket: "tasteclip-21160.appspot.com",
        messagingSenderId: "966465668140",
        appId: "1:966465668140:web:d84b37c00f70cdd5adbd89",
        measurementId: "G-BTDGJSD9VL"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    // DOM Elements
    const loadingSpinner = document.getElementById('loadingSpinner');
    const restaurantsContainer = document.getElementById('restaurantsContainer');
    const emptyState = document.getElementById('emptyState');
    const totalRestaurantsCount = document.getElementById('totalRestaurantsCount');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');

    let allRestaurants = [];
    let filteredRestaurants = [];

    function generateStarRating(rating) {
        const numRating = parseFloat(rating);
        if (isNaN(numRating)) return '<span class="rating-value">No Rating</span>';
        
        const fullStars = Math.floor(numRating);
        const hasHalfStar = numRating % 1 >= 0.5;
        let stars = '';
        
        for (let i = 0; i < fullStars; i++) stars += '<i class="fas fa-star"></i>';
        if (hasHalfStar) stars += '<i class="fas fa-star-half-alt"></i>';
        const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
        for (let i = 0; i < emptyStars; i++) stars += '<i class="far fa-star"></i>';

        return `<span class="rating-stars">${stars}</span><span class="rating-value">${numRating.toFixed(1)}</span>`;
    }

    function createRestaurantCard(restaurantData, index) {
        const restaurantName = restaurantData.restaurantName || "Unknown Restaurant";
        const branches = restaurantData.branches || [];
        const branchCount = branches.length;

        let totalRatings = 0;
        let totalReviews = 0;
        let ratingCount = 0;

        branches.forEach(branch => {
            totalReviews += branch.feedbackCount || 0;
            if (branch.avgRating !== "N/A") {
                totalRatings += parseFloat(branch.avgRating) * branch.feedbackCount;
                ratingCount += branch.feedbackCount;
            }
        });

        const avgRating = ratingCount > 0 ? (totalRatings / ratingCount).toFixed(1) : "N/A";
        const hasActiveStatus = branchCount > 0;

        return `
            <div class="restaurant-card">
                <div class="status-indicator ${hasActiveStatus ? '' : 'inactive'}"></div>
                <div class="restaurant-card-content">
                    <div class="restaurant-icon">
                        <i class="fas fa-utensils"></i>
                    </div>

                    <h3 class="restaurant-name">${restaurantName}</h3>

                    <div class="restaurant-stats">
                        <div class="stat-item">
                            <p class="stat-value">${branchCount}</p>
                            <p class="stat-label">Branches</p>
                        </div>
                        <div class="stat-item">
                            <p class="stat-value">${totalReviews}</p>
                            <p class="stat-label">Reviews</p>
                        </div>
                    </div>

                    <div class="rating-display">
                        ${generateStarRating(avgRating)}
                    </div>

                    <a href="/branch/list?restaurant=${encodeURIComponent(restaurantName)}" 
                       class="view-branches-btn">
                        <i class="fas fa-eye"></i>
                        View Branches
                    </a>
                </div>
            </div>
        `;
    }

    function showLoading() {
        loadingSpinner.style.display = 'flex';
        restaurantsContainer.style.display = 'none';
        emptyState.style.display = 'none';
    }

    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }

    function displayRestaurants(restaurants) {
        if (restaurants.length === 0) {
            restaurantsContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        restaurantsContainer.innerHTML = '';
        restaurants.forEach((restaurant, index) => {
            restaurantsContainer.innerHTML += createRestaurantCard(restaurant, index);
        });

        restaurantsContainer.style.display = 'grid';
        emptyState.style.display = 'none';
    }

    async function fetchRestaurants() {
        try {
            showLoading();

            const restaurantsRef = collection(db, "restaurants");
            const feedbackRef = collection(db, "feedback");

            const [restaurantsSnapshot, feedbackSnapshot] = await Promise.all([
                getDocs(restaurantsRef),
                getDocs(feedbackRef)
            ]);

            const feedbackMap = new Map(); // Key = `${restaurantName}_${branchId}`

            feedbackSnapshot.forEach((doc) => {
                const data = doc.data();
                const key = `${data.restaurantName}_${data.branchId}`;
                if (!feedbackMap.has(key)) {
                    feedbackMap.set(key, []);
                }
                feedbackMap.get(key).push(data);
            });

            allRestaurants = [];

            restaurantsSnapshot.forEach((doc) => {
                const data = doc.data();
                const restaurantName = data.restaurantName || doc.id;
                const branches = (data.branches || []).map(branch => {
                    const key = `${restaurantName}_${branch.branchId}`;
                    const feedbacks = feedbackMap.get(key) || [];

                    let totalRating = 0;
                    feedbacks.forEach(fb => {
                        const rating = Number(fb.rating);
                        if (!isNaN(rating)) totalRating += rating;
                    });

                    return {
                        ...branch,
                        feedbacks,
                        feedbackCount: feedbacks.length,
                        avgRating: feedbacks.length > 0 ? (totalRating / feedbacks.length).toFixed(1) : "N/A"
                    };
                });

                allRestaurants.push({
                    id: doc.id,
                    restaurantName,
                    branches
                });
            });

            filteredRestaurants = [...allRestaurants];
            totalRestaurantsCount.textContent = allRestaurants.length;

            hideLoading();
            displayRestaurants(filteredRestaurants);

        } catch (error) {
            console.error("Error fetching restaurants or feedback: ", error);
            hideLoading();
            emptyState.style.display = 'block';
        }
    }

    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        filteredRestaurants = searchTerm === '' 
            ? [...allRestaurants] 
            : allRestaurants.filter(restaurant => 
                (restaurant.restaurantName && restaurant.restaurantName.toLowerCase().includes(searchTerm))
              );
        displayRestaurants(filteredRestaurants);
    }

    function performSort() {
        const sortField = sortSelect.value;

        filteredRestaurants.sort((a, b) => {
            switch (sortField) {
                case 'name':
                    return (a.restaurantName || '').localeCompare(b.restaurantName || '');
                case 'branches':
                    return (b.branches?.length || 0) - (a.branches?.length || 0);
                case 'rating':
                    const getRating = (restaurant) => {
                        let total = 0, count = 0;
                        (restaurant.branches || []).forEach(branch => {
                            const avg = parseFloat(branch.avgRating);
                            const numReviews = branch.feedbackCount || 0;
                            if (!isNaN(avg)) {
                                total += avg * numReviews;
                                count += numReviews;
                            }
                        });
                        return count > 0 ? total / count : 0;
                    };
                    return getRating(b) - getRating(a);
                default:
                    return 0;
            }
        });

        displayRestaurants(filteredRestaurants);
    }

    window.refreshRestaurants = function () {
        fetchRestaurants();
    };

    searchInput.addEventListener('input', performSearch);
    sortSelect.addEventListener('change', performSort);
    document.addEventListener("DOMContentLoaded", fetchRestaurants);
</script>

@endsection

@section('script')
@endsection
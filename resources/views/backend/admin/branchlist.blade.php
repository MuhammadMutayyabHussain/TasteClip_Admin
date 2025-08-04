@extends('backend.layout')

@section('content')
<style>
    /* Modern Branch List Styles */
    .branch-management-container {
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

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1rem;
        color: #64748b;
        font-size: 0.9rem;
    }

    .breadcrumb-nav a {
        color: #135D66;
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-nav a:hover {
        text-decoration: underline;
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

    .branch-count-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    .back-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.75rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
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

    /* Modern Branch Cards Grid */
    .branches-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 2rem;
        padding: 2rem;
    }

    .branch-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }

    .branch-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .branch-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(135deg, #135D66, #77B0AA);
    }

    .branch-image-container {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    }

    .branch-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .branch-card:hover .branch-image {
        transform: scale(1.05);
    }

    .branch-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
    }

    .branch-status-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #10b981;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    .branch-status-badge.inactive {
        background: #ef4444;
    }

    .branch-card-content {
        padding: 1.5rem;
    }

    .branch-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
        line-height: 1.3;
    }

    .branch-info {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .branch-info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #64748b;
        font-size: 0.9rem;
    }

    .branch-info-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        border-radius: 50%;
        color: #135D66;
        font-size: 0.75rem;
    }

    .branch-stats {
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
        font-size: 1.25rem;
        font-weight: 700;
        color: #135D66;
        margin: 0;
    }

    .stat-label {
        font-size: 0.75rem;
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
        font-size: 1rem;
    }

    .rating-value {
        font-weight: 700;
        color: #92400e;
        font-size: 1rem;
    }

    .view-feedback-btn {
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

    .view-feedback-btn:hover {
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
        .branch-management-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .branches-grid {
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

        .branch-stats {
            grid-template-columns: 1fr;
        }
    }

    /* Animation for cards appearing */
    .branch-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .branch-card:nth-child(1) { animation-delay: 0.1s; }
    .branch-card:nth-child(2) { animation-delay: 0.2s; }
    .branch-card:nth-child(3) { animation-delay: 0.3s; }
    .branch-card:nth-child(4) { animation-delay: 0.4s; }
    .branch-card:nth-child(5) { animation-delay: 0.5s; }
    .branch-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* No image placeholder */
    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        color: white;
        font-size: 3rem;
    }
</style>

<div class="branch-management-container">
    <!-- Enhanced Page Header -->
    <div class="page-header">
        <h1 class="page-title" id="pageTitle">Restaurant Branches</h1>
      
        <div class="breadcrumb-nav">
            <a href="/restaurant/list">Restaurants</a>
            <i class="fas fa-chevron-right"></i>
            <span id="currentRestaurant">Branches</span>
        </div>
    </div>

    <!-- Main Card -->
    <div class="main-card">
        <!-- Enhanced Card Header -->
        <div class="card-header-modern">
            <div class="stats-row">
                <div>
                    <h2 class="card-title-modern" id="restaurantTitle">All Branches</h2>
                    <p class="card-subtitle-modern">View detailed information about each branch and their performance</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="branch-count-badge" id="branchCountBadge">
                        <i class="fas fa-map-marker-alt" style="margin-right: 0.5rem;"></i>
                        <span id="totalBranchesCount">0</span> Branches
                    </div>
                    <a href="/restaurant/list" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to Restaurants
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <input type="text" class="search-input" id="searchInput" placeholder="Search branches by name, email, or address...">
            <select class="filter-select" id="sortSelect">
                <option value="name">Sort by Name</option>
                <option value="rating">Sort by Rating</option>
                <option value="reviews">Sort by Reviews</option>
            </select>
        </div>

        <!-- Loading State -->
        <div id="loadingSpinner" class="loading-container">
            <div class="modern-spinner"></div>
            <p class="loading-text">Loading branches...</p>
            <p class="loading-subtext">Please wait while we fetch the latest data</p>
        </div>

        <!-- Branches Grid -->
        <div class="branches-grid" id="branchesContainer" style="display: none;">
            <!-- Dynamic branch cards will be inserted here -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-map-marker-alt" style="color: #94a3b8; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">No Branches Found</h3>
            <p class="empty-state-text">
                There are no branches for this restaurant or no branches match your current search criteria. 
                Try adjusting your filters or check back later.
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

    const loadingSpinner = document.getElementById('loadingSpinner');
    const branchesContainer = document.getElementById('branchesContainer');
    const emptyState = document.getElementById('emptyState');
    const totalBranchesCount = document.getElementById('totalBranchesCount');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');
    const pageTitle = document.getElementById('pageTitle');
    const restaurantTitle = document.getElementById('restaurantTitle');
    const currentRestaurant = document.getElementById('currentRestaurant');

    let allBranches = [];
    let filteredBranches = [];
    let currentRestaurantName = '';
    let allFeedbacks = [];

    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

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

    function createBranchCard(branch, restaurantName) {
        const reviewCount = branch.reviewCount || 0;
        const avgRating = branch.avgRating || 0;

        const hasImage = branch.branchThumbnail && branch.branchThumbnail.trim() !== '';
        const isActive = branch.status === 1;

        return `
            <div class="branch-card">
                <div class="branch-image-container">
                    ${hasImage ? `<img src="${branch.branchThumbnail}" alt="${branch.channelName}" class="branch-image">`
                    : `<div class="no-image-placeholder"><i class="fas fa-utensils"></i></div>`}
                    <div class="branch-image-overlay"></div>
                    <div class="branch-status-badge ${isActive ? '' : 'inactive'}">
                        ${isActive ? 'Active' : 'Inactive'}
                    </div>
                </div>
                <div class="branch-card-content">
                    <h3 class="branch-name">${branch.channelName || 'Unknown Branch'}</h3>
                    <div class="branch-info">
                        <div class="branch-info-item">
                            <div class="branch-info-icon"><i class="fas fa-envelope"></i></div>
                            <span>${branch.branchEmail || 'No email provided'}</span>
                        </div>
                        <div class="branch-info-item">
                            <div class="branch-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <span>${branch.branchAddress || 'No address provided'}</span>
                        </div>
                    </div>
                   
                    <a href="/branch/feedback?restaurant=${encodeURIComponent(restaurantName)}&branch=${encodeURIComponent(branch.branchAddress)}" class="view-feedback-btn">
                        <i class="fas fa-comments"></i> View Feedback
                    </a>
                </div>
            </div>
        `;
    }

    function showLoading() {
        loadingSpinner.style.display = 'flex';
        branchesContainer.style.display = 'none';
        emptyState.style.display = 'none';
    }

    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }

    function displayBranches(branches) {
        if (branches.length === 0) {
            branchesContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        branchesContainer.innerHTML = '';
        branches.forEach(branch => {
            branchesContainer.innerHTML += createBranchCard(branch, currentRestaurantName);
        });

        branchesContainer.style.display = 'grid';
        emptyState.style.display = 'none';
    }

    async function fetchBranches() {
        const restaurantName = getQueryParam('restaurant');
        currentRestaurantName = restaurantName;

        if (!restaurantName) {
            pageTitle.textContent = "Restaurant Branches";
            restaurantTitle.textContent = "All Branches";
            currentRestaurant.textContent = "Branches";
            hideLoading();
            emptyState.style.display = 'block';
            return;
        }

        pageTitle.textContent = `${restaurantName} - Branches`;
        restaurantTitle.textContent = `Branches of ${restaurantName}`;
        currentRestaurant.textContent = restaurantName;

        try {
            showLoading();

            const restSnap = await getDocs(collection(db, "restaurants"));
            const feedbackSnap = await getDocs(collection(db, "feedback"));

            allBranches = [];
            allFeedbacks = [];

            feedbackSnap.forEach(doc => {
                const data = doc.data();
                if (data.restaurantName === restaurantName) {
                    allFeedbacks.push(data);
                }
            });

            restSnap.forEach(doc => {
                const data = doc.data();
                if (data.restaurantName === restaurantName) {
                    allBranches = data.branches || [];
                }
            });

            // Attach feedback and rating
            allBranches = allBranches.map(branch => {
                const relatedFeedbacks = allFeedbacks.filter(fb =>
                    fb.branchName === branch.channelName || fb.branchId === branch.branchAddress
                );

                const reviewCount = relatedFeedbacks.length;
                const totalRating = relatedFeedbacks.reduce((sum, fb) => sum + (fb.rating || 0), 0);
                const avgRating = reviewCount > 0 ? (totalRating / reviewCount) : 0;

                return {
                    ...branch,
                    reviewCount,
                    feedbackCount: reviewCount,
                    avgRating
                };
            });

            filteredBranches = [...allBranches];
            totalBranchesCount.textContent = allBranches.length;
            hideLoading();
            displayBranches(filteredBranches);

        } catch (error) {
            console.error("Error fetching data:", error);
            hideLoading();
            emptyState.style.display = 'block';
        }
    }

    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        filteredBranches = searchTerm === ''
            ? [...allBranches]
            : allBranches.filter(branch =>
                (branch.channelName || '').toLowerCase().includes(searchTerm) ||
                (branch.branchEmail || '').toLowerCase().includes(searchTerm) ||
                (branch.branchAddress || '').toLowerCase().includes(searchTerm)
            );
        displayBranches(filteredBranches);
    }

    function performSort() {
        const sortField = sortSelect.value;
        filteredBranches.sort((a, b) => {
            switch (sortField) {
                case 'name':
                    return (a.channelName || '').localeCompare(b.channelName || '');
                case 'rating':
                    return (b.avgRating || 0) - (a.avgRating || 0);
                case 'reviews':
                    return (b.feedbackCount || 0) - (a.feedbackCount || 0);
                default:
                    return 0;
            }
        });
        displayBranches(filteredBranches);
    }

    searchInput.addEventListener('input', performSearch);
    sortSelect.addEventListener('change', performSort);

    fetchBranches();
</script>

@endsection

@section('script')
@endsection
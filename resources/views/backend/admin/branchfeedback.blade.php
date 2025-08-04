@extends('backend.layout')

@section('content')
<style>
    /* Modern Branch Feedback Styles */
    .feedback-management-container {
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

    .feedback-count-badge {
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

    /* Enhanced Filter Bar */
    .filter-bar {
        padding: 2rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-select {
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.75rem;
        font-size: 0.9rem;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .filter-select:focus {
        outline: none;
        border-color: #135D66;
        box-shadow: 0 0 0 3px rgba(19, 93, 102, 0.1);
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

    /* Modern Feedback Cards Grid */
    .feedback-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 2rem;
        padding: 2rem;
    }

    .feedback-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
    }

    .feedback-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .feedback-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #135D66, #77B0AA);
    }

    .feedback-header {
        padding: 1.5rem 1.5rem 1rem;
        display: flex;
        align-items: center;
        justify-content: between;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        margin-right: 1rem;
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        font-size: 1.1rem;
    }

    .feedback-category {
        color: #64748b;
        font-size: 0.85rem;
        margin: 0.25rem 0 0 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .category-badge {
        background: #f1f5f9;
        color: #135D66;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .feedback-media-container {
        position: relative;
        margin: 0 1.5rem;
        border-radius: 1rem;
        overflow: hidden;
        background: #f8fafc;
    }

    .feedback-image, .feedback-video {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
    }

    .feedback-video {
        background-color: #000;
    }

    .no-media-placeholder {
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        color: #64748b;
        font-size: 3rem;
    }

    .feedback-content {
        padding: 1.5rem;
    }

    .feedback-text {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 0.75rem;
        border-left: 4px solid #135D66;
        margin-bottom: 1rem;
        font-style: italic;
        color: #374151;
        line-height: 1.6;
    }

    .feedback-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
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
        gap: 0.25rem;
        margin-bottom: 1rem;
    }

    .rating-stars {
        color: #f59e0b;
        font-size: 1.1rem;
    }

    .rating-value {
        font-weight: 700;
        color: #92400e;
        font-size: 1.1rem;
        margin-left: 0.5rem;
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

    /* Enhanced Shimmer Effect */
    .shimmer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 2rem;
        padding: 2rem;
    }

    .shimmer-card {
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        height: 500px;
    }

    .shimmer {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        height: 100%;
        width: 100%;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .feedback-management-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .feedback-grid, .shimmer-grid {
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

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .feedback-stats {
            grid-template-columns: 1fr;
        }
    }

    /* Animation for cards appearing */
    .feedback-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .feedback-card:nth-child(1) { animation-delay: 0.1s; }
    .feedback-card:nth-child(2) { animation-delay: 0.2s; }
    .feedback-card:nth-child(3) { animation-delay: 0.3s; }
    .feedback-card:nth-child(4) { animation-delay: 0.4s; }
    .feedback-card:nth-child(5) { animation-delay: 0.5s; }
    .feedback-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="feedback-management-container">
    <!-- Enhanced Page Header -->
    <div class="page-header">
        <h1 class="page-title">Branch Feedback</h1>
        
        <div class="breadcrumb-nav">
            <a href="/restaurant/list">Restaurants</a>
            <i class="fas fa-chevron-right"></i>
            <a href="#" id="restaurantLink">Restaurant</a>
            <i class="fas fa-chevron-right"></i>
            <span id="currentBranch">Branch Feedback</span>
        </div>
    </div>

    <!-- Main Card -->
    <div class="main-card">
        <!-- Enhanced Card Header -->
        <div class="card-header-modern">
            <div class="stats-row">
                <div>
                    <h2 class="card-title-modern" id="branchTitle">Branch Feedback</h2>
                    <p class="card-subtitle-modern">View and analyze customer feedback and ratings</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="feedback-count-badge" id="feedbackCountBadge">
                        <i class="fas fa-comments" style="margin-right: 0.5rem;"></i>
                        <span id="totalFeedbackCount">0</span> Reviews
                    </div>
                    <a href="#" id="backToBranches" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to Branches
                    </a>
                </div>
            </div>
        </div>

        <!-- Enhanced Filter Bar -->
        <div class="filter-bar">
            <div class="filter-grid">
                <div class="filter-group">
                    <label class="filter-label" for="rating">
                        <i class="fas fa-star" style="color: #f59e0b;"></i>
                        Rating Filter
                    </label>
                    <select id="rating" class="filter-select">
                        <option value="all">All Ratings</option>
                        <option value="5">5 Stars Only ⭐⭐⭐⭐⭐</option>
                        <option value="4">4 Stars & Above ⭐⭐⭐⭐</option>
                        <option value="3">3 Stars & Above ⭐⭐⭐</option>
                        <option value="2">2 Stars & Above ⭐⭐</option>
                        <option value="1">1 Star & Above ⭐</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="feedbackType">
                        <i class="fas fa-filter" style="color: #135D66;"></i>
                        Content Type
                    </label>
                    <select id="feedbackType" class="filter-select">
                        <option value="all">All Types</option>
                        <option value="text">Text Reviews 📝</option>
                        <option value="image">Image Reviews 🖼️</option>
                        <option value="video">Video Reviews 🎥</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loadingSpinner" class="loading-container" style="display: none;">
            <div class="modern-spinner"></div>
            <p class="loading-text">Loading feedback...</p>
            <p class="loading-subtext">Please wait while we fetch customer reviews</p>
        </div>

        <!-- Shimmer Loading -->
        <div id="shimmerContainer" class="shimmer-grid">
            <div class="shimmer-card"><div class="shimmer"></div></div>
            <div class="shimmer-card"><div class="shimmer"></div></div>
            <div class="shimmer-card"><div class="shimmer"></div></div>
        </div>

        <!-- Feedback Grid -->
        <div class="feedback-grid" id="feedbackContainer" style="display: none;">
            <!-- Dynamic feedback cards will be inserted here -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-comments" style="color: #94a3b8; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">No Feedback Found</h3>
            <p class="empty-state-text">
                There are no customer reviews matching your current filters. 
                Try adjusting your filter criteria or check back later for new feedback.
            </p>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import { getFirestore, collection, query, where, getDocs, doc, getDoc } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-firestore.js";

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

    // Get URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const restaurantName = urlParams.get('restaurant');
    const branchName = urlParams.get('branch');

    // DOM Elements
    const branchTitle = document.getElementById('branchTitle');
    const currentBranch = document.getElementById('currentBranch');
    const restaurantLink = document.getElementById('restaurantLink');
    const backToBranches = document.getElementById('backToBranches');
    const feedbackContainer = document.getElementById('feedbackContainer');
    const shimmerContainer = document.getElementById('shimmerContainer');
    const emptyState = document.getElementById('emptyState');
    const totalFeedbackCount = document.getElementById('totalFeedbackCount');
    const ratingFilter = document.getElementById('rating');
    const feedbackTypeFilter = document.getElementById('feedbackType');

    let allFeedback = [];
    let filteredFeedback = [];

    // Set up page navigation
    if (restaurantName && branchName) {
        branchTitle.textContent = `${branchName} - Customer Feedback`;
        currentBranch.textContent = branchName;
        restaurantLink.textContent = restaurantName;
        restaurantLink.href = `/branch/list?restaurant=${encodeURIComponent(restaurantName)}`;
        backToBranches.href = `/branch/list?restaurant=${encodeURIComponent(restaurantName)}`;
    }

    // Get user initials for avatar
    function getUserInitials(userName) {
        if (!userName || userName === 'Anonymous') return 'A';
        const names = userName.split(' ');
        if (names.length >= 2) {
            return (names[0].charAt(0) + names[1].charAt(0)).toUpperCase();
        }
        return names[0].charAt(0).toUpperCase();
    }

    // Generate star rating display
    function generateStarRating(rating) {
        const numRating = parseInt(rating);
        let stars = '';
        
        for (let i = 1; i <= 5; i++) {
            if (i <= numRating) {
                stars += '<i class="fas fa-star"></i>';
            } else {
                stars += '<i class="far fa-star"></i>';
            }
        }
        
        return stars;
    }

    // Get category icon
    function getCategoryIcon(category) {
        switch (category) {
            case 'image_feedback': return '🖼️';
            case 'video_feedback': return '🎥';
            case 'text_feedback': return '📝';
            default: return '💬';
        }
    }

    // Fetch user name
    async function fetchUserName(userId) {
        try {
            if (!userId) return 'Anonymous';
            const userDocRef = doc(db, 'email_user', userId);
            const userDoc = await getDoc(userDocRef);
            if (userDoc.exists()) {
                const userData = userDoc.data();
                return userData.userName || 'Anonymous';
            } else {
                return 'Anonymous';
            }
        } catch (error) {
            console.error("Error fetching username:", error);
            return 'Anonymous';
        }
    }

    // Create feedback card HTML
    function createFeedbackCard(feedbackData) {
        const userName = feedbackData.userName || 'Anonymous';
        const likesCount = feedbackData.likes ? feedbackData.likes.length : 0;
        const categoryIcon = getCategoryIcon(feedbackData.category);
        const userInitials = getUserInitials(userName);

        let mediaContent = '';
        if (feedbackData.mediaUrl) {
            if (feedbackData.category === 'video_feedback') {
                mediaContent = `
                    <div class="feedback-media-container">
                        <video controls class="feedback-video">
                            <source src="${feedbackData.mediaUrl}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                `;
            } else if (feedbackData.category === 'image_feedback') {
                mediaContent = `
                    <div class="feedback-media-container">
                        <img src="${feedbackData.mediaUrl}" alt="Feedback Image" class="feedback-image">
                    </div>
                `;
            }
        } else if (feedbackData.description) {
            // Text feedback gets a placeholder
            mediaContent = `
                <div class="feedback-media-container">
                    <div class="no-media-placeholder">
                        <i class="fas fa-quote-left"></i>
                    </div>
                </div>
            `;
        }

        return `
            <div class="feedback-card">
                <div class="feedback-header">
                    <div class="user-avatar">
                        ${userInitials}
                    </div>
                    <div class="user-info">
                        <h4 class="user-name">${userName}</h4>
                        <div class="feedback-category">
                            <span class="category-badge">${categoryIcon} ${feedbackData.category?.replace('_', ' ') || 'feedback'}</span>
                        </div>
                    </div>
                </div>

                ${mediaContent}

                <div class="feedback-content">
                    ${feedbackData.description ? `
                        <div class="feedback-text">
                            "${feedbackData.description}"
                        </div>
                    ` : ''}

                    <div class="rating-display">
                        <span class="rating-stars">${generateStarRating(feedbackData.rating)}</span>
                        <span class="rating-value">${feedbackData.rating}/5</span>
                    </div>

                    <div class="feedback-stats">
                        <div class="stat-item">
                            <p class="stat-value">
                                <i class="fas fa-heart" style="color: #ef4444;"></i>
                                ${likesCount}
                            </p>
                            <p class="stat-label">Likes</p>
                        </div>
                        <div class="stat-item">
                            <p class="stat-value">
                                <i class="fas fa-star" style="color: #f59e0b;"></i>
                                ${feedbackData.rating}
                            </p>
                            <p class="stat-label">Rating</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Show loading state
    function showLoading() {
        shimmerContainer.style.display = 'grid';
        feedbackContainer.style.display = 'none';
        emptyState.style.display = 'none';
    }

    // Hide loading state
    function hideLoading() {
        shimmerContainer.style.display = 'none';
    }

    // Display feedback
    function displayFeedback(feedback) {
        hideLoading();
        
        if (feedback.length === 0) {
            feedbackContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        feedbackContainer.innerHTML = '';
        feedback.forEach((item) => {
            feedbackContainer.innerHTML += createFeedbackCard(item);
        });

        feedbackContainer.style.display = 'grid';
        emptyState.style.display = 'none';
    }

    // Filter feedback
    function filterFeedback() {
        const selectedRating = ratingFilter.value;
        const selectedType = feedbackTypeFilter.value;

        filteredFeedback = allFeedback.filter(item => {
            // Filter by rating
            if (selectedRating !== 'all' && item.rating < parseInt(selectedRating)) {
                return false;
            }

            // Filter by type
            if (selectedType === 'text' && (item.mediaUrl)) {
                return false;
            }
            if (selectedType === 'image' && (!item.mediaUrl || item.category !== 'image_feedback')) {
                return false;
            }
            if (selectedType === 'video' && (!item.mediaUrl || item.category !== 'video_feedback')) {
                return false;
            }

            return true;
        });

        displayFeedback(filteredFeedback);
    }

    // Fetch feedback from Firebase
    async function fetchFeedback() {
        try {
            showLoading();
            
            const feedbackRef = collection(db, 'feedback');
            const q = query(
                feedbackRef,
                where('restaurantName', '==', restaurantName),
                where('branchName', '==', branchName)
            );
            
            const querySnapshot = await getDocs(q);
            allFeedback = [];

            for (const docSnap of querySnapshot.docs) {
                const data = docSnap.data();
                const userName = await fetchUserName(data.userId);
                allFeedback.push({
                    ...data,
                    userName: userName
                });
            }

            filteredFeedback = [...allFeedback];
            totalFeedbackCount.textContent = allFeedback.length;

            displayFeedback(filteredFeedback);

        } catch (error) {
            console.error("Error fetching feedback:", error);
            hideLoading();
            emptyState.style.display = 'block';
        }
    }

    // Event listeners
    ratingFilter.addEventListener('change', filterFeedback);
    feedbackTypeFilter.addEventListener('change', filterFeedback);

    // Initialize
    fetchFeedback();
</script>
@endsection

@section('script')
@endsection
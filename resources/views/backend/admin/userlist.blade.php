@extends('backend.layout')

@section('content')
<style>
    /* Modern User Management Styles */
    .user-management-container {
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

    .user-count-badge {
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

    /* Modern User Cards Grid */
    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        padding: 2rem;
    }

    .user-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
    }

    .user-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #135D66, #77B0AA);
    }

    .user-card-content {
        padding: 1.5rem;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        box-shadow: 0 4px 15px rgba(19, 93, 102, 0.3);
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
    }

    .user-username {
        color: #135D66;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .user-email {
        color: #64748b;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .user-id-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #f1f5f9;
        color: #64748b;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Enhanced Pagination */
    .pagination-container {
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .pagination-info {
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .pagination-btn {
        background: white;
        border: 1px solid #d1d5db;
        color: #374151;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 120px;
        justify-content: center;
    }

    .pagination-btn:hover:not(:disabled) {
        background: #135D66;
        color: white;
        border-color: #135D66;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(19, 93, 102, 0.3);
    }

    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, #135D66, #77B0AA);
        color: white;
        border-color: transparent;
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .user-management-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .users-grid {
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

        .pagination-container {
            flex-direction: column;
            gap: 1rem;
        }
    }

    /* Animation for cards appearing */
    .user-card {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    .user-card:nth-child(1) { animation-delay: 0.1s; }
    .user-card:nth-child(2) { animation-delay: 0.2s; }
    .user-card:nth-child(3) { animation-delay: 0.3s; }
    .user-card:nth-child(4) { animation-delay: 0.4s; }
    .user-card:nth-child(5) { animation-delay: 0.5s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="user-management-container">
    <!-- Enhanced Page Header -->
    <div class="page-header">
        <h1 class="page-title">User Management</h1>
       
    </div>

    <!-- Main Card -->
    <div class="main-card">
        <!-- Enhanced Card Header -->
        <div class="card-header-modern">
            <div class="stats-row">
                <div>
                    <h2 class="card-title-modern">All Users</h2>
                    <p class="card-subtitle-modern">View and manage user accounts with advanced filtering</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="user-count-badge" id="userCountBadge">
                        <i class="fas fa-users" style="margin-right: 0.5rem;"></i>
                        <span id="totalUsersCount">0</span> Users
                    </div>
                    <button class="refresh-btn" onclick="refreshUsers()">
                        <i class="fas fa-sync-alt" style="margin-right: 0.5rem;"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <input type="text" class="search-input" id="searchInput" placeholder="Search users by name, username, or email...">
            <select class="filter-select" id="sortSelect">
                <option value="email">Sort by Email</option>
                <option value="fullName">Sort by Name</option>
                <option value="userName">Sort by Username</option>
            </select>
        </div>

        <!-- Loading State -->
        <div id="loadingSpinner" class="loading-container">
            <div class="modern-spinner"></div>
            <p class="loading-text">Loading users...</p>
            <p class="loading-subtext">Please wait while we fetch the latest data</p>
        </div>

        <!-- Users Grid -->
        <div class="users-grid" id="usersContainer" style="display: none;">
            <!-- Dynamic user cards will be inserted here -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-users" style="color: #94a3b8; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">No Users Found</h3>
            <p class="empty-state-text">
                There are no users matching your current search criteria. 
                Try adjusting your filters or check back later.
            </p>
        </div>

        <!-- Enhanced Pagination -->
        <div class="pagination-container" id="paginationContainer" style="display: none;">
            <button class="pagination-btn" id="prevPageBtn" disabled>
                <i class="fas fa-chevron-left"></i>
                Previous
            </button>
            <div class="pagination-info" id="paginationInfo">
                Page 1 of 1
            </div>
            <button class="pagination-btn" id="nextPageBtn">
                Next
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import { 
        getFirestore, 
        collection, 
        query, 
        orderBy, 
        limit, 
        startAfter, 
        endBefore, 
        getDocs,
        getCountFromServer
    } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-firestore.js";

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
    const usersContainer = document.getElementById('usersContainer');
    const emptyState = document.getElementById('emptyState');
    const paginationContainer = document.getElementById('paginationContainer');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const paginationInfo = document.getElementById('paginationInfo');
    const totalUsersCount = document.getElementById('totalUsersCount');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');

    // Pagination variables
    const pageSize = 6;
    let lastVisible = null;
    let firstVisible = null;
    let currentPage = 1;
    let totalUsers = 0;
    let allUsers = []; // Store all users for search functionality
    let filteredUsers = []; // Store filtered users
    let currentSortField = 'email';

    // Get user initials for avatar
    function getUserInitials(fullName) {
        if (!fullName) return 'U';
        const names = fullName.split(' ');
        if (names.length >= 2) {
            return (names[0].charAt(0) + names[1].charAt(0)).toUpperCase();
        }
        return names[0].charAt(0).toUpperCase();
    }

    // Create user card HTML
    function createUserCard(userData, index) {
        const globalIndex = (currentPage - 1) * pageSize + index + 1;
        return `
            <div class="user-card">
                <div class="user-id-badge">#${globalIndex}</div>
                <div class="user-card-content">
                    <div class="user-avatar">
                        ${getUserInitials(userData.fullName)}
                    </div>
                    <div class="user-info">
                        <h3 class="user-name">${userData.fullName || 'N/A'}</h3>
                        <div class="user-username">
                            <i class="fas fa-user" style="color: #135D66;"></i>
                            <span>@${userData.userName || 'N/A'}</span>
                        </div>
                        <div class="user-email">
                            <i class="fas fa-envelope" style="color: #64748b;"></i>
                            <span>${userData.email || 'N/A'}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Show loading state
    function showLoading() {
        loadingSpinner.style.display = 'flex';
        usersContainer.style.display = 'none';
        emptyState.style.display = 'none';
        paginationContainer.style.display = 'none';
    }

    // Hide loading state
    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }

    // Update pagination info
    function updatePaginationInfo() {
        const totalPages = Math.ceil(filteredUsers.length / pageSize);
        paginationInfo.textContent = `Page ${currentPage} of ${totalPages}`;
        
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage >= totalPages;
    }

    // Display users (for search/filter functionality)
    function displayUsers(users, page = 1) {
        currentPage = page;
        const startIndex = (page - 1) * pageSize;
        const endIndex = startIndex + pageSize;
        const pageUsers = users.slice(startIndex, endIndex);

        if (pageUsers.length === 0) {
            usersContainer.style.display = 'none';
            paginationContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        usersContainer.innerHTML = '';
        pageUsers.forEach((userData, index) => {
            usersContainer.innerHTML += createUserCard(userData, index);
        });

        usersContainer.style.display = 'grid';
        paginationContainer.style.display = 'flex';
        emptyState.style.display = 'none';
        
        updatePaginationInfo();
    }

    // Fetch all users initially
    async function fetchAllUsers() {
        try {
            showLoading();
            
            const queryRef = query(collection(db, 'email_user'), orderBy(currentSortField));
            const querySnapshot = await getDocs(queryRef);
            
            allUsers = [];
            querySnapshot.forEach((doc) => {
                allUsers.push(doc.data());
            });

            filteredUsers = [...allUsers];
            totalUsers = allUsers.length;
            totalUsersCount.textContent = totalUsers;

            hideLoading();
            displayUsers(filteredUsers, 1);

        } catch (error) {
            console.error("Error fetching users: ", error);
            hideLoading();
            emptyState.style.display = 'block';
        }
    }

    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            filteredUsers = [...allUsers];
        } else {
            filteredUsers = allUsers.filter(user => 
                (user.fullName && user.fullName.toLowerCase().includes(searchTerm)) ||
                (user.userName && user.userName.toLowerCase().includes(searchTerm)) ||
                (user.email && user.email.toLowerCase().includes(searchTerm))
            );
        }
        
        displayUsers(filteredUsers, 1);
    }

    // Sort functionality
    function performSort() {
        const sortField = sortSelect.value;
        currentSortField = sortField;
        
        filteredUsers.sort((a, b) => {
            const aValue = (a[sortField] || '').toLowerCase();
            const bValue = (b[sortField] || '').toLowerCase();
            return aValue.localeCompare(bValue);
        });
        
        displayUsers(filteredUsers, 1);
    }

    // Refresh users
    window.refreshUsers = function() {
        fetchAllUsers();
    };

    // Event listeners
    searchInput.addEventListener('input', performSearch);
    sortSelect.addEventListener('change', performSort);

    prevPageBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            displayUsers(filteredUsers, currentPage - 1);
        }
    });

    nextPageBtn.addEventListener('click', () => {
        const totalPages = Math.ceil(filteredUsers.length / pageSize);
        if (currentPage < totalPages) {
            displayUsers(filteredUsers, currentPage + 1);
        }
    });

    // Initialize
    fetchAllUsers();
</script>
@endsection

@section('script')
@endsection
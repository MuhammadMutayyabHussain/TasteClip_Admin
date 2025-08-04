@extends('backend.layout')

@section('content')
<style>
    /* Modern Dashboard Styles */
    .dashboard-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 1.5rem;
    }

    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
    }

    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .dashboard-subtitle {
        color: #64748b;
        margin-top: 0.25rem;
        font-size: 1rem;
    }

    .live-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .live-dot {
        width: 8px;
        height: 8px;
        background-color: #10b981;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    /* Enhanced Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .stat-card-gradient-teal {
        background: linear-gradient(135deg, #135D66 0%, #77B0AA 100%);
    }

    .stat-card-gradient-amber {
        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
    }

    .stat-card-gradient-emerald {
        background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
    }

    .stat-card-content {
        position: relative;
        padding: 1.5rem;
        color: white;
    }

    .stat-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-card-info h3 {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0 0 0.5rem 0;
    }

    .stat-card-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        color: white;
    }

    .stat-card-trend {
        display: flex;
        align-items: center;
        margin-top: 0.5rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.875rem;
    }

    .stat-card-icon {
        width: 3rem;
        height: 3rem;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Main Content Card */
    .main-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .main-card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: between;
    }

    .main-card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #343C6A;
        margin: 0;
    }

    .main-card-subtitle {
        color: #64748b;
        margin-top: 0.25rem;
        font-size: 0.875rem;
    }

    .pending-badge {
        background-color: rgba(19, 93, 102, 0.1);
        color: #135D66;
        border: 1px solid rgba(19, 93, 102, 0.2);
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    /* Request Cards Grid */
    .requests-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .request-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .request-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .request-card-content {
        padding: 1.5rem;
        text-align: center;
    }

    .request-avatar {
        width: 5rem;
        height: 5rem;
        border-radius: 50%;
        margin: 0 auto 1rem;
        border: 4px solid rgba(19, 93, 102, 0.1);
        object-fit: cover;
    }

    .request-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 1rem 0;
    }

    .request-info {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: #64748b;
        font-size: 0.875rem;
    }

    .request-info i {
        width: 1rem;
        height: 1rem;
    }

    .request-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1.5rem;
    }

    .btn-accept {
        flex: 1;
        background: #135D66;
        color: white;
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-accept:hover {
        background: rgba(19, 93, 102, 0.9);
        transform: translateY(-1px);
    }

    .btn-reject {
        flex: 1;
        background: #ef4444;
        color: white;
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-reject:hover {
        background: rgba(239, 68, 68, 0.9);
        transform: translateY(-1px);
    }

    /* Rejected Card Styles */
    .request-card-rejected {
        border-color: #fecaca;
        background: #fef2f2;
    }

    .request-card-rejected .request-avatar {
        border-color: #fecaca;
        opacity: 0.75;
    }

    .rejected-badge {
        position: absolute;
        top: -0.5rem;
        right: -0.5rem;
        background: #ef4444;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .rejection-reason {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 0.5rem;
        padding: 0.75rem;
        margin: 1rem 0;
    }

    .rejection-reason-title {
        font-weight: 600;
        color: #dc2626;
        font-size: 0.875rem;
        margin: 0 0 0.25rem 0;
    }

    .rejection-reason-text {
        color: #b91c1c;
        font-size: 0.875rem;
        margin: 0;
    }

    /* Loading Spinner */
    .loading-container {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem;
    }

    .loading-spinner {
        width: 3rem;
        height: 3rem;
        border: 3px solid #e2e8f0;
        border-top: 3px solid #135D66;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
    }

    .empty-state-icon {
        width: 6rem;
        height: 6rem;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .empty-state-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
    }

    .empty-state-text {
        color: #64748b;
        margin: 0;
    }

    /* Modal Styles */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: white;
        padding: 2rem;
        width: 90%;
        max-width: 500px;
        border-radius: 1rem;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #343C6A;
        margin: 0 0 0.5rem 0;
    }

    .modal-description {
        color: #64748b;
        margin: 0 0 1.5rem 0;
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .modal-textarea {
        width: 100%;
        min-height: 100px;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-family: inherit;
        font-size: 0.875rem;
        resize: vertical;
        margin-bottom: 1.5rem;
    }

    .modal-textarea:focus {
        outline: none;
        border-color: #135D66;
        box-shadow: 0 0 0 3px rgba(19, 93, 102, 0.1);
    }

    .modal-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
    }

    .btn-modal-cancel {
        padding: 0.75rem 1.5rem;
        border: 1px solid #d1d5db;
        background: white;
        color: #374151;
        border-radius: 0.5rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-modal-cancel:hover {
        background: #f9fafb;
    }

    .btn-modal-submit {
        padding: 0.75rem 1.5rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-modal-submit:hover {
        background: rgba(239, 68, 68, 0.9);
    }

    .btn-modal-submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .requests-grid {
            grid-template-columns: 1fr;
            padding: 1rem;
        }

        .modal-content {
            margin: 1rem;
            width: calc(100% - 2rem);
        }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Welcome back, {{ $authAdmin->first_name . ' ' . $authAdmin->last_name }}!</h1>
            <p class="dashboard-subtitle">Here's what's happening with your platform today.</p>
        </div>
        <div class="live-indicator">
            <div class="live-dot"></div>
            <span style="color: #64748b; font-size: 0.875rem;">Live</span>
        </div>
    </div>

    <!-- Enhanced Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card stat-card-gradient-teal">
            <div class="stat-card-content">
                <div class="stat-card-header">
                    <div class="stat-card-info">
                        <h3>Total Users</h3>
                        <p class="stat-card-value" id="totalUsers">0</p>
                        <div class="stat-card-trend">
                            <i class="fas fa-trending-up" style="margin-right: 0.25rem;"></i>
                            <span>+12% from last month</span>
                        </div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="stat-card stat-card-gradient-teal">
            <div class="stat-card-content">
                <div class="stat-card-header">
                    <div class="stat-card-info">
                        <h3>Total Restaurants</h3>
                        <p class="stat-card-value" id="totalRestaurants">0</p>
                        <div class="stat-card-trend">
                            <i class="fas fa-chart-line" style="margin-right: 0.25rem;"></i>
                            <span>+8% from last month</span>
                        </div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-utensils" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="stat-card stat-card-gradient-amber">
            <div class="stat-card-content">
                <div class="stat-card-header">
                    <div class="stat-card-info">
                        <h3>Pending Requests</h3>
                        <p class="stat-card-value" id="pendingCount">0</p>
                        <div class="stat-card-trend">
                            <i class="fas fa-clock" style="margin-right: 0.25rem;"></i>
                            <span>Awaiting review</span>
                        </div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-clock" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

       
    </div>

    <!-- Manager Account Requests -->
    <div class="main-card">
        <div class="main-card-header">
            <div style="flex: 1;">
                <h2 class="main-card-title">Manager Account Requests</h2>
                <p class="main-card-subtitle">Review and manage pending restaurant applications</p>
            </div>
            <div class="pending-badge" id="pendingBadge">0 Pending</div>
        </div>

        <div id="loader" class="loading-container" style="display: none;">
            <div class="loading-spinner"></div>
        </div>

        <div class="requests-grid" id="accountContainer">
            <!-- Dynamic content will be inserted here -->
        </div>

        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-check-circle" style="color: #94a3b8; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">All caught up!</h3>
            <p class="empty-state-text">No pending requests at the moment.</p>
        </div>
    </div>
</div>

<!-- Enhanced Rejection Modal -->
<div id="rejectionModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h4 class="modal-title">Reject Branch Application</h4>
        <p class="modal-description">
            Please provide a reason for rejecting this branch application. This will help the applicant understand what needs to be improved.
        </p>
        <textarea 
            id="rejectionReason" 
            class="modal-textarea" 
            placeholder="Enter rejection reason..."
        ></textarea>
        <div class="modal-actions">
            <button class="btn-modal-cancel" onclick="closeRejectionModal()">Cancel</button>
            <button class="btn-modal-submit" onclick="submitRejection()" id="submitBtn">Submit Rejection</button>
        </div>
    </div>
</div>

<script>
    let rejectionDocId = null;
    let rejectionBranchIndex = null;
    let pendingCount = 0;

    function updatePendingCount() {
        document.getElementById('pendingCount').textContent = pendingCount;
        document.getElementById('pendingBadge').textContent = `${pendingCount} Pending`;
    }

    function submitRejection() {
        const rejectionReason = document.getElementById('rejectionReason').value;
        if (!rejectionReason.trim()) {
            alert('Please enter a rejection reason.');
            return;
        }
        rejectBranch(rejectionDocId, rejectionBranchIndex, rejectionReason);
        closeRejectionModal();
    }

    function openRejectionModal(docId, branchIndex) {
        rejectionDocId = docId;
        rejectionBranchIndex = branchIndex;
        document.getElementById('rejectionModal').style.display = 'flex';
    }

    function closeRejectionModal() {
        document.getElementById('rejectionModal').style.display = 'none';
        document.getElementById('rejectionReason').value = '';
    }

    // Update submit button state based on textarea content
    document.getElementById('rejectionReason').addEventListener('input', function() {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = !this.value.trim();
    });
</script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import {
        getFirestore,
        collection,
        getDocs,
        doc,
        updateDoc,
        getDoc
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

    const accountContainer = document.getElementById('accountContainer');
    const loader = document.getElementById('loader');
    const emptyState = document.getElementById('emptyState');

    async function fetchAccounts() {
        try {
            loader.style.display = 'flex';
            emptyState.style.display = 'none';

            const collectionRef = collection(db, 'restaurants');
            const snapshot = await getDocs(collectionRef);

            loader.style.display = 'none';
            accountContainer.innerHTML = '';

            const now = new Date().getTime();
            let pendingCounter = 0;
            let hasAnyRequests = false;

            if (snapshot.empty) {
                emptyState.style.display = 'block';
                return;
            }

            snapshot.forEach((docSnap) => {
                const restaurantName = docSnap.id;
                const data = docSnap.data();
                const branches = data.branches || [];

                branches.forEach((branch, index) => {
                    const createdAt = branch.createdAt?.toDate?.() || new Date(branch.createdAt);

                    if (branch.status === 0) {
                        // Pending requests
                        hasAnyRequests = true;
                        pendingCounter++;
                        
                        const accountBox = document.createElement('div');
                        accountBox.classList.add('request-card');
                        accountBox.innerHTML = `
                            <div class="request-card-content">
                                <img src="${branch.branchThumbnail || '/placeholder.svg?height=80&width=80'}" 
                                     alt="Logo" class="request-avatar">
                                <h3 class="request-title">${branch.channelName}</h3>
                                
                                <div class="request-info">
                                    <i class="fas fa-envelope"></i>
                                    <span>${branch.branchEmail}</span>
                                </div>
                                
                                <div class="request-info">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${branch.branchAddress}</span>
                                </div>
                                
                                <div class="request-info">
                                    <i class="fas fa-calendar"></i>
                                    <span>${createdAt.toLocaleDateString()}</span>
                                </div>
                                
                                <div class="request-actions">
                                    <button class="btn-accept" onclick="approveBranch('${docSnap.id}', ${index})">
                                        <i class="fas fa-check"></i>
                                        Accept
                                    </button>
                                    <button class="btn-reject" onclick="openRejectionModal('${docSnap.id}', ${index})">
                                        <i class="fas fa-times"></i>
                                        Reject
                                    </button>
                                </div>
                            </div>
                        `;
                        accountContainer.appendChild(accountBox);
                        
                    } else if (branch.status === 2) {
                        // Rejected requests
                        hasAnyRequests = true;
                        
                        const accountBox = document.createElement('div');
                        accountBox.classList.add('request-card', 'request-card-rejected');
                        accountBox.innerHTML = `
                            <div class="request-card-content" style="position: relative;">
                                <div class="rejected-badge">Rejected</div>
                                <img src="${branch.branchThumbnail || '/placeholder.svg?height=80&width=80'}" 
                                     alt="Logo" class="request-avatar">
                                <h3 class="request-title">${branch.channelName}</h3>
                                
                                <div class="request-info">
                                    <i class="fas fa-envelope"></i>
                                    <span>${branch.branchEmail}</span>
                                </div>
                                
                                <div class="request-info">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${branch.branchAddress}</span>
                                </div>
                                
                                ${branch.rejectionMessage ? `
                                    <div class="rejection-reason">
                                        <p class="rejection-reason-title">Rejection Reason:</p>
                                        <p class="rejection-reason-text">${branch.rejectionMessage}</p>
                                    </div>
                                ` : ''}
                                
                                <div class="request-actions">
                                    <button class="btn-accept" onclick="approveBranch('${docSnap.id}', ${index})" style="width: 100%;">
                                        <i class="fas fa-check"></i>
                                        Accept Again
                                    </button>
                                </div>
                            </div>
                        `;
                        accountContainer.appendChild(accountBox);
                    }
                });
            });

            pendingCount = pendingCounter;
            updatePendingCount();

            if (!hasAnyRequests) {
                emptyState.style.display = 'block';
            }

        } catch (error) {
            console.error("Error fetching restaurant requests:", error);
            loader.style.display = 'none';
        }
    }

    // Approve branch function
    window.approveBranch = async function (docId, branchIndex) {
        try {
            const docRef = doc(db, 'restaurants', docId);
            const docSnap = await getDoc(docRef);

            if (!docSnap.exists()) return alert('Restaurant not found.');
            const data = docSnap.data();
            let branches = data.branches;

            branches[branchIndex].status = 1;

            if ('rejectionMessage' in branches[branchIndex]) {
                delete branches[branchIndex].rejectionMessage;
            }

            await updateDoc(docRef, { branches });
            alert('Branch approved successfully!');
            fetchAccounts();
        } catch (error) {
            console.error("Error approving branch:", error);
            alert('Error approving branch.');
        }
    };

    // Reject branch function
    window.rejectBranch = async function (docId, branchIndex, rejectionReason) {
        try {
            const docRef = doc(db, 'restaurants', docId);
            const docSnap = await getDoc(docRef);

            if (!docSnap.exists()) return alert('Restaurant not found.');
            const data = docSnap.data();
            let branches = data.branches;

            branches[branchIndex].status = 2;
            branches[branchIndex].rejectionMessage = rejectionReason;

            await updateDoc(docRef, { branches });
            alert('Branch rejected successfully!');
            fetchAccounts();
        } catch (error) {
            console.error("Error rejecting branch:", error);
            alert('Error rejecting branch.');
        }
    };

    // Count documents function
    async function countDocuments(collectionName, elementId) {
        try {
            const querySnapshot = await getDocs(collection(db, collectionName));
            document.getElementById(elementId).innerText = querySnapshot.size.toLocaleString();
        } catch (error) {
            console.error(`Error counting ${collectionName}:`, error);
        }
    }

    // Initialize dashboard
    document.addEventListener("DOMContentLoaded", function () {
        fetchAccounts();
        countDocuments("email_user", "totalUsers");
        countDocuments("restaurants", "totalRestaurants");
    });
</script>
@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('assets/js/chart.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/my-chart.js') }}"></script>
@endsection
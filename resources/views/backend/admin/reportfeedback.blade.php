@extends('backend.layout')

@section('content')
<style>
    /* Modern Reported Feedback Styles */
    .report-management-container {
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

    .alert-banner {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: 1px solid #f59e0b;
        border-radius: 1rem;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .alert-icon {
        width: 40px;
        height: 40px;
        background: #f59e0b;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .alert-content h4 {
        color: #92400e;
        margin: 0;
        font-weight: 700;
    }

    .alert-content p {
        color: #b45309;
        margin: 0.25rem 0 0 0;
        font-size: 0.9rem;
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

    .report-count-badge {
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

    /* Modern Report Cards Grid */
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(450px, 1fr));
        gap: 2rem;
        padding: 2rem;
    }

    .report-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
    }

    .report-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #ef4444, #f87171);
    }

    .report-header {
        padding: 1.5rem 1.5rem 1rem;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .report-info {
        flex: 1;
    }

    .branch-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .branch-icon {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, #135D66, #77B0AA);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }

    .report-reason-container {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 1px solid #fca5a5;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .report-reason-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .report-icon {
        width: 24px;
        height: 24px;
        background: #ef4444;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.75rem;
    }

    .report-reason-title {
        font-weight: 700;
        color: #991b1b;
        margin: 0;
        font-size: 0.9rem;
    }

    .report-reason-text {
        color: #b91c1c;
        margin: 0;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .rating-display {
        display: flex;
        align-items: center;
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

    .bills-comparison {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .bill-container {
        background: #f8fafc;
        border-radius: 0.75rem;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .bill-header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .bill-title {
        font-weight: 600;
        color: #374151;
        margin: 0;
        font-size: 0.9rem;
    }

    .bill-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 2px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .bill-image:hover {
        transform: scale(1.02);
        border-color: #135D66;
    }

    .no-bill-placeholder {
        width: 100%;
        height: 150px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        border-radius: 0.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        border: 2px dashed #cbd5e1;
    }

    .no-bill-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .no-bill-text {
        font-size: 0.8rem;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        padding: 0 1.5rem 1.5rem;
    }

    .delete-btn {
        flex: 1;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border: none;
        padding: 1rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .delete-btn:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
    }

    .delete-btn:disabled {
        background: #9ca3af;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .cannot-delete-msg {
        flex: 1;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 1rem;
        border-radius: 0.75rem;
        text-align: center;
        font-weight: 500;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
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

    /* Modal for Image Preview */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        border-radius: 1rem;
        overflow: hidden;
    }

    .modal-image {
        width: 100%;
        height: auto;
        display: block;
    }

    .modal-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .report-management-container {
            padding: 1rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .reports-grid {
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

        .bills-comparison {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }

    /* Animation for cards appearing */
    .report-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .report-card:nth-child(1) { animation-delay: 0.1s; }
    .report-card:nth-child(2) { animation-delay: 0.2s; }
    .report-card:nth-child(3) { animation-delay: 0.3s; }
    .report-card:nth-child(4) { animation-delay: 0.4s; }
    .report-card:nth-child(5) { animation-delay: 0.5s; }
    .report-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="report-management-container">
    <!-- Enhanced Page Header -->
    <div class="page-header">
        <h1 class="page-title">Reported Feedback Management</h1>
       
    </div>

    <!-- Alert Banner -->
    <div class="alert-banner">
        <div class="alert-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="alert-content">
            <h4>Attention Required</h4>
            <p>These feedback items have been flagged and require your immediate review and action.</p>
        </div>
    </div>

    <!-- Main Card -->
    <div class="main-card">
        <!-- Enhanced Card Header -->
        <div class="card-header-modern">
            <div class="stats-row">
                <div>
                    <h2 class="card-title-modern">Reported Feedback</h2>
                    <p class="card-subtitle-modern">Review flagged content and take appropriate action</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="report-count-badge" id="reportCountBadge">
                        <i class="fas fa-flag" style="margin-right: 0.5rem;"></i>
                        <span id="totalReportsCount">0</span> Reports
                    </div>
                    <button class="refresh-btn" onclick="refreshReports()">
                        <i class="fas fa-sync-alt" style="margin-right: 0.5rem;"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loadingSpinner" class="loading-container">
            <div class="modern-spinner"></div>
            <p class="loading-text">Loading reported feedback...</p>
            <p class="loading-subtext">Please wait while we fetch flagged content</p>
        </div>

        <!-- Reports Grid -->
        <div class="reports-grid" id="reportedFeedbackContainer" style="display: none;">
            <!-- Dynamic report cards will be inserted here -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-state-icon">
                <i class="fas fa-shield-alt" style="color: #10b981; font-size: 3rem;"></i>
            </div>
            <h3 class="empty-state-title">No Reported Feedback</h3>
            <p class="empty-state-text">
                Great news! There are currently no reported feedback items that require your attention. 
                All customer feedback appears to be in good standing.
            </p>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imageModal" class="image-modal">
    <button class="modal-close" onclick="closeImageModal()">
        <i class="fas fa-times"></i>
    </button>
    <div class="modal-content">
        <img id="modalImage" class="modal-image" src="/placeholder.svg" alt="Bill Preview">
    </div>
</div>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
    import { getFirestore, collection, getDocs, doc, deleteDoc } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyDyE6sKNwaBfcd9IstXgpoODv5hZIxFh0o",
        authDomain: "tasteclip-21160.firebaseapp.com",
        projectId: "tasteclip-21160",
        storageBucket: "tasteclip-21160.appspot.com",
        messagingSenderId: "966465668140",
        appId: "1:966465668140:web:d84b37c00f70cdd5adbd89"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    // DOM Elements
    const loadingSpinner = document.getElementById('loadingSpinner');
    const reportedContainer = document.getElementById('reportedFeedbackContainer');
    const emptyState = document.getElementById('emptyState');
    const totalReportsCount = document.getElementById('totalReportsCount');

    let reportedFeedback = [];

    // Generate star rating display
    function generateStarRating(rating) {
        const numRating = parseInt(rating) || 0;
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

    // Create report card HTML
    function createReportCard(feedback, feedbackId, matchedBranchBill, branchMatched) {
        const reason = feedback.report[0]?.reason || "Reason not mentioned by manager";
        const rating = feedback.rating || 'N/A';

        const userBillHTML = feedback.billImageUrl
            ? `<img src="${feedback.billImageUrl}" class="bill-image" onclick="openImageModal('${feedback.billImageUrl}')" alt="User Bill">`
            : `<div class="no-bill-placeholder">
                <div class="no-bill-icon"><i class="fas fa-receipt"></i></div>
                <div class="no-bill-text">No user bill</div>
               </div>`;

        const restBillHTML = matchedBranchBill
            ? `<img src="${matchedBranchBill}" class="bill-image" onclick="openImageModal('${matchedBranchBill}')" alt="Restaurant Bill">`
            : `<div class="no-bill-placeholder">
                <div class="no-bill-icon"><i class="fas fa-store"></i></div>
                <div class="no-bill-text">No restaurant bill</div>
               </div>`;

        const actionHTML = branchMatched
            ? `<button class="delete-btn" onclick="deleteFeedback('${feedbackId}', '${feedback.branchId}')">
                <i class="fas fa-trash-alt"></i>
                Delete Feedback
               </button>`
            : `<div class="cannot-delete-msg">
                <i class="fas fa-exclamation-circle"></i>
                Cannot delete: Branch mismatch
               </div>`;

        return `
            <div class="report-card">
                <div class="report-header">
                    <div class="report-info">
                        <h3 class="branch-name">
                            <div class="branch-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            ${feedback.branchName || 'Unknown Branch'}
                        </h3>
                        
                        <div class="report-reason-container">
                            <div class="report-reason-header">
                                <div class="report-icon">
                                    <i class="fas fa-flag"></i>
                                </div>
                                <h4 class="report-reason-title">Report Reason</h4>
                            </div>
                            <p class="report-reason-text">${reason}</p>
                        </div>

                        <div class="rating-display">
                            <span class="rating-stars">${generateStarRating(rating)}</span>
                            <span class="rating-value">${rating}/5</span>
                        </div>
                    </div>
                </div>

                <div style="padding: 0 1.5rem;">
                    <div class="bills-comparison">
                        <div class="bill-container">
                            <div class="bill-header">
                                <i class="fas fa-user" style="color: #135D66;"></i>
                                <h4 class="bill-title">Customer Bill</h4>
                            </div>
                            ${userBillHTML}
                        </div>
                        <div class="bill-container">
                            <div class="bill-header">
                                <i class="fas fa-store" style="color: #135D66;"></i>
                                <h4 class="bill-title">Restaurant Bill</h4>
                            </div>
                            ${restBillHTML}
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    ${actionHTML}
                </div>
            </div>
        `;
    }

    // Show loading state
    function showLoading() {
        loadingSpinner.style.display = 'flex';
        reportedContainer.style.display = 'none';
        emptyState.style.display = 'none';
    }

    // Hide loading state
    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }

    // Display reports
    function displayReports(reports) {
        hideLoading();
        
        if (reports.length === 0) {
            reportedContainer.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        reportedContainer.innerHTML = '';
        reports.forEach((report) => {
            reportedContainer.innerHTML += report.html;
        });

        reportedContainer.style.display = 'grid';
        emptyState.style.display = 'none';
    }

    // Load reported feedback
    async function loadReportedFeedback() {
        try {
            showLoading();
            
            const feedbackRef = collection(db, 'feedback');
            const feedbackSnap = await getDocs(feedbackRef);
            const restaurantSnap = await getDocs(collection(db, 'restaurants'));

            reportedFeedback = [];

            for (const feedbackDoc of feedbackSnap.docs) {
                const feedback = feedbackDoc.data();

                // Only show reported feedback
                if (!feedback.report || feedback.report.length === 0) continue;

                const feedbackId = feedbackDoc.id;
                let matchedBranchBill = null;
                let branchMatched = false;

                for (const restDoc of restaurantSnap.docs) {
                    const restData = restDoc.data();
                    const branch = (restData.branches || []).find(b => b.branchId === feedback.branchId);
                    if (branch) {
                        matchedBranchBill = branch.branchBill || null;
                        branchMatched = true;
                        break;
                    }
                }

                const reportHtml = createReportCard(feedback, feedbackId, matchedBranchBill, branchMatched);
                
                reportedFeedback.push({
                    id: feedbackId,
                    data: feedback,
                    html: reportHtml,
                    branchMatched: branchMatched
                });
            }

            totalReportsCount.textContent = reportedFeedback.length;
            displayReports(reportedFeedback);

        } catch (error) {
            console.error("Error loading reported feedback:", error);
            hideLoading();
            emptyState.style.display = 'block';
        }
    }

    // Delete feedback function
    window.deleteFeedback = async function (feedbackId, branchId) {
        if (!confirm('Are you sure you want to delete this reported feedback? This action cannot be undone.')) {
            return;
        }

        try {
            const restaurantSnap = await getDocs(collection(db, 'restaurants'));
            let branchMatched = false;

            for (const restDoc of restaurantSnap.docs) {
                const restData = restDoc.data();
                if ((restData.branches || []).some(b => b.branchId === branchId)) {
                    branchMatched = true;
                    break;
                }
            }

            if (branchMatched) {
                await deleteDoc(doc(db, 'feedback', feedbackId));
                
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'alert alert-success';
                successAlert.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 1050;
                    background: #10b981;
                    color: white;
                    padding: 1rem 1.5rem;
                    border-radius: 0.75rem;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                `;
                successAlert.innerHTML = '<i class="fas fa-check-circle"></i> Feedback deleted successfully!';
                document.body.appendChild(successAlert);
                
                setTimeout(() => {
                    successAlert.remove();
                }, 3000);
                
                loadReportedFeedback();
            } else {
                alert("❌ Cannot delete feedback: branchId mismatch.");
            }
        } catch (error) {
            console.error("Delete error:", error);
            alert("⚠️ Failed to delete feedback. Please try again.");
        }
    };

    // Refresh reports
    window.refreshReports = function() {
        loadReportedFeedback();
    };

    // Image modal functions
    window.openImageModal = function(imageSrc) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = imageSrc;
        modal.style.display = 'block';
    };

    window.closeImageModal = function() {
        const modal = document.getElementById('imageModal');
        modal.style.display = 'none';
    };

    // Close modal when clicking outside
    document.getElementById('imageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageModal();
        }
    });

    // Initialize
    loadReportedFeedback();
</script>
@endsection

@section('script')
@endsection
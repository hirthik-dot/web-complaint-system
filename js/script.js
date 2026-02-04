/*
 * FILE: script.js
 * PURPOSE: Client-side validation and dynamic functionality
 * 
 * SECTIONS:
 * 1. Form Validation Functions
 * 2. Dynamic Content Loading
 * 3. Utility Functions
 */

// ============================================
// 1. FORM VALIDATION FUNCTIONS
// ============================================

/**
 * Validate Registration Form
 * Called when student registration form is submitted
 */
function validateRegistration() {
    // Get form field values
    const fullName = document.getElementById('full_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const department = document.getElementById('department').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Check if all fields are filled
    if (!fullName || !email || !phone || !department || !password || !confirmPassword) {
        alert('All fields are required!');
        return false;
    }
    
    // Validate email format using regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address!');
        return false;
    }
    
    // Validate phone number (10 digits)
    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test(phone)) {
        alert('Phone number must be 10 digits!');
        return false;
    }
    
    // Check password length
    if (password.length < 6) {
        alert('Password must be at least 6 characters long!');
        return false;
    }
    
    // Check if passwords match
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return false;
    }
    
    return true;
}

/**
 * Validate Login Form
 * Called when login form is submitted
 */
function validateLogin() {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    
    if (!email || !password) {
        alert('Please enter both email and password!');
        return false;
    }
    
    return true;
}

/**
 * Validate Admin Login Form
 */
function validateAdminLogin() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    
    if (!username || !password) {
        alert('Please enter both username and password!');
        return false;
    }
    
    return true;
}

/**
 * Validate Complaint Form
 */
function validateComplaint() {
    const category = document.getElementById('category').value;
    const description = document.getElementById('description').value.trim();
    
    if (!category) {
        alert('Please select a category!');
        return false;
    }
    
    if (description.length < 20) {
        alert('Description must be at least 20 characters long!');
        return false;
    }
    
    return true;
}

// ============================================
// 2. DYNAMIC CONTENT LOADING
// ============================================

/**
 * Load Student Complaints
 * Fetches and displays complaints for logged-in student
 */
function loadStudentComplaints() {
    fetch('../php/get_complaints.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                window.location.href = 'login.html';
                return;
            }
            
            displayComplaints(data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load complaints!');
        });
}

/**
 * Load All Complaints for Admin
 * Fetches and displays all complaints with optional category filter
 */
function loadAdminComplaints(category = 'All') {
    let url = '../php/get_complaints.php';
    if (category !== 'All') {
        url += '?category=' + category;
    }
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                window.location.href = 'login.html';
                return;
            }
            
            displayAdminComplaints(data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load complaints!');
        });
}

/**
 * Display Complaints for Student
 */
function displayComplaints(complaints) {
    const container = document.getElementById('complaints-container');
    
    if (complaints.length === 0) {
        container.innerHTML = '<p class="text-center">No complaints found. Submit your first complaint!</p>';
        return;
    }
    
    let html = '';
    complaints.forEach(complaint => {
        const statusClass = getStatusClass(complaint.status);
        html += `
            <div class="card">
                <div class="card-header">
                    Complaint ID: #${complaint.complaint_id} - ${complaint.category}
                    <span class="status-badge ${statusClass}" style="float: right;">
                        ${complaint.status}
                    </span>
                </div>
                <div class="card-body">
                    <p><strong>Description:</strong> ${complaint.description}</p>
                    <p><strong>Submitted on:</strong> ${formatDate(complaint.created_at)}</p>
                    ${complaint.admin_response ? `<p><strong>Admin Response:</strong> ${complaint.admin_response}</p>` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

/**
 * Display Complaints for Admin
 */
function displayAdminComplaints(complaints) {
    const tbody = document.getElementById('complaints-tbody');
    
    if (complaints.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No complaints found</td></tr>';
        return;
    }
    
    let html = '';
    complaints.forEach(complaint => {
        const statusClass = getStatusClass(complaint.status);
        html += `
            <tr>
                <td>#${complaint.complaint_id}</td>
                <td>${complaint.full_name}</td>
                <td>${complaint.department}</td>
                <td>${complaint.category}</td>
                <td>${complaint.description.substring(0, 50)}...</td>
                <td><span class="status-badge ${statusClass}">${complaint.status}</span></td>
                <td>
                    <button class="btn btn-primary" onclick="openUpdateModal(${complaint.complaint_id}, '${complaint.status}', '${complaint.admin_response || ''}')">
                        Update
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

// ============================================
// 3. UTILITY FUNCTIONS
// ============================================

/**
 * Get CSS class for status badge
 */
function getStatusClass(status) {
    switch(status) {
        case 'Pending':
            return 'status-pending';
        case 'In Progress':
            return 'status-in-progress';
        case 'Resolved':
            return 'status-resolved';
        default:
            return '';
    }
}

/**
 * Format date to readable format
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN') + ' ' + date.toLocaleTimeString('en-IN');
}

/**
 * Open update modal for admin
 */
function openUpdateModal(complaintId, currentStatus, currentResponse) {
    // Store complaint ID in hidden field
    document.getElementById('modal_complaint_id').value = complaintId;
    document.getElementById('modal_status').value = currentStatus;
    document.getElementById('modal_response').value = currentResponse;
    
    // Show modal
    document.getElementById('updateModal').style.display = 'block';
}

/**
 * Close update modal
 */
function closeUpdateModal() {
    document.getElementById('updateModal').style.display = 'none';
}

/**
 * Character counter for textarea
 */
function updateCharCount(textareaId, counterId) {
    const textarea = document.getElementById(textareaId);
    const counter = document.getElementById(counterId);
    const count = textarea.value.length;
    counter.textContent = count + ' characters';
}

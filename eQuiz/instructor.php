<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eQuiz Platform - Instructor Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* FULL CSS BLOCK RESTORED & UPDATED FOR WIZARD LAYOUT */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #e63946;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header & Navigation */
        header {
            background-color: white;
            box-shadow: var(--shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            font-weight: 700;
            font-size: 1.8rem;
        }

        .logo i {
            font-size: 2rem;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: var(--transition);
            padding: 8px 12px;
            border-radius: 6px;
        }

        nav a:hover {
            background-color: var(--light-gray);
            color: var(--primary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-role {
            background-color: var(--primary);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-logout {
            background-color: var(--light-gray);
            color: var(--dark);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-logout:hover {
            background-color: var(--danger);
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .btn-auth {
            background-color: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-auth:hover {
            background-color: var(--primary-dark);
        }

        /* Dashboard */
        .dashboard-header {
            margin: 30px 0;
            text-align: center;
        }

        .dashboard-title {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .dashboard-subtitle {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background-color: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: var(--primary);
            font-size: 1.8rem;
        }

        .btn-card {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-card:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--secondary);
        }

        .btn-secondary:hover {
            background-color: #5a08a0;
        }

        .btn-success {
            background-color: var(--success);
        }

        .btn-success:hover {
            background-color: #3db3d8;
        }

        /* Table Styling */
        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            overflow-x: auto;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--primary);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-gray);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        th {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: rgba(76, 201, 240, 0.2);
            color: var(--success);
        }

        .badge-warning {
            background-color: rgba(247, 37, 133, 0.2);
            color: var(--warning);
        }

        .badge-score-pending {
            background-color: rgba(255, 165, 0, 0.2);
            color: orange;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: white;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
            position: relative;
            box-shadow: var(--shadow);
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--gray);
            transition: var(--transition);
        }

        .close-modal:hover {
            color: var(--danger);
        }

        .modal-title {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        /* Quiz Editor Specific Styles */
        .question-editor-item {
            background-color: var(--light-gray);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--secondary);
        }

        .answer-review-box {
            background-color: #e6f7ff;
            border: 1px solid #99e1ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }

        /* Quiz Creation Wizard */
        .quiz-wizard {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .wizard-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .wizard-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--light-gray);
            z-index: 1;
        }

        .wizard-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--light-gray);
            color: var(--gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 10px;
            transition: var(--transition);
        }

        .wizard-step.active .step-number {
            background-color: var(--primary);
            color: white;
        }

        .wizard-step.completed .step-number {
            background-color: var(--success);
            color: white;
        }

        /* Quiz Wizard Step 2 Buttons Layout FIX */
        .question-type-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .type-option {
            flex: 1;
            padding: 15px;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .type-option.active {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .wizard-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* Ensure alignment */
        }

        .wizard-actions>div {
            display: flex;
            gap: 10px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: rgba(76, 201, 240, 0.2);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .close-alert {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
        }
    </style>
</head>

<body>
    <header>
        <div class="container nav-container">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>eQuiz</span>
            </div>
            <nav id="main-nav">
            </nav>
            <div class="user-info" id="user-info">
            </div>
        </div>
    </header>

    <main class="container" id="main-content">
    </main>

    <footer>
        <div class="container">
            <p>© 2023 eQuiz Platform - Online Assessment System</p>
            <p>Designed for instructors and students</p>
        </div>
    </footer>

    <div id="alert-container" style="position: fixed; top: 20px; right: 20px; z-index: 1001; width: 300px;"></div>

    <div class="modal" id="reviewModal">
        <div class="modal-content">
            <i class="fas fa-times close-modal" onclick="closeModal('reviewModal')"></i>
            <h2 class="modal-title">Review Student Answers</h2>
            <div id="reviewModalContent">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn-card" onclick="closeModal('reviewModal')">Close</button>
            </div>
        </div>
    </div>

    <div class="modal" id="resetModal">
        <div class="modal-content">
            <i class="fas fa-times close-modal" onclick="closeModal('resetModal')"></i>
            <h2 class="modal-title">Reset Student Quiz Attempt</h2>
            <div id="resetModalContent">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn-card" onclick="closeModal('resetModal')">Close</button>
            </div>
        </div>
    </div>

    <script>
        // ==============================================
        // UTILITY FUNCTIONS (SHARED)
        // ==============================================

        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alert-container');
            const alertId = 'alert-' + Date.now();
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.id = alertId;
            alert.innerHTML = `
                <span>${message}</span>
                <button class="close-alert" onclick="document.getElementById('${alertId}').remove()">&times;</button>
            `;
            alertContainer.appendChild(alert);

            setTimeout(() => {
                if (document.getElementById(alertId)) {
                    document.getElementById(alertId).remove();
                }
            }, 5000);
        }

        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // ==============================================
        // API MANAGER
        // ==============================================
        class APIManager {
            constructor() {
                this.API_URL = 'api.php';
                this.currentUser = JSON.parse(sessionStorage.getItem('equiz_currentUser')) || null;
            }

            async fetchAPI(resource, options = {}) {
                // --- FIX: Add timestamp to avoid caching ---
                const separator = resource.includes('?') ? '&' : '?';
                const url = `${this.API_URL}/${resource}${separator}t=${new Date().getTime()}`;

                const response = await fetch(url, {
                    method: options.method || 'GET',
                    headers: { 'Content-Type': 'application/json', ...options.headers },
                    body: options.body ? JSON.stringify(options.body) : null
                });

                // FIX: Robust JSON parsing and error handling for empty/invalid JSON response
                if (response.status === 204 || (response.status === 200 && response.headers.get('content-length') === '0')) {
                    if (response.ok) return { message: 'Success (No Content)' };
                }

                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error("Server returned an invalid or unexpected empty response body.");
                }

                if (!response.ok) {
                    throw new Error(data.error || `HTTP error! Status: ${response.status}`);
                }
                return data;
            }

            getCurrentUser() { return this.currentUser; }

            async signOut() {
                sessionStorage.removeItem('equiz_currentUser');
                this.currentUser = null;
                await this.fetchAPI('auth', { method: 'POST', body: { action: 'signout' } });
                window.location.href = 'index.php'; // Corrected to .php
            }

            async getStudents() {
                return this.fetchAPI('users?role=student');
            }

            async getQuizzesByInstructor(instructorId) {
                return this.fetchAPI(`quizzes?action=instructor&instructorId=${instructorId}`);
            }

            async getQuizById(quizId) {
                return this.fetchAPI(`quizzes?quizId=${quizId}`);
            }

            async createQuiz(quizData) {
                return this.fetchAPI('quizzes', { method: 'POST', body: { action: 'create', data: quizData } });
            }

            async addQuestionToQuiz(quizId, question) {
                return this.fetchAPI('quizzes', { method: 'POST', body: { action: 'add_question', quizId, question } });
            }

            async updateQuiz(quizId, updates) {
                // This is used for toggle status
                return this.fetchAPI('quizzes', { method: 'POST', body: { action: 'toggle_status', quizId, status: updates.status } });
            }

            async saveQuiz(quizId, updates, newQuestionsList) {
                return this.fetchAPI('quizzes', { method: 'POST', body: { action: 'save_editor', quizId, updates, newQuestionsList } });
            }

            async deleteQuiz(quizId) {
                return this.fetchAPI('quizzes', { method: 'DELETE', body: { quizId } });
            }

            async resetStudentAttempt(studentId, quizId) {
                return this.fetchAPI('scores', { method: 'POST', body: { action: 'reset', studentId, quizId } });
            }

            async updateScore(scoreId, updates) {
                return this.fetchAPI('scores', { method: 'POST', body: { action: 'update', scoreId, updates } });
            }

            async getScoresByQuiz(quizId) {
                return this.fetchAPI(`scores?quizId=${quizId}`);
            }

            async getScoreById(scoreId) {
                return this.fetchAPI(`scores?scoreId=${scoreId}`);
            }
        }

        // ==============================================
        // APPLICATION STATE & INITIALIZATION
        // ==============================================
        const apiManager = new APIManager();
        let currentView = 'dashboard';
        let currentQuizWizardStep = 1;
        let currentQuizData = null;
        let currentQuizQuestions = [];

        // DOM elements
        let mainContent, mainNav, userInfo, alertContainer;

        // Redirect to login if not authenticated or wrong role
        if (!apiManager.getCurrentUser() || apiManager.getCurrentUser().role !== 'instructor') {
            window.location.href = 'index.php'; // Corrected to .php
        }

        document.addEventListener('DOMContentLoaded', function () {
            mainContent = document.getElementById('main-content');
            mainNav = document.getElementById('main-nav');
            userInfo = document.getElementById('user-info');
            alertContainer = document.getElementById('alert-container');

            updateUI();
        });

        // ==============================================
        // UI RENDERING & FLOW FUNCTIONS
        // ==============================================

        function updateUI() {
            const currentUser = apiManager.getCurrentUser();

            mainNav.innerHTML = `
                <ul>
                    <li><a href="#" onclick="showView('dashboard')">Dashboard</a></li>
                    <li><a href="#" onclick="showView('manageQuizzes')">My Quizzes</a></li>
                    <li><a href="#" onclick="showView('viewScores')">Scores</a></li>
                    <li><a href="#" onclick="showView('viewStudents')">Students</a></li>
                    <li><a href="#" onclick="showCreateQuizWizard()">Create Quiz</a></li>
                </ul>
            `;

            userInfo.innerHTML = `
                <div class="user-role">Instructor</div>
                <div>${currentUser.displayName}</div>
                <button class="btn-logout" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
            `;

            // Re-render the current view to ensure UI reflects latest state
            switch (currentView) {
                case 'manageQuizzes':
                    renderManageQuizzes();
                    break;
                case 'viewScores':
                    renderViewScores();
                    break;
                case 'viewStudents':
                    renderViewStudents();
                    break;
                case 'dashboard':
                default:
                    renderInstructorDashboard();
            }
        }

        function showView(viewName) {
            currentView = viewName;

            switch (viewName) {
                case 'dashboard':
                    renderInstructorDashboard();
                    break;
                case 'manageQuizzes':
                    renderManageQuizzes();
                    break;
                case 'viewScores':
                    renderViewScores();
                    break;
                case 'viewStudents':
                    renderViewStudents();
                    break;
                default:
                    renderPlaceholder(viewName.charAt(0).toUpperCase() + viewName.slice(1), 'Feature under development.');
            }
        }

        async function logout() {
            try {
                await apiManager.signOut();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        function renderPlaceholder(title, subtitle) {
            mainContent.innerHTML = `
                <div class="dashboard-header">
                    <h1 class="dashboard-title">${title}</h1>
                    <p class="dashboard-subtitle">${subtitle}</p>
                    <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </button>
                </div>
                <div style="text-align: center; padding: 60px 20px; color: var(--gray);">
                    <i class="fas fa-cogs" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
                    <h3>Feature Under Development</h3>
                </div>
            `;
        }

        // ==============================================
        // INSTRUCTOR CORE FUNCTIONS (Quiz Wizard and Editor)
        // ==============================================

        async function renderInstructorDashboard() {
            try {
                const currentUser = apiManager.getCurrentUser();
                const quizzes = await apiManager.getQuizzesByInstructor(currentUser.uid);

                // Note: Fetching total submissions accurately requires a separate API call or counting method
                const totalSubmissions = '...';

                const students = await apiManager.getStudents();

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Instructor Dashboard</h1>
                        <p class="dashboard-subtitle">Welcome back, ${currentUser.displayName}</p>
                    </div>
                    
                    <div class="cards-container">
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <h3 class="card-title">Create New Quiz</h3>
                            <p class="card-desc">Design a new quiz with multiple question types and time settings.</p>
                            <button class="btn-card" onclick="showCreateQuizWizard()">
                                <i class="fas fa-plus"></i> Create Quiz
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <h3 class="card-title">Manage Quizzes</h3>
                            <p class="card-desc">You have ${quizzes.length} quizzes</p>
                            <button class="btn-card btn-secondary" onclick="showView('manageQuizzes')">
                                <i class="fas fa-edit"></i> Manage
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3 class="card-title">View Scores</h3>
                            <p class="card-desc">${totalSubmissions} submissions (Data check needed)</p>
                            <button class="btn-card btn-success" onclick="showView('viewScores')">
                                <i class="fas fa-eye"></i> View Scores
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="card-title">Students</h3>
                            <p class="card-desc">${students.length} registered students</p>
                            <button class="btn-card" onclick="showView('viewStudents')">
                                <i class="fas fa-user-friends"></i> View Students
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Recent Quizzes</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Questions</th>
                                    <th>Time Limit</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${quizzes.slice(0, 5).map(quiz => `
                                    <tr>
                                        <td><strong>${quiz.title}</strong><br><small>${quiz.description}</small></td>
                                        <td>${quiz.questionsCount || 0}</td>
                                        <td>${quiz.timeLimit} ${quiz.timeType === 'overall' ? 'min' : 'sec/q'}</td>
                                        <td><span class="badge ${quiz.status === 'active' ? 'badge-success' : 'badge-warning'}">${quiz.status}</span></td>
                                        <td>
                                            <button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" onclick="editQuiz('${quiz.id}')">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" onclick="deleteQuiz('${quiz.id}')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Dashboard</h2><p>Data fetch failed. ${e.message}</p></div></div>`;
                showAlert('Error loading dashboard data.', 'error');
            }
        }

        // --- Quiz Creation Wizard Functions (FIXED) ---

        function showCreateQuizWizard() {
            currentQuizWizardStep = 1;
            currentQuizData = null;
            currentQuizQuestions = [];

            mainContent.innerHTML = `
                <div class="quiz-wizard">
                    <div class="wizard-steps">
                        <div class="wizard-step active" id="step1">
                            <div class="step-number">1</div>
                            <div class="step-label">Quiz Details</div>
                        </div>
                        <div class="wizard-step" id="step2">
                            <div class="step-number">2</div>
                            <div class="step-label">Add Questions</div>
                        </div>
                        <div class="wizard-step" id="step3">
                            <div class="step-number">3</div>
                            <div class="step-label">Review & Publish</div>
                        </div>
                    </div>
                    
                    <div class="wizard-content" id="wizard-content">
                    </div>
                    
                    <div class="wizard-actions">
                        <button class="btn-card btn-secondary" onclick="showView('dashboard')" id="cancel-btn">
                            Cancel
                        </button>
                        <div>
                            <button class="btn-card" onclick="prevWizardStep()" id="prev-btn" style="display: none;">
                                Previous
                            </button>
                            <button class="btn-card" onclick="nextWizardStep()" id="next-btn">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            `;

            updateWizardUI();
        }

        function renderQuizDetailsStep() {
            const savedScoreRelease = currentQuizData ? currentQuizData.scoreRelease : 'instant';
            const savedViewAnswers = currentQuizData ? currentQuizData.viewAnswers : 'no';
            const savedRandomize = currentQuizData ? currentQuizData.randomize : 'no';

            return `
                <h2 class="modal-title">Quiz Details</h2>
                <form id="quizDetailsForm">
                    <div class="form-group">
                        <label for="quizTitle">Quiz Title</label>
                        <input type="text" id="quizTitle" class="form-control" placeholder="Enter quiz title" required>
                    </div>
                    <div class="form-group">
                        <label for="quizDescription">Description</label>
                        <textarea id="quizDescription" class="form-control" rows="3" placeholder="Enter quiz description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Time Setting</label>
                        <div style="display: flex; gap: 10px;">
                            <div style="flex: 1;">
                                <input type="radio" id="overallTime" name="timeType" value="overall" checked>
                                <label for="overallTime">Overall Time (minutes)</label>
                                <input type="number" id="overallTimeValue" class="form-control" min="1" value="30">
                            </div>
                            <div style="flex: 1;">
                                <input type="radio" id="perQuestionTime" name="timeType" value="perQuestion">
                                <label for="perQuestionTime">Time Per Question (seconds)</label>
                                <input type="number" id="perQuestionTimeValue" class="form-control" min="10" value="20" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Randomize Questions?</label>
                        <p style="font-size: 0.9rem; color: var(--gray); margin-bottom: 5px;">Shuffle questions and options for each student.</p>
                        <div style="display: flex; gap: 15px;">
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="randomize" value="yes" ${savedRandomize === 'yes' ? 'checked' : ''}>
                                Yes
                            </label>
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="randomize" value="no" ${savedRandomize === 'no' ? 'checked' : 'checked'}>
                                No
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Score Release Policy</label>
                        <p style="font-size: 0.9rem; color: var(--gray); margin-bottom: 5px;">Choose when students see their final score.</p>
                        <div style="display: flex; gap: 15px;">
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="scoreRelease" value="instant" ${savedScoreRelease === 'instant' ? 'checked' : ''}>
                                Instant Release (Recommended for only M/C)
                            </label>
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="scoreRelease" value="manual" ${savedScoreRelease === 'manual' ? 'checked' : ''}>
                                Manual Release (Required for Essays/Short Answer)
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Allow Students to View Correct Answers?</label>
                        <p style="font-size: 0.9rem; color: var(--gray); margin-bottom: 5px;">This allows students to review the correct answers after the score is released.</p>
                        <div style="display: flex; gap: 15px;">
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="viewAnswers" value="yes" ${savedViewAnswers === 'yes' ? 'checked' : ''}>
                                Yes, allow them to view
                            </label>
                            <label class="option" style="padding: 10px;">
                                <input type="radio" name="viewAnswers" value="no" ${savedViewAnswers === 'no' ? 'checked' : ''}>
                                No, hide answers
                            </label>
                        </div>
                    </div>
                </form>
            `;
        }

        function renderAddQuestionsStep() {
            return `
                <h2 class="modal-title">Add Questions</h2>
                <p>Add questions to your quiz. You've added <strong>${currentQuizQuestions.length}</strong> questions so far.</p>
                
                <div class="question-builder">
                    <div class="question-header">
                        <h3>Add New Question</h3>
                        <button class="btn-card" onclick="addQuestion()" style="padding: 8px 15px;">
                            <i class="fas fa-plus"></i> Add Question
                        </button>
                    </div>
                    
                    <div id="question-form-container">
                        ${renderQuestionForm()}
                    </div>
                </div>
                
                ${currentQuizQuestions.length > 0 ? `
                    <div class="questions-list">
                        <h3>Added Questions</h3>
                        ${currentQuizQuestions.map((q, index) => `
                            <div class="question-item">
                                <div class="question-item-header">
                                    <strong>Question ${index + 1}: ${q.type} (Points: ${q.points})</strong>
                                    <button class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;" onclick="removeQuestion(${index})">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                                <p>${q.text}</p>
                                ${q.type === 'multiple' ? `
                                    <small>Options: ${q.options.join(', ')} | Correct: Option ${q.correctAnswer}</small>
                                ` : ''}
                                ${q.type === 'truefalse' ? `
                                    <small>Correct Answer: ${q.correctAnswer}</small>
                                ` : ''}
                                ${q.type === 'essay' ? `
                                    <small>Type: Essay (Manual Grading)</small>
                                ` : ''}
                            </div>
                        `).join('')}
                    </div>
                ` : ''}
            `;
        }

        function renderQuestionForm() {
            return `
                <div class="form-group">
                    <label for="questionText">Question Text</label>
                    <textarea id="questionText" class="form-control" rows="3" placeholder="Enter your question" required></textarea>
                </div>
                <div class="form-group">
                    <label>Question Type</label>
                    <div class="question-type-selector">
                        <div class="type-option active" data-type="multiple" onclick="changeQuestionType('multiple', event)">Multiple Choice</div>
                        <div class="type-option" data-type="essay" onclick="changeQuestionType('essay', event)">Essay</div>
                        <div class="type-option" data-type="truefalse" onclick="changeQuestionType('truefalse', event)">True/False</div>
                    </div>
                </div>
                <div id="options-container">
                    <div class="form-group">
                        <label>Options (for multiple choice)</label>
                        <div class="option-row">
                            <input type="text" id="optionA" class="form-control" placeholder="Option A" value="Option A">
                            <input type="radio" name="correctOption" value="A" checked>
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionB" class="form-control" placeholder="Option B" value="Option B">
                            <input type="radio" name="correctOption" value="B">
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionC" class="form-control" placeholder="Option C" value="Option C">
                            <input type="radio" name="correctOption" value="C">
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionD" class="form-control" placeholder="Option D" value="Option D">
                            <input type="radio" name="correctOption" value="D">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="points">Points</label>
                    <input type="number" id="points" class="form-control" min="1" value="10">
                </div>
            `;
        }

        function renderReviewStep() {
            const totalPoints = currentQuizQuestions.reduce((sum, q) => sum + q.points, 0);

            return `
                <h2 class="modal-title">Review & Publish</h2>
                <div class="card" style="margin-bottom: 20px;">
                    <h3>Quiz Details</h3>
                    <p><strong>Title:</strong> ${currentQuizData.title}</p>
                    <p><strong>Description:</strong> ${currentQuizData.description}</p>
                    <p><strong>Total Questions:</strong> ${currentQuizQuestions.length}</p>
                    <p><strong>Total Points:</strong> ${totalPoints}</p>
                    <p><strong>Time Limit:</strong> ${currentQuizData.timeLimit} ${currentQuizData.timeType === 'overall' ? 'minutes' : 'seconds per question'}</p>
                    <p><strong>Score Release:</strong> ${currentQuizData.scoreRelease === 'instant' ? 'Instant' : 'Manual'}</p>
                    <p><strong>View Answers:</strong> ${currentQuizData.viewAnswers === 'yes' ? 'Allowed' : 'Hidden'}</p>
                    <p><strong>Randomize:</strong> ${currentQuizData.randomize === 'yes' ? 'Yes' : 'No'}</p>
                </div>
                
                <div class="card" style="margin-bottom: 20px;">
                    <h3>Questions List</h3>
                    ${currentQuizQuestions.map((q, index) => `
                        <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                            <p><strong>Q${index + 1} (${q.points} pts):</strong> ${q.text}</p>
                            <p><small>Type: ${q.type} ${q.correctAnswer ? '| Correct: ' + q.correctAnswer : ''}</small></p>
                        </div>
                    `).join('')}
                </div>
                
                <div class="form-group">
                    <label for="quizStatus">Publish Status</label>
                    <select id="quizStatus" class="form-control">
                        <option value="draft">Save as Draft</option>
                        <option value="active">Publish Now</option>
                    </select>
                </div>
            `;
        }

        function setupStep1Listeners() {
            const overallTime = document.getElementById('overallTime');
            const perQuestionTime = document.getElementById('perQuestionTime');
            const overallTimeValue = document.getElementById('overallTimeValue');
            const perQuestionTimeValue = document.getElementById('perQuestionTimeValue');

            if (overallTime && perQuestionTime) {
                overallTime.addEventListener('change', function () {
                    overallTimeValue.disabled = !this.checked;
                    perQuestionTimeValue.disabled = this.checked;
                });

                perQuestionTime.addEventListener('change', function () {
                    overallTimeValue.disabled = this.checked;
                    perQuestionTimeValue.disabled = !this.checked;
                });

                overallTimeValue.disabled = !overallTime.checked;
                perQuestionTimeValue.disabled = overallTime.checked;
            }
        }

        function setupStep2Listeners() {
            const activeTypeElement = document.querySelector('.type-option.active');
            const activeType = activeTypeElement ? activeTypeElement.getAttribute('data-type') : 'multiple';
            changeQuestionType(activeType);
        }

        async function nextWizardStep() {
            if (currentQuizWizardStep === 1) {
                const title = document.getElementById('quizTitle').value;
                const description = document.getElementById('quizDescription').value;
                const timeTypeInput = document.querySelector('input[name="timeType"]:checked');
                const scoreReleaseInput = document.querySelector('input[name="scoreRelease"]:checked');
                const viewAnswersInput = document.querySelector('input[name="viewAnswers"]:checked');
                // Capture randomize input
                const randomizeInput = document.querySelector('input[name="randomize"]:checked');

                if (!title || !timeTypeInput || !scoreReleaseInput || !viewAnswersInput || !randomizeInput) {
                    showAlert('Please complete all fields (Title, Time, Score Release, View Answers, Randomize)', 'error');
                    return;
                }

                const timeType = timeTypeInput.value;
                const timeValue = document.getElementById(timeType === 'overall' ? 'overallTimeValue' : 'perQuestionTimeValue').value;

                if (parseInt(timeValue) <= 0) {
                    showAlert('Time limit must be greater than zero', 'error');
                    return;
                }

                currentQuizData = {
                    title,
                    description,
                    timeType,
                    timeLimit: parseInt(timeValue),
                    scoreRelease: scoreReleaseInput.value,
                    viewAnswers: viewAnswersInput.value,
                    randomize: randomizeInput.value
                };

                currentQuizWizardStep = 2;
                updateWizardUI();

            } else if (currentQuizWizardStep === 2) {
                const questionText = document.getElementById('questionText').value;
                if (questionText) {
                    addQuestion();
                }

                if (currentQuizQuestions.length === 0) {
                    showAlert('Please add at least one question', 'error');
                    return;
                }

                currentQuizWizardStep = 3;
                updateWizardUI();

            } else if (currentQuizWizardStep === 3) {
                const status = document.getElementById('quizStatus').value;

                try {
                    // 1. Create Quiz Entry
                    const quizResult = await apiManager.createQuiz({
                        ...currentQuizData
                    });
                    const quizId = quizResult.id;

                    // 2. Add Questions
                    for (const question of currentQuizQuestions) {
                        await apiManager.addQuestionToQuiz(quizId, question);
                    }

                    // 3. Set Final Status
                    if (status === 'active') {
                        await apiManager.updateQuiz(quizId, { status: 'active' });
                    }

                    showAlert(`Quiz "${currentQuizData.title}" created successfully!`, 'success');
                    showView('dashboard');
                } catch (error) {
                    showAlert(error.message, 'error');
                }
            }
        }

        function prevWizardStep() {
            if (currentQuizWizardStep > 1) {
                currentQuizWizardStep--;
                updateWizardUI();
            }
        }

        function updateWizardUI() {
            for (let i = 1; i <= 3; i++) {
                const step = document.getElementById(`step${i}`);
                if (step) {
                    if (i < currentQuizWizardStep) {
                        step.className = 'wizard-step completed';
                    } else if (i === currentQuizWizardStep) {
                        step.className = 'wizard-step active';
                    } else {
                        step.className = 'wizard-step';
                    }
                }
            }

            const contentDiv = document.getElementById('wizard-content');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');

            if (currentQuizWizardStep === 1) {
                contentDiv.innerHTML = renderQuizDetailsStep();
                prevBtn.style.display = 'none';
                nextBtn.innerHTML = 'Next';

                if (currentQuizData) {
                    document.getElementById('quizTitle').value = currentQuizData.title;
                    document.getElementById('quizDescription').value = currentQuizData.description;

                    const timeTypeInput = document.querySelector(`input[name="timeType"][value="${currentQuizData.timeType}"]`);
                    if (timeTypeInput) timeTypeInput.checked = true;

                    if (currentQuizData.timeType === 'overall') {
                        document.getElementById('overallTimeValue').value = currentQuizData.timeLimit;
                    } else {
                        document.getElementById('perQuestionTimeValue').value = currentQuizData.timeLimit;
                    }

                    const viewAnswersInput = document.querySelector(`input[name="viewAnswers"][value="${currentQuizData.viewAnswers}"]`);
                    if (viewAnswersInput) viewAnswersInput.checked = true;

                    const randomizeInput = document.querySelector(`input[name="randomize"][value="${currentQuizData.randomize}"]`);
                    if (randomizeInput) randomizeInput.checked = true;
                }
                setupStep1Listeners();

            } else if (currentQuizWizardStep === 2) {
                contentDiv.innerHTML = renderAddQuestionsStep();
                prevBtn.style.display = 'inline-block';
                nextBtn.innerHTML = 'Next';
                setupStep2Listeners();

            } else if (currentQuizWizardStep === 3) {
                contentDiv.innerHTML = renderReviewStep();
                prevBtn.style.display = 'inline-block';
                nextBtn.innerHTML = 'Publish Quiz';
            }
        }

        function changeQuestionType(type, event) {
            document.querySelectorAll('.type-option').forEach(opt => opt.classList.remove('active'));

            // Set active class on the clicked/default button
            const targetElement = event ? event.target : document.querySelector(`.type-option[data-type="${type}"]`);
            if (targetElement) targetElement.classList.add('active');

            const container = document.getElementById('options-container');
            if (!container) return;

            if (type === 'multiple') {
                container.innerHTML = `
                    <div class="form-group">
                        <label>Options (for multiple choice)</label>
                        <div class="option-row">
                            <input type="text" id="optionA" class="form-control" placeholder="Option A" value="Option A">
                            <input type="radio" name="correctOption" value="A" checked>
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionB" class="form-control" placeholder="Option B" value="Option B">
                            <input type="radio" name="correctOption" value="B">
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionC" class="form-control" placeholder="Option C" value="Option C">
                            <input type="radio" name="correctOption" value="C">
                        </div>
                        <div class="option-row">
                            <input type="text" id="optionD" class="form-control" placeholder="Option D" value="Option D">
                            <input type="radio" name="correctOption" value="D">
                        </div>
                    </div>
                `;
            } else if (type === 'essay') {
                container.innerHTML = `
                    <div class="form-group">
                        <label>Essay Guidelines</label>
                        <textarea class="form-control" rows="3" placeholder="Provide guidelines for the essay answer"></textarea>
                    </div>
                `;
            } else if (type === 'truefalse') {
                container.innerHTML = `
                    <div class="form-group">
                        <label>Correct Answer</label>
                        <select id="correctAnswer" class="form-control">
                            <option value="True">True</option>
                            <option value="False">False</option>
                        </select>
                    </div>
                `;
            }
        }

        function addQuestion() {
            const text = document.getElementById('questionText').value;
            const typeElement = document.querySelector('.type-option.active');
            const points = parseInt(document.getElementById('points').value);

            if (!text || !typeElement || points <= 0) {
                showAlert('Please enter question text and a valid point value', 'error');
                return;
            }

            const type = typeElement.getAttribute('data-type');

            const question = {
                text,
                type,
                points
            };

            if (type === 'multiple') {
                const options = [
                    document.getElementById('optionA').value,
                    document.getElementById('optionB').value,
                    document.getElementById('optionC').value,
                    document.getElementById('optionD').value
                ];
                const correctOptionInput = document.querySelector('input[name="correctOption"]:checked');

                if (options.some(o => !o) || !correctOptionInput) {
                    showAlert('Please fill all options and select a correct answer', 'error');
                    return;
                }

                question.options = options;
                question.correctAnswer = correctOptionInput.value;
            } else if (type === 'truefalse') {
                const correctAnswerSelect = document.getElementById('correctAnswer');
                if (!correctAnswerSelect) {
                    showAlert('Please select a correct True/False answer', 'error');
                    return;
                }
                question.correctAnswer = correctAnswerSelect.value;
            }

            currentQuizQuestions.push(question);

            document.getElementById('questionText').value = '';
            document.getElementById('points').value = '10';
            changeQuestionType('multiple');

            updateWizardUI();
            showAlert('Question added successfully', 'success');
        }

        function removeQuestion(index) {
            currentQuizQuestions.splice(index, 1);
            updateWizardUI();
            showAlert('Question removed', 'success');
        }

        async function editQuiz(quizId) {
            try {
                const quiz = await apiManager.getQuizById(quizId);

                currentQuizData = {
                    id: quiz.id,
                    title: quiz.title,
                    description: quiz.description,
                    timeType: quiz.timeType,
                    timeLimit: parseInt(quiz.timeLimit),
                    scoreRelease: quiz.scoreRelease,
                    viewAnswers: quiz.viewAnswers || 'no',
                    randomize: quiz.randomize || 'no'
                };

                currentQuizQuestions = quiz.questionsList.map(q => ({
                    ...q,
                    id: q.id || `${quiz.id}-q${Math.random().toString(36).substring(2, 9)}`,
                    points: parseInt(q.points)
                }));

                renderQuizEditor();
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        function renderQuizEditor() {
            mainContent.innerHTML = `
                <div class="dashboard-header">
                    <h1 class="dashboard-title">Edit Quiz: ${currentQuizData.title}</h1>
                    <p class="dashboard-subtitle">Modify details or fix typos in questions.</p>
                </div>
                
                <form id="quizEditorForm" class="quiz-wizard">
                    <h2 class="section-title">Quiz Details</h2>
                    <input type="hidden" id="editQuizId" value="${currentQuizData.id}">
                    <div class="form-group">
                        <label for="editQuizTitle">Quiz Title</label>
                        <input type="text" id="editQuizTitle" class="form-control" value="${currentQuizData.title}" required>
                    </div>
                    <div class="form-group">
                        <label for="editQuizDescription">Description</label>
                        <textarea id="editQuizDescription" class="form-control" rows="3">${currentQuizData.description}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="editScoreRelease">Score Release Policy</label>
                        <select id="editScoreRelease" class="form-control">
                            <option value="instant" ${currentQuizData.scoreRelease === 'instant' ? 'selected' : ''}>Instant Release</option>
                            <option value="manual" ${currentQuizData.scoreRelease === 'manual' ? 'selected' : ''}>Manual Release</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editViewAnswers">Allow Students to View Correct Answers?</label>
                        <select id="editViewAnswers" class="form-control">
                            <option value="yes" ${currentQuizData.viewAnswers === 'yes' ? 'selected' : ''}>Yes, allow them to view</option>
                            <option value="no" ${currentQuizData.viewAnswers === 'no' ? 'selected' : ''}>No, hide answers</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editRandomize">Randomize Questions?</label>
                        <select id="editRandomize" class="form-control">
                            <option value="yes" ${currentQuizData.randomize === 'yes' ? 'selected' : ''}>Yes</option>
                            <option value="no" ${currentQuizData.randomize === 'no' ? 'selected' : ''}>No</option>
                        </select>
                    </div>
                    
                    <h2 class="section-title" style="margin-top: 30px;">Questions (${currentQuizQuestions.length})</h2>
                    <div id="questions-editor-list">
                        ${currentQuizQuestions.map((q, index) => `
                            <div class="question-editor-item">
                                <strong>Q${index + 1}: ${q.type} (Points: ${q.points} pts)</strong>
                                <textarea id="q-text-${q.id}" class="form-control" rows="2" style="margin-top: 10px;">${q.text}</textarea>
                                
                                ${q.type === 'multiple' ? `
                                    <div style="margin-top: 10px;">
                                        <p style="font-size: 0.9rem; margin-bottom: 5px;">*Change to correct answer is not allowed in this simple editor demo, only text edits.</p>
                                        ${q.options.map((opt, optIndex) => {
                const optKey = String.fromCharCode(65 + optIndex);
                return `
                                                <div class="option-row">
                                                    <input type="text" id="q-opt-${q.id}-${optKey}" class="form-control" value="${opt}">
                                                    <input type="radio" name="q-correct-${q.id}" value="${optKey}" ${q.correctAnswer === optKey ? 'checked' : ''} disabled>
                                                    <small>Correct</small>
                                                </div>
                                            `;
            }).join('')}
                                    </div>
                                ` : ''}
                                ${q.type === 'truefalse' ? `<p style="margin-top: 5px;">Correct Answer: <strong>${q.correctAnswer}</strong></p>` : ''}
                                ${q.type === 'essay' ? `<p style="margin-top: 5px;">Essay (Manual Grading)</p>` : ''}

                                <button type="button" class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; margin-top: 10px;" onclick="removeQuestionFromEditor('${q.id}', ${index})">
                                    <i class="fas fa-trash"></i> Remove Question
                                </button>
                            </div>
                        `).join('')}
                    </div>
                    <div style="text-align: right; margin-top: 30px;">
                        <button type="button" class="btn-card btn-success" onclick="saveEditedQuiz()">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <button type="button" class="btn-card btn-secondary" onclick="showView('manageQuizzes')">
                            Cancel
                        </button>
                    </div>
                </form>
            `;
        }

        function removeQuestionFromEditor(questionId, index) {
            if (confirm(`Are you sure you want to remove question ${index + 1}?`)) {
                currentQuizQuestions.splice(index, 1);
                renderQuizEditor();
                showAlert(`Question ${index + 1} removed (unsaved). Click 'Save Changes' to finalize.`, 'warning');
            }
        }

        async function saveEditedQuiz() {
            const quizId = document.getElementById('editQuizId').value;
            const title = document.getElementById('editQuizTitle').value;
            const description = document.getElementById('editQuizDescription').value;
            const scoreRelease = document.getElementById('editScoreRelease').value;
            const viewAnswers = document.getElementById('editViewAnswers').value;
            const randomize = document.getElementById('editRandomize').value;

            if (!title) {
                showAlert('Quiz title is required.', 'error');
                return;
            }

            const updatedQuestions = currentQuizQuestions.map(q => {
                const updatedQ = { ...q };

                const textElement = document.getElementById(`q-text-${q.id}`);
                if (textElement) {
                    updatedQ.text = textElement.value;
                }

                if (q.type === 'multiple') {
                    updatedQ.options = q.options.map((opt, i) => {
                        const optKey = String.fromCharCode(65 + i);
                        const optElement = document.getElementById(`q-opt-${q.id}-${optKey}`);
                        return optElement ? optElement.value : opt;
                    });
                }

                return updatedQ;
            });

            const updates = {
                title,
                description,
                scoreRelease,
                viewAnswers,
                randomize
            };

            try {
                await apiManager.saveQuiz(quizId, updates, updatedQuestions);
                showAlert(`Quiz "${title}" saved successfully!`, 'success');
                showView('manageQuizzes');
            } catch (error) {
                showAlert(`Error saving quiz: ${error.message}`, 'error');
            }
        }

        async function renderManageQuizzes() {
            try {
                const currentUser = apiManager.getCurrentUser();
                // FIX: Pass explicit instructorId to avoid session issues
                const quizzes = await apiManager.getQuizzesByInstructor(currentUser.uid);

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Manage Quizzes</h1>
                        <p class="dashboard-subtitle">Edit, delete, or publish your quizzes</p>
                        <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </button>
                    </div>
                    
                    <div class="cards-container">
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <h3 class="card-title">Create New Quiz</h3>
                            <p class="card-desc">Start from scratch with our quiz wizard</p>
                            <button class="btn-card" onclick="showCreateQuizWizard()">
                                <i class="fas fa-plus"></i> Create Quiz
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Your Quizzes (${quizzes.length})</h2>
                        ${quizzes.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Questions</th>
                                        <th>Time Limit</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${quizzes.map(quiz => `
                                        <tr>
                                            <td><strong>${quiz.title}</strong></td>
                                            <td>${quiz.questionsCount || 0}</td>
                                            <td>${quiz.timeLimit} ${quiz.timeType === 'overall' ? 'min' : 'sec/q'}</td>
                                            <td><span class="badge ${quiz.status === 'active' ? 'badge-success' : 'badge-warning'}">${quiz.status}</span></td>
                                            <td>
                                                <button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" onclick="editQuiz('${quiz.id}')">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" onclick="toggleQuizStatus('${quiz.id}', '${quiz.status}')">
                                                    <i class="fas fa-power-off"></i> ${quiz.status === 'active' ? 'Deactivate' : 'Activate'}
                                                </button>
                                                <button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem; background-color: var(--danger);" onclick="deleteQuiz('${quiz.id}')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        ` : `
                            <div style="text-align: center; padding: 40px; color: var(--gray);">
                                <i class="fas fa-file-alt" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.5;"></i>
                                <h3>No quizzes yet</h3>
                                <p>Create your first quiz to get started</p>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Quizzes</h2><p>${e.message}</p></div></div>`;
                showAlert('Error loading quiz data.', 'error');
            }
        }

        async function toggleQuizStatus(quizId, currentStatus) {
            try {
                const newStatus = currentStatus === 'active' ? 'draft' : 'active';
                await apiManager.updateQuiz(quizId, { status: newStatus });
                showAlert(`Quiz ${newStatus === 'active' ? 'activated' : 'deactivated'} successfully`, 'success');
                showView(currentView);
            } catch (error) {
                showAlert(error.message, 'error');
            }
        }

        async function deleteQuiz(quizId) {
            if (confirm('Are you sure you want to delete this quiz? This action cannot be undone.')) {
                try {
                    await apiManager.deleteQuiz(quizId);
                    showAlert('Quiz deleted successfully', 'success');
                    showView(currentView);
                } catch (error) {
                    showAlert(error.message, 'error');
                }
            }
        }

        async function renderViewStudents() {
            try {
                const students = await apiManager.getStudents();

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Student List</h1>
                        <p class="dashboard-subtitle">Manage student accounts and quiz attempts.</p>
                        <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </button>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Registered Students (${students.length})</h2>
                        ${students.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${students.map(student => `
                                        <tr>
                                            <td><strong>${student.displayName}</strong></td>
                                            <td>${student.email}</td>
                                            <td>${new Date(student.createdAt).toLocaleDateString()}</td>
                                            <td>
                                                <button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem;" 
                                                        onclick="renderResetAttemptModal('${student.uid}', '${student.displayName}')">
                                                    <i class="fas fa-undo"></i> Reset Attempt
                                                </button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        ` : `
                            <div style="text-align: center; padding: 40px; color: var(--gray);">
                                <h3>No Students Registered</h3>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Students</h2><p>${e.message}</p></div></div>`;
                showAlert('Error loading student list.', 'error');
            }
        }

        async function renderResetAttemptModal(studentId, studentName) {
            try {
                const quizzes = await apiManager.getQuizzesByInstructor(apiManager.getCurrentUser().uid);

                let quizOptionsHtml = quizzes.map(quiz => {
                    return `<option value="${quiz.id}">
                                ${quiz.title}
                            </option>`;
                }).join('');

                document.getElementById('resetModalContent').innerHTML = `
                    <p style="margin-bottom: 20px;">Select a quiz to clear the attempt for <strong>${studentName}</strong>. This will allow the student to take the quiz again. (Note: Only quizzes created by *you* are shown.)</p>
                    <div class="form-group">
                        <label for="quizToReset">Select Quiz</label>
                        <select id="quizToReset" class="form-control" required>
                            <option value="">-- Select Quiz --</option>
                            ${quizOptionsHtml}
                        </select>
                    </div>
                    <div style="text-align: right; margin-top: 20px;">
                        <button class="btn-card btn-danger" onclick="resetStudentAttempt('${studentId}', '${studentName}')">
                            <i class="fas fa-eraser"></i> Reset Attempt
                        </button>
                    </div>
                `;
                openModal('resetModal');

            } catch (e) {
                showAlert('Error loading reset attempt data: ' + e.message, 'error');
            }
        }

        async function resetStudentAttempt(studentId, studentName) {
            const quizSelect = document.getElementById('quizToReset');
            const quizId = quizSelect.value;

            if (!quizId) {
                showAlert('Please select a quiz to reset.', 'error');
                return;
            }

            const quizTitle = quizSelect.options[quizSelect.selectedIndex].text.trim();

            if (confirm(`Are you sure you want to reset the attempt for "${quizTitle}" by ${studentName}? The student's score will be deleted.`)) {
                try {
                    const result = await apiManager.resetStudentAttempt(studentId, quizId);

                    if (result.success && result.count > 0) {
                        closeModal('resetModal');
                        showAlert(`Attempt for "${quizTitle}" by ${studentName} reset successfully. Student can now retake.`, 'success');
                        renderViewStudents();
                    } else if (result.success && result.count === 0) {
                        closeModal('resetModal');
                        showAlert(`No score found to delete for "${quizTitle}" by ${studentName}.`, 'warning');
                        renderViewStudents();
                    } else {
                        throw new Error(result.error || "Reset failed due to unknown server issue.");
                    }
                } catch (e) {
                    showAlert(e.message, 'error');
                }
            }
        }

        async function renderViewScores() {
            try {
                const currentUser = apiManager.getCurrentUser();
                const quizzes = await apiManager.getQuizzesByInstructor(currentUser.uid);

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Quiz Submissions</h1>
                        <p class="dashboard-subtitle">Select a quiz to view and grade student submissions.</p>
                        <button class="btn-card btn-secondary" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </button>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Your Quizzes</h2>
                        ${quizzes.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Questions</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${quizzes.map(quiz => `
                                        <tr>
                                            <td><strong>${quiz.title}</strong></td>
                                            <td>${quiz.questionsCount || 0}</td>
                                            <td>${quiz.timeLimit} ${quiz.timeType === 'overall' ? 'min' : 'sec/q'}</td>
                                            <td><span class="badge ${quiz.status === 'active' ? 'badge-success' : 'badge-warning'}">${quiz.status}</span></td>
                                            <td>
                                                <button class="btn-card" onclick="renderQuizSubmissionView('${quiz.id}', '${quiz.title}')">
                                                    <i class="fas fa-list-ul"></i> View Submissions
                                                </button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        ` : `
                            <div style="text-align: center; padding: 40px; color: var(--gray);">
                                <h3>No Quizzes Available</h3>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Score List</h2><p>${e.message}</p></div></div>`;
                showAlert('Error loading scores list.', 'error');
            }
        }

        async function renderQuizSubmissionView(quizId, quizTitle) {
            try {
                const scores = await apiManager.getScoresByQuiz(quizId);
                const quiz = await apiManager.getQuizById(quizId);

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Submissions: ${quizTitle}</h1>
                        <p class="dashboard-subtitle">Review, grade, and release scores for this quiz. (Total Points: ${quiz.questionsList.reduce((sum, q) => sum + parseInt(q.points), 0)})</p>
                        <button class="btn-card btn-secondary" style="margin-top: 15px;" onclick="showView('viewScores')">
                            <i class="fas fa-arrow-left"></i> Back to Quizzes
                        </button>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Student Submissions (${scores.length})</h2>
                        ${scores.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Score</th>
                                        <th>Percentage</th>
                                        <th>Submitted</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${scores.map(score => {
                    const percentage = Math.round(score.score / score.total * 100);

                    let releaseAction = '';
                    if (score.releaseStatus === 'pending') {
                        releaseAction = `
                                                <button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" 
                                                        onclick="releaseStudentScore('${score.id}', '${quizId}', '${quizTitle}')">
                                                    <i class="fas fa-share-square"></i> Release Score
                                                </button>
                                            `;
                    }

                    return `
                                        <tr>
                                            <td><strong>${score.studentName}</strong></td>
                                            <td>${score.releaseStatus === 'released' ? `${score.score}/${score.total}` : 'Pending'}</td>
                                            <td>${score.releaseStatus === 'released' ? `${percentage}%` : 'N/A'}</td>
                                            <td>${new Date(score.submittedAt).toLocaleDateString()}</td>
                                            <td><span class="badge ${score.releaseStatus === 'released' ? 'badge-success' : 'badge-score-pending'}">${score.releaseStatus}</span></td>
                                            <td>
                                                <button class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; margin-right: 5px;" 
                                                        onclick="viewStudentAnswers('${score.id}', '${quizId}')">
                                                    <i class="fas fa-eye"></i> Review & Grade
                                                </button>
                                                ${releaseAction}
                                            </td>
                                        </tr>
                                        `;
                }).join('')}
                                </tbody>
                            </table>
                        ` : `
                            <div style="text-align: center; padding: 40px; color: var(--gray);">
                                <h3>No submissions yet for this quiz.</h3>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Submissions</h2><p>${e.message}</p></div></div>`;
                showAlert('Error loading submissions.', 'error');
            }
        }

        async function viewStudentAnswers(scoreId, quizId) {
            try {
                const scoreEntry = await apiManager.getScoreById(scoreId);
                const quiz = await apiManager.getQuizById(quizId);

                if (!scoreEntry.studentAnswers) {
                    showAlert('No detailed answers found for this submission.', 'error');
                    return;
                }

                const totalPoints = quiz.questionsList.reduce((sum, q) => sum + parseInt(q.points), 0);


                let contentHtml = `
                    <p style="margin-bottom: 20px;"><strong>Student:</strong> ${scoreEntry.studentName}<br>
                    <strong>Quiz:</strong> ${quiz.title}<br>
                    <strong>Current Score:</strong> ${scoreEntry.score}/${scoreEntry.total} (${scoreEntry.releaseStatus})</p>
                    <form id="gradingForm">
                `;

                quiz.questionsList.forEach((q, index) => {
                    const questionIdInQuiz = q.questionIdInQuiz;
                    const studentAnswer = scoreEntry.studentAnswers[questionIdInQuiz];
                    const qPoints = parseInt(q.points);

                    let answerDisplay = '';
                    let scoreInput = '';
                    let isEssay = q.type === 'essay';

                    if (isEssay) {
                        let initialEssayGrade = 0;

                        scoreInput = `
                            <div class="form-group" style="margin-top: 15px;">
                                <label for="grade-${q.id}">Manual Score (Max: ${qPoints})</label>
                                <input type="number" id="grade-${q.id}" data-max="${qPoints}" data-type="essay" class="form-control" 
                                       value="${initialEssayGrade}" min="0" max="${qPoints}" style="width: 150px; display: inline;">
                            </div>
                        `;
                    }

                    if (q.type === 'multiple' || q.type === 'truefalse') {
                        const isCorrect = studentAnswer === q.correctAnswer;
                        const color = isCorrect ? 'var(--success)' : 'var(--danger)';
                        answerDisplay = `
                            <p><strong>Submitted:</strong> ${studentAnswer || 'N/A'}</p>
                            <p><strong>Correct:</strong> ${q.correctAnswer}</p>
                            <p style="color: ${color}; font-weight: bold;">Status: ${isCorrect ? 'Correct' : 'Incorrect'} (${isCorrect ? qPoints : 0} pts)</p>
                        `;
                    } else if (isEssay) {
                        answerDisplay = `
                            <p><strong>Submitted Answer:</strong></p>
                            <textarea class="form-control" rows="5" disabled style="background-color: #fff; white-space: pre-wrap;">${studentAnswer || 'No Answer'}</textarea>
                            ${scoreInput}
                        `;
                    }

                    contentHtml += `
                        <div class="card" data-question-id="${q.id}" style="margin-bottom: 15px; border-left-color: ${isEssay ? 'var(--warning)' : 'var(--primary)'}">
                            <p><strong>Q${index + 1} (${qPoints} pts):</strong> ${q.text}</p>
                            <div class="answer-review-box">
                                ${answerDisplay}
                            </div>
                        </div>
                    `;
                });

                contentHtml += `</form>
                    <div style="text-align: right; margin-top: 20px;">
                        <button class="btn-card btn-success" onclick="saveManualGrade('${scoreId}', '${quizId}')">
                            <i class="fas fa-save"></i> Save Grade & Release Score
                        </button>
                    </div>
                `;

                document.getElementById('reviewModalContent').innerHTML = contentHtml;
                openModal('reviewModal');

            } catch (error) {
                showAlert(`Error fetching submission details: ${error.message}`, 'error');
            }
        }

        async function saveManualGrade(scoreId, quizId) {
            try {
                const scoreEntry = await apiManager.getScoreById(scoreId);
                const quiz = await apiManager.getQuizById(quizId);

                let newTotalScore = 0;

                // 1. Calculate auto-graded part (M/C and T/F) - re-calculate to ensure accuracy
                quiz.questionsList.filter(q => q.type !== 'essay').forEach(q => {
                    const studentAnswer = scoreEntry.studentAnswers[q.questionIdInQuiz];
                    if (studentAnswer === q.correctAnswer) {
                        newTotalScore += parseInt(q.points);
                    }
                });

                // 2. Add manually graded essay parts
                let essayPoints = 0;
                quiz.questionsList.filter(q => q.type === 'essay').forEach(q => {
                    const scoreInput = document.getElementById(`grade-${q.id}`);
                    if (scoreInput) {
                        let maxPoints = parseInt(scoreInput.dataset.max);
                        let manualScore = parseInt(scoreInput.value) || 0;
                        manualScore = Math.min(Math.max(0, manualScore), maxPoints);
                        essayPoints += manualScore;
                    }
                });

                newTotalScore += essayPoints;

                const updates = {
                    score: newTotalScore,
                    releaseStatus: 'released'
                };

                await apiManager.updateScore(scoreId, updates);
                closeModal('reviewModal');
                showAlert(`Score updated to ${newTotalScore}/${scoreEntry.total} and released successfully!`, 'success');
                renderQuizSubmissionView(quizId, quiz.title);

            } catch (error) {
                showAlert(`Error saving grade: ${error.message}`, 'error');
            }
        }

        async function releaseStudentScore(scoreId, quizId, quizTitle) {
            if (confirm('Are you sure you want to release this score to the student?')) {
                try {
                    const scoreEntry = await apiManager.getScoreById(scoreId);

                    // If the current score is pending, it means manual grading is required.
                    // We must force the release status to 'released'.
                    const updates = { score: scoreEntry.score, releaseStatus: 'released' };
                    await apiManager.updateScore(scoreId, updates);
                    showAlert('Score successfully released to student.', 'success');

                    renderQuizSubmissionView(quizId, quizTitle);

                } catch (error) {
                    showAlert(error.message, 'error');
                }
            }
        }
    </script>
</body>

</html>
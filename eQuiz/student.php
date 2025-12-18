<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eQuiz Platform - Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* FULL CSS BLOCK RESTORED (UNCHANGED DESIGN) */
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

        .form-control {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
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

        .btn-secondary {
            background-color: var(--secondary);
        }

        .btn-success {
            background-color: var(--success);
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

        .badge-score-pending {
            background-color: rgba(255, 165, 0, 0.2);
            color: orange;
        }

        .badge-danger {
            background-color: rgba(230, 57, 70, 0.2);
            color: var(--danger);
        }

        /* Quiz Taking */
        .quiz-container {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .quiz-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light-gray);
        }

        .quiz-timer {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--warning);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .question-box {
            display: block;
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 8px;
            background-color: rgba(67, 97, 238, 0.05);
        }

        .option {
            display: block;
            margin-bottom: 15px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            border: 1px solid var(--light-gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .quiz-controls {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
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

        /* Answer Review Modal */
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

        .review-question {
            background-color: var(--light-gray);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary);
        }

        .correct-answer {
            color: var(--success);
            font-weight: bold;
        }

        .wrong-answer {
            color: var(--danger);
            font-weight: bold;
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

    <div class="modal" id="answersModal">
        <div class="modal-content">
            <i class="fas fa-times close-modal" onclick="closeModal('answersModal')"></i>
            <h2 class="modal-title">Quiz Answers Review</h2>
            <div id="answersModalContent">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn-card" onclick="closeModal('answersModal')">Close</button>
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
                // Add timestamp to prevent browser caching of scores
                const separator = resource.includes('?') ? '&' : '?';
                const url = `${this.API_URL}/${resource}${separator}t=${new Date().getTime()}`;

                const response = await fetch(url, {
                    method: options.method || 'GET',
                    headers: { 'Content-Type': 'application/json', ...options.headers },
                    body: options.body ? JSON.stringify(options.body) : null
                });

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

            async signOut() {
                sessionStorage.removeItem('equiz_currentUser');
                this.currentUser = null;
                await this.fetchAPI('auth', { method: 'POST', body: { action: 'signout' } });
                window.location.href = 'index.php';
            }

            getCurrentUser() { return this.currentUser; }

            async getAvailableQuizzesForStudent() {
                return this.fetchAPI('quizzes?action=available');
            }

            async getScoresByStudent(studentId) {
                // Ensure we handle empty arrays gracefully
                try {
                    const result = await this.fetchAPI(`scores?studentId=${studentId}`);
                    return Array.isArray(result) ? result : [];
                } catch (e) {
                    console.error("Error fetching scores:", e);
                    return [];
                }
            }

            async getScoreById(scoreId) {
                return this.fetchAPI(`scores?scoreId=${scoreId}`);
            }

            async getQuizById(quizId) {
                return this.fetchAPI(`quizzes?quizId=${quizId}`);
            }

            async submitQuizScore(quizId, scoreData) {
                return this.fetchAPI('scores', { method: 'POST', body: { action: 'submit', data: scoreData } });
            }
        }

        // ==============================================
        // APPLICATION STATE & INITIALIZATION
        // ==============================================
        const apiManager = new APIManager();
        let currentView = 'dashboard';
        let quizTimerInterval = null;
        let isQuizInProgress = false;

        // Student Quiz State
        let activeQuiz = null;
        let currentQuestionIndex = 0;
        let studentAnswers = {};

        // Feature 5 specific state
        let questionTimerSeconds = 0;
        let totalTimeRemaining = 0;

        // DOM elements
        let mainContent, mainNav, userInfo, alertContainer;

        // Redirect to login if not authenticated or wrong role
        if (!apiManager.getCurrentUser() || apiManager.getCurrentUser().role !== 'student') {
            window.location.href = 'index.php';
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

            if (quizTimerInterval) {
                clearInterval(quizTimerInterval);
                quizTimerInterval = null;
            }

            if (isQuizInProgress) {
                mainNav.innerHTML = '<ul><li><a href="#" style="color: var(--gray); cursor: default;">Quiz in Progress</a></li></ul>';
                userInfo.innerHTML = `<div class="user-role">${currentUser.role}</div><div>${currentUser.displayName}</div>`;
                return;
            }

            mainNav.innerHTML = `
                <ul>
                    <li><a href="#" onclick="showView('dashboard')">Dashboard</a></li>
                    <li><a href="#" onclick="showView('availableQuizzes')">Quizzes</a></li>
                    <li><a href="#" onclick="showView('myScores')">My Scores</a></li>
                    <li><a href="#" onclick="showView('quizHistory')">History</a></li>
                    <li><a href="#" onclick="showView('profile')">Profile</a></li>
                </ul>
            `;

            userInfo.innerHTML = `
                <div class="user-role">Student</div>
                <div>${currentUser.displayName}</div>
                <button class="btn-logout" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
            `;

            if (currentView === 'dashboard') {
                renderStudentDashboard();
            } else if (currentView === 'availableQuizzes') {
                renderAvailableQuizzes();
            } else if (currentView === 'myScores') {
                renderMyScores();
            } else if (currentView === 'quizHistory') {
                renderQuizHistory();
            } else if (currentView === 'profile') {
                renderProfile();
            }
        }

        function showView(viewName) {
            currentView = viewName;
            updateUI();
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
        // STUDENT CORE FUNCTIONS
        // ==============================================

        async function renderStudentDashboard() {
            try {
                const currentUser = apiManager.getCurrentUser();
                // Parallel fetch for speed and accuracy
                const [availableQuizzes, myScores] = await Promise.all([
                    apiManager.getAvailableQuizzesForStudent(),
                    apiManager.getScoresByStudent(currentUser.uid)
                ]);

                // Ensure data is array
                const scores = Array.isArray(myScores) ? myScores : [];
                
                // Filter out quizzes that are already taken from the "count" in the card
                const takenQuizIds = scores.map(s => String(s.quizId));
                const pendingQuizzesCount = availableQuizzes.filter(q => !takenQuizIds.includes(String(q.id))).length;

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Student Dashboard</h1>
                        <p class="dashboard-subtitle">Welcome, ${currentUser.displayName}</p>
                    </div>
                    
                    <div class="cards-container">
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-pencil-alt"></i>
                            </div>
                            <h3 class="card-title">Available Quizzes</h3>
                            <p class="card-desc">${pendingQuizzesCount} quizzes waiting</p>
                            <button class="btn-card" onclick="showView('availableQuizzes')">
                                <i class="fas fa-list"></i> View Quizzes
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="card-title">My Scores</h3>
                            <p class="card-desc">${scores.length} completed quizzes</p>
                            <button class="btn-card btn-success" onclick="showView('myScores')">
                                <i class="fas fa-chart-bar"></i> View Scores
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <h3 class="card-title">Quiz History</h3>
                            <p class="card-desc">Review your previous attempts</p>
                            <button class="btn-card btn-secondary" onclick="showView('quizHistory')">
                                <i class="fas fa-history"></i> View History
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-icon">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h3 class="card-title">My Profile</h3>
                            <p class="card-desc">Update your information</p>
                            <button class="btn-card" onclick="showView('profile')">
                                <i class="fas fa-user-edit"></i> Edit Profile
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Available Quizzes</h2>
                        ${availableQuizzes.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Quiz Title</th>
                                        <th>Instructor</th>
                                        <th>Questions</th>
                                        <th>Time Limit</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${availableQuizzes.slice(0, 5).map(quiz => {
                                        // STRICT One-Take Limit Logic: Ensure IDs are strings for comparison
                                        const hasTaken = scores.some(score => String(score.quizId) === String(quiz.id));
                                        
                                        const actionButton = hasTaken
                                            ? `<span class="badge badge-danger">Attempt Taken</span>`
                                            : `<button class="btn-card" style="padding: 5px 10px; font-size: 0.8rem;" onclick="takeQuiz('${quiz.id}')">
                                                    <i class="fas fa-play-circle"></i> Take Quiz
                                                </button>`;

                                        return `
                                            <tr>
                                                <td><strong>${quiz.title}</strong></td>
                                                <td>${quiz.instructorName}</td>
                                                <td>${quiz.questionsCount || 0}</td>
                                                <td>${quiz.timeLimit} ${quiz.timeType === 'overall' ? 'min' : 'sec/q'}</td>
                                                <td>${actionButton}</td>
                                            </tr>
                                        `;
                                    }).join('')}
                                </tbody>
                            </table>
                        ` : `
                            <div style="text-align: center; padding: 20px; color: var(--gray);">
                                <p>No available quizzes at the moment</p>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                console.error(e);
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Dashboard</h2><p>Data fetch failed. Try logging out and back in.</p></div></div>`;
                showAlert('Error loading student data.', 'error');
            }
        }

        async function renderAvailableQuizzes() {
            try {
                const currentUser = apiManager.getCurrentUser();
                const [availableQuizzes, myScores] = await Promise.all([
                    apiManager.getAvailableQuizzesForStudent(),
                    apiManager.getScoresByStudent(currentUser.uid)
                ]);

                 const scores = Array.isArray(myScores) ? myScores : [];

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Available Quizzes</h1>
                        <p class="dashboard-subtitle">Take quizzes assigned by your instructors</p>
                        <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </button>
                    </div>
                    
                    <div class="cards-container">
                        ${availableQuizzes.length > 0 ? availableQuizzes.map(quiz => {
                            // STRICT One-Take Limit Logic
                            const hasTaken = scores.some(score => String(score.quizId) === String(quiz.id));
                            
                            let actionHtml = hasTaken 
                                ? `<p class="badge badge-danger" style="margin-top:10px;">Attempt Taken</p>`
                                : `<button class="btn-card" onclick="takeQuiz('${quiz.id}')">
                                        <i class="fas fa-play-circle"></i> Take Quiz
                                   </button>`;

                            return `
                                <div class="card">
                                    <div class="card-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <h3 class="card-title">${quiz.title}</h3>
                                    <p class="card-desc">
                                        <strong>Instructor:</strong> ${quiz.instructorName}<br>
                                        <strong>Questions:</strong> ${quiz.questionsCount || 0}<br>
                                        <strong>Time:</strong> ${quiz.timeLimit} ${quiz.timeType === 'overall' ? 'minutes' : 'seconds per question'}
                                    </p>
                                    ${actionHtml}
                                </div>
                            `;
                        }).join('') : `
                            <div class="card" style="text-align: center; padding: 40px;">
                                <div class="card-icon" style="margin: 0 auto 20px;">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <h3 class="card-title">No Quizzes Available</h3>
                                <p class="card-desc">Check back later for new quizzes from your instructors</p>
                            </div>
                        `}
                    </div>
                `;
            } catch (e) {
                mainContent.innerHTML = `<div class="auth-container"><div class="auth-card"><h2>Error Loading Quizzes</h2><p>Data fetch failed. ${e.message}</p></div></div>`;
                showAlert('Error loading quiz data.', 'error');
            }
        }

        // Timer utilities
        function resetQuestionTimer() {
            if (quizTimerInterval) {
                clearInterval(quizTimerInterval);
                quizTimerInterval = null;
            }
        }

        function startQuestionTimer() {
            resetQuestionTimer();
            let timer = questionTimerSeconds;
            const timerElement = document.getElementById('timer');
            if (!timerElement) return;

            quizTimerInterval = setInterval(function () {
                let minutes = parseInt(totalTimeRemaining / 60, 10);
                let seconds = parseInt(totalTimeRemaining % 60, 10);
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                timerElement.innerHTML = `Question: ${timer}s | Total: ${minutes}:${seconds}`;

                timer--;
                totalTimeRemaining--;

                if (timer < 0) {
                    clearInterval(quizTimerInterval);
                    timerElement.textContent = "Time's up for this question!";
                    showAlert("Question time's up! Moving to next question...", 'warning');

                    if (currentQuestionIndex < activeQuiz.questionsList.length - 1) {
                        explicitSaveAnswer();
                        navigateQuestion(currentQuestionIndex + 1);
                    } else {
                        submitQuizScore(activeQuiz.id, activeQuiz.title);
                    }
                }

                if (totalTimeRemaining < 0) {
                    clearInterval(quizTimerInterval);
                    showAlert("Overall Time's up! Submitting your quiz...", 'error');
                    submitQuizScore(activeQuiz.id, activeQuiz.title);
                }
            }, 1000);
        }

        function startOverallQuizTimer(duration) {
            let timer = duration;
            const timerElement = document.getElementById('timer');
            if (!timerElement) return;
            if (quizTimerInterval) clearInterval(quizTimerInterval);

            quizTimerInterval = setInterval(function () {
                totalTimeRemaining = timer;
                let minutes = parseInt(timer / 60, 10);
                let seconds = parseInt(timer % 60, 10);
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                timerElement.textContent = `Overall: ${minutes}:${seconds}`;

                if (--timer < 0) {
                    clearInterval(quizTimerInterval);
                    showAlert("Time's up! Submitting your quiz...", 'error');
                    submitQuizScore(activeQuiz.id, activeQuiz.title);
                }
            }, 1000);
        }

        // Render a single question interface
        function renderQuestion(quiz, question, index) {
            if (quiz.timeType !== 'overall') {
                resetQuestionTimer();
                questionTimerSeconds = parseInt(quiz.timeLimit);
                startQuestionTimer();
            } else if (index === 0 && quiz.timeType === 'overall') {
                startOverallQuizTimer(totalTimeRemaining);
            }

            let optionsHtml = '';
            const questionUniqueId = question.questionIdInQuiz;
            const questionPoints = parseInt(question.points);

            if (question.type === 'multiple') {
                const optionsToRender = question.shuffledOptions || question.options.map((opt, i) => ({
                    text: opt,
                    originalKey: String.fromCharCode(65 + i)
                }));

                optionsHtml = `
                    ${optionsToRender.map((optObj) => {
                        const isChecked = studentAnswers[questionUniqueId] === optObj.originalKey;
                        return `
                                <label class="option">
                                    <input type="radio" name="answer-${questionUniqueId}" value="${optObj.originalKey}" 
                                        ${isChecked ? 'checked' : ''} onchange="saveAnswer('${questionUniqueId}', this.value)">
                                    ${optObj.text}
                                </label>
                            `;
                    }).join('')}
                `;
            } else if (question.type === 'truefalse') {
                optionsHtml = `
                    <label class="option">
                        <input type="radio" name="answer-${questionUniqueId}" value="True" 
                            ${studentAnswers[questionUniqueId] === 'True' ? 'checked' : ''} onchange="saveAnswer('${questionUniqueId}', this.value)">
                        True
                    </label>
                    <label class="option">
                        <input type="radio" name="answer-${questionUniqueId}" value="False" 
                            ${studentAnswers[questionUniqueId] === 'False' ? 'checked' : ''} onchange="saveAnswer('${questionUniqueId}', this.value)">
                        False
                    </label>
                `;
            } else if (question.type === 'essay') {
                optionsHtml = `
                    <div class="form-group" style="margin-bottom: 0;">
                        <textarea id="essay-input-${questionUniqueId}" class="form-control" rows="5" 
                                onkeyup="saveAnswer('${questionUniqueId}', this.value)" placeholder="Type your answer here...">${studentAnswers[questionUniqueId] || ''}</textarea>
                    </div>
                `;
            }

            const totalQuestions = quiz.questionsList.length;

            return `
                <div class="question-box">
                    <p class="question-text"><strong>Question ${index + 1} of ${totalQuestions} (${questionPoints} Points):</strong> ${question.text}</p>
                    <div class="options-group">
                        ${optionsHtml}
                    </div>
                </div>
                <div class="quiz-controls">
                    ${index > 0 ? `<button class="btn-card btn-secondary" onclick="navigateQuestion(${index - 1})">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>` : '<span></span>'}
                    
                    ${index < totalQuestions - 1 ? `<button class="btn-card" onclick="navigateQuestion(${index + 1})">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>` : `<button class="btn-card btn-success" onclick="confirmSubmission()">
                        <i class="fas fa-paper-plane"></i> Submit Quiz
                    </button>`}
                </div>
            `;
        }

        function explicitSaveAnswer() {
            if (!activeQuiz) return;
            const currentQuestion = activeQuiz.questionsList[currentQuestionIndex];
            const questionUniqueId = currentQuestion.questionIdInQuiz;
            if (currentQuestion.type === 'essay') {
                const essayInput = document.getElementById(`essay-input-${questionUniqueId}`);
                if (essayInput) saveAnswer(questionUniqueId, essayInput.value);
            }
        }

        function navigateQuestion(index) {
            explicitSaveAnswer();
            if (activeQuiz && activeQuiz.questionsList[index]) {
                currentQuestionIndex = index;
                const quizInterface = document.getElementById('main-content');
                if (quizInterface.querySelector('#quiz-interface')) {
                    quizInterface.querySelector('#quiz-interface').innerHTML = renderQuestion(activeQuiz, activeQuiz.questionsList[index], index);
                }
            }
        }

        function saveAnswer(questionId, value) {
            studentAnswers[questionId] = value;
        }

        async function takeQuiz(quizId) {
            try {
                const currentUser = apiManager.getCurrentUser();
                
                // --- STRICT Double Check ---
                // Fetch fresh scores to ensure the user hasn't just taken it
                const myScores = await apiManager.getScoresByStudent(currentUser.uid);
                if (myScores.some(score => String(score.quizId) === String(quizId))) {
                    showAlert('You have already taken this quiz. Refreshing dashboard...', 'error');
                    setTimeout(() => showView('dashboard'), 2000);
                    return;
                }

                const quiz = await apiManager.getQuizById(quizId);
                isQuizInProgress = true;
                quiz.timeLimit = parseInt(quiz.timeLimit);
                quiz.questionsList = quiz.questionsList.map(q => ({ ...q, points: parseInt(q.points) }));

                // Randomization
                if (quiz.randomize === 'yes') {
                    quiz.questionsList = shuffleArray([...quiz.questionsList]);
                    quiz.questionsList.forEach(q => {
                        if (q.type === 'multiple' && q.options) {
                            let optionsWithKeys = q.options.map((text, index) => ({
                                text: text,
                                originalKey: String.fromCharCode(65 + index)
                            }));
                            q.shuffledOptions = shuffleArray(optionsWithKeys);
                        }
                    });
                } else {
                    quiz.questionsList.forEach(q => {
                        if (q.type === 'multiple' && q.options) {
                            q.shuffledOptions = q.options.map((text, index) => ({
                                text: text,
                                originalKey: String.fromCharCode(65 + index)
                            }));
                        }
                    });
                }

                activeQuiz = quiz;
                currentQuestionIndex = 0;
                studentAnswers = {};
                updateUI();

                mainContent.innerHTML = `
                    <div class="quiz-container">
                        <div class="quiz-header">
                            <div>
                                <h1 class="dashboard-title">${quiz.title}</h1>
                                <p>${quiz.description}</p>
                            </div>
                            <div class="quiz-timer">
                                <i class="fas fa-clock"></i> 
                                <span id="timer">Loading...</span>
                            </div>
                        </div>
                        <div id="quiz-interface"></div>
                    </div>
                `;

                if (quiz.timeType === 'overall') {
                    totalTimeRemaining = quiz.timeLimit * 60;
                } else {
                    totalTimeRemaining = quiz.timeLimit * quiz.questionsList.length;
                }

                mainContent.querySelector('#quiz-interface').innerHTML = renderQuestion(activeQuiz, activeQuiz.questionsList[0], 0);

            } catch (error) {
                isQuizInProgress = false;
                updateUI();
                showAlert(`Error: ${error.message}`, 'error');
            }
        }

        function confirmSubmission() {
            explicitSaveAnswer();
            if (confirm('Are you sure you want to submit?')) {
                submitQuizScore(activeQuiz.id, activeQuiz.title);
            }
        }

        async function submitQuizScore(quizId, quizTitle) {
            if (quizTimerInterval) clearInterval(quizTimerInterval);

            try {
                let score = 0;
                let total = 0;
                const releasePolicy = activeQuiz.scoreRelease || 'instant';
                let releaseStatus = releasePolicy === 'instant' ? 'released' : 'pending';

                for (const question of activeQuiz.questionsList) {
                    const qPoints = parseInt(question.points);
                    total += qPoints;
                    const studentAnswer = studentAnswers[question.questionIdInQuiz];
                    if (question.type !== 'essay' && studentAnswer === question.correctAnswer) {
                        score += qPoints;
                    } else if (question.type === 'essay') {
                        releaseStatus = 'pending';
                    }
                }

                await apiManager.submitQuizScore(quizId, {
                    score, total, quizId, quizTitle, releaseStatus,
                    studentAnswers: studentAnswers
                });

                isQuizInProgress = false;
                activeQuiz = null;
                showAlert('Quiz submitted successfully!', 'success');
                showView('dashboard');
            } catch (error) {
                showAlert(error.message, 'error');
                showView('dashboard');
            }
        }

        async function renderMyScores() {
            try {
                const currentUser = apiManager.getCurrentUser();
                const myScores = await apiManager.getScoresByStudent(currentUser.uid);
                const scores = Array.isArray(myScores) ? myScores : [];

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">My Scores</h1>
                        <p class="dashboard-subtitle">Track your performance</p>
                        <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Quiz Results</h2>
                        ${scores.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Quiz</th>
                                        <th>Score</th>
                                        <th>Percentage</th>
                                        <th>Status</th>
                                        <th>Review</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${scores.map(score => {
                                        const isReleased = score.releaseStatus === 'released';
                                        let scoreDisplay = isReleased ? `${score.score}/${score.total}` : 'Pending';
                                        let badgeClass = isReleased ? 'badge-success' : 'badge-score-pending';
                                        
                                        // Robust Fallback for Title
                                        const quizTitle = score.quizTitle || score.quizTitleFromQuiz || ("Quiz #" + score.quizId);

                                        let reviewBtn = (isReleased && score.viewAnswers === 'yes') 
                                            ? `<button class="btn-card btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;" 
                                                       onclick="viewStudentAnswersReview('${score.id}')">View</button>`
                                            : `<small style="color:var(--gray)">N/A</small>`;

                                        return `
                                            <tr>
                                                <td>${quizTitle}</td>
                                                <td>${scoreDisplay}</td>
                                                <td>${isReleased ? Math.round(score.score/score.total*100)+'%' : 'N/A'}</td>
                                                <td><span class="badge ${badgeClass}">${score.releaseStatus}</span></td>
                                                <td>${reviewBtn}</td>
                                            </tr>
                                        `;
                                    }).join('')}
                                </tbody>
                            </table>
                        ` : '<p style="text-align:center; padding:20px;">No scores yet.</p>'}
                    </div>
                `;
            } catch (e) { showAlert(e.message, 'error'); }
        }

        async function renderQuizHistory() {
            try {
                const currentUser = apiManager.getCurrentUser();
                const myScores = await apiManager.getScoresByStudent(currentUser.uid);
                const scores = Array.isArray(myScores) ? myScores : [];

                mainContent.innerHTML = `
                    <div class="dashboard-header">
                        <h1 class="dashboard-title">Quiz History</h1>
                        <p class="dashboard-subtitle">Your past attempts log</p>
                        <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                    </div>
                    
                    <div class="table-container">
                        <h2 class="section-title">Attempt Log</h2>
                        ${scores.length > 0 ? `
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Quiz Title</th>
                                        <th>Score</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${scores.map(score => {
                                        // Handle potential date issues
                                        const dateStr = score.submittedAt ? new Date(score.submittedAt).toLocaleString() : 'Just now';
                                        // Robust Fallback
                                        const quizTitle = score.quizTitle || score.quizTitleFromQuiz || ("Quiz #" + score.quizId);
                                        
                                        return `
                                        <tr>
                                            <td>${dateStr}</td>
                                            <td><strong>${quizTitle}</strong></td>
                                            <td>${score.releaseStatus === 'released' ? score.score + '/' + score.total : 'Pending'}</td>
                                            <td><span class="badge ${score.releaseStatus === 'released' ? 'badge-success' : 'badge-score-pending'}">${score.releaseStatus}</span></td>
                                        </tr>
                                    `}).join('')}
                                </tbody>
                            </table>
                        ` : '<p style="text-align:center; padding:20px;">No history found.</p>'}
                    </div>
                `;
            } catch (e) { showAlert(e.message, 'error'); }
        }

        async function viewStudentAnswersReview(scoreId) {
            try {
                const scoreEntry = await apiManager.getScoreById(scoreId);
                const quiz = await apiManager.getQuizById(scoreEntry.quizId);
                let contentHtml = `<p><strong>Quiz:</strong> ${quiz.title}</p><hr style="margin-bottom: 20px;">`;

                quiz.questionsList.forEach((q, index) => {
                    const studentAnswer = scoreEntry.studentAnswers[q.questionIdInQuiz];
                    const isCorrect = studentAnswer === q.correctAnswer;
                    const statusClass = isCorrect ? 'correct-answer' : 'wrong-answer';

                    contentHtml += `
                        <div class="review-question">
                            <p><strong>Q${index + 1}:</strong> ${q.text}</p>
                            <p>Your Answer: <span class="${statusClass}">${studentAnswer || 'No Answer'}</span></p>
                            <p>Correct Answer: <span class="correct-answer">${q.correctAnswer || 'Manual Grading'}</span></p>
                        </div>
                    `;
                });

                document.getElementById('answersModalContent').innerHTML = contentHtml;
                openModal('answersModal');
            } catch (error) { showAlert(error.message, 'error'); }
        }

        function renderProfile() {
            const currentUser = apiManager.getCurrentUser();
            mainContent.innerHTML = `
                <div class="dashboard-header">
                    <h1 class="dashboard-title">My Profile</h1>
                    <button class="btn-card" style="margin-top: 15px;" onclick="showView('dashboard')">Back</button>
                </div>
                <div class="quiz-container">
                    <form id="profileForm">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" class="form-control" value="${currentUser.displayName}" disabled>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="${currentUser.email}" disabled>
                        </div>
                        <button type="button" class="btn-auth" onclick="showAlert('Profile update not available in this demo.', 'warning')">Update Profile</button>
                    </form>
                </div>
            `;
        }
    </script>
</body>

</html>
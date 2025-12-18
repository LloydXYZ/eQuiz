<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eQuiz Platform - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* FULL CSS BLOCK (UNCHANGED) */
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

        /* Auth Pages */
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .auth-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            text-align: center;
        }

        .auth-title {
            color: var(--primary);
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .auth-switch {
            margin-top: 25px;
            color: var(--gray);
        }

        .auth-switch a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .auth-switch a:hover {
            text-decoration: underline;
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

        .role-selector {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .role-btn {
            flex: 1;
            padding: 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            background-color: white;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 1rem;
        }

        .role-btn.active {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .role-btn i {
            display: block;
            font-size: 2rem;
            margin-bottom: 10px;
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
    <div id="alert-container" style="position: fixed; top: 20px; right: 20px; z-index: 1001; width: 300px;"></div>

    <main class="container" id="main-content">
    </main>

    <script>
        // ==============================================
        // UTILITY FUNCTIONS (SHARED)
        // ==============================================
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

        // ==============================================
        // API MANAGER
        // ==============================================
        class APIManager {
            constructor() {
                this.API_URL = 'api.php';
                this.currentUser = JSON.parse(sessionStorage.getItem('equiz_currentUser')) || null;
            }

            async fetchAPI(resource, options = {}) {
                const response = await fetch(`${this.API_URL}/${resource}`, {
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

            async signUp(email, password, displayName, role) {
                const result = await this.fetchAPI('auth', {
                    method: 'POST',
                    body: { action: 'signup', email, password, displayName, role }
                });
                return result;
            }

            async signIn(email, password) {
                const result = await this.fetchAPI('auth', {
                    method: 'POST',
                    body: { action: 'signin', email, password }
                });

                // On success, store the user info client-side
                this.currentUser = result.user;
                sessionStorage.setItem('equiz_currentUser', JSON.stringify(this.currentUser));
                return result;
            }

            async signOut() {
                sessionStorage.removeItem('equiz_currentUser');
                this.currentUser = null;
                await this.fetchAPI('auth', { method: 'POST', body: { action: 'signout' } });
            }

            getCurrentUser() { return this.currentUser; }
        }

        // ==============================================
        // APPLICATION FLOW
        // ==============================================
        const apiManager = new APIManager();
        let mainContent = document.getElementById('main-content');

        // Check if already logged in and redirect if necessary
        if (apiManager.getCurrentUser()) {
            const user = apiManager.getCurrentUser();
            if (user.role === 'instructor') {
                window.location.href = 'instructor.php'; // Corrected to .php
            } else {
                window.location.href = 'student.php'; // Corrected to .php
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderLoginPage();
        });

        // --- AUTHENTICATION RENDERERS ---

        function renderLoginPage() {
            mainContent.innerHTML = `
                <div class="auth-container">
                    <div class="auth-card">
                        <h1 class="auth-title">Welcome to eQuiz</h1>
                        <p style="margin-bottom: 30px; color: var(--gray);">Login to your account</p>
                        
                        <form id="loginForm">
                            <div class="form-group">
                                <label for="loginEmail">Email</label>
                                <input type="email" id="loginEmail" class="form-control" placeholder="Enter your email" required>
                            </div>
                            <div class="form-group">
                                <label for="loginPassword">Password</label>
                                <input type="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn-auth">Login</button>
                        </form>
                        
                        <div class="auth-switch">
                            Don't have an account? <a href="#" onclick="renderSignupPage()">Sign up</a>
                        </div>
                        
                        <div style="margin-top: 25px; padding: 15px; background-color: rgba(67, 97, 238, 0.1); border-radius: 8px; font-size: 0.9rem; text-align: left;">
                            <h4>Demo Accounts (from SQL setup):</h4>
                            <p><strong>Instructor:</strong> instructor@equiz.com / instructor123</p>
                            <p><strong>Student:</strong> student@equiz.com / student123</p>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('loginForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const email = document.getElementById('loginEmail').value;
                const password = document.getElementById('loginPassword').value;

                try {
                    const result = await apiManager.signIn(email, password);

                    if (result.user.role === 'instructor') {
                        window.location.href = 'instructor.php'; // Corrected to .php
                    } else {
                        window.location.href = 'student.php'; // Corrected to .php
                    }
                    showAlert('Login successful! Redirecting...', 'success');
                } catch (error) {
                    showAlert(error.message, 'error');
                }
            });
        }

        function renderSignupPage() {
            mainContent.innerHTML = `
                <div class="auth-container">
                    <div class="auth-card">
                        <h1 class="auth-title">Create Account</h1>
                        <p style="margin-bottom: 30px; color: var(--gray);">Join eQuiz as a student</p>
                        
                        <div class="role-selector">
                            <button class="role-btn active" id="student-role" disabled>
                                <i class="fas fa-user-graduate"></i>
                                Student
                            </button>
                        </div>
                        
                        <form id="signupForm">
                            <div class="form-group">
                                <label for="signupName">Full Name</label>
                                <input type="text" id="signupName" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="signupEmail">Email</label>
                                <input type="email" id="signupEmail" class="form-control" placeholder="Enter your email" required>
                            </div>
                            <div class="form-group">
                                <label for="signupPassword">Password</label>
                                <input type="password" id="signupPassword" class="form-control" placeholder="Create a password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirmPassword">Confirm Password</label>
                                <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm your password" required>
                            </div>
                            <button type="submit" class="btn-auth">Create Student Account</button>
                        </form>
                        
                        <div class="auth-switch">
                            Already have an account? <a href="#" onclick="renderLoginPage()">Login</a>
                        </div>
                    </div>
                </div>
            `;

            // Default role is always 'student' now
            const selectedRole = 'student';

            document.getElementById('signupForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const name = document.getElementById('signupName').value;
                const email = document.getElementById('signupEmail').value;
                const password = document.getElementById('signupPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                if (password !== confirmPassword) {
                    showAlert('Passwords do not match', 'error');
                    return;
                }

                if (password.length < 6) {
                    showAlert('Password must be at least 6 characters', 'error');
                    return;
                }

                try {
                    await apiManager.signUp(email, password, name, selectedRole);
                    showAlert('Account created successfully! Please login.', 'success');
                    renderLoginPage();
                } catch (error) {
                    showAlert(error.message, 'error');
                }
            });
        }
    </script>
</body>

</html>
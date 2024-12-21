<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes Subscription Plans</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FF642F;
            --secondary-color: #FFD8C9;
        }

        body {
            background-color: var(--secondary-color);
            font-family: 'Arial', sans-serif;
        }

        .subscription-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 50px;
        }

        .subscription-plan {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            position: relative;
        }

        .subscription-plan:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-10px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #e55627;
            border-color: #e55627;
        }

        .plan-highlight {
            border-color: var(--primary-color);
        }

        .plan-highlight::before {
            content: 'Most Popular';
            position: absolute;
            top: -10px;
            right: 10px;
            background-color: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }

        .icon-list li {
            margin-bottom: 10px;
        }

        .icon-list li i {
            margin-right: 10px;
            color: var(--primary-color);
        }
    </style>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row subscription-container">
        <h2 class="text-center mb-5" style="color: var(--primary-color);">Unlock Culinary Inspiration</h2>

        <div class="row">
            <!-- Home Cook Plan -->
            <div class="col-md-4">
                <div class="subscription-plan">
                    <h3>Home Cook</h3>
                    <p class="text-muted">Perfect for cooking enthusiasts</p>
                    <h2 class="mb-4">$4.99 <small class="text-muted">/month</small></h2>

                    <ul class="list-unstyled icon-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i>Access to 500+ Recipes</li>
                        <li><i class="bi bi-check-circle-fill"></i>Weekly Meal Plans</li>
                        <li><i class="bi bi-check-circle-fill"></i>Basic Cooking Tips</li>
                        <li><i class="bi bi-x-circle"></i>No Video Tutorials</li>
                        <li><i class="bi bi-x-circle"></i>No Personalized Recommendations</li>
                    </ul>

                    <button class="btn btn-outline-primary w-100">Choose Home Cook</button>
                </div>
            </div>

            <!-- Gourmet Plan -->
            <div class="col-md-4">
                <div class="subscription-plan plan-highlight">
                    <h3>Gourmet</h3>
                    <p class="text-muted">For passionate home chefs</p>
                    <h2 class="mb-4">$9.99 <small class="text-muted">/month</small></h2>

                    <ul class="list-unstyled icon-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i>Unlimited Recipe Access</li>
                        <li><i class="bi bi-check-circle-fill"></i>Weekly Meal Plans</li>
                        <li><i class="bi bi-check-circle-fill"></i>Detailed Cooking Tips</li>
                        <li><i class="bi bi-check-circle-fill"></i>Video Cooking Tutorials</li>
                        <li><i class="bi bi-check-circle-fill"></i>Personalized Recommendations</li>
                    </ul>

                    <button class="btn btn-primary w-100">Select Gourmet Plan</button>
                </div>
            </div>

            <!-- Professional Chef Plan -->
            <div class="col-md-4">
                <div class="subscription-plan">
                    <h3>Professional Chef</h3>
                    <p class="text-muted">For culinary professionals</p>
                    <h2 class="mb-4">$19.99 <small class="text-muted">/month</small></h2>

                    <ul class="list-unstyled icon-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i>Unlimited Premium Recipes</li>
                        <li><i class="bi bi-check-circle-fill"></i>Advanced Meal Planning</li>
                        <li><i class="bi bi-check-circle-fill"></i>Professional Cooking Masterclasses</li>
                        <li><i class="bi bi-check-circle-fill"></i>Exclusive Chef Interviews</li>
                        <li><i class="bi bi-check-circle-fill"></i>Custom Nutrition Tracking</li>
                    </ul>

                    <button class="btn btn-outline-primary w-100">Contact for Professional Plan</button>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <p class="text-muted">
                * All plans come with a 30-day free trial<br>
                * Cancel anytime, no hidden fees
            </p>
        </div>
    </div>
</div>

<!-- Bootstrap JS and Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Subscription selection handler
    document.querySelectorAll('.btn-primary, .btn-outline-primary').forEach(button => {
        button.addEventListener('click', function() {
            const planName = this.closest('.subscription-plan').querySelector('h3').textContent;
            if (planName === 'Professional Chef') {
                alert('Our team will contact you about the Professional Chef plan.');
            } else {
                alert(`You selected the ${planName}. Redirecting to checkout...`);
            }
        });
    });
</script>
</body>
</html>

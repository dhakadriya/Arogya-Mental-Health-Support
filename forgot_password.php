:root {
    --primary-color: #5e35b1;
    /* Deep Purple */
    --primary-hover: #4527a0;
    --secondary-color: #f0a6de;
    /* Pastel Pink */
    --accent-color: #b0eaff;
    /* Pastel Blue */
    --bg-color: #fff3b7;
    --text-color: #1d0129;
    --card-bg: #ffffff;
    --shadow-sm: 0 4px 15px rgba(149, 125, 173, 0.1);
    --shadow-md: 0 8px 25px rgba(149, 125, 173, 0.15);
    --radius: 20px;
    --gradient-bg: linear-gradient(135deg, #ffacdb 0%, #a67cd0 50%, #abe0f3 100%);
    --heading-color: #220c3c;
    /* Dark Purple/Slate */
}

body {
    font-family: 'Outfit', 'Segoe UI', sans-serif;
    background: var(--gradient-bg);
    min-height: 100vh;
    color: var(--text-color);
    line-height: 1.6;
}

h1,
h2,
h3,
h4,
h5,
h6 {
    color: var(--heading-color);
    font-weight: 600;
}

/* Text Utilities */
.text-primary {
    color: var(--primary-color) !important;
}

/* Navbar */
.navbar {
    background-color: rgba(254, 211, 250, 0.8);
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-sm);
    padding: 1rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.3);
}

.navbar-brand {
    font-weight: 700;
    color: var(--heading-color) !important;
    font-size: 1.5rem;
}

.nav-link {
    color: #555 !important;
    font-weight: 500;
    transition: color 0.3s;
}

.nav-link:hover,
.nav-link.active {
    color: var(--primary-color) !important;
}

/* Buttons */
.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: rgb(253, 243, 254);
    border-radius: 30px;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(149, 125, 173, 0.2);
}

.btn-primary:hover {
    background-color: var(--primary-hover);
    border-color: var(--primary-hover);
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(149, 125, 173, 0.3);
}

.btn-primary:active {
    transform: scale(0.95);
}

.btn-outline-primary {
    color: var(--primary-color);
    border-color: var(--primary-color);
    border-radius: 30px;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(149, 125, 173, 0.2);
}

.btn-outline-primary:active {
    transform: scale(0.95);
}

/* Cards */
.card {
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    background-color: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    transition: transform 0.3s, box-shadow 0.3s;
}

/* ... existing styles ... */

/* Hero Section Updates */
/* Hero Section Updates */
.hero-section {
    position: relative;
    overflow: hidden;
    background: transparent;
    /* Transparent background for the container */
    padding: 5rem 0;
    border-radius: 0 0 50px 50px;
    margin-bottom: 3rem;
    z-index: 1;
}

/* Background Image with Transparency */
.hero-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('../img/home-bg.png') no-repeat center -42px;
    background-size: cover;
    opacity: 0.55;
    /* 45% transparent = 55% opacity */
    z-index: -1;
    animation: fadeInBackground 1.5s ease-out forwards;
}

.hero-section .container {
    position: relative;
    z-index: 1;
    /* Ensure text is above image */
    animation: fadeInUp 1s ease-out 0.8s backwards;
    /* 0.8s delay */
}

@keyframes fadeInBackground {
    from {
        opacity: 0;
    }

    to {
        opacity: 0.55;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced Animations */

/* Navbar Brand */
.navbar-brand {
    font-weight: 700;
    color: var(--heading-color) !important;
    font-size: 1.5rem;
    transition: transform 0.3s ease, text-shadow 0.3s ease;
}

.navbar-brand:hover {
    transform: scale(1.05);
    text-shadow: 0 0 10px rgba(186, 149, 223, 0.5);
    /* Soft glow */
}

/* Nav Links */
.nav-link {
    color: #555 !important;
    font-weight: 500;
    transition: color 0.3s ease, transform 0.3s ease;
}

.nav-link:hover,
.nav-link.active {
    color: var(--primary-color) !important;
    transform: translateY(-2px);
    /* Slight lift */
}

/* Buttons */
.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: rgb(252, 242, 253);
    border-radius: 30px;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    /* Smooth ease-in-out */
    box-shadow: 0 4px 6px rgba(149, 125, 173, 0.2);
}

.btn-primary:hover {
    background-color: var(--primary-hover);
    border-color: var(--primary-hover);
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(149, 125, 173, 0.3);
    /* Softer, larger shadow */
}

.btn-primary:active {
    transform: scale(0.95);
    box-shadow: 0 2px 4px rgba(149, 125, 173, 0.2);
}

.btn-outline-primary {
    color: var(--primary-color);
    border-color: var(--primary-color);
    border-radius: 30px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-outline-primary:hover {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(149, 125, 173, 0.2);
}

.btn-outline-primary:active {
    transform: scale(0.95);
}

/* Cards */
.card {
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    background-color: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
}

.card:hover {
    transform: translateY(-5px) scale(1.02);
    /* Gentle scale */
    box-shadow: 0 12px 30px rgba(149, 125, 173, 0.2);
    /* Soft glow shadow */
}

/* Reduced Motion Preference */
@media (prefers-reduced-motion: reduce) {

    *,
    ::before,
    ::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}

/* Animated Calm Emoji */
.calm-emoji {
    font-size: 27rem;
    display: inline-block;
    animation: swingEmoji 3s ease-in-out infinite;
    cursor: default;
    filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.15));
    user-select: none;
    line-height: 1;
    transform-origin: bottom center;
}

@keyframes swingEmoji {
    0% {
        transform: rotate(15deg);
    }

    50% {
        transform: rotate(-15deg);
    }

    100% {
        transform: rotate(15deg);
    }
}

/* Scroll Animation Classes */
.reveal {
    opacity: 0;
    transform: translateY(50px);
    transition: all 1s ease-out;
}

.reveal.active {
    opacity: 1;
    transform: translateY(0);
}
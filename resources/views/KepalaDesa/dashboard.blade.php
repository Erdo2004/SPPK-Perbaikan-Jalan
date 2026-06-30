<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Sistem Pelaporan - SPK PUPR</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --pupr-blue: #005BBB;
            --pupr-yellow: #FFD500;
            --pupr-dark-blue: #0a2472;
            --pupr-navy: #0e1c4f;
            --pupr-light-blue: #e6f0ff;
            --pupr-gold: #ffd966;
            --pupr-green: #28a745;
            --pupr-orange: #fd7e14;
            --pupr-red: #dc3545;
            --gradient-primary: linear-gradient(135deg, #005BBB 0%, #0a2472 100%);
            --gradient-gold: linear-gradient(135deg, #FFD500 0%, #ffb347 100%);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 30px rgba(0, 91, 187, 0.15);
            --shadow-lg: 0 20px 40px rgba(0, 91, 187, 0.2);
            --shadow-hover: 0 30px 50px rgba(0, 91, 187, 0.25);
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.7;
            background: #f8f8fa;
            padding-top: 90px;
            color: #1e293b;
        }
        
        /* Navbar Modern */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(0, 91, 187, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-modern.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            background: white;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            border: 2px solid var(--pupr-yellow);
        }

        .brand-logo img {
            height: 40px;
            width: auto;
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--pupr-navy);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-text small {
            font-size: 0.7rem;
            font-weight: 500;
            color: #64748b;
            display: block;
            letter-spacing: 0.5px;
        }

        /* Navbar Menu */
        .navbar-nav {
            gap: 5px;
        }

        .nav-item .nav-link {
            color: #334155;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-item .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
            color: var(--pupr-blue);
            transition: all 0.3s ease;
        }

        .nav-item .nav-link:hover {
            background: var(--pupr-light-blue);
            color: var(--pupr-blue);
            transform: translateY(-2px);
        }

        .nav-item .nav-link:hover i {
            transform: scale(1.1);
        }

        .nav-item .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .nav-item .nav-link.active i {
            color: white;
        }

        /* User Profile Button */
        .user-profile-btn {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid rgba(0, 91, 187, 0.1);
            border-radius: 100px;
            padding: 8px 20px 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .user-profile-btn:hover {
            background: white;
            border-color: var(--pupr-blue);
            box-shadow: 0 10px 25px rgba(0, 91, 187, 0.15);
            transform: translateY(-2px);
        }

        .user-avatar-mini {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0, 91, 187, 0.3);
        }

        .user-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .user-name i {
            color: var(--pupr-blue);
            font-size: 0.8rem;
            margin-left: 5px;
            opacity: 0.7;
        }

        /* Dropdown Menu - Hanya Logout */
        .profile-dropdown {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 10px;
            min-width: 200px;
            margin-top: 15px !important;
            border: 1px solid rgba(59, 113, 171, 0.1);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .profile-dropdown .dropdown-item {
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            color: #dc3545;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-dropdown .dropdown-item i {
            font-size: 1.2rem;
            color: #dc3545;
            transition: all 0.3s ease;
        }

        .profile-dropdown .dropdown-item:hover {
            background: linear-gradient(135deg, #fee, #ffe5e5);
            color: #b91c1c;
            transform: translateX(5px);
        }

        .profile-dropdown .dropdown-item:hover i {
            transform: scale(1.1);
        }

        /* Header */
        .info-header {
            background: linear-gradient(rgba(0, 51, 102, 0.85), rgba(0, 82, 155, 0.85)), 
                url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            color: rgb(255, 255, 255);
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .info-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,213,0,0.2) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(200px, -200px);
        }
        
        .info-header {
    background: linear-gradient(135deg, rgba(0, 40, 80, 0.9) 0%, rgba(0, 70, 140, 0.85) 70%), 
                url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: rgb(255, 255, 255);
    padding: 120px 0 100px;
    position: relative;
    overflow: hidden;
    border-bottom: 4px solid #FFD700;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

.info-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 50%, rgba(255,215,0,0.15) 0%, transparent 50%);
    z-index: 1;
    pointer-events: none;
}

.info-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 60%, rgba(255,215,0,0.1) 100%);
    z-index: 1;
    pointer-events: none;
}

.header-content {
    position: relative;
    z-index: 2;
    animation: fadeIn 1.2s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.info-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    text-shadow: 3px 3px 8px rgba(0,0,0,0.5);
    position: relative;
    display: inline-block;
}

.info-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 100px;
    height: 4px;
    background: #FFD700;
    border-radius: 2px;
}

.info-subtitle {
    font-size: 1.25rem;
    opacity: 0.95;
    max-width: 600px;
    line-height: 1.7;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
    margin-bottom: 1.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .info-header {
        padding: 80px 0 60px;
        background-attachment: scroll;
    }
    
    .info-title {
        font-size: 2.5rem;
    }
    
    .info-title::after {
        width: 60px;
    }
    
    .info-subtitle {
        font-size: 1.1rem;
    }
}
        /* Stats Overview */
        .stats-overview {
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 91, 187, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .stat-card.warning::before {
            background: linear-gradient(135deg, var(--pupr-orange), #ffb347);
        }
        
        .stat-card.success::before {
            background: linear-gradient(135deg, var(--pupr-green), #34d399);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--pupr-blue), var(--pupr-navy));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }
        
        .stat-card.warning .stat-number {
            background: linear-gradient(135deg, var(--pupr-orange), #fd7e14);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card.success .stat-number {
            background: linear-gradient(135deg, var(--pupr-green), #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-label {
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }
        
        /* Section Styles */
        .content-section {
            padding: 100px 0;
            scroll-margin-top: 100px;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 3rem;
            position: relative;
            text-align: center;
            letter-spacing: -0.5px;
        }
        
        .section-title span {
            background: linear-gradient(135deg, var(--pupr-blue), var(--pupr-navy));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-gold);
            border-radius: 4px;
        }
        
        /* Alur Proses Pelaporan */
        .process-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-top: 50px;
        }
        
        .process-card {
            background: white;
            border-radius: 24px;
            padding: 30px 20px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 91, 187, 0.05);
            text-align: center;
        }
        
        .process-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .process-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-primary);
        }
        
        .process-icon {
            width: 80px;
            height: 80px;
            background: var(--pupr-light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            color: var(--pupr-blue);
            transition: all 0.3s ease;
        }
        
        .process-card:hover .process-icon {
            background: var(--gradient-primary);
            color: white;
            transform: rotate(360deg);
        }
        
        .process-number {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 3rem;
            font-weight: 800;
            color: rgba(0, 91, 187, 0.05);
            line-height: 1;
        }
        
        .process-card h4 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--pupr-navy);
            margin-bottom: 15px;
        }
        
        .process-card p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        
        .process-duration {
            display: inline-block;
            background: var(--pupr-light-blue);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--pupr-blue);
        }
        
        /* Status Cards - Diperbaiki agar di tengah */
        .status-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 300px;
        }
        
        .status-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
            width: 100%;
        }
        
        .status-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--pupr-blue);
            transition: all 0.3s ease;
            flex: 0 1 280px;
            max-width: 280px;
        }
        
        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 91, 187, 0.1);
        }
        
        .status-card.pending {
            border-top-color: var(--pupr-orange);
        }
        
        .status-card.completed {
            border-top-color: var(--pupr-green);
        }
        
        .status-header {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        
        .status-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.6rem;
            font-size: 1rem;
        }
        
        .status-icon.primary {
            background: var(--pupr-light-blue);
            color: var(--pupr-blue);
        }
        
        .status-icon.warning {
            background: #fff3cd;
            color: var(--pupr-orange);
        }
        
        .status-icon.success {
            background: #d1edff;
            color: var(--pupr-green);
        }
        
        .status-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--pupr-navy);
            margin: 0;
        }
        
        .status-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .status-list li {
            padding: 0.4rem 0;
            font-size: 0.85rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .status-list li:last-child {
            border-bottom: none;
        }
        
        .status-count {
            background: var(--pupr-blue);
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            min-width: 28px;
            text-align: center;
        }
        
        .status-count.warning {
            background: var(--pupr-orange);
        }
        
        .status-count.success {
            background: var(--pupr-green);
        }
        
        /* Recent Activity */
        .activity-timeline {
            position: relative;
            padding-left: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--pupr-light-blue);
        }
        
        .activity-item {
            position: relative;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .activity-item:hover {
            transform: translateX(10px);
            box-shadow: var(--shadow-md);
        }
        
        .activity-item::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 2rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--pupr-blue);
            border: 3px solid white;
            box-shadow: 0 0 0 3px var(--pupr-light-blue);
        }
        
        .activity-date {
            color: var(--pupr-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .activity-content {
            color: #334155;
        }
        
        .activity-badge {
            background: var(--pupr-light-blue);
            color: var(--pupr-blue);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-left: 1rem;
        }
        
        /* Map Section */
        .map-container {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: transform 0.3s ease;
        }
        .map-container:hover {
            transform: scale(1.02);
        }
        .map-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            height: 100%;
        }
        .map-iframe {
            width: 100%;
            height: 400px;
            border: 0;
            border-radius: 16px;
        }
        .btn-map {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-map:hover {
            background: var(--pupr-navy);
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            color: white;
        }
        
       /* CTA Section - Simple Mewah */
.cta-section {
    background: 
        linear-gradient(135deg, rgba(0, 51, 102, 0.95) 0%, rgba(0, 82, 155, 0.95) 100%),
        url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
    padding: 100px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

/* Elemen Dekoratif Minimal */
.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.cta-section::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 80% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.cta-title {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 1.2rem;
    position: relative;
    letter-spacing: -0.5px;
}

.cta-title span {
    color: #FFD700;
    font-weight: 800;
}

.cta-description {
    font-size: 1.2rem;
    margin: 0 auto 2.5rem;
    opacity: 0.9;
    max-width: 700px;
    line-height: 1.8;
    font-weight: 300;
    letter-spacing: 0.3px;
}

/* Tombol Mewah */
.cta-button {
    display: inline-block;
    padding: 16px 48px;
    background: #FFD700;
    color: #003366;
    font-weight: 600;
    font-size: 1.1rem;
    text-decoration: none;
    border-radius: 50px;
    position: relative;
    z-index: 2;
    border: 2px solid #FFD700;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 15px 30px rgba(255, 215, 0, 0.25);
    letter-spacing: 1px;
    text-transform: uppercase;
}

.cta-button:hover {
    background: transparent;
    color: #FFD700;
    transform: translateY(-5px);
    box-shadow: 0 25px 40px rgba(255, 215, 0, 0.3);
}

/* Garis Halus */
.cta-title::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 2px;
    background: #FFD700;
}

/* Responsive */
@media (max-width: 768px) {
    .cta-section {
        padding: 80px 0;
        background-attachment: scroll;
    }
    
    .cta-title {
        font-size: 2.2rem;
    }
    
    .cta-description {
        font-size: 1.1rem;
        padding: 0 20px;
    }
    
    .cta-button {
        padding: 14px 40px;
        font-size: 1rem;
    }
}
        
        .btn-warning {
            background: var(--pupr-yellow);
            color: #1e293b;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: relative;
        }
        
        .btn-warning:hover {
            background: #ffed4a;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
        
        /* Footer */
        footer {
            background: #0b1120;
            color: white;
            padding: 80px 0 30px;
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--pupr-yellow), transparent);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .footer-logo img {
            height: 50px;
            width: auto;
            margin-right: 15px;
            background: white;
            padding: 5px;
            border-radius: 10px;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-link:hover {
            color: var(--pupr-yellow);
            transform: translateX(5px);
        }

        .footer-heading {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--gradient-gold);
            border-radius: 3px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .process-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .info-title {
                font-size: 2.5rem;
            }
            
            .navbar-nav {
                padding: 20px 0;
            }
            
            .user-profile-btn {
                margin-top: 15px;
                width: 100%;
                justify-content: center;
            }

            .brand-text {
                font-size: 1rem;
            }

            .brand-text small {
                font-size: 0.6rem;
            }

            .process-container {
                grid-template-columns: 1fr;
            }
            
            .status-card {
                flex: 0 1 100%;
                max-width: 100%;
            }
            
            .map-iframe {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar Modern & Elegan (sama persis dengan halaman Buat Laporan dan Laporan Saya) -->
    <nav class="navbar-modern navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <div class="brand-logo">
                    <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR">
                </div>
                <div class="brand-text">
                    SPK PUPR
                    <small>Kabupaten Manggarai</small>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
                    style="border: none; box-shadow: none;">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('lapor.create') ? 'active' : '' }}" href="{{ route('lapor.create') }}">
                            <i class="bi bi-pencil-square"></i> Buat Laporan
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.saya') ? 'active' : '' }}" href="{{ route('laporan.saya') }}">
                            <i class="bi bi-file-earmark-text"></i> Laporan Saya
                        </a>
                    </li>
                    @endauth
                </ul>
                
                <!-- User Profile - Hanya Nama & Logout -->
                @auth
                <div class="dropdown">
                    <div class="user-profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar-mini">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="user-name">
                            {{ Auth::user()->name }} <i class="bi bi-chevron-down"></i>
                        </span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" 
                       style="background: var(--gradient-primary); border: none;">
                        <i class="bi bi-house-door me-2"></i>Beranda
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <header class="info-header" id="home">
        <div class="container">
            <div class="header-content text-center" data-aos="fade-up">
                <h1 class="info-title">Sistem Pelaporan Perbaikan Jalan</h1>
                <p class="info-subtitle mx-auto">Informasi Terkini tentang Laporan dan Status Perbaikan Infrastruktur Jalan di Kabupaten Manggarai</p>
            </div>
        </div>
    </header>

    <!-- Stats Overview -->
    <section class="stats-overview">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="stat-number">{{ $totalLaporan ?? 0 }}</div>
                        <div class="stat-label">Total Laporan</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-number">{{ $pending ?? 0 }}</div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card warning">
                        <div class="stat-number">{{ $diproses ?? 0 }}</div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card success">
                        <div class="stat-number">{{ $selesai ?? 0 }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Proses Pelaporan -->
    <section class="content-section" id="alur">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up"><span>Alur Proses</span> Pelaporan</h2>
            <p class="text-center text-muted mb-5" data-aos="fade-up" data-aos-delay="50">Tahapan lengkap pelaporan kerusakan jalan hingga perbaikan selesai</p>
            
            <div class="process-container">
                <!-- Tahap 1 -->
                <div class="process-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="process-number">01</div>
                    <div class="process-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h4>Pelaporan Awal</h4>
                    <p>Kepala Desa melaporkan kerusakan jalan melalui sistem digital dengan mengisi formulir online.</p>
                    <div class="process-duration">
                        <i class="bi bi-clock me-1"></i> 1-2 Hari Kerja
                    </div>
                </div>
                
                <!-- Tahap 2 -->
                <div class="process-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="process-number">02</div>
                    <div class="process-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h4>Verifikasi & Validasi</h4>
                    <p>Tim verifikasi Dinas PUPR memeriksa kelengkapan data, kebenaran informasi, dan melakukan survei lapangan.</p>
                    <div class="process-duration">
                        <i class="bi bi-clock me-1"></i> 3-5 Hari Kerja
                    </div>
                </div>
                
                <!-- Tahap 3 -->
                <div class="process-card" data-aos="flip-left" data-aos-delay="300">
                    <div class="process-number">03</div>
                    <div class="process-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <h4>Feedback</h4>
                    <p>Tim verifikasi memberikan feedback terhadap laporan yang telah divalidasi.</p>
                    <div class="process-duration">
                        <i class="bi bi-clock me-1"></i> 2-3 Hari Kerja
                    </div>
                </div>
                
                <!-- Tahap 4 -->
                <div class="process-card" data-aos="flip-left" data-aos-delay="400">
                    <div class="process-number">04</div>
                    <div class="process-icon">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h4>Penjadwalan & Eksekusi</h4>
                    <p>Tim teknis menjadwalkan dan melaksanakan perbaikan berdasarkan prioritas yang telah ditetapkan.</p>
                    <div class="process-duration">
                        <i class="bi bi-clock me-1"></i> 7-30 Hari Kerja
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Recent Activity - dengan padding bawah lebih kecil -->
<section class="content-section pb-5" id="aktivitas">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up"><span>Aktivitas</span> Terbaru</h2>
        
        <div class="activity-timeline">
            @forelse($aktivitasTerbaru ?? [] as $aktivitas)
            <div class="activity-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="activity-date">{{ \Carbon\Carbon::parse($aktivitas->created_at)->format('d M Y - H:i') }}</div>
                <div class="activity-content">
                    <strong>{{ $aktivitas->nama_jalan }}</strong> - 
                    {{ Str::limit($aktivitas->deskripsi, 80) }}
                    <span class="activity-badge">{{ ucfirst($aktivitas->jenis_kerusakan) }}</span>
                    <span class="badge bg-{{ $aktivitas->status == 'selesai' ? 'success' : ($aktivitas->status == 'diproses' ? 'warning' : 'secondary') }}">
                        {{ $aktivitas->status }}
                    </span>
                </div>
            </div>
            @empty
            <div class="alert alert-info text-center py-4" data-aos="fade-up">
                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                Belum ada aktivitas terbaru
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ========== SECTION LOKASI KANTOR PUPR - dengan padding atas lebih kecil ========== -->
<section class="content-section pt-4" id="lokasi">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="map-card" data-aos="fade-up">
                    <h3 class="fw-bold mb-3" style="color: var(--pupr-navy);">
                        <i class="bi bi-geo-alt-fill text-warning me-2"></i> Lokasi Kantor PUPR
                    </h3>
                    <p class="text-muted mb-4">
                        Dinas Pekerjaan Umum dan Penataan Ruang Kabupaten Manggarai<br>
                        Jl. Ahmad Yani No. 12, Ruteng, Manggarai, Nusa Tenggara Timur
                    </p>
                    <div class="map-container">
                        <iframe 
                            class="map-iframe"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.957565111654!2d120.462323!3d-8.618213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcdc9f2f0e5b8b3%3A0x5c9b8f2e6a7d0e3!2sDinas%20PUPR%20Kabupaten%20Manggarai!5e0!3m2!1sid!2sid!4v1711111111111!5m2!1sid!2sid"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="https://maps.app.goo.gl/Vnow65KLzf2eBVQ49?g_st=iw" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="btn btn-map">
                            <i class="bi bi-map me-2"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="cta-title">
                        Siap <span>Melaporkan?</span>
                    </h2>
                    <p class="cta-description">
                        Bantu kami mewujudkan infrastruktur yang lebih baik dengan melaporkan kerusakan jalan di sekitar Anda.
                    </p>
                    <a href="{{ route('lapor.create') }}" class="cta-button">
                        Laporkan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4" data-aos="fade-up">
                    <div class="footer-logo">
                        <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR">
                        <span class="fw-bold fs-4">SPK PUPR</span>
                    </div>
                    <p class="text-secondary mb-4">
                        Sistem terintegrasi untuk pelaporan dan penanganan perbaikan infrastruktur jalan di Kabupaten Manggarai. Dikelola oleh Dinas Pekerjaan Umum dan Penataan Ruang.
                    </p>
                </div>
              <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
             <h5 class="footer-heading">Kontak Admin</h5>
                @php
                    use App\Models\User;
                    $admin = User::where('role', 'admin')->first();
                    
                    // Data mentah untuk keperluan link
                    $telepon = $admin->telepon ?? '02112345678';
                    $email = $admin->email ?? 'info@pupr-manggarai.go.id';
                    
                    // Data untuk ditampilkan
                    $displayTelepon = $admin->telepon ?? '(021) 1234-5678';
                    $displayEmail = $admin->email ?? 'info@pupr-manggarai.go.id';
                    $displayNama = $admin->name ?? 'Admin PUPR';
                    
                    // Format nomor untuk WhatsApp (format internasional tanpa karakter non-digit)
                    $cleanPhone = preg_replace('/[^0-9]/', '', $telepon);
                    if (substr($cleanPhone, 0, 1) == '0') {
                        // Ganti angka 0 di depan dengan 62 (kode Indonesia)
                        $waNumber = '62' . substr($cleanPhone, 1);
                    } else {
                        // Jika sudah tidak diawali 0, asumsikan sudah internasional
                        $waNumber = $cleanPhone;
                    }
                @endphp
                
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <i class="bi bi-person-circle me-2 text-warning"></i>
                        <span class="text-secondary">{{ $displayNama }}</span>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-whatsapp me-2 text-warning"></i>
                        <a href="https://wa.me/{{ $waNumber }}" class="footer-link" target="_blank" rel="noopener noreferrer">
                            {{ $displayTelepon }}
                        </a>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-envelope me-2 text-warning"></i>
                        <a href="mailto:{{ $email }}" class="footer-link">
                            {{ $displayEmail }}
                        </a>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-clock me-2 text-warning"></i>
                        <span class="text-secondary">Senin-Jumat: 08.00-16.00 WITA</span>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-geo-alt me-2 text-warning"></i>
                        <a href="https://maps.app.goo.gl/Vnow65KLzf2eBVQ49?g_st=iw" 
                           target="_blank" rel="noopener noreferrer" class="footer-link">
                            Lihat Peta Lokasi
                        </a>
                    </li>
                </ul>
            </div>
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="footer-heading">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#home" class="footer-link"><i class="bi bi-chevron-right me-2"></i>Beranda</a></li>
                        <li class="mb-3"><a href="#alur" class="footer-link"><i class="bi bi-chevron-right me-2"></i>Alur Proses Pelaporan</a></li>
                        <li class="mb-3"><a href="#aktivitas" class="footer-link"><i class="bi bi-chevron-right me-2"></i>Aktivitas Terbaru</a></li>
                        <li class="mb-3"><a href="#lokasi" class="footer-link"><i class="bi bi-chevron-right me-2"></i>Lokasi Kantor</a></li>
                        <li class="mb-3"><a href="#kontak" class="footer-link"><i class="bi bi-chevron-right me-2"></i>Kontak</a></li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-5 bg-secondary opacity-25">
            
            <div class="text-center">
                <p class="mb-0 text-secondary">
                    © 2026 Dinas PUPR Kabupaten Manggarai. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Smooth scroll untuk anchor links (internal footer links)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Close navbar if open on mobile
                    const navbarCollapse = document.getElementById('navbarMain');
                    if (navbarCollapse.classList.contains('show')) {
                        navbarCollapse.classList.remove('show');
                    }
                }
            });
        });

        // Active nav link based on scroll position (untuk anchor links di halaman ini)
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section[id], header[id], footer[id]');
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            
            let current = '';
            const scrollPosition = window.scrollY + 100;
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionBottom = sectionTop + section.clientHeight;
                
                if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                // Hanya untuk link yang mengarah ke anchor
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
         .navbar {
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            color: #2c3e50 !important;
        }

        .navbar-brand img {
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            padding: 8px 15px !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #c895d6 !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 10px;
        }

        .dropdown-item {
            padding: 8px 20px;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #c895d6;
            padding-left: 25px;
        }

        .btn-dark {
            background-color: #2c3e50;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            background-color: #c895d6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(200, 149, 214, 0.3);
        }

        /* Fix untuk navbar fixed-top */
        body {
            padding-top: 80px;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 20px 0;
            }

            .nav-item {
                margin: 5px 0;
            }

            .btn-dark {
                margin: 10px 0;
            }
        }

        /* Latest News Styles */
        .latest-news {
            margin-top: 50px;
        }

        .news-title {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #333;
        }

        .news-item {
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .news-item h5 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .news-item p {
            margin-bottom: 0;
            color: #666;
        }

        .latest-news-section {
            padding: 80px 0;
            background-color:#f8f9fa ;
        }

        .section-label {
            color: #666;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #333;
        }

        .section-subtitle {
            color: #666;
            margin-bottom: 40px;
        }

        .news-card {
            background: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease;
            height: 100%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .news-card:hover {
            transform: translateY(-5px);
        }

        .news-image {
            width: 100%;
            height: 200px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .news-content {
            padding: 20px;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .news-title {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #333;
            line-height: 1.4;
        }

        .news-excerpt {
            color: #666;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .read-more {
            color: #333;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .read-more:hover {
            color: #007bff;
            text-decoration: none;
        }

        .btn-outline-dark {
            padding: 10px 30px;
            border-radius: 5px;
            font-size: 1rem;
        }

        .btn-outline-dark:hover {
            background-color: #333;
            color: #fff;
        }

        /* Blog post styling */
        .blog-post {
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .blog-post:hover {
            transform: translateY(-5px);
        }

        /* Like button styling */
        .like-btn {
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .like-btn.liked {
            color: #ff0000;
        }

        /* Comment section */
        .comment {
            padding: 10px;
            margin: 10px 0;
            border-left: 3px solid #007bff;
            background: #f8f9fa;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 0.9em;
            color: #666;
        }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            animation: fadeIn 0.3s, fadeOut 0.3s 2.7s;
        }

        /* Loading spinner */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        /* Image lazy loading */
        img {
            opacity: 0;
            transition: opacity 0.3s ease-in;
        }

        img.loaded {
            opacity: 1;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    
        .footer {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 60px 0 30px;
            margin-top: 0;
        }

        .footer-brand {
            margin-bottom: 20px;
        }

        .footer-brand img {
            height: 40px;
            width: auto;
        }

        .footer-brand span {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-left: 10px;
        }

        .footer-description {
            color: #bdc3c7;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: #c895d6;
            color: #ffffff;
            transform: translateY(-3px);
        }

        .footer-title {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: #c895d6;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: #c895d6;
            padding-left: 5px;
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: #bdc3c7;
        }

        .footer-contact li i {
            width: 25px;
            color: #c895d6;
        }

        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .copyright {
            color: #bdc3c7;
            margin: 0;
        }

        .footer-bottom-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }

        .footer-bottom-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-bottom-links a:hover {
            color: #c895d6;
        }

        @media (max-width: 768px) {
            .footer-bottom-links {
                justify-content: center;
                margin-top: 15px;
            }

            .copyright {
                text-align: center;
            }
        }

        /* Fix untuk space kosong */
        .blog-section {
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .latest-news-section {
            padding-bottom: 60px;
            margin-bottom: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        /* Hero Section */
        .blog-hero {
            padding: 100px 0 50px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 16px;
            background: #c895d6;
            color: white;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #6c757d;
        }

        .hero-image {
            width: 100%;
            max-width: 500px;
        }

        .featured-posts {
            padding: 50px 0;
        }

        .featured-posts-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .post-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .post-card:hover {
            transform: translateY(-5px);
        }

        .post-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .post-content {
            padding: 20px;
            background: white;
        }

        .post-category {
            display: inline-block;
            padding: 5px 10px;
            background: #c895d6;
            color: white;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }

        .featured-posts-small {
            display: grid;
            gap: 30px;
        }

        .post-card-small {
            display: flex;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .post-card-small img {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .latest-updates {
            padding: 50px 0;
            background: #f8f9fa;
        }

        .update-filters {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .filter-btn {
            padding: 8px 20px;
            border: none;
            background: white;
            border-radius: 20px;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: #c895d6;
            color: white;
        }

        .updates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .update-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .update-image {
            position: relative;
        }

        .update-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .load-more-btn {
            padding: 12px 30px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .load-more-btn:hover {
            background: #c895d6;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .featured-posts-grid {
                grid-template-columns: 1fr;
            }
            
            .post-card-small {
                flex-direction: column;
            }
            
            .post-card-small img {
                width: 100%;
                height: 200px;
            }
        }

        /* Update Filters */
        .update-filters {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .filter-btn {
            padding: 10px 24px;
            border: none;
            background: #f8f9fa;
            border-radius: 30px;
            color: #2c3e50;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .filter-btn:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #c895d6;
            color: white;
            border-color: #c895d6;
        }

        /* Blog Cards */
        .updates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            padding: 10px;
        }

        .blog-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            padding: 25px;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .blog-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .blog-category {
            background: #c895d6;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .blog-meta {
            display: flex;
            gap: 15px;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .blog-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .blog-title {
            font-size: 1.25rem;
            color: #2c3e50;
            margin-bottom: 12px;
            font-weight: 600;
            line-height: 1.4;
        }

        .blog-excerpt {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .read-more-link {
            color: #c895d6;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .read-more-link:hover {
            color: #a76db7;
            gap: 12px;
            text-decoration: none;
        }

        /* Load More Button */
        .load-more-btn {
            padding: 12px 32px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .load-more-btn:hover {
            background: #c895d6;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(200, 149, 214, 0.3);
        }

        /* Section Header */
        .section-header {
            margin-bottom: 50px;
        }

        .badge-primary {
            background: #c895d6;
            padding: 8px 16px;
            font-size: 0.9rem;
            border-radius: 20px;
            color: white;
            font-weight: 500;
        }

        .section-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-top: 15px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .updates-grid {
                grid-template-columns: 1fr;
            }
            
            .blog-card {
                padding: 20px;
            }
            
            .blog-meta {
                flex-direction: column;
                gap: 8px;
            }
        }

        /* Featured Posts Section */
        .featured-posts {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .section-title {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background: #c895d6;
        }

        .featured-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .featured-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .featured-image {
            position: relative;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .featured-card.large .featured-image {
            height: 300px;
        }

        .featured-card.small .featured-image {
            height: 200px;
        }

        .featured-card:hover .featured-image img {
            transform: scale(1.05);
        }

        .category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #c895d6;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 1;
        }

        .featured-content {
            padding: 25px;
        }

        .featured-card.large h3 {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
            line-height: 1.4;
        }

        .featured-card.small h4 {
            font-size: 1.2rem;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
            line-height: 1.4;
        }

        .featured-content p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .meta-info {
            display: flex;
            gap: 15px;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .meta-info span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .meta-info i {
            color: #c895d6;
        }

        @media (max-width: 768px) {
            .featured-card.large .featured-image,
            .featured-card.small .featured-image {
                height: 200px;
            }
            
            .featured-content {
                padding: 20px;
            }
            
            .featured-card.large h3 {
                font-size: 1.3rem;
            }
            
            .featured-card.small h4 {
                font-size: 1.1rem;
            }
        }

        /* Featured Posts Styles */
        .featured-posts {
            padding: 60px 0;
            background-color: white;
        }

        .section-title {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .featured-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .featured-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .featured-image {
            position: relative;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .featured-card.large .featured-image {
            height: 300px;
        }

        .featured-card.small .featured-image {
            height: 200px;
        }

        .featured-card:hover .featured-image img {
            transform: scale(1.05);
        }

        .category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #c895d6;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 1;
        }

        .featured-content {
            padding: 25px;
        }

        .featured-card.large h3 {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
            line-height: 1.4;
        }

        .featured-card.small h4 {
            font-size: 1.2rem;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
            line-height: 1.4;
        }

        .meta-info {
            display: flex;
            gap: 15px;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .meta-info span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Latest Updates Styles */
        .latest-updates {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .update-badge {
            display: inline-block;
            background: #c895d6;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .update-title {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .update-filters {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .filter-btn {
            padding: 10px 24px;
            border: none;
            background: white;
            border-radius: 30px;
            color: #2c3e50;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #c895d6;
            color: white;
        }

        .updates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            padding: 10px;
        }

        .update-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .update-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .update-category {
            display: inline-block;
            background: #c895d6;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .update-meta {
            display: flex;
            gap: 15px;
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .update-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .update-title {
            font-size: 1.25rem;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
            line-height: 1.4;
        }

        .update-excerpt {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .featured-card.large .featured-image,
            .featured-card.small .featured-image {
                height: 200px;
            }
            
            .featured-content,
            .update-card {
                padding: 20px;
            }
            
            .featured-card.large h3 {
                font-size: 1.3rem;
            }
            
            .featured-card.small h4 {
                font-size: 1.1rem;
            }
            
            .update-meta {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo" class="mr-2" style="height: 40px;">
            <span class="font-weight-bold">AcademyCodes</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kelas_coding') }}">
                        <i class="fas fa-laptop-code mr-1"></i> Kelas Coding
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        <i class="fas fa-info-circle mr-1"></i> Tentang Kami
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                        <i class="fas fa-question-circle mr-1"></i> Bantuan
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('bantuan') }}">
                            <i class="fas fa-envelope mr-2"></i> Kontak Kami
                        </a>
                        <a class="dropdown-item" href="{{ route('blog') }}">
                            <i class="fas fa-book-reader mr-2"></i> Blog Edukasi
                        </a>
                        <a class="dropdown-item" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login Akun
                        </a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('daftar') }}" class="btn btn-dark ml-3">
                        <i class="fas fa-user-plus mr-1"></i> Daftar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- Hero Section -->
    <section class="blog-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="hero-badge">Blog AcademyCodes</span>
                    <h1 class="hero-title">Jelajahi Dunia Programming</h1>
                    <p class="hero-subtitle">Temukan artikel terbaru seputar teknologi, programming, dan pengembangan diri.</p>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('assets/images/blog-hero.svg') }}" alt="Blog Hero" class="hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    <section class="featured-posts">
        <div class="container">
            <h2 class="section-title mb-4">Artikel Pilihan</h2>
            <div class="row">
                <!-- Featured Post Large -->
                <div class="col-lg-7 mb-4">
                    <a href="#" class="text-decoration-none">
                        <div class="featured-card large">
                            <div class="featured-image">
                                <img src="{{ asset('assets/images/featured-1.jpg') }}" alt="Full Stack Developer">
                                <span class="category">Tutorial</span>
                            </div>
                            <div class="featured-content">
                                <h3>Memulai Karir Sebagai Full-Stack Developer</h3>
                                <p>Pelajari langkah-langkah menjadi seorang Full-Stack Developer yang handal.</p>
                                <div class="meta-info">
                                    <span><i class="far fa-clock"></i> 10 min read</span>
                                    <span><i class="far fa-calendar-alt"></i> 13 Dec 2024</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Featured Posts Small -->
                <div class="col-lg-5">
                    <a href="#" class="text-decoration-none">
                        <div class="featured-card small mb-4">
                            <div class="featured-image">
                                <img src="{{ asset('assets/images/news-1.jpg') }}" alt="Academy Update">
                                <span class="category">News</span>
                            </div>
                            <div class="featured-content">
                                <h4>Update Terbaru dari AcademyCodes</h4>
                                <div class="meta-info">
                                    <span><i class="far fa-clock"></i> 5 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="text-decoration-none">
                        <div class="featured-card small">
                            <div class="featured-image">
                                <img src="{{ asset('assets/images/news-2.jpg') }}" alt="Academy Update">
                                <span class="category">News</span>
                            </div>
                            <div class="featured-content">
                                <h4>Update Terbaru dari AcademyCodes</h4>
                                <div class="meta-info">
                                    <span><i class="far fa-clock"></i> 5 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Updates Section -->
    <section class="latest-updates">
        <div class="container">
            <div class="section-header text-center">
                <span class="update-badge">Blog Updates</span>
                <h2 class="update-title">Update Terbaru</h2>
            </div>
            
            <div class="update-filters">
                <button class="filter-btn active">Semua</button>
                <button class="filter-btn">Tutorial</button>
                <button class="filter-btn">Teknologi</button>
            </div>

            <div class="updates-grid">
                @foreach(range(1,6) as $index)
                <a href="#" class="text-decoration-none">
                    <div class="update-card">
                        <span class="update-category">Tutorial</span>
                        <div class="update-content">
                            <div class="update-meta">
                                <span><i class="far fa-calendar-alt"></i> {{ now()->subDays($index)->format('d M Y') }}</span>
                                <span><i class="far fa-clock"></i> 5 min read</span>
                            </div>
                            <h3 class="update-title">Tips Belajar Programming untuk Pemula</h3>
                            <p class="update-excerpt">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

   

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand d-flex align-items-center mb-3">
                        <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo" class="footer-logo mr-2">
                        <span>AcademyCodes</span>
                    </div>
                    <p class="footer-description">
                        Platform pembelajaran coding terbaik untuk membantu Anda menguasai keterampilan pemrograman dengan kurikulum terstruktur dan mentor berpengalaman.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('kelas_coding') }}">Kelas Coding</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('blog') }}">Blog</a></li>
                    </ul>
                </div>

                <!-- Programs -->
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="footer-title">Program</h5>
                    <ul class="footer-links">
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile Apps</a></li>
                        <li><a href="#">Data Science</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-4 mb-4">
                    <h5 class="footer-title">Hubungi Kami</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jl. Pendidikan No. 123, Jakarta Selatan</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>+62 821-2345-6789</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@academycodes.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="copyright">© 2024 AcademyCodes. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <ul class="footer-bottom-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bride Suite - منصة تنظيم الأعراس</title>
    <style>

@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Cairo',sans-serif;
}

body{
    background:#f8f5f6;
    color:#333;
    overflow-x:hidden;
}

/* ===== HEADER ===== */

header{
    width:100%;
    padding:18px 70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:fixed;
    top:0;
    right:0;
    z-index:999;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(10px);
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.logo{
    font-size:34px;
    font-weight:800;
    color:#b76e79;
}

nav a{
    text-decoration:none;
    margin-right:25px;
    color:#444;
    font-size:17px;
    transition:.3s;
    font-weight:600;
}

nav a:hover{
    color:#b76e79;
}

/* ===== HERO ===== */

.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:140px 70px 80px;
    background:
    linear-gradient(rgba(255,255,255,0.90),rgba(255,255,255,0.90)),
    url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070');
    background-size:cover;
    background-position:center;
}

.hero-content{
    max-width:650px;
}

.badge{
    display:inline-block;
    background:#f5d7de;
    color:#b76e79;
    padding:10px 18px;
    border-radius:50px;
    margin-bottom:25px;
    font-weight:700;
}

.hero h1{
    font-size:65px;
    line-height:1.4;
    margin-bottom:25px;
    color:#222;
}

.hero h1 span{
    color:#b76e79;
}

.hero p{
    font-size:20px;
    line-height:2;
    color:#555;
    margin-bottom:40px;
}

.hero-buttons{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.btn{
    padding:16px 35px;
    border-radius:14px;
    text-decoration:none;
    font-size:18px;
    font-weight:700;
    transition:.3s;
}

.btn-primary{
    background:#b76e79;
    color:white;
    box-shadow:0 10px 25px rgba(183,110,121,0.35);
}

.btn-primary:hover{
    transform:translateY(-4px);
}

.btn-secondary{
    border:2px solid #b76e79;
    color:#b76e79;
}

.btn-secondary:hover{
    background:#b76e79;
    color:white;
}

/* ===== STATS ===== */

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
    padding:70px;
    margin-top:-70px;
}

.stat-box{
    background:white;
    border-radius:25px;
    padding:35px;
    text-align:center;
    box-shadow:0 10px 35px rgba(0,0,0,0.06);
}

.stat-box h2{
    color:#b76e79;
    font-size:40px;
    margin-bottom:10px;
}

/* ===== SERVICES ===== */

.features{
    padding:100px 70px;
}

.section-title{
    text-align:center;
    margin-bottom:20px;
    font-size:48px;
    color:#222;
}

.section-subtitle{
    text-align:center;
    color:#777;
    margin-bottom:60px;
    font-size:18px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:white;
    padding:35px;
    border-radius:25px;
    transition:.4s;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    position:relative;
    overflow:hidden;
}

.card::before{
    content:'';
    position:absolute;
    width:100%;
    height:6px;
    background:#b76e79;
    top:0;
    right:0;
}

.card:hover{
    transform:translateY(-10px);
}

.icon{
    width:75px;
    height:75px;
    border-radius:18px;
    background:#f9e5e9;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:35px;
    margin-bottom:25px;
}

.card h3{
    color:#b76e79;
    margin-bottom:15px;
    font-size:24px;
}

.card p{
    color:#666;
    line-height:2;
}

/* ===== CTA ===== */

.cta{
    margin:70px;
    background:linear-gradient(135deg,#b76e79,#d99aa7);
    border-radius:35px;
    padding:80px 40px;
    text-align:center;
    color:white;
}

.cta h2{
    font-size:45px;
    margin-bottom:25px;
}

.cta p{
    font-size:20px;
    margin-bottom:35px;
}

/* ===== FOOTER ===== */

footer{
    background:#1f1f1f;
    color:white;
    padding:35px;
    text-align:center;
    margin-top:80px;
}

/* ===== RESPONSIVE ===== */

@media(max-width:900px){

    header{
        padding:20px;
        flex-direction:column;
        gap:15px;
    }

    .hero{
        flex-direction:column;
        text-align:center;
        padding:170px 20px 80px;
    }

    .hero h1{
        font-size:42px;
    }

    .hero-buttons{
        justify-content:center;
    }

    .features,
    .stats{
        padding:40px 20px;
    }

    .cta{
        margin:20px;
    }

}

    </style>
</head>
<body>

<header>

    <div class="logo">Bride Suite</div>

    <nav>
        <a href="#">الرئيسية</a>
        <a href="#">الخدمات</a>
        <a href="#">الباقات</a>
        <a href="#">المزودون</a>
        <a href="#">اتصل بنا</a>
    </nav>

</header>

<section class="hero">

    <div class="hero-content">

        <div class="badge">
            ✨ منصة رقمية لتنظيم الأعراس والمناسبات
        </div>

        <h1>
            اجعل زفافك أكثر <span>فخامة</span> وتنظيمًا
        </h1>

        <p>
            Bride Suite تساعدك على حجز القاعات والمصورين والديكور
            والتجميل والموسيقى وكل خدمات الأعراس بسهولة واحترافية.
        </p>

        <div class="hero-buttons">

            <a href="admin/index.php" class="btn btn-primary">
                الدخول للوحة التحكم
            </a>

            <a href="#" class="btn btn-secondary">
                استكشف الخدمات
            </a>

        </div>

    </div>

</section>

<section class="stats">

    <div class="stat-box">
        <h2>+500</h2>
        <p>مزود خدمة</p>
    </div>

    <div class="stat-box">
        <h2>+1200</h2>
        <p>حجز ناجح</p>
    </div>

    <div class="stat-box">
        <h2>+300</h2>
        <p>قاعة أفراح</p>
    </div>

    <div class="stat-box">
        <h2>98%</h2>
        <p>رضا العملاء</p>
    </div>

</section>

<section class="features">

    <h2 class="section-title">
        خدماتنا الاحترافية
    </h2>

    <p class="section-subtitle">
        كل ما تحتاجه لتنظيم حفل زفاف متكامل في مكان واحد
    </p>

    <div class="cards">

        <div class="card">
            <div class="icon">🏛️</div>
            <h3>قاعات الأفراح</h3>
            <p>
                أفضل القاعات الفاخرة مع نظام حجز وإدارة متكامل.
            </p>
        </div>

        <div class="card">
            <div class="icon">📸</div>
            <h3>التصوير والفيديو</h3>
            <p>
                تصوير احترافي للأعراس والفيديو السينمائي.
            </p>
        </div>

        <div class="card">
            <div class="icon">👗</div>
            <h3>فساتين وبدلات</h3>
            <p>
                أحدث موديلات فساتين الزفاف والبدلات الرجالية.
            </p>
        </div>

        <div class="card">
            <div class="icon">💄</div>
            <h3>التجميل والكوافير</h3>
            <p>
                خدمات احترافية لتجهيز العروس بأفضل الخبراء.
            </p>
        </div>

        <div class="card">
            <div class="icon">🎂</div>
            <h3>الحلويات والكيك</h3>
            <p>
                طلب كيك الأعراس والحلويات الراقية بسهولة.
            </p>
        </div>

        <div class="card">
            <div class="icon">🎵</div>
            <h3>DJ والموسيقى</h3>
            <p>
                فرق موسيقية وDJ لإحياء حفلات الزفاف.
            </p>
        </div>

        <div class="card">
            <div class="icon">🚘</div>
            <h3>تأجير السيارات</h3>
            <p>
                سيارات فاخرة للعروسين والمناسبات الخاصة.
            </p>
        </div>

        <div class="card">
            <div class="icon">🌸</div>
            <h3>الديكور والتزيين</h3>
            <p>
                تنسيق القاعات والورود والديكور الاحترافي.
            </p>
        </div>

    </div>

</section>

<section class="cta">

    <h2>
        ابدأ بتنظيم حفل أحلامك الآن
    </h2>

    <p>
        انضم إلى Bride Suite واحصل على تجربة رقمية متكاملة لتنظيم الأعراس.
    </p>

    <a href="#" class="btn btn-primary">
        ابدأ الآن
    </a>

</section>

<footer>
    جميع الحقوق محفوظة © Bride Suite 2026
</footer>

</body>
</html>
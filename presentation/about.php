<?php include 'includes/header.php'; ?>
  <style>
 
    .about-section {
      max-width: 1000px;
      margin: 50px auto;
      padding: 0 20px;
    }

    .about-section h2 {
      text-align: center;
      font-size: 32px;
      color: #FF69B4;
      margin-bottom: 40px;
    }

    .about-content {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      align-items: center;
      justify-content: center;
    }

    .about-image {
      flex: 1 1 400px;
    }

    .about-image img {
      width: 100%;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .about-text {
      flex: 1 1 400px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .about-text p {
      font-size: 16px;
      line-height: 1.6;
      color: #555;
    }

    .about-text ul {
      list-style: disc inside;
      padding-left: 0;
    }

    .about-text ul li {
      margin-bottom: 10px;
      color: #333;
    }

  
  </style>



  <!-- About Section -->
  <section class="about-section">
    <h2>About BeautyShop</h2>
    <div class="about-content">
      <div class="about-image">
        <img src="image/about-us.webp" alt="BeautyShop Team">
      </div>
      <div class="about-text">
        <p>At <strong>BeautyShop</strong>, we are dedicated to bringing you the finest selection of beauty and skincare products. Our mission is to empower individuals to look and feel their best every day.</p>
        <p>Our store offers:</p>
        <ul>
          <li>High-quality skincare and makeup products.</li>
          <li>Carefully curated items for all skin types.</li>
          <li>Exclusive offers and the latest trends in beauty.</li>
        </ul>
        <p>Our team is passionate about providing excellent customer service and ensuring that every shopping experience is delightful and memorable.</p>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
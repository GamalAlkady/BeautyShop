<?php include 'includes/header.php'; ?>
  <style>
    .contact-section {
      max-width: 1000px;
      margin: 50px auto;
      padding: 0 20px;
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }

    .contact-info,
    .contact-form {
      flex: 1 1 400px;
      background: #fff;
      padding: 30px 25px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .contact-section h2 {
      text-align: center;
      color: #FF69B4;
      margin-bottom: 30px;
    }

    .contact-info p {
      margin-bottom: 15px;
      font-size: 16px;
      line-height: 1.5;
      color: #555;
    }

    .contact-info i {
      color: #FF69B4;
      margin-right: 10px;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 16px;
    }

    .contact-form textarea {
      resize: vertical;
      min-height: 120px;
    }

    .contact-form button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background-color: #FF69B4;
      color: #fff;
      font-size: 18px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .contact-form button:hover {
      background-color: #e7549c;
    }
  </style>


  <!-- Contact Section -->
  <section class="contact-section">


    <div class="contact-info">
      <h2 style="text-align: center;
      color: #FF69B4;
      margin-bottom: 30px;">Contact Us</h2>
      <p><i class="fa-solid fa-map-marker-alt"></i> 123 Beauty Street, Riyadh City, KSA</p>
      <p><i class="fa-solid fa-envelope"></i> contact@beautyshop.com</p>
      <p><i class="fa-solid fa-phone"></i> +966 55 567 6900</p>
      <p>We are here to answer your questions and assist you with your orders.</p>
    </div>

    <div class="contact-form">
      <form id="contactForm">
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
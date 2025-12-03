<?php
// Auth
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Access Denied</title>
        <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Poppins", sans-serif;
            }
            body {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: radial-gradient(circle at top left, #1a0026, #11001a);
                color: white;
                overflow: hidden;
            }
            .modal {
                background: rgba(42, 0, 56, 0.9);
                border: 1px solid #a81ea8;
                border-radius: 16px;
                padding: 40px 60px;
                text-align: center;
                box-shadow: 0 0 25px rgba(168, 30, 168, 0.5);
                backdrop-filter: blur(15px);
                max-width: 420px;
                animation: fadeIn 0.5s ease;
            }
            .modal img {
                height: 80px;
                margin-bottom: 20px;
                border-radius: 10px;
            }
            .modal h2 {
                color: #ff66cc;
                font-size: 1.6rem;
                margin-bottom: 10px;
            }
            .modal p {
                color: #ddd;
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .modal button {
                background: #25d66f;
                border: none;
                padding: 12px 32px;
                color: white;
                border-radius: 8px;
                font-weight: 600;
                font-size: 1rem;
                cursor: pointer;
                transition: 0.3s;
            }
            .modal button:hover {
                background: #2ecc71;
                transform: scale(1.05);
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body>
        <div class="modal">
            <img src="../frontend/Images/finalLogo_real.png" alt="PetaLink Logo">
            <h2>Access Denied</h2>
            <p>You don\'t have permission to access this page.<br>Please log in as an Customer to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Responsive Product Gallery</title>
    <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
    <style>
      /* Reset & basics */
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      }

      body {
        background: #f4f4f9;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
      }

      /* Navigation Bar */
      nav {
        background: #4a90e2;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        flex-wrap: wrap;
      }

      nav .logo {
        font-weight: 700;
        font-size: 1.5rem;
        letter-spacing: 2px;
      }

      nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
      }

      nav ul li {
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
      }

      nav ul li:hover,
      nav ul li.active {
        background-color: rgba(255, 255, 255, 0.25);
      }

      /* Main content container */
      main {
        flex: 1;
        padding: 20px 30px;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
      }

      /* Grid container for products */
      .product-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      }

      /* Product card */
      .product-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease;
      }

      .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgb(0 0 0 / 0.15);
      }

      .product-card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-bottom: 1px solid #ddd;
      }

      .product-info {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }

      .product-info h3 {
        font-size: 1.1rem;
        margin-bottom: 8px;
        color: #333;
      }

      .product-info .price {
        font-weight: 700;
        font-size: 1rem;
        color: #4a90e2;
      }

      /* Responsive nav for small screens */
      @media (max-width: 600px) {
        nav {
          justify-content: center;
        }

        nav ul {
          width: 100%;
          justify-content: space-around;
          margin-top: 10px;
        }
      }
    </style>
  </head>
  <body>
    <nav>
      <div class="logo">FlowerShop</div>
      <ul>
        <li class="active">Home</li>
        <li>Products</li>
        <li>About</li>
        <li>Contact</li>
      </ul>
    </nav>

    <main>
      <div class="product-grid">
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80"
            alt="Rose Bouquet"
          />
          <div class="product-info">
            <h3>Rose Bouquet</h3>
            <div class="price">$25.00</div>
          </div>
        </div>
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1465188035480-9df1b2d57f49?auto=format&fit=crop&w=400&q=80"
            alt="Sunflower Pot"
          />
          <div class="product-info">
            <h3>Sunflower Pot</h3>
            <div class="price">$18.00</div>
          </div>
        </div>
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?auto=format&fit=crop&w=400&q=80"
            alt="Lavender"
          />
          <div class="product-info">
            <h3>Lavender</h3>
            <div class="price">$15.00</div>
          </div>
        </div>
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=400&q=80"
            alt="Orchid"
          />
          <div class="product-info">
            <h3>Orchid</h3>
            <div class="price">$30.00</div>
          </div>
        </div>
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1486308510493-cb8950f9ae66?auto=format&fit=crop&w=400&q=80"
            alt="Daisy"
          />
          <div class="product-info">
            <h3>Daisy</h3>
            <div class="price">$12.00</div>
          </div>
        </div>
        <div class="product-card">
          <img
            src="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=400&q=80"
            alt="Tulip"
          />
          <div class="product-info">
            <h3>Tulip</h3>
            <div class="price">$20.00</div>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>

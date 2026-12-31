<style>
/* ================================
   RESET
================================ */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ================================
   MAIN PAGE
================================ */
.container {
    width: 100%;
    min-height: 100vh;

    padding: 50px 20px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    font-family: "Poppins", Arial, sans-serif;

    background: linear-gradient(
        135deg,
        #667eea,
        #764ba2
    );
}

/* ================================
   TITLE
================================ */
.container h1 {
    width: 500px;

    padding: 30px 35px 20px;

    background: #ffffff;

    color: #4f46e5;

    text-align: center;
    font-size: 30px;
    font-weight: 700;

    border-radius: 20px 20px 0 0;

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.18);
}

/* ================================
   STUDENT LINKS
================================ */
.container li {
    width: 500px;

    list-style: none;

    background: #ffffff;

    padding: 0 35px 15px;
}

/* Last item rounded bottom */
.container li:last-child {
    padding-bottom: 35px;

    border-radius: 0 0 20px 20px;

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.18);
}

/* ================================
   LINK
================================ */
.container li a {
    display: block;

    padding: 16px 20px;

    text-decoration: none;

    color: #374151;

    background: #f8fafc;

    font-size: 18px;
    font-weight: 600;

    border-radius: 12px;

    border-left: 5px solid #4f46e5;

    transition: all 0.3s ease;
}

/* ================================
   HOVER
================================ */
.container li a:hover {
    background: #4f46e5;

    color: #ffffff;

    transform: translateX(8px);

    box-shadow:
        0 6px 15px rgba(79, 70, 229, 0.25);
}
/* ================================
   PRODUCT ID
================================ */
.container li:last-child p {
    margin-top: 15px;

    padding: 12px 20px;

    background: #f8fafc;

    color: #fa0909;

    font-size: 16px;
    font-weight: 600;

    border-radius: 12px;

    border-left: 5px solid #f70606;
}

/* ================================
   ACTIVE / CLICK
================================ */
.container li a:active {
    transform: translateX(4px);
}

/* ================================
   RESPONSIVE
================================ */
@media (max-width: 600px) {

    .container {
        padding: 30px 15px;
    }

    .container h1,
    .container li {
        width: 100%;
        max-width: 500px;
    }

    .container h1 {
        font-size: 24px;
        padding: 25px 20px 18px;
    }

    .container li {
        padding-left: 20px;
        padding-right: 20px;
    }

    .container li a {
        font-size: 16px;
    }
}



</style>


<div class="container">
    <h1>LIST PRODUCT INFORMATION FORM</h1>
    <li>
        <a href="{{ url('/product/1') }}">PRODUCT 1</a>
    </li>
        <li>
        <a href="{{ url('/product/2') }}">PRODUCT 2</a>
    </li>
        <li>
        <a href="{{ url('/product/3') }}">PRODUCT 3</a>

    @if (isset($productid))
            <p>Product ID: {{ $productid }}</p>
    @endif
</div>
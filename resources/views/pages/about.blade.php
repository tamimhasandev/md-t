<!DOCTYPE html>
    <html>
    <head>
      <meta charset='utf-8'>
      <meta name='viewport' content='width=device-width'>
      <title>About us - {{ config('app.name') }}</title>
      <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

*::after,
*::before {
    box-sizing: border-box;
    padding: 0;
    margin: 0;
}

:root {
    --primary-color: #fff;
    --grey-color: #666;
    --dar-blue-color: hsl(223deg 57% 12%);
    --medium-font-size: 18px;
    --small-font-size: 16px;
}

body {
    font-family: "Poppins", sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    max-width: 1200px;
    width: 90%;
    margin: auto;
}


/* -======= Contact =====- */

.contact {
    padding-top: 100px;
    padding-bottom: 100px;
    background-color: var(--primary-color);
}

.cont {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

contact-text {
    flex-basis: 48%;
}

.contact-text p {
    font-size: 32px;
    margin-bottom: 30px;
    margin-right: 40px;
}

.contact-text h6,
.contact-text .address,
.contact-text .mail {
    font-size: var(--medium-font-size);
}

.contact-text h6 {
    color: var(--dar-blue-color);
}

.contact-form {
    flex-basis: 48%;
}

.cont .contact-form form {
    display: flex;
    flex-direction: column;
}

.cont .contact-form form label {
    font-size: var(--medium-font-size);
    padding: 10px 0;
}

.cont .contact-form form input,
.cont .contact-form form textarea {
    font-size: var(--medium-font-size);
    padding: 10px 0;
    resize: none;
    margin: 6px 0;
    border-radius: 12px;
    outline: none;
    border: 2px solid var(--grey-color);
}

.cont .contact-form form input[type="submit"] {
    margin: 16px 0;
    width: 26%;
    cursor: pointer;
    border: 2px solid var(--dar-blue-color);
    font-size: var(--medium-font-size);
    background-color: var(--dar-blue-color);
    color: var(--primary-color);
    font-weight: 500;
    transition: 0.4s;
}

.cont .contact-form form input[type="submit"]:hover {
    background-color: var(--primary-color);
    color: var(--dar-blue-color);
    font-weight: 600;
}

/* -======= Media Queriers =====- */

@media (max-width: 500px) {
    .cont {
        display: block;
        flex-direction: column;
    }
    .contact {
        padding-top: 0;
    }
    .cont .contact-form form input,
    .cont .contact-form form textarea {
        width: 100%;
    }
    .cont .contact-form form input[type="submit"] {
        width: 23%;
        font-size: var(--small-font-size);
    }
    .contact-text p {
        margin-right: 0;
    }
}

@media (min-width: 501px) and (max-width: 768px) {
    .cont {
        display: block;
        flex-direction: column;
    }
    .contact {
        padding-top: 0;
    }
    .cont .contact-form form input,
    .cont .contact-form form textarea {
        width: 100%;
    }
    .cont .contact-form form input[type="submit"] {
        width: 23%;
        font-size: var(--small-font-size);
    }
    .contact-text p {
        margin-right: 0;
    }
}
.links-pages > ul {
    display: flex;
    justify-content: center;
    align-items: center;
    list-style: none;
}

.links-pages > ul > li {
    margin-right: 10px;
    background: #e4e4e4;
    border-radius: 5px;
    line-height: 1;
}
.links-pages > ul > li > a {
    display: block;
    padding: 11px;
}
p.support-pages {
    margin-left: 10px;
}

p.support-pages > a {
    text-decoration: none;
    margin-right: 5px;
    color: firebrick;
    border-right: 1px solid firebrick;
    padding-right: 9px;
}
    </style>
    </head>
    <body>
 <div class="contact">
    <div class="cont container">
        <div class="contact-text">
        <h1><p>About us</p></h1>
        <p class="address">Welcome to Gizbird.com - your ultimate destination for all things mobile technology. We are dedicated to providing our users with the most accurate, up-to-date, and in-depth information on the latest mobile devices in the market, including smartphones, watches, tablets, and other mobile gadgets.</p>
        <p class="address">Our team of gadget technology experts, who have been in the industry since 2015, have a passion for staying on top of the latest trends and advancements in the mobile world. We are committed to providing our users with unbiased and honest reviews, comprehensive specifications, and the latest news and updates on the latest mobile devices.</p>
        <p class="address">At <a href="{{ url('/') }}">gizbird.com</a>, we understand that choosing the right mobile device can be a daunting task. That's why we strive to make the process as simple and easy as possible by providing our users with the most comprehensive information on mobile devices to help them make informed decisions. Whether you are a tech enthusiast or a casual user, we have something for everyone.</p>
        <p class="address">        
            We also have a community forum where users can connect with other mobile technology enthusiasts and share their thoughts and experiences with different mobile devices. We value your feedback and suggestions and are constantly working to improve our website and provide our users with an even better experience.</p>
            <p class="support-pages address"><a href="{{ url('/') }}">Home</a><a href="{{ url('/ads') }}">advertising with us</a> <a href="{{ url('/contact') }}">contact us</a> <a href="{{ url('/privacy') }}">privacy policy</a></p>
            <p class="address"><strong><b>Thank you for choosing gizbird.com, we are honored to be your go-to source for all things mobile technology.</b></strong></p>
        </div>
    </div>
 </div>
    </body>
    </html>
      
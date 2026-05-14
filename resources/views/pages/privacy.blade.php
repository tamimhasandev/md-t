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
    font-size: 26px;
    margin-bottom: 20px;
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
    .contact-text p {
        margin-right: 0;
        word-break: break-word;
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
ol.user-regi-rule > li {
    margin-bottom: 10px;
    margin-left: 10px;
}
    </style>
    </head>
    <body>
 <div class="contact">
    <div class="cont container">
        <div class="contact-text">
        <h1><p>Privacy Policy</p></h1>
        <p>WHO WE ARE ?</p>
        <p class="address">We are gizbird.com. A mobile phone information provider website.</p>
        <p>OUR SITE SAFE AND SECURE?</p>
        <p class="address">Of course yes, Your information is very important to us. We monitor how you view our website with your information. So that we can give you better user experience in the future. we have a number of privacy policies that will ensure the privacy of visitors. We collect some personal information from visitors, but we do not abuse the information. We collect both personal and non-personal information that is safe and secure. You can rely on our privacy policy.</p>
        <p>WEB BROWSER COOKIES</p>
        <p class="address">Our site or the programs used on our site (such as Google AdSense, Google Analytics, etc.) analyze the effectiveness of ads to collect user / visitor data, serve banner ads relevant to your interests, analyze traffic, improve user experience and protect your data . A cookie is a small piece sent to your browser when you visit our website. It will record information about your visit which will help us to serve more relevant and interesting content and ads. A user may choose to set their web browser to reject cookies or to warn you when sending cookies.</p>
        <p>GOOGLE ADSENSE</p>
        <p class="address">        
            Some of the ads may be served by Google. Google’s use of the DART cookie enables it to serve ads to Users based on their visit to our Site and other sites on the Internet. DART uses “non personally identifiable information” and does NOT track personal information about you, such as your name, email address, physical address, etc. You may opt out of the use of the DART cookie by visiting the Google ad and content network privacy policy at http://www.google.com/policies/technologies/ads/</p>
            <p>User Registration Policy</p>
            <ol class="user-regi-rule">
                <li>Collection of Personal Information: During the user registration process, we collect personal information such as your email address. This information is used solely for the purpose of sending email updates to registered users.

                </li>
                <li>Use of Personal Information: The personal information collected during the user registration process will not be used for any other purpose or shared with third parties.

                </li>
                <li>Data Security: We take appropriate measures to protect your personal information and ensure its confidentiality.

                </li>
                <li>
                    Email Communication: By registering, you consent to receive email communication from us. You may opt-out of receiving these emails at any time by using the unsubscribe link provided in the emails.
                </li>
                <li>
                    Changes to Policy: We reserve the right to modify this User Registration Policy at any time without prior notice. Any changes will be posted on our website and become effective immediately.
                </li>
                <li>Questions: If you have any questions about this User Registration Policy, please contact us <a href="{{ url('/contact') }}">here</a>. </li>

            </ol>
            <p class="support-pages address"><a href="{{ url('/') }}">Home</a><a href="{{ url('/ads') }}">advertising with us</a> <a href="{{ url('/about') }}">about us</a> <a href="{{ url('/contact') }}">contact us</a></p>
        </div>
    </div>
 </div>
    </body>
    </html>
      
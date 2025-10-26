   <!-- Footer Start -->

   <style>
        /* Style for the button container */
        .button-container {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        /* Style for the buttons */
        .chatbot-button-accept {
            /* background-color: #rgb(254 161 22);  */
			background-color: #4CAF50;
            color: white; /* White text color */
            padding: 10px 20px; /* Padding inside the button */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Cursor on hover */
			margin: 5px;
        }
		.chatbot-button-reject {
            /* background-color: #rgb(254 161 22);  */
			background-color: #DB232C;
            color: white; /* White text color */
            padding: 10px 20px; /* Padding inside the button */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Cursor on hover */
			margin: 5px;
        }
        /* Hover effect for the buttons */
        .chatbot-button-accept:hover {
            background-color: #45a049; /* Darker green on hover */
        }
		.chatbot-button-reject:hover {
            background-color: #B51D25; /* Darker green on hover */
        }
	</style>

   <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Company</h4>
                        <a class="btn btn-link" href="">About Us</a>
                        <a class="btn btn-link" href="">Contact Us</a>
                        <a class="btn btn-link" href="">Reservation</a>
                        <a class="btn btn-link" href="">Privacy Policy</a>
                        <a class="btn btn-link" href="">Terms & Condition</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>
                        <p class="mb-2"><i class="bi bi-geo-alt-fill"></i>&nbsp;New Delhi, India</p>
                        <p class="mb-2"><i class="bi bi-telephone-fill"></i>&nbsp;+91 8130298353</p>
                        <p class="mb-2"><i class="bi bi-envelope"></i>&nbsp;khantaha2112@gmail.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening</h4>
                        <h5 class="text-light fw-normal">Monday - Saturday</h5>
                        <p>09AM - 09PM</p>
                        <h5 class="text-light fw-normal">Sunday</h5>
                        <p>10AM - 08PM</p>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Newsletter</h4>
                        <p>We're here because of you. Thank you for choosing us.</p>
                        <div class="position-relative mx-auto" style="max-width: 400px;">
                            <input class="form-control border-primary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                            <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#"></a>Copyright @Md Taha Khan
							
							<!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
							 <a class="border-bottom" href=""></a><br><br>
                            <a class="border-bottom" href="" target="_blank"></a>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="">Home</a>
                                <a href="">Cookies</a>
                                <a href="">Help</a>
                                <a href="">FQAs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

         <!-- Chatbot -->
<div class="botIcon">
	<div class="botIconContainer">
		<div class="iconInner">
			<i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
		</div>
	</div>
	<div class="Layout Layout-open Layout-expand Layout-right">
		<div class="Messenger_messenger">
			<div class="Messenger_header">
				<h4 class="Messenger_prompt">How can we help you?</h4> <span class="chat_close_icon"><i class="fa fa-window-close" aria-hidden="true"></i></span>
			</div>
			<div class="Messenger_content">
				<div class="Messages">
					<div class="Messages_list"></div>
				</div>
				<form id="messenger">
					<div class="Input Input-blank">
<!-- 							<textarea name="msg" class="Input_field" placeholder="Send a message..."></textarea> -->
						<input name="msg" class="Input_field" placeholder="Send a message...">
						<button type="submit" class="Input_button Input_button-send">
							<div class="Icon">
								<svg viewBox="1496 193 57 54" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
									<g id="Group-9-Copy-3" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" transform="translate(1523.000000, 220.000000) rotate(-270.000000) translate(-1523.000000, -220.000000) translate(1499.000000, 193.000000)">
										<path d="M5.42994667,44.5306122 L16.5955554,44.5306122 L21.049938,20.423658 C21.6518463,17.1661523 26.3121212,17.1441362 26.9447801,20.3958097 L31.6405465,44.5306122 L42.5313185,44.5306122 L23.9806326,7.0871633 L5.42994667,44.5306122 Z M22.0420732,48.0757124 C21.779222,49.4982538 20.5386331,50.5306122 19.0920112,50.5306122 L1.59009899,50.5306122 C-1.20169244,50.5306122 -2.87079654,47.7697069 -1.64625638,45.2980459 L20.8461928,-0.101616237 C22.1967178,-2.8275701 25.7710778,-2.81438868 27.1150723,-0.101616237 L49.6075215,45.2980459 C5.08414042,47.7885641 49.1422456,50.5306122 46.3613062,50.5306122 L29.1679835,50.5306122 C27.7320366,50.5306122 26.4974445,49.5130766 26.2232033,48.1035608 L24.0760553,37.0678766 L22.0420732,48.0757124 Z" id="sendicon" fill="#96AAB4" fill-rule="nonzero"></path>
									</g>
								</svg>
							</div>
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- Chatbot -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/wow/wow.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/easing/easing.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/waypoints/waypoints.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/counterup/counterup.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/tempusdominus/js/moment.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="<?php echo APPURL; ?>/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="<?php echo APPURL; ?>/js/main.js"></script>

    <script>
        jQuery(document).ready(function($) {
	jQuery(document).on('click', '.iconInner', function(e) {
		jQuery(this).parents('.botIcon').addClass('showBotSubject');
		$("[name='msg']").focus();
	});

	jQuery(document).on('click', '.closeBtn, .chat_close_icon', function(e) {
		jQuery(this).parents('.botIcon').removeClass('showBotSubject');
		jQuery(this).parents('.botIcon').removeClass('showMessenger');
	});

	jQuery(document).on('submit', '#botSubject', function(e) {
		e.preventDefault();

		jQuery(this).parents('.botIcon').removeClass('showBotSubject');
		jQuery(this).parents('.botIcon').addClass('showMessenger');
	});
	
	/* Chatboat Code */
	$(document).on("submit", "#messenger", function(e) {
		e.preventDefault();
		var val = $("[name=msg]").val().toLowerCase();
		var mainval = $("[name=msg]").val();
        var emailID = 'khantaha2112@gmail.com';
		name = '';
		nowtime = new Date();
		nowhoue = nowtime.getHours();

		function userMsg(msg) {
			$('.Messages_list').append('<div class="msg user"><span class="avtr"><figure style="background-image: url(https://mrseankumar25.github.io/Sandeep-Kumar-Frontend-Developer-UI-Specialist/images/avatar.png)"></figure></span><span class="responsText">' + mainval + '</span></div>');
		};
		function appendMsg(msg) {
			$('.Messages_list').append('<div class="msg"><span class="avtr"><figure style="background-image: url(https://mrseankumar25.github.io/Sandeep-Kumar-Frontend-Developer-UI-Specialist/images/avatar.png)"></figure></span><span class="responsText">' + msg + '</span></div>');
			$("[name='msg']").val("");
		};


	/*  ---------------------Added by Aa -----------------------------*/
		// addons by Aa
		function appendButton() {
        	// Create a div element
			var newDiv = $("<div>");
			// Create a button element
			var bookNow = $("<button>").text("Book Now").addClass("chatbot-button-accept");
        	var bookLater = $("<button>").text("Book Later").addClass("chatbot-button-reject");
			// Add a click event listener to the button
			bookNow.on("click", function() {
				// Redirect to booking.php
				// window.location.href = 'booking.php';
				window.location.href = 'restaurants.html';
        	});
			bookLater.on("click", function() {
				// Share message
				appendMsg("See You Later :(");
				bookNow.remove();
				bookLater.remove();
        	});
			// Append the button to the div
			newDiv.append(bookNow);
			newDiv.append(bookLater);
			// Append the div to the element with class .temp
			$('.Messages_list').append(newDiv);
			// appendMsg(newDiv);
		}
		/*	------------------------------------------------------------------- */
		
		userMsg(mainval);

		if( val.indexOf("hello") > -1 || val.indexOf("hi") > -1 || val.indexOf("good morning") > -1 || val.indexOf("good afternoon") > -1 || val.indexOf("good evening") > -1 || val.indexOf("good night") > -1 ) {
			if(nowhoue >= 12 && nowhoue <= 16) {
				appendMsg('Good Afternoon!');
				appendMsg("Need any assistance for today's Lunch?");
			} else if(nowhoue >= 10 && nowhoue <= 12) {
				appendMsg('Hii!');
			} else if(nowhoue >= 0 && nowhoue <= 10) {
				appendMsg('Good Morning!');
				appendMsg("Need any assistance for today's Breakfast?");
			} else {
				appendMsg('Good Evening!');
				appendMsg("Need any assistance for today's Dinner?");
				appendMsg("Email Id <br/><a href='mailto:khantaha2112@gmail.com'>khantaha2112@gmail.com</a>");

			}

			appendMsg("What's you name?");

		} else if( val.indexOf("i have problem with") > -1) {
			if (val.indexOf("") > -1 || val.indexOf("gf") > -1) {

				appendMsg(".");
				appendMsg("is it helpful? (yes/no)");

			} else if (val.indexOf("") > -1 || val.indexOf("bf") > -1) {
				appendMsg("bye something for him.");
				appendMsg("is it helpful? (yes/no)");
			} else {
				appendMsg("Welcome to Restoran! How I can assist you today?");
				appendMsg("Would you like to make a reservation for[date and time] ??");
				appendMsg("Check out our latest specials and promotions! Would you like to know about our current offers?");
				appendMsg("Planning a special event? We can help you with venue booking, catering, and more. Tell me about your event.");
				appendMsg("Sorry, not able to get you, please ask something else.");
			}
		} else if( val.indexOf("yes") > -1) {

			var nowtime = new Date();
			var nowhoue = nowtime.getHours();
			appendMsg("It's my pleasure! I can help you...");

			saybye();
		} else if( val.indexOf("no") > -1) {

			var nowtime = new Date();
			var nowhoue = nowtime.getHours();
			appendMsg("It's my bad, not able to help you. Please try later");
			saybye();
		} else if( val.indexOf("my name is ") > -1 || val.indexOf("i am ") > -1 || val.indexOf("i'm ") > -1 || val.split(" ").length < 2 ) {/*|| mainval != ""*/
			// var name = "";
			if(val.indexOf("my name is") > -1) {
				name = val.replace("My name is", "");
			}

			else if(val.indexOf("i am") > -1) {
				name = val.replace("I am", "");
			}

			else if(val.indexOf("i'm") > -1) {
				name = val.replace("I'm", "");
			}

			else {
				name = mainval;
			}

			// appendMsg("hi " + name + ", how can i help you?");
			appendMsg("Hi " + name + ", How can I help you?");

		/* ------------------------------------------------------- */	
			// addons by Aa
			appendMsg("Do you want to book a table?");
			appendButton();
		/* ------------------------------------------------------- */

		} else  {

			appendMsg("Explore our menu for a delightful culinary experience. What type of cuisine are you in the mood for?");
			
			appendMsg("Sorry I'm not able to understand what do you want to say, So please contact our support team");
            appendMsg("Email Id <br/><a href='mailto:khantaha2112@gmail.com@gmail.com'>khantaha2112@gmail.com</a>");
		}

		function saybye() {
			if (nowhoue <= 10) {
				appendMsg("Have a Nice Day! :)");
			} else if (nowhoue >= 11 || nowhoue <= 20) {
				appendMsg("Bye!");
			} else {
				appendMsg("Good Night!");
			}
		}

		var lastMsg = $('.Messages_list').find('.msg').last().offset().top;
		$('.Messages').animate({scrollTop: lastMsg}, 'slow');
	});
	/* Chatboat Code */
})
    </script>

</body>

</html>
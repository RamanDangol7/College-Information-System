<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Whitefield International College</title>
	<link rel="stylesheet" type="text/css" href="project1.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      
	<script>
		function toggleDropdown() {
			document.getElementById("dropdown-content").classList.toggle("show");
		}

		// Close the dropdown if the user clicks outside of it
		window.onclick = function(event) {
			if (!event.target.matches('.dropbtn')) {
				var dropdowns = document.getElementsByClassName("dropdown-content");
				for (var i = 0; i < dropdowns.length; i++) {
					var openDropdown = dropdowns[i];
					if (openDropdown.classList.contains('show')) {
						openDropdown.classList.remove('show');
					}
				}
			}
		}
	</script>
</head>
<body>
	<section class="header ">
		<nav>
			<a href="p.html"><img src="whitefieldlogo.png"></a>
			<div class="nav-links">
				<ul>
					<li><a href="#">Home</a></li>
					<li><a href="about.php">About</a></li>
					<li><a href="course.php">Course</a></li>
					<!-- <li><a href="#">Blog</a></li> -->
					<li><a href="contact.php">Contact</a></li>
					<li class="dropdown">
						<a href="#" class="dropbtn" onclick="toggleDropdown()">Log in</a>
						<div id="dropdown-content" class="dropdown-content">
							<a href="admin_login.php">Admin</a>
							<a href="students_login.php">Students</a>
						</div>
					</li>
					<li><a href="Registration.php">Register Now</a></li>


				</ul>
			</div>
		</nav>
		<div class="text-box">
			<h1>Welcome</h1>
			<p>Whitefield International College has a tradition of opening up new avenues to potential students who are in quest of a brighter and more secured future.</p>
			<a href="about.html" class="hero-btn">Visit Us To Know More</a>
		</div>
	</section>

	<section class="course">
		<h1> Course We Offer</h1>
		<p></p>

		<div class="row">
			<div class="course-col">
				<h3>BCA</h3>
				<img src="">
				<p>Bachelor of Computer Application is a 4 years (8 Semesters) degree. 
					The 4 years program in computer application has been started with the objectives to
					 provide qualified computer software developers. 
					IT Professionals having wide range of knowledge in the technical field.
					 Students learn to solve computer based problem of different types of business house,
					  corporate sector and industries.</p>
			</div>

			<div class="course-col">
				<h3>BBS</h3>
				<p>With the active support from business and management scholars and its re-engineered 
					infrastructure Bachelors in Business Studies at WhiteField International College is already a trademark
					in business education. Since the programme inception in 2003. BBS methodologies are practical
					and strategic. These methodologies are completely in line with maximizing learning among the students.
					 Not to mention that our BBS graduates are excelling at the 
					ever challenging demands of the country's corporate fraternity.
				</p>
			</div>
			
		</div>
	</section>

	<!-- college facilities -->
	<section class="facility">
		<h1>Our Facilities</h1>
		<p></p>
		<div class=" row">
			<div class="facilities-col">
				<img src="https://th.bing.com/th/id/OIP.vfRepvvRhOm_1iHBC7m69QHaFj?rs=1&pid=ImgDetMain">
				<h3>Modern Computer Lab</h3>
				<p>College computer labs serve as essential hubs for students and faculty, providing access to technology resources. These spaces offer internet connectivity, printers, and scanners, enabling users to complete assignments, research, and other tasks.</p>
			</div>
			<div class="facilities-col">
				<img src="https://th.bing.com/th/id/R.618d9ece52b796bee97feca6bfae751b?rik=kYgFxttXOafTUQ&pid=ImgRaw&r=0">
				<h3> Training and Placement</h3>
				<p>Colleges provide comprehensive training programs to equip students with industry-relevant skills. Placement cells actively engage with corporations to secure job opportunities. Workshops and career fairs are regular events, bridging the gap between students and employers. These initiatives ensure graduates are career-ready upon completing their studies.</p>
			</div>
			<div class="facilities-col">
				<img src="https://ssracs.edu.in/wp-content/uploads/2021/06/Confrence-Hall-e1624449507143.jpeg">
				<h3>Infrastructures</h3>
				<p>A college’s infrastructure is the backbone of its academic environment. It includes well-equipped labs, a resource-rich library, and interactive classrooms. Recreational areas and Wi-Fi connectivity enhance the learning experience. These facilities support a student’s journey towards excellence.</p>
			</div>
		</div>

		<div class="row">
			<div class="facilities-col">
					<img src="https://i.pinimg.com/originals/5d/3f/a3/5d3fa3a2a9b56d5779579cb9f7b6f4a9.jpg" alt="librarypphoto">
					<h3>World Class Library</h3>
					<p>A college library is like a treasure trove of knowledge within the campus. It’s where you find books, journals, and other resources to support your studies. Think of it as a place where you can explore, learn, and discover new things.</p>
			</div>
			<div class="facilities-col">
				<img src="https://th.bing.com/th/id/OIP.J_m0aqWMx3j0oeEbdx3kLQHaE8?w=1600&h=1067&rs=1&pid=ImgDetMain" alt="">
				<h3>Largest Play Ground</h3>
				<p>A college playground is like a fun outdoor area on campus. It’s where students can relax, play sports, and hang out with friends. Picture green lawns, basketball courts, and benches – all part of the vibrant college experience.</p>
			</div>
			<div class="facilities-col">
				<img src="https://civileats.com/wp-content/uploads/2016/04/21953541749_e2b355be48_b.jpg" alt="">
				<h3>Tasty and Healthy Food</h3>
				<p>Discover delicious and nutritious options in your college cafeteria! Try easy microwave chicken enchiladas, a quick microwave broccoli and cheese rice bowl, or opt for spicy potato kale bowls if you’re looking for a vegan-friendly meal.</p>
			</div>
		</div>

	</section>
	<!-- -----Testimonial----- -->
	<section class="testimonial">
		<h1>What our students says</h1>
		<div class="row">
			<div class="testimonial-col">
				<img src="https://static.vecteezy.com/system/resources/previews/025/025/476/large_2x/beautiful-student-asian-woman-with-backpack-and-books-outdoor-smile-girl-happy-carrying-a-lot-of-book-in-college-campus-portrait-female-on-international-asia-university-education-study-school-free-photo.jpg">
				<div><p>Academic resources are outstanding, and the amount of help offered students to enhance both personal and academic life is nearly overwhelming. Classes includes stimulating discussion and ample opportunity to make lasting connections with peers, mentors, and professors across college. Student life is diverse and varied, allowing for nearly any club or activity to thrive if students are interested in participating.</p>
				
					<h3>Jenny Thapa</h3>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star-o"></i>
				</div>
			</div>
			<div class="testimonial-col">
				<img src="https://i.pinimg.com/736x/09/3b/26/093b262241153209a982ea0e6bb891da.jpg">
				<div><p>I have found my home at Whitefield International College. It has pushed me to understand the hard work that is required for success. There are plenty of extracurricular activities I can participate in to supplement my learning, develop my skills and quality in different fields. I know that my experience here will only have a positive impact on what I am capable of doing in the future.</p>
				
				<h3>Sunita Lamshal</h3>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star"></i>
					<i class="fa fa-star-half-o"></i>
				</div>
			</div>
		</div>
	</section>

	<!-- -----Call to Action---- -->

	<!-- -----Footer---- -->

	<section class="footer">
		<h4>About Us</h4>
		<p>IDENTIFY THE DIFFERENCE IN YOU!</p>
		<div class="icons">
	<p>Follow us</p>
			<i class="fa fa-facebook"></i>
			<i class="fa fa-twitter"></i>
			<i class="fa fa-instagram"></i>
			<i class="fa fa-linkedin"></i>
		</div>
	</section>
</body>
</html> 
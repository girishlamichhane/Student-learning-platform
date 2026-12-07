<?php

require_once 'functions.php';

$topics= [
	["title"=>"How the Internet Connects the World",
	"description"=>"Billions of people communicate, learn, and share information through the internet everyday. Understanding how networks, websites, and online services work helps students appreciate the technology that powers modern communication and learning.",
	"image"=>"internet.jpg",
	"alt"=>"Internet network illustration",
	"category"=>["Level"=>"Beginner",
				"Length"=>4]],

	["title"=>"The Rise of Artificial Intelligence",
	"description"=>"Artificial Intelligence is transforming industries across the globe. From virtual assistances and recommendation systems to healthcare and educations, AI is helping people solve complex problems and discover new possibilities.",
	"image"=>"ai.jpg",
	"alt"=>"Arificial Intelligence concept",
	"category"=>["Level"=>"Intermediate",
				"Length"=>6]],

	["title"=>"Building the Modern Web",
	"description"=>"Behind every website is a combination of technologies that bring ideas to life. HTML provides structure, CSS creates visual design, and modern web development techniques ensure that websites remain accessible and responsive on different devices.",
	"image"=>"web.jpg",
	"alt"=>"Web development workspace",
	"category"=>["Level"=>"Beginner",
				"Length"=>5]],

	["title"=>"Why Data Matters",
	"description"=>"Data plays a crucial role in decision-making, innovation, and technological advancement. Understanding how information is collected, managed, and analyzed helps students recognize the importance of databases and digital systems in every day life.",
	"image"=>"data.jpg",
	"alt"=>"Data analysis dashboard showing charts and information",
	"category"=>["Level"=>"Advanced",
				"Length"=>4]],
];
//task3
// $beginnerTopics =array_filter($topics, fn($topic) =>$topic["category"]["Level"] === "Beginner");

// $topicSummaries =array_map(fn($topic)=>$topic["title"]."(".$topic["category"]["Length"]."weeks)",$topics);
// $totalWeeks =array_reduce($topics,fn($total,$topic)=>$total + $topic["category"]["Length"], 0);

$beginnerTopics =
    getTopicsByLevel(
        $topics,
        "Beginner"
    );

$topicSummaries =
    getTopicSummaries($topics);

$totalWeeks =
    getTotalWeeks($topics);

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<title>Timro Gyan - Student Learning Resources</title>

	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<div class="logo">TG</div> 
		<h1>Timro Gyan</h1>
		<p>ज्ञानको यात्रा, सफलताको आधार</p>
		<p>Timro Gyan is a learning platform designed for students to discover resources, strengthen their understanding, and stay connected with academic opportunities.</p>
	</header>

	<nav>
		<a href="#home">Home</a>
		<a href="#resources">Resources</a>
		<a href="#media">Media</a>
		<a href="#announcements">Announcements</a>
		<a href="#contact">Contact</a>
	</nav>

	<main>
		<div class="content">

		<section id="home">
			<h2>Welcome to Timro Gyan</h2>

			<p>Learning is more than completing assignments and preparing for exams. Timro Gyan is designed to help students discover new knowledge, access valuable resources, and make learning a more engaging experience.</p>

			<p>Through tutorials, study materials, multimedia content, and academic announcements, the platform brings together the resources which students need to stay informed and continue growing both inside and outside the classroom .</p>
		</section>

		<section id="resources">
			<h2>Knowledge Corner</h2>

			<p>Knowledge is constantly evolving, and learning goes beyond textbooks and classrooms. In this section, students can explore fascinating topics, discover emerging technologies, and gain insights into ideas that are shaping the modern world. From the foundations of the internet to the innovations of AI, every topic offers an opportunity to expand knowledge and develop a broader understanding of today's digital society.</p>

			<?php foreach ($topics as $topic):?>


			<article>
				<h3><?= $topic["title"] ?></h3>

				<p><?= $topic["description"] ?></p>

				<!-- Week 2 implementation kept for reference.
				Disabled to preserve the original Week 1 appearance.
				<img src="<?= $topic["image"] ?>"
					alt="<?= $topic["alt"]?>">
				<p><strong>Category:</strong>
					<?=$topic["category"] ["Level"]?></p> -->

			</article>

			<?php endforeach; ?>

		</section>


			<section>
				<h2>Beginner Topics</h2>
				<?php foreach($beginnerTopics as $topic): ?>
					<article>
						<h3><?= $topic["title"] ?></h3>
						<p><?= $topic["description"] ?></p>
					</article>
				<?php endforeach; ?>
			</section>
			<section>
				<h2>Topics At A Glance</h2>
				<ul>
					<?php foreach ($topicSummaries as $summary): ?>
						<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
			<section>
				<h2>Study Statistics</h2>
				<p>Total study time:
				<?= $totalWeeks?> weeks</p>
			</section>


		<section id="media">
			<h2>Learning Media</h2>

			<p>Learning becomes more engaging when information is presented through different forms of media. Explore visual, video, and audio resources designed to support students in their learning journey.</p>

			<h3>Learning Platform Preview</h3>
			<figure>
				<img src="tg.png" alt="Students using digital learning resources" >
				<figcaption>Online learning platform displaying video lessons and digital education resources.</figcaption>
			</figure>

			<h3>Featured Learning Video</h3>
			<video controls >
				<source src="tgv.mp4" type="video/mp4">
					Your browser does not support the video tag.
			</video>
			<p class="media-caption">A glimpse of modern learning through digital technology.</p>

			<h3>Learning Podcast</h3>
			<audio controls>
				<source src="tg(au).mp3" type="audio/mpeg">
					Your browser does not support the audio element.
			</audio>
			<p class="media-caption">Listen to a brief introduction to Timro Gyan and its mission to support students through learning, discovery, and academic growth.</p>

		</section>

		<section id="announcements">
			<h2>Announcements</h2>

			<p>Stay informed with the latest updates, featured learning opportunities, and academic highlights from TIMRO GYAN. </p>

			<article>
				<h3>Knowledge Corner Expanded</h3>

			<p>New topics including Artificial Intelligence and Data Management have been added to the Knowledge Corner section.
			Students are encouraged to explore these areas to gain insight into modern technologies shaping the world today.</p>
			</article>

			<article>
				<h3>Featured Topic of the week</h3>

				<p>This week's featured topic is "How the Internet Connects the World." Visit the Knowledge Corner to discover how global communication, online learning, and digital services rely on interconnected networks.</p>
			</article>
			
			<article>
				<h3>Learning Challenge</h3>
				<p>Take on this week's challenge by exploring a topic you have never studied before. Expanding your knowledge beyond your usual interests can help develop curiosity and critical thinking skills.</p>
			</article>

		</section>
	</div>

		<aside>
			<h2>Did You Know?</h2>
			<p>The first website was created by Tim Berners-Lee in 1991 and is still accessible today.</p>

			<h3>Study Tip</h3>
			<p>Reviewing notes within 24 hours of learning a topic can improve understanding and long-term retention.</p>

			<h3>Featured Topic</h3>
			<p>Artificial Intelligence is one of the fastest-growing fields in technology and is transforming industries around the world.</p>

			<h3>Quick Links</h3>
			<ul>
				<li><a href="#home">Home</a></li>
				<li><a href="#resources">Knowledge Corner</a></li>
				<li><a href="#media">Learning Media</a></li>
			</ul>

			<h3>Quote of the Day</h3>
			<p>"The beautiful thing about learning is that no one can take it away from you."</p>

			<h3>Daily Challenge</h3>
			<p>Spend 15 minutes learning something outside your current area of study and summarize one key takeaway.</p>
		</aside>

	</main>

	<footer id="contact">
		<h2>Contact</h2>

		<p>Thank you for visiting Timro Gyan.</p>

		<p>Email :support@timrogyan.com</p>
	</footer>


</body>
</html>
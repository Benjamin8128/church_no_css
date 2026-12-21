<!DOCTYPEhtml>

<html>

<body>
<center>
<?php include __DIR__ . '/includes/header.php'; ?>
<h2>Staff Forms</h2>

<form action="/action_page.php">

<label for="name">Name:</label><br>
<input type="text"id="name"name="name"><br>
<label for="dob">Date of Birth:</label><br>
<input type="date"id="date of birth"name="date of birth"><br>
<label for="email">Email:</label><br>
<input type="text"id="email"name="email"><br><br>

<input type="submit"
value="submit"

</form>

<p>if you click the "submt" button,
the form-data will be sent to a page called "/action_page.php".</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
</center>
</body>

</html>
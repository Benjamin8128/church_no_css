<!DOCTYPEhtml>

<html>

<body>
<center>
<?php include __DIR__ . '/includes/header.php'; ?>
<h2>Admin Forms</h2>

<form action="/action_page.php">

<label for="name">Name:</label><br>
<input type="text"id="name"name="name"><br>
<label for="address">Address:</label><br>
<input type="text"id="address"name="address"><br>
<label for="qlf">Qualification:</label><br>
<input type="text"id="qualification"name="qualification"><br><br>

<input type="submit"
value="submit"

</form>

<p>if you click the "submt" button,
the form-data will be sent to a page called "/action_page.php".</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
</center>
</body>

</html>
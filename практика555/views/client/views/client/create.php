<?php include 'header.php'; ?>
<h1>Добавить клиента</h1>

<?php if(isset($_SESSION['errors'])): ?>
  <div style="color: red;">
    <?php foreach($_SESSION['errors'] as $error): ?>
      <p><?= $error ?></p>
    <?php endforeach; ?>
  </div>
  <?php unset($_SESSION['errors']); ?>
<?php endif; ?>


<form method="POST" action="index.php?action=store">
  <label>Имя:</label><br>
  
  <!-- Если форма уже отправлялась и были ошибки, заполняем поле старыми данными -->
  <input type="text" name="name" 
         value="<?= $_SESSION['old_data']['name'] ?? '' ?>"><br><br>
  
  <button type="submit">Сохранить</button>
</form>
<?php include 'footer.php'; ?>
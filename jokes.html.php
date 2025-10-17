<?php 
foreach ($jokes as $joke): ?>
  <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 15px;">
    <?php if (!empty($joke['jokeimage'])): ?>
      <img src="<?=htmlspecialchars($joke['jokeimage'], ENT_QUOTES, 'UTF-8')?>" 
           alt="Joke image"
           style="max-width: 150px; border-radius: 8px;">
    <?php endif; ?>

    <div>
      <blockquote style="margin: 0;">
        <?=nl2br(htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8'))?>
      </blockquote>
      <small style="color: gray;">Uploaded on: <?=htmlspecialchars($joke['jokedate'], ENT_QUOTES, 'UTF-8')?></small>

      <form action="deletejoke.php" method="post" style="margin-top: 5px;">
        <input type="hidden" name="id" value="<?=$joke['id']?>">
        <input type="submit" value="Delete">
      </form>
    </div>
  </div>
<?php endforeach; ?>

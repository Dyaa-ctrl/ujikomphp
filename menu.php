<?php
              $menu = [
                ["title" => "Beranda", "link" => "index.php"],
                ["title" => "Profil Sekolah", "link" => "profil.php"],
                ["title" => "Ekstrakurikuler", "link" => "eskul.php"],
                ["title" => "Galeri", "link" => "galeri.php"],
                ["title" => "kontak", "link" => "kontak.php"],
              ];
              $current_page = basename($_SERVER['PHP_SELF']);
          ?>
          
          <ul class="navbar-nav">
            <?php foreach ($menu as $item): ?>
              <div class="nav-item">
                <?php if ($current_page == $item['link']): ?>
                  <a class="nav-link active" aria-current="page" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php else: ?>
                <a class="nav-link" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php endif; ?>
            </div>
    <?php endforeach; ?>
<?php
declare(strict_types=1);

function renderPageTitle(string $title): void
{
    ?>
    <section class="page-title">
      <div class="container">
        <div class="row">
          <div class="col col-xs-12">
            <h1><?= e($title) ?></h1>
          </div>
        </div>
      </div>
    </section>
    <?php
}

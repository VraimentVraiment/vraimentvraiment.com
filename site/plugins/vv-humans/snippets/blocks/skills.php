<div class="skills-container">
  <div class="skills-container__inner">
    <ul class="skills-container__list">
        <?php foreach (collection('expertises') as $skill) :?>
          <li class="skills-container__list-item">
          <?php
          snippet('tag', [
            'label' => $skill->name(),
            'attrs' => [
              'class' => 'skill',
              'data-value' => $skill->slug(),
            ],
          ]);
          ?>
          </li>
        <?php endforeach; ?>
    </ul>
  </div>
</div>

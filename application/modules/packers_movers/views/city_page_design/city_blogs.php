<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>
<?php
// 4 blog cards: posts that mention this city come first, then the newest ones
$this->load->database();
$like = $this->db->escape('%' . $this->db->escape_like_str($city) . '%');
$cityBlogs = $this->db
    ->select('b_id, title, slug, image, description')
    ->from('blog')
    ->where("slug != ''", null, false)
    ->order_by("(title LIKE $like)", 'DESC', false)
    ->order_by('b_id', 'DESC')
    ->limit(4)
    ->get()
    ->result();

// No posts in this database (e.g. local copy): show the articles from the live blog page
if (empty($cityBlogs)) {
    $live = 'https://elitelogisticsandpackers.com/assets/uploads/blog/';
    $liveBlogs = [
        ['moving-your-home-office-in-madhapur-here-s-how-to-avoid-work-disruptions', "Moving Your Home Office in Madhapur? Here's How to Avoid Work Disruptions", '991797838067.jpg', 'Plan your home office move in Madhapur so your work is not interrupted.'],
        ['best-time-to-shift-house-in-chennai-month-by-month-guide', 'Best Time to Shift House in Chennai: Month-by-Month Guide', '621797337219.jpg', 'See what each month means for weather, traffic and packing in Chennai.'],
        ['planning-a-year-end-house-move-in-manikonda-sort-out-your-apartment-move-in-rules-first', 'Planning a Year-End House Move in Manikonda? Sort Out Your Apartment Move-In Rules First', '201796889605.jpeg', 'Check your apartment move-in rules before a year-end shift in Manikonda.'],
        ['packers-and-movers-in-chennai-house-shifting-guide', 'Packers and Movers in Chennai: Complete House Shifting Guide 2026', '521796715423.jpg', 'Monsoon timing, traffic, apartment rules and choosing trusted packers.'],
        ['elite-logistics-and-packers-bowenpally-price-list-2026-2027', 'Elite Logistics and Packers Bowenpally Price List 2026-2027', '271796364319.jpg', 'Shifting price list for moves in and around Bowenpally.'],
        ['elite-logistics-and-packers-kondapur-price-list-2026-2027', 'Elite Logistics and Packers Kondapur Price List 2026-2027', '981795863162.jpeg', 'Understand packing and moving charges for a move in Kondapur.'],
    ];
    $matching = [];
    $others = [];
    foreach ($liveBlogs as $b) {
        $item = (object) ['slug' => $b[0], 'title' => $b[1], 'image' => $b[2], 'image_url' => $live . $b[2], 'url' => 'https://elitelogisticsandpackers.com/blog/' . $b[0], 'description' => $b[3]];
        if (stripos($b[1], $city) !== false) {
            $matching[] = $item;
        } else {
            $others[] = $item;
        }
    }
    $cityBlogs = array_slice(array_merge($matching, $others), 0, 4);
}
?>
<?php if (!empty($cityBlogs)): ?>
<div class="city-content-card mb-4 p-4 p-md-5 rounded-4 bg-white shadow-sm border border-light-subtle">
  <h3 class="fw-bolder text-dark mb-1 fs-4">Relocation Tips from Elite Logistics Movers and Packers</h3>
  <p class="text-secondary small mb-4">House shifting tips, moving cost and packing guides to plan your move in <?= htmlspecialchars($city) ?>. You can also see <a href="<?= site_url('blog') ?>" class="text-danger fw-semibold">all moving guides</a>.</p>

  <div class="row g-3">
    <?php foreach ($cityBlogs as $post): ?>
      <?php
      $postUrl = isset($post->url) ? $post->url : site_url('blog/' . $post->slug);
      $summary = trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $post->description)), ENT_QUOTES, 'UTF-8'))));
      $summary = character_limiter($summary, 90);

      $postImage = isset($post->image_url) ? $post->image_url : '';
      foreach (['assets/uploads/blog/thumb/', 'assets/uploads/blog/'] as $dir) {
          if ($postImage === '' && !empty($post->image) && file_exists(FCPATH . $dir . $post->image)) {
              $postImage = base_url($dir . $post->image);
              break;
          }
      }
      ?>
      <div class="col-12 col-sm-6 col-lg-3">
        <article class="card h-100 border border-light-subtle rounded-3 overflow-hidden">
          <?php if ($postImage !== ''): ?>
            <a href="<?= $postUrl ?>" tabindex="-1" aria-hidden="true">
              <img src="<?= $postImage ?>" alt="" class="w-100" style="height:150px;object-fit:cover;" loading="lazy">
            </a>
          <?php endif; ?>
          <div class="card-body p-3 d-flex flex-column">
            <h4 class="fs-6 fw-bold lh-sm mb-2">
              <a href="<?= $postUrl ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($post->title) ?></a>
            </h4>
            <p class="small text-secondary mb-2"><?= htmlspecialchars($summary) ?></p>
            <a href="<?= $postUrl ?>" class="small fw-semibold text-danger mt-auto">Read the full guide &rarr;</a>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

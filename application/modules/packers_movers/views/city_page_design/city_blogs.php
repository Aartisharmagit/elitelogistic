<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>
<?php
// City-wise blog cards (max 4):
//  - a post shows on a city page only if its title has that city's name
//  - a post with the tag "General" targets no city and shows on every city page
$this->load->database();
$allBlogs = $this->db
    ->select('b_id, title, slug, image, description, tags')
    ->from('blog')
    ->where("slug != ''", null, false)
    ->order_by('b_id', 'DESC')
    ->get()
    ->result();

// No posts in this database (e.g. local copy): use the list from the live blog page
if (empty($allBlogs)) {
    $live = 'https://elitelogisticsandpackers.com/assets/uploads/blog/';
    $liveBlogs = [
        // slug, title, image, summary, tags
        ['elite-logistics-and-packers-shifting-charges-services-guide', 'Elite Logistics and Packers: Shifting Charges, Services and Moving Tips', '581798195069.jpg', 'Estimated shifting charges, our services and what to check before you book.', 'General'],
        ['shifting-from-hyderabad-to-bengaluru-guide', 'Shifting from Hyderabad to Bengaluru: Planning Guide for Household Goods', '251798193286.jpeg', 'Plan packing, vehicle transport and documents for a long-distance move.', ''],
        ['car-and-bike-transport-from-bangalore-guide', 'Car and Bike Transport from Bangalore: Documents, Charges and Tips', '891798196277.jpg', 'Estimated vehicle transport charges, documents and preparation before pickup.', ''],
        ['house-shifting-in-bangalore-apartments-move-in-checklist', 'House Shifting in Bangalore Apartments: Move-In Rules and Checklist', '211798196250.jpeg', 'Move-in permission, lift booking, traffic timing and a packing checklist.', ''],
        ['packers-and-movers-charges-in-bangalore-price-guide', 'Packers and Movers Charges in Bangalore: 1 BHK to Villa Price Guide', '791798196210.jpg', 'Estimated local shifting charges in Bangalore and what changes the price.', ''],
        ['pack-fragile-items-electronics-shifting-hyderabad', 'How to Pack Fragile Items and Electronics Before Shifting in Hyderabad', '311798193403.jpeg', 'Pack glassware, TVs and computers safely before shifting day.', ''],
        ['packers-and-movers-charges-in-hyderabad-price-guide', 'Packers and Movers Charges in Hyderabad: 1 BHK to Villa Price Guide', '441798193189.jpeg', 'Estimated local shifting charges and what changes the price.', ''],
        ['moving-your-home-office-in-madhapur-here-s-how-to-avoid-work-disruptions', "Moving Your Home Office in Madhapur? Here's How to Avoid Work Disruptions", '991797838067.jpg', 'Plan your home office move in Madhapur so your work is not interrupted.', ''],
        ['best-time-to-shift-house-in-chennai-month-by-month-guide', 'Best Time to Shift House in Chennai: Month-by-Month Guide', '621797337219.jpg', 'See what each month means for weather, traffic and packing in Chennai.', ''],
        ['planning-a-year-end-house-move-in-manikonda-sort-out-your-apartment-move-in-rules-first', 'Planning a Year-End House Move in Manikonda? Sort Out Your Apartment Move-In Rules First', '201796889605.jpeg', 'Check your apartment move-in rules before a year-end shift in Manikonda.', ''],
        ['packers-and-movers-in-chennai-house-shifting-guide', 'Packers and Movers in Chennai: Complete House Shifting Guide 2026', '521796715423.jpg', 'Monsoon timing, traffic, apartment rules and choosing trusted packers.', ''],
        ['elite-logistics-and-packers-bowenpally-price-list-2026-2027', 'Elite Logistics and Packers Bowenpally Price List 2026-2027', '271796364319.jpg', 'Shifting price list for moves in and around Bowenpally.', ''],
        ['elite-logistics-and-packers-kondapur-price-list-2026-2027', 'Elite Logistics and Packers Kondapur Price List 2026-2027', '981795863162.jpeg', 'Understand packing and moving charges for a move in Kondapur.', ''],
    ];
    foreach ($liveBlogs as $b) {
        $allBlogs[] = (object) [
            'slug' => $b[0], 'title' => $b[1], 'image' => $b[2], 'description' => $b[3], 'tags' => $b[4],
            'image_url' => $b[2] !== '' ? $live . $b[2] : '',
            'url' => 'https://elitelogisticsandpackers.com/blog/' . $b[0],
        ];
    }
}

$targeted = [];
$general = [];
$cityPattern = '/\b' . preg_quote($city, '/') . '\b/i';
foreach ($allBlogs as $post) {
    if (in_array('general', array_map('trim', explode(',', strtolower((string) $post->tags))), true)) {
        $general[] = $post;
    } elseif (preg_match($cityPattern, $post->title)) {
        $targeted[] = $post;
    }
}
// Keep one place for the newest general post
$targeted = array_slice($targeted, 0, empty($general) ? 4 : 3);
$cityBlogs = array_slice(array_merge($targeted, $general), 0, 4);
?>
<?php if (!empty($cityBlogs)): ?>
<?php
// Prepare link, short text and image for each post
foreach ($cityBlogs as $post) {
    $post->link = isset($post->url) ? $post->url : site_url('blog/' . $post->slug);
    $text = trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $post->description)), ENT_QUOTES, 'UTF-8'))));
    $post->summary = character_limiter($text, 110);

    $post->photo = isset($post->image_url) ? $post->image_url : '';
    foreach (['assets/uploads/blog/thumb/', 'assets/uploads/blog/'] as $dir) {
        if ($post->photo === '' && !empty($post->image) && file_exists(FCPATH . $dir . $post->image)) {
            $post->photo = base_url($dir . $post->image);
            break;
        }
    }
}
// With only 2 posts show two equal photo cards, else one big card and a side list
$bigPosts = array_slice($cityBlogs, 0, count($cityBlogs) === 2 ? 2 : 1);
$morePosts = array_slice($cityBlogs, count($bigPosts));
?>
<style>
.city-blogs { background: #0b224d; }
.city-blogs-main { position: relative; display: flex; align-items: flex-end; min-height: 380px; height: 100%; overflow: hidden; background: #15346e; }
.city-blogs-main img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.city-blogs-main:hover img { transform: scale(1.05); }
.city-blogs-shade { position: relative; width: 100%; padding: 4rem 1.25rem 1.25rem; background: linear-gradient(transparent, rgba(5, 14, 34, .95) 55%); }
.city-blogs-item { display: flex; gap: .9rem; align-items: center; transition: transform .25s ease; }
.city-blogs-item:hover { transform: translateX(5px); }
.city-blogs-item img { width: 92px; height: 92px; object-fit: cover; flex-shrink: 0; }
.city-blogs-num { color: #dc3545; font-weight: 800; font-size: .8rem; letter-spacing: .08em; }
</style>

<div class="city-blogs mb-4 p-3 p-md-5 rounded-4 shadow-sm">
  <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
    <div>
      <h3 class="fw-bolder text-white mb-1 fs-4">Relocation Tips from Elite Logistics Movers and Packers</h3>
      <p class="text-white-50 small mb-0">House shifting tips, moving cost and packing guides to plan your move in <?= htmlspecialchars($city) ?>.</p>
    </div>
    <a href="<?= site_url('blog') ?>" class="btn btn-danger rounded-pill px-4 fw-semibold flex-shrink-0 align-self-start align-self-md-end">All moving guides</a>
  </div>

  <div class="row g-4">
    <?php foreach ($bigPosts as $i => $mainPost): ?>
      <div class="col-12 <?= count($cityBlogs) === 1 ? '' : 'col-lg-6' ?>">
        <a href="<?= $mainPost->link ?>" class="city-blogs-main rounded-4 text-decoration-none">
          <?php if ($mainPost->photo !== ''): ?>
            <img src="<?= $mainPost->photo ?>" alt="" loading="lazy">
          <?php endif; ?>
          <span class="city-blogs-shade d-block">
            <?php if ($i === 0): ?><span class="badge bg-danger mb-2">Featured guide</span><?php endif; ?>
            <span class="d-block fs-5 fw-bold text-white lh-sm mb-2"><?= htmlspecialchars($mainPost->title) ?></span>
            <span class="d-block small text-white-50 mb-2"><?= htmlspecialchars($mainPost->summary) ?></span>
            <span class="small fw-semibold text-white">Read the full guide &rarr;</span>
          </span>
        </a>
      </div>
    <?php endforeach; ?>

    <div class="col-12 col-lg-6 d-flex flex-column justify-content-between gap-3<?= empty($morePosts) ? ' d-none' : '' ?>">
      <?php foreach ($morePosts as $i => $post): ?>
        <a href="<?= $post->link ?>" class="city-blogs-item bg-white rounded-4 p-2 p-md-3 text-decoration-none flex-grow-1">
          <?php if ($post->photo !== ''): ?>
            <img src="<?= $post->photo ?>" alt="" class="rounded-3" loading="lazy">
          <?php endif; ?>
          <span class="d-block">
            <span class="city-blogs-num d-block mb-1">0<?= $i + 2 ?></span>
            <span class="d-block fw-bold text-dark lh-sm mb-1"><?= htmlspecialchars($post->title) ?></span>
            <span class="small fw-semibold text-danger">Read the full guide &rarr;</span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

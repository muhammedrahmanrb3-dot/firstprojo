<?php $page_title='Menu'; require_once 'config/init.php';
$featured = isset($_GET['featured']); $cat=(int)($_GET['cat'] ?? 0); $q=trim($_GET['q'] ?? '');
$categories=$conn->query("SELECT * FROM categories ORDER BY name");
$sql="SELECT mi.*, c.name category_name, c.icon FROM menu_items mi LEFT JOIN categories c ON c.id=mi.category_id WHERE mi.availability='available'";
$params=[]; $types='';
if($featured){$sql.=" AND mi.featured=1";}
if($cat>0){$sql.=" AND mi.category_id=?";$params[]=$cat;$types.='i';}
if($q!==''){$sql.=" AND (mi.food_name LIKE ? OR mi.description LIKE ? OR c.name LIKE ?)";$like='%'.$q.'%';$params[]=$like;$params[]=$like;$params[]=$like;$types.='sss';}
$sql.=" ORDER BY mi.featured DESC, mi.rating DESC, mi.food_name";
$stmt=$conn->prepare($sql); if($params){$stmt->bind_param($types, ...$params);} $stmt->execute(); $items=$stmt->get_result();
include 'includes/public_header.php'; ?>
<section class="page-hero container compact"><div><h1>Explore Our Menu</h1><p>Browse restaurant-quality meals, discover favorites, and order in just a few clicks.</p></div><img src="<?= h(asset('assets/images/foods/chicken-burger.jpg')) ?>" alt="Featured food selection" loading="lazy" decoding="async"></section>
<section class="container menu-toolbar"><form class="search-form" method="get"><input type="search" name="q" value="<?= h($q) ?>" placeholder="Search for food..."><button>Search</button><?php if($featured): ?><input type="hidden" name="featured" value="1"><?php endif; ?></form><div class="category-chips"><a class="<?= $cat===0?'active':'' ?>" href="menu_public.php<?= $featured?'?featured=1':'' ?>">All</a><?php while($c=$categories->fetch_assoc()): ?><a class="<?= $cat===$c['id']?'active':'' ?>" href="menu_public.php?cat=<?= (int)$c['id'] ?><?= $featured?'&featured=1':'' ?>"><?= h($c['icon']) ?> <?= h($c['name']) ?></a><?php endwhile; ?></div></section>
<section class="container"><div class="food-grid menu-grid">
<?php if($items->num_rows===0): ?><div class="empty-state">No foods matched your search.</div><?php endif; ?>
<?php while($item=$items->fetch_assoc()): ?>
<article class="food-card"><a href="product.php?id=<?= (int)$item['id'] ?>"><img src="<?= h(img_path($item['image'])) ?>" alt="<?= h($item['food_name']) ?>" loading="lazy" decoding="async"></a><div class="food-body"><div class="badge"><?= h($item['icon']) ?> <?= h($item['category_name']) ?></div><h3><?= h($item['food_name']) ?></h3><div class="price-rating"><b><?= money($item['price']) ?></b><span>★ <?= h($item['rating']) ?></span></div><p><?= h($item['description']) ?></p><div class="card-actions"><a class="btn btn-outline btn-small" href="product.php?id=<?= (int)$item['id'] ?>">View</a><form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="btn btn-small">🛒 Add</button></form></div></div></article>
<?php endwhile; ?>
</div></section>
<?php include 'includes/public_footer.php'; ?>

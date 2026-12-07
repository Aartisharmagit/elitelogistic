<!doctype html>
<html lang="en-IN">

<head>
  <meta charset="UTF-8">
  <title><?= $title ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  if (!@$description) {
    $description = $company3 . " India offers reliable and efficient moving and storage solutions, ensuring your belongings are transported safely and securely to your new destination.";
  }
  if (!@$city)
    $city = "$addressRegion";
  if (!@$state)
    $state = "$companystate";
  if (!@$img)
    $img = base_url('assets/img/logo/favicon.png');
  $url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  $url = ($url == site_url('home')) ? site_url() : strtolower($url);
  ?>
  <meta name="description" content="<?= @$description ?>"/>
  <link rel="canonical" href="<?= @$url ?>"/>
  <meta name="author" content="<?= $company3 ?>"/>
  <meta name="copyright" content="<?= $company3 ?>"/>
  <meta name="reply-to" content="<?= $replyToMail ?>"/>
  <meta property="og:title" content="<?= @$title ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= $company3 ?>"/>
  <meta property="og:image" content="<?= $img ?>"/>
  <meta property="og:url" content="<?= @$url ?>"/>
  <meta property="og:description" content="<?= @$description ?>"/>
  <meta name="robots" content="index, follow"/>
  <meta name="theme-color" content="<?= $themeColor ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo/favicon.png') ?>">
  <link rel="shortcut icon" href="<?= base_url('assets/img/logo/favicon.png') ?>">
  <meta name="apple-mobile-web-app-status-bar-style" content="<?= $themeColor ?>">
  <meta name="allow-search" content="yes"/>
  <?php $stateCodes = ['Andhra Pradesh' => 'AP', 'Arunachal Pradesh' => 'AR', 'Assam' => 'AS', 'Bihar' => 'BR', 'Chhattisgarh' => 'CG', 'Goa' => 'GA', 'Gujarat' => 'GJ', 'Haryana' => 'HR', 'Himachal Pradesh' => 'HP', 'Jharkhand' => 'JH', 'Karnataka' => 'KA', 'Kerala' => 'KL', 'Madhya Pradesh' => 'MP', 'Maharashtra' => 'MH', 'Manipur' => 'MN', 'Meghalaya' => 'ML', 'Mizoram' => 'MZ', 'Nagaland' => 'NL', 'Odisha' => 'OR', 'Punjab' => 'PB', 'Rajasthan' => 'RJ', 'Sikkim' => 'SK', 'Tamil Nadu' => 'TN', 'Telangana' => 'TG', 'Tripura' => 'TR', 'Uttar Pradesh' => 'UP', 'Uttarakhand' => 'UK', 'West Bengal' => 'WB', 'Delhi' => 'DL', 'Jammu and Kashmir' => 'JK', 'Ladakh' => 'LA', 'Puducherry' => 'PY', 'Chandigarh' => 'CH', 'Andaman and Nicobar Islands' => 'AN', 'Lakshadweep' => 'LD', 'Dadra and Nagar Haveli and Daman and Diu' => 'DN',];
  $stateName = "$state";
  $stateShortCode = $stateCodes[$stateName] ?? $companystate;
  ?>
  <meta name="geo.region" content="IN-<?= $stateShortCode ?>">
  <meta name="geo.placename" content="<?= @$city ?>">
  <meta name="revisit-after" content="weekly"/>
  <meta name="distribution" content="global"/>

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?= $company3 ?>",
      "url": "<?= site_url() ?>",
      "logo": "<?= base_url() ?>assets/img/logo/logo.png",
      "sameAs": [
      "<?= $facebookhtml ?>",
      "<?= $instagramhtml ?>"
    ]
    }
  </script>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "MovingCompany",
      "name": "<?= $company3 ?>",
      "url": "<?= site_url() ?>",
      "image": ["<?= base_url() ?>assets/img/logo/logo.png"],
      "sameAs": [
      "<?= $facebookhtml ?>",
      "<?= $instagramhtml ?>"
    ],
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= $address1 ?>",
        "addressLocality": "<?= $address2 ?>",
        "postalCode": "<?= $postalCode ?>",
        "addressRegion": "<?= $addressRegion ?>",
        "addressCountry": "India"
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?= $ratingValue ?>",
        "ratingCount": "<?= $ratingCount ?>",
        "reviewCount": "<?= $ratingCount ?>",
        "bestRating": "5",
        "worstRating": "1"
      },
      "review": [{
        "@type": "Review",
        "datePublished": "<?= date('Y-m-d', strtotime($datePublished)) ?>",
        "reviewBody": "<?= $reviewBody ?>",
        "reviewRating": {
          "@type": "Rating",
          "ratingValue": "5",
          "bestRating": "5"
        },
        "author": {
          "@type": "Person",
          "name": "<?= $reviewperson ?>"
        }
      }],
      "paymentAccepted": ["Cash", "Master Card", "Visa Card", "Debit Cards", "Cheques", "Credit Card"],
      "priceRange": "500 - 40000",
      "telephone": "<?= $phone ?>",
      "email": "<?= $mail ?>"
    }
  </script>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "serviceType": "Packers and Movers",
      "name": "Packers and Movers Services in <?= $city ?>",
      "image": "<?= $img ?>",
      "description": "<?= htmlspecialchars(strip_tags(@$description), ENT_QUOTES) ?>",
      "url": "<?= $url ?>",
      "areaServed": {
        "@type": "City",
        "name": "<?= $city ?>"
      },
      "provider": {
        "@type": "MovingCompany",
        "name": "<?= $company3 ?>",
        "url": "<?= site_url() ?>",
        "image": "<?= base_url() ?>assets/img/logo/logo.png",
        "telephone": "<?= $phone ?>"
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?= $ratingValue ?>",
        "ratingCount": "<?= $ratingCount ?>",
        "reviewCount": "<?= $ratingCount ?>",
        "bestRating": "5",
        "worstRating": "1"
      },
      "review": {
        "@type": "Review",
        "datePublished": "<?= date('Y-m-d', strtotime($datePublished)) ?>",
        "reviewBody": "<?= $reviewBody ?>",
        "reviewRating": {
          "@type": "Rating",
          "ratingValue": "5",
          "bestRating": "5",
          "worstRating": "1"
        },
        "author": {
          "@type": "Person",
          "name": "<?= $reviewperson ?>"
        }
      },
      "offers": {
        "@type": "Offer",
        "price": "4999.00",
        "priceCurrency": "INR",
        "priceValidUntil": "<?= date("Y-m-t") ?>",
        "availability": "https://schema.org/InStock",
        "url": "<?= $url ?>"
      }
    }
  </script>
  <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-THQWZMDZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
</head>
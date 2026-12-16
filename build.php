<?php

require_once 'common.php';

use Blog\Posts;

copy(
    __DIR__ . '/assets/merriweather.woff2',
    __DIR__ . '/public/merriweather.woff2'
);

write(
    'index',
    'home', [
        'posts' => Posts::list(),
        'date' => get_date_from_list(Posts::list()),
    ]
);

foreach (Posts::list() as $post) {
    write($post['file'], $post['template'], $post);
}

foreach (Posts::tags() as $tag  => $posts) {
    $url = link_tag($tag);
    write(
        "tag-$url",
        'tags',
        [
            'posts' => $posts,
            'tag' => $tag,
            'date' => get_date_from_list($posts),
        ]
    );
}

sitemap();
robotsTxt();
rss(Posts::list());

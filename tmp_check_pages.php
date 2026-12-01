<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach ([2, 3, 4, 5, 6, 7] as $id) {
    $p = App\Models\Page::with('page_translations')->find($id);
    if (!$p) {
        echo "missing $id\n";
        continue;
    }
    $en = $p->page_translations->firstWhere('lang', 'en');
    echo $p->id.'|'.$p->slug.'|type='.$p->type.'|pageLen='.strlen((string) $p->content).'|enLen='.strlen((string) ($en->content ?? '')).'|title='.($en->title ?? $p->title)."\n";
}

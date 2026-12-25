<?php
/**
 * @var \App\Models\Post $post
 * @var bool $preview
 */
?>
@if ($preview)
    <p>Preview mode</p>
@endif

<h1>{{ $titel }}</h1>
<p>{{ $post->summary() }}</p>
